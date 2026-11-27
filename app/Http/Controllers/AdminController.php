<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\CollectionArea;
use App\Models\WorkerAssignment;
use App\Models\CollectionMonitoring;
use App\Models\CollectionAlert;
use App\Models\CollectionProblemReport;
use App\Models\ReportActionResolution;
use App\Models\ServiceHistory;
use App\Models\CollectionRoute;
use App\Models\SystemActivity;
use App\Models\AdminNotificationState;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // Dashboard
    public function dashboard()
    {
        $collectionRoutes = CollectionRoute::orderBy('record_key')->get();

        $systemActivities = SystemActivity::orderByDesc('occurred_at')
            ->take(10)
            ->get();

        $activeRoutes = CollectionRoute::where('status', 'Active')->count();

        $activeActivities = CollectionMonitoring::where(
            'collection_status',
            'In Progress'
        )->count();

        $newReports = CollectionProblemReport::where('status', 'New')
            ->latest('report_date')
            ->get();

        $pendingActions = ReportActionResolution::where(
            'final_status',
            'Action Taken'
        )->count();

        $todayAlerts = CollectionAlert::whereDate('sent_at', today())->count();

        $stats = [
            'active_routes' => $activeRoutes,
            'active_activities' => $activeActivities,
            'new_reports' => $newReports->count(),
            'pending_actions' => $pendingActions,
            'today_alerts' => $todayAlerts,
        ];

        return view('admin.dashboard', compact(
            'collectionRoutes',
            'systemActivities',
            'newReports',
            'stats'
        ));
    }

    // Collection Areas
    public function collectionAreas()
    {
        $areas = CollectionArea::latest()->get();

        return view('admin.collection-areas', compact('areas'));
    }

    public function storeCollectionArea(Request $request)
    {
        $validated = $request->validate([
            'zone_name' => 'required|string|max:191',
            'route_description' => 'required|string|max:191',
            'collection_day' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday',
            'frequency' => 'required|in:Weekly,Bi-Weekly',
            'status' => 'required|in:Active,Inactive',
        ]);

        CollectionArea::create($validated);

        return redirect()
            ->route('admin.collection-areas')
            ->with('success', 'Collection area successfully added.');
    }

    public function updateCollectionArea(Request $request, CollectionArea $area)
    {
        $validated = $request->validate([
            'zone_name' => 'required|string|max:191',
            'route_description' => 'required|string|max:191',
            'collection_day' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday',
            'frequency' => 'required|in:Weekly,Bi-Weekly',
            'status' => 'required|in:Active,Inactive',
        ]);

        $area->update($validated);

        return redirect()
            ->route('admin.collection-areas')
            ->with('success', 'Collection area successfully updated.');
    }

    public function deleteCollectionArea(CollectionArea $area)
    {
        $area->delete();

        return redirect()
            ->route('admin.collection-areas')
            ->with('success', 'Collection area successfully deleted.');
    }

    // Worker Assignments
    public function workerAssignments()
    {
        $assignments = WorkerAssignment::latest()->get();

        return view('admin.worker-assignments', compact('assignments'));
    }

    public function storeWorkerAssignment(Request $request)
    {
        $validated = $request->validate([
            'collection_date' => 'required|string|max:50',
            'area_route' => 'required|string|max:191',
            'assigned_workers' => 'required|string|max:1000',
            'assignment_details' => 'required|in:Morning Shift,Afternoon Shift,Night Shift',
            'status' => 'required|in:Active,Completed,Pending',
        ]);

        WorkerAssignment::create($validated);

        return redirect()
            ->route('admin.worker-assignments')
            ->with('success', 'Worker assignment successfully added.');
    }

    public function updateWorkerAssignment(Request $request, WorkerAssignment $assignment)
    {
        $validated = $request->validate([
            'collection_date' => 'required|string|max:50',
            'area_route' => 'required|string|max:191',
            'assigned_workers' => 'required|string|max:1000',
            'assignment_details' => 'required|in:Morning Shift,Afternoon Shift,Night Shift',
            'status' => 'required|in:Active,Completed,Pending',
        ]);

        $assignment->update($validated);

        return redirect()
            ->route('admin.worker-assignments')
            ->with('success', 'Worker assignment successfully updated.');
    }

    public function deleteWorkerAssignment(WorkerAssignment $assignment)
    {
        $assignment->delete();

        return redirect()
            ->route('admin.worker-assignments')
            ->with('success', 'Worker assignment successfully deleted.');
    }

    // Collection Monitoring
    public function collectionMonitoring()
    {
        $monitoringData = CollectionMonitoring::latest()->get();

        return view('admin.collection-monitoring', compact('monitoringData'));
    }

    public function storeCollectionMonitoring(Request $request)
    {
        $validated = $request->validate([
            'activity_id' => 'required|string|max:20|unique:collection_monitorings,activity_id',
            'area_route' => 'required|string|max:191',
            'assigned_worker' => 'required|string|max:150',
            'collection_status' => 'required|in:Completed,In Progress,Pending',
            'collection_outcome' => 'required|in:Fully Collected,Partially Collected,Not Started',
            'remarks' => 'nullable|string|max:1000',
        ]);

        CollectionMonitoring::create($validated);

        return redirect()
            ->route('admin.collection-monitoring')
            ->with('success', 'Collection activity added successfully.');
    }

    // Collection Alerts
    public function collectionAlerts()
    {
        $alertNotifications = CollectionAlert::latest('sent_at')->get();

        return view('admin.collection-alerts', compact('alertNotifications'));
    }

    public function storeCollectionAlert(Request $request)
    {
        $validated = $request->validate([
            'area' => 'required|string|max:191',
            'type' => 'required|in:Approaching,Ongoing,Completed,Delayed',
            'message' => 'required|string|max:2000',
        ]);

        CollectionAlert::create([
            'sent_at' => now(),
            'area' => $validated['area'],
            'type' => $validated['type'],
            'message' => $validated['message'],
            'status' => 'delivered',
            'sent_by' => $request->user()->name ?? 'Admin',
        ]);

        return redirect()
            ->route('admin.collection-alerts')
            ->with('success', 'Collection alert sent successfully.');
    }

    // Problem Reports
    public function problemReports()
    {
        $reports = CollectionProblemReport::latest('created_at')->get();

        return view('admin.problem-reports', compact('reports'));
    }

    // Action Resolution
    public function actionResolution()
    {
        $actionData = ReportActionResolution::latest('action_date')
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->report_id,
                    'problem' => $item->problem,
                    'zone' => $item->zone,
                    'reportDate' => $item->report_date
                        ? $item->report_date->format('F d, Y')
                        : '',
                    'action' => $item->action_taken,
                    'actionDetails' => $item->action_details,
                    'date' => $item->action_date->format('M. d, Y'),
                    'dateValue' => $item->action_date->format('Y-m-d'),
                    'status' => $item->final_status,
                    'statusClass' => $item->final_status === 'Resolved'
                        ? 'resolved'
                        : 'action-taken',
                    'resolutionDetails' => $item->resolution_details,
                ];
            });

        return view('admin.action-resolution', compact('actionData'));
    }

    public function storeActionResolution(Request $request)
    {
        $validated = $request->validate([
            'report_id' => 'required|string|max:20',
            'problem' => 'required|string|max:191',
            'zone' => 'nullable|string|max:191',
            'report_date' => 'nullable|date',
            'action_taken' => 'required|string|max:255',
            'action_details' => 'nullable|string',
            'action_date' => 'required|date',
            'final_status' => 'required|in:Resolved,Action Taken',
            'resolution_details' => 'nullable|string',
        ]);

        ReportActionResolution::updateOrCreate(
            ['report_id' => $validated['report_id']],
            [
                'problem' => $validated['problem'],
                'zone' => $validated['zone'] ?? null,
                'report_date' => $validated['report_date'] ?? null,
                'action_taken' => $validated['action_taken'],
                'action_details' => $validated['action_details'] ?? null,
                'action_date' => $validated['action_date'],
                'final_status' => $validated['final_status'],
                'resolution_details' => $validated['resolution_details'] ?? null,
            ]
        );

        return redirect()
            ->route('admin.action-resolution')
            ->with('success', 'Action and resolution saved successfully.');
    }

    // Service History
    public function serviceHistory()
    {
        $historyRecords = ServiceHistory::orderByDesc('recorded_at')
            ->get()
            ->map(function ($record) {
                $badgeClasses = [
                    'Collection Activity' => 'collection-activity',
                    'Worker Assignment' => 'worker-assignment',
                    'Alert Sent' => 'alert-sent',
                    'Problem Report' => 'problem-report',
                    'Action Taken' => 'action-taken',
                ];

                return [
                    'timestamp' => $record->recorded_at->format('M d, Y, h:i A'),
                    'type' => $record->record_type,
                    'badgeClass' => $badgeClasses[$record->record_type] ?? '',
                    'summary' => $record->summary,
                    'relatedId' => $record->related_id,
                    'date' => $record->activity_date->format('Y-m-d'),
                ];
            });

        return view('admin.service-history', compact('historyRecords'));
    }

    // Notifications
    public function notifications()
    {
        $adminId = Auth::id();

        $clearedReports = AdminNotificationState::where('user_id', $adminId)
            ->whereNotNull('cleared_at')
            ->select('collection_problem_report_id');

        $reports = CollectionProblemReport::whereNotIn('id', $clearedReports)
            ->orderByDesc('report_date')
            ->get();

        $states = AdminNotificationState::where('user_id', $adminId)
            ->whereIn('collection_problem_report_id', $reports->pluck('id'))
            ->get()
            ->keyBy('collection_problem_report_id');

        foreach ($reports as $report) {
            $state = $states->get($report->getKey());
            $report->notification_read_at = $state?->read_at;
        }

        $unreadCount = $reports->filter(
            fn ($report) => is_null($report->notification_read_at)
        )->count();

        return view('admin.notifications', compact(
            'reports',
            'unreadCount'
        ));
    }

    // Mark one notification as read
    public function markNotificationRead(CollectionProblemReport $report)
    {
        $state = AdminNotificationState::firstOrNew([
            'user_id' => Auth::id(),
            'collection_problem_report_id' => $report->getKey(),
        ]);

        if (!$state->read_at) {
            $state->read_at = now();
        }

        $state->save();

        return back()->with('success', 'Notification marked as read.');
    }

    // Mark all uncleared notifications as read
    public function markAllNotificationsRead()
    {
        $adminId = Auth::id();

        $clearedReports = AdminNotificationState::where('user_id', $adminId)
            ->whereNotNull('cleared_at')
            ->select('collection_problem_report_id');

        CollectionProblemReport::whereNotIn('id', $clearedReports)
            ->select('id')
            ->chunkById(100, function ($reports) use ($adminId) {

                foreach ($reports as $report) {
                    $state = AdminNotificationState::firstOrNew([
                        'user_id' => $adminId,
                        'collection_problem_report_id' => $report->getKey(),
                    ]);

                    if (!$state->read_at) {
                        $state->read_at = now();
                        $state->save();
                    }
                }
            });

        return back()->with('success', 'All notifications marked as read.');
    }

    // Clear one notification
    public function clearNotification(CollectionProblemReport $report)
    {
        $state = AdminNotificationState::firstOrNew([
            'user_id' => Auth::id(),
            'collection_problem_report_id' => $report->getKey(),
        ]);

        $state->read_at = $state->read_at ?? now();
        $state->cleared_at = now();
        $state->save();

        return back()->with('success', 'Notification cleared.');
    }

    // Clear all read notifications
    public function clearReadNotifications()
    {
        AdminNotificationState::where('user_id', Auth::id())
            ->whereNotNull('read_at')
            ->whereNull('cleared_at')
            ->update([
                'cleared_at' => now(),
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Read notifications cleared.');
    }

    // Account Settings
    public function accountSettings()
    {
        return view('admin.accountsettings');
    }
}
