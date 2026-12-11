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
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Barangay;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Models\User;
class AdminController extends Controller
{
    
public function dashboard()
{
    /*
    |--------------------------------------------------------------------------
    | 1. TODAY'S WORKER ASSIGNMENTS
    |--------------------------------------------------------------------------
    */

    $todayAssignments = WorkerAssignment::whereDate(
        'collection_date',
        today()
    )
        ->orderBy('id')
        ->get();

    // Get monitoring records linked to today's assignments.
    $monitorings = CollectionMonitoring::whereIn(
        'worker_assignment_id',
        $todayAssignments->pluck('id')
    )
        ->get()
        ->keyBy('worker_assignment_id');

    // Build the collection list from actual assignments.
    $collectionRoutes = $todayAssignments->map(
        function ($assignment) use ($monitorings) {

            $monitoring = $monitorings->get($assignment->id);

            $status = $monitoring->collection_status
                ?? $assignment->status
                ?? 'Pending';

            /*
             * This is a status-based progress indicator.
             * It is not a measured percentage of work completed.
             */
            $progress = match ($status) {
                'Completed' => 100,
                'In Progress' => 50,
                'Delayed' => 25,
                default => 0,
            };

            return (object) [
                'id' => $assignment->id,

                'record_key' => $monitoring->activity_id
                    ?? 'WA-' . str_pad(
                        $assignment->id,
                        5,
                        '0',
                        STR_PAD_LEFT
                    ),

                'area' => $assignment->area_route
                    ?? 'Unspecified Area',

                'route_number' => $monitoring->activity_id
                    ?? 'WA-' . str_pad(
                        $assignment->id,
                        5,
                        '0',
                        STR_PAD_LEFT
                    ),

                'status' => $status,

                'progress' => $progress,

                'team' => $monitoring->assigned_worker
                    ?? $assignment->assigned_workers
                    ?? 'Not assigned',
            ];
        }
    );

    /*
    |--------------------------------------------------------------------------
    | 2. NEW RESIDENT REPORTS
    |--------------------------------------------------------------------------
    */

    $newReportCount = CollectionProblemReport::where(
        'status',
        'New'
    )->count();

    $newReports = CollectionProblemReport::where(
        'status',
        'New'
    )
        ->orderByDesc('created_at')
        ->take(5)
        ->get();

    /*
    |--------------------------------------------------------------------------
    | 3. RECENT UPDATES
    |--------------------------------------------------------------------------
    */

    $updates = collect();

    // Existing system activity records.
    $existingActivities = SystemActivity::orderByDesc('occurred_at')
        ->take(10)
        ->get();

    foreach ($existingActivities as $activity) {
        $updates->push((object) [
            'message' => $activity->message,
            'occurred_at' => $activity->occurred_at,
        ]);
    }

    // New resident reports.
    $recentReports = CollectionProblemReport::latest()
        ->take(10)
        ->get();

    foreach ($recentReports as $report) {
        $updates->push((object) [
            'message' => 'New resident report submitted: '
                . ($report->report_id ?? $report->id)
                . ' - '
                . ($report->type ?? 'Unspecified problem'),

            'occurred_at' => $report->created_at,
        ]);
    }

    // Worker assignments.
    $recentAssignments = WorkerAssignment::latest()
        ->take(10)
        ->get();

    foreach ($recentAssignments as $assignment) {
        $updates->push((object) [
            'message' => 'Worker assignment created for '
                . ($assignment->area_route ?? 'Unspecified area')
                . '. Assigned personnel: '
                . ($assignment->assigned_workers ?? 'Not assigned'),

            'occurred_at' => $assignment->created_at,
        ]);
    }

    // Collection monitoring updates.
    $recentMonitoring = CollectionMonitoring::latest('updated_at')
        ->take(10)
        ->get();

    foreach ($recentMonitoring as $monitoring) {
        $updates->push((object) [
            'message' => 'Collection status updated for '
                . ($monitoring->area_route ?? 'Unspecified area')
                . ': '
                . ($monitoring->collection_status ?? 'Pending'),

            'occurred_at' => $monitoring->updated_at,
        ]);
    }

    // Alerts sent by the administrator.
    $recentAlerts = CollectionAlert::latest('sent_at')
        ->take(10)
        ->get();

    foreach ($recentAlerts as $alert) {
        $updates->push((object) [
            'message' => 'Collection alert sent to '
                . ($alert->area ?? 'Unspecified area')
                . ': '
                . ($alert->message ?? ''),

            'occurred_at' => $alert->sent_at,
        ]);
    }

    // Report action resolutions.
    $recentResolutions = ReportActionResolution::latest('action_date')
        ->take(10)
        ->get();

    foreach ($recentResolutions as $resolution) {
        $updates->push((object) [
            'message' => 'Report '
                . ($resolution->report_id ?? '')
                . ' action updated: '
                . ($resolution->final_status ?? 'Updated'),

            'occurred_at' => $resolution->action_date,
        ]);
    }

    // Combine and sort all updates.
    $systemActivities = $updates
        ->filter(fn ($item) => !empty($item->occurred_at))
        ->sortByDesc(
            fn ($item) => Carbon::parse($item->occurred_at)->timestamp
        )
        ->take(10)
        ->values();

    /*
    |--------------------------------------------------------------------------
    | 4. DASHBOARD STATISTICS
    |--------------------------------------------------------------------------
    */

    $activeRoutes = $todayAssignments->filter(function ($assignment) use ($monitorings) {
        $monitoring = $monitorings->get($assignment->id);

        $status = $monitoring->collection_status
            ?? $assignment->status
            ?? 'Pending';

        return in_array($status, ['Active', 'Pending', 'In Progress', 'Delayed']);
    })->count();

    $activeActivities = $monitorings->where(
        'collection_status',
        'In Progress'
    )->count();

    $pendingActions = ReportActionResolution::where(
        'final_status',
        'Action Taken'
    )->count();

    $todayAlerts = CollectionAlert::whereDate(
        'sent_at',
        today()
    )->count();

    $stats = [
        'active_routes' => $activeRoutes,
        'active_activities' => $activeActivities,
        'new_reports' => $newReportCount,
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

    // =====================================================
    // COLLECTION AREAS
    // =====================================================

   
public function collectionAreas()
{
    $areas = CollectionArea::latest()->get();

    $barangays = Barangay::where('status', 'Active')
        ->orderBy('barangay_name')
        ->get();

    return view('admin.collection-areas', compact(
        'areas',
        'barangays'
    ));
}

public function storeCollectionArea(Request $request)
{
    $validated = $request->validate([
        'zone_name' => [
            'required',
            'string',
            'exists:barangays,barangay_name',
        ],
        'route_description' => 'required|string|max:191',
        'collection_day' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
        'frequency' => 'required|in:Weekly,Twice a Week',
        'status' => 'required|in:Active,Inactive',
    ]);

    CollectionArea::create($validated);

    return redirect()
        ->route('admin.collection-areas')
        ->with('success', 'Barangay collection area successfully added.');
}

public function updateCollectionArea(Request $request, CollectionArea $area)
{
    $validated = $request->validate([
        'zone_name' => [
            'required',
            'string',
            'exists:barangays,barangay_name',
        ],
        'route_description' => 'required|string|max:191',
        'collection_day' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
        'frequency' => 'required|in:Weekly,Bi-Weekly',
        'status' => 'required|in:Active,Inactive',
    ]);

    $area->update($validated);

    return redirect()
        ->route('admin.collection-areas')
        ->with('success', 'Barangay collection area successfully updated.');
}


    public function deleteCollectionArea(CollectionArea $area)
    {
        $area->delete();

        return redirect()
            ->route('admin.collection-areas')
            ->with('success', 'Collection area successfully deleted.');
    }

    // =====================================================
    // WORKER ASSIGNMENTS
    // BARANGAY ONLY - NO PUROK
    // =====================================================

    public function workerAssignments()
    {
        $assignments = WorkerAssignment::latest()->get();

        $barangays = Barangay::orderBy('barangay_name')->get();

        return view('admin.worker-assignments', compact(
            'assignments',
            'barangays'
        ));
    }

    /**
     * Synchronize a worker assignment with Collection Monitoring.
     *
     * Creates a monitoring activity when one does not exist.
     * Updates assignment information without resetting progress.
     */
    private function syncMonitoringForAssignment(WorkerAssignment $assignment)
    {
        $monitoring = CollectionMonitoring::firstOrNew([
            'worker_assignment_id' => $assignment->id,
        ]);

        // Initialize a new monitoring activity.
        if (!$monitoring->exists) {
            $activityId = 'WA-' . str_pad(
                $assignment->id,
                5,
                '0',
                STR_PAD_LEFT
            );

            // Prevent duplicate activity IDs from legacy records.
            if (CollectionMonitoring::where('activity_id', $activityId)->exists()) {
                $activityId = 'WA-' . $assignment->id . '-' . now()->format('His');
            }

            $monitoring->activity_id = $activityId;
            $monitoring->collection_status = 'Pending';
            $monitoring->collection_outcome = 'Not Started';
            $monitoring->remarks = null;
        }

        // Copy the assignment information.
        $monitoring->area_route = $assignment->area_route;

        $monitoring->assigned_worker = mb_substr(
            $assignment->assigned_workers,
            0,
            150
        );

        $monitoring->collection_date = Carbon::parse(
            $assignment->collection_date
        )->format('Y-m-d');

        $monitoring->assignment_details = $assignment->assignment_details;

        // Save without overwriting existing monitoring progress.
        $monitoring->save();

        return $monitoring;
    }

    /**
     * Create a worker assignment for an entire Barangay.
     * No Purok selection is required.
     */
    public function storeWorkerAssignment(Request $request)
    {
        $validated = $request->validate([
            'collection_date' => 'required|date',

            'barangay_id' => [
                'required',
                'exists:barangays,id',
            ],

            'assigned_workers' => 'required|string|max:1000',

            'assignment_details' =>
                'required|in:Morning Shift,Afternoon Shift,Night Shift',

            'status' => 'required|in:Active,Completed,Pending',
        ]);

        $barangay = Barangay::findOrFail($validated['barangay_id']);

        $assignment = WorkerAssignment::create([
            'collection_date' => Carbon::parse(
                $validated['collection_date']
            )->format('Y-m-d'),

            'barangay_id' => $barangay->id,

            // Purok is no longer used.
            'purok_id' => null,

            // Assignment covers the entire Barangay.
            'area_route' => $barangay->barangay_name,

            'assigned_workers' => $validated['assigned_workers'],

            'assignment_details' => $validated['assignment_details'],

            'status' => $validated['status'],
        ]);

        $this->syncMonitoringForAssignment($assignment);

        return redirect()
            ->route('admin.worker-assignments')
            ->with('success', 'Worker assignment successfully created.');
    }

    /**
     * Update an existing Barangay worker assignment.
     */
    public function updateWorkerAssignment(
        Request $request,
        WorkerAssignment $assignment
    ) {
        $validated = $request->validate([
            'collection_date' => 'required|date',

            'barangay_id' => [
                'required',
                'exists:barangays,id',
            ],

            'assigned_workers' => 'required|string|max:1000',

            'assignment_details' =>
                'required|in:Morning Shift,Afternoon Shift,Night Shift',

            'status' => 'required|in:Active,Completed,Pending',
        ]);

        $barangay = Barangay::findOrFail($validated['barangay_id']);

        $assignment->update([
            'collection_date' => Carbon::parse(
                $validated['collection_date']
            )->format('Y-m-d'),

            'barangay_id' => $barangay->id,

            // Clear any previous Purok assignment.
            'purok_id' => null,

            // Use the Barangay name only.
            'area_route' => $barangay->barangay_name,

            'assigned_workers' => $validated['assigned_workers'],

            'assignment_details' => $validated['assignment_details'],

            'status' => $validated['status'],
        ]);

        $this->syncMonitoringForAssignment($assignment);

        return redirect()
            ->route('admin.worker-assignments')
            ->with('success', 'Worker assignment successfully updated.');
    }

    public function deleteWorkerAssignment(WorkerAssignment $assignment)
    {
        // Preserve monitoring history even when an assignment is deleted.
        $assignment->delete();

        return redirect()
            ->route('admin.worker-assignments')
            ->with(
                'success',
                'Worker assignment deleted. Existing monitoring history was preserved.'
            );
    }

    
    // COLLECTION MONITORING
   

    public function collectionMonitoring()
    {
        // Automatically create missing monitoring records
        // for existing worker assignments.
        $assignments = WorkerAssignment::orderBy('id')->get();

        foreach ($assignments as $assignment) {
            $this->syncMonitoringForAssignment($assignment);
        }

        // Retrieve all monitoring activities, including legacy records.
        $monitoringData = CollectionMonitoring::orderByDesc('created_at')
            ->get();

        return view(
            'admin.collection-monitoring',
            compact('monitoringData')
        );
    }

  
    public function updateCollectionMonitoring(
        Request $request,
        CollectionMonitoring $monitoring
    ) {
        $validated = $request->validate([
            'collection_status' => [
                'required',
                'in:Pending,In Progress,Completed,Delayed',
            ],

            'collection_outcome' => [
                'required',
                'in:Not Started,Successfully Collected,Partially Collected,Not Collected,Collection Issue Encountered,Fully Collected',
            ],

            'remarks' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $monitoring->collection_status = $validated['collection_status'];
        $monitoring->collection_outcome = $validated['collection_outcome'];
        $monitoring->remarks = $validated['remarks'] ?? null;

        $monitoring->save();

        return response()->json([
            'success' => true,
            'message' => 'Collection monitoring updated successfully.',
            'data' => [
                'id' => $monitoring->id,
                'activity_id' => $monitoring->activity_id,
                'collection_status' => $monitoring->collection_status,
                'collection_outcome' => $monitoring->collection_outcome,
                'remarks' => $monitoring->remarks,
            ],
        ]);
    }


    // COLLECTION ALERTS


 public function collectionAlerts()
{
    $alertNotifications = CollectionAlert::latest('sent_at')->get();

    $barangays = Barangay::where('status', 'Active')
        ->orderBy('barangay_name')
        ->get();

    return view('admin.collection-alerts', compact(
        'alertNotifications',
        'barangays'
    ));
}
  public function storeCollectionAlert(Request $request)
{
    $validated = $request->validate([
        'area' => [
            'required',
            'string',
            'exists:barangays,barangay_name',
        ],
        'type' => [
            'required',
            'in:Approaching,Ongoing,Completed,Delayed',
        ],
        'message' => [
            'required',
            'string',
            'max:1000',
        ],
    ]);

    CollectionAlert::create([
        'area' => $validated['area'],
        'type' => $validated['type'],
        'message' => $validated['message'],
        'sent_at' => now(),
        'sent_by' => $request->user()->name ?? 'Admin',
    ]);

    return redirect()
        ->route('admin.collection-alerts')
        ->with('success', 'Collection alert sent successfully!');
}

  // =====================================================
// PROBLEM REPORTS
// =====================================================

public function problemReports()
{
    $reports = CollectionProblemReport::latest('created_at')
        ->get()
        ->map(function ($report) {
            return [
                'id' => $report->id,
                'report_id' => $report->report_id,
                'report_date' => $report->report_date,
                'resident' => $report->resident,
                'area' => $report->area,
                'type' => $report->type,
                'status' => $report->status,
                'notes' => $report->notes,

                'photo_url' => $report->photo
                    ? asset('storage/' . ltrim($report->photo, '/'))
                    : null,

                'latitude' => $report->latitude,
                'longitude' => $report->longitude,
                'location_accuracy' => $report->location_accuracy,
            ];
        });

    // Get Barangays from database.
    $barangays = Barangay::where('status', 'Active')
        ->orderBy('barangay_name', 'asc')
        ->get();

    return view('admin.problem-reports', compact(
        'reports',
        'barangays'
    ));
}
    // =====================================================
    // ACTION RESOLUTION
    // =====================================================

   public function actionResolution()
{
    // Get previously recorded actions and resolutions.
    $actionData = ReportActionResolution::latest('action_date')
        ->get()
        ->map(function ($item) {
            return [
                'id' => $item->report_id,
                'problem' => $item->problem,
                'zone' => $item->zone,

                'reportDate' => $item->report_date
                    ? Carbon::parse($item->report_date)->format('F d, Y')
                    : '',

                'reportDateValue' => $item->report_date
                    ? Carbon::parse($item->report_date)->format('Y-m-d')
                    : '',

                'action' => $item->action_taken,
                'actionDetails' => $item->action_details,

                'date' => $item->action_date
                    ? Carbon::parse($item->action_date)->format('M. d, Y')
                    : '',

                'dateValue' => $item->action_date
                    ? Carbon::parse($item->action_date)->format('Y-m-d')
                    : '',

                'status' => $item->final_status,

                'statusClass' => $item->final_status === 'Resolved'
                    ? 'resolved'
                    : 'action-taken',

                'resolutionDetails' => $item->resolution_details,
            ];
        });

    // Get report IDs that already have an action/resolution record.
    $recordedReportIds = ReportActionResolution::pluck('report_id');

    // Only show reports that do not yet have an action/resolution record.
    $problemReports = CollectionProblemReport::whereNotIn(
        'report_id',
        $recordedReportIds
    )
        ->orderByDesc('created_at')
        ->get();

    return view('admin.action-resolution', compact(
        'actionData',
        'problemReports'
    ));
}
public function storeActionResolution(Request $request)
{
    $validated = $request->validate([
        'report_id' => 'required|string|max:20|exists:collection_problem_reports,report_id',
        'problem' => 'required|string|max:191',
        'zone' => 'nullable|string|max:191',
        'report_date' => 'nullable|date',
        'action_taken' => 'required|string|max:255',
        'action_details' => 'nullable|string',
        'action_date' => 'required|date',
        'final_status' => 'required|in:Resolved,Action Taken',
        'resolution_details' => 'nullable|string',
    ]);

    // Prevent recording the same report more than once.
    $alreadyRecorded = ReportActionResolution::where(
        'report_id',
        $validated['report_id']
    )->exists();

    if ($alreadyRecorded) {
        return redirect()
            ->route('admin.action-resolution')
            ->withErrors([
                'report_id' => 'This report already has an action or resolution record.'
            ])
            ->withInput();
    }

    // Create a new action/resolution record.
    ReportActionResolution::create([
        'report_id' => $validated['report_id'],
        'problem' => $validated['problem'],
        'zone' => $validated['zone'] ?? null,
        'report_date' => $validated['report_date'] ?? null,
        'action_taken' => $validated['action_taken'],
        'action_details' => $validated['action_details'] ?? null,
        'action_date' => $validated['action_date'],
        'final_status' => $validated['final_status'],
        'resolution_details' => $validated['resolution_details'] ?? null,
    ]);

    // Update the original resident report when it is resolved.
    if ($validated['final_status'] === 'Resolved') {
        CollectionProblemReport::where(
            'report_id',
            $validated['report_id']
        )->update([
            'status' => 'Resolved',
        ]);
    }

    return redirect()
        ->route('admin.action-resolution')
        ->with('success', 'Action and resolution saved successfully.');
}

public function serviceHistory()
{
    /*
    |--------------------------------------------------------------------------
    | Date formatter
    |--------------------------------------------------------------------------
    */

    $formatDate = function ($value) {
        if (empty($value)) {
            return '';
        }

        try {
            return Carbon::parse($value)->format('Y-m-d');
        } catch (\Throwable $e) {
            return '';
        }
    };

    $formatTimestamp = function ($value) {
        if (empty($value)) {
            return '';
        }

        try {
            return Carbon::parse($value)->format('M d, Y, h:i A');
        } catch (\Throwable $e) {
            return '';
        }
    };

    /*
    |--------------------------------------------------------------------------
    | 1. Historical Service Records
    |--------------------------------------------------------------------------
    */

    $historyRecords = ServiceHistory::select(
        'record_type',
        'summary',
        'related_id',
        'recorded_at',
        'activity_date'
    )
        ->orderByDesc('recorded_at')
        ->get()
        ->map(function ($record) use ($formatDate, $formatTimestamp) {

            $badgeClasses = [
                'Collection Activity' => 'badge-activity',
                'Worker Assignment' => 'badge-worker',
                'Alert Sent' => 'badge-alert',
                'Problem Report' => 'badge-problem',
                'Action Taken' => 'badge-action',
            ];

            return [
                'timestamp' => $formatTimestamp($record->recorded_at),

                'type' => $record->record_type ?? 'Other',

                'badgeClass' => $badgeClasses[
                    $record->record_type ?? ''
                ] ?? 'badge-action',

                'summary' => $record->summary ?? 'No description available.',

                'relatedId' => (string) ($record->related_id ?? ''),

                'date' => $formatDate(
                    $record->activity_date ?? $record->recorded_at
                ),
            ];
        })
        ->values();

    /*
    |--------------------------------------------------------------------------
    | 2. Operational Analytics
    |--------------------------------------------------------------------------
    */

    $analytics = [];

    // COLLECTION MONITORING
    $monitorings = CollectionMonitoring::select(
        'id',
        'activity_id',
        'collection_date',
        'area_route',
        'collection_status',
        'collection_outcome',
        'remarks'
    )
        ->orderByDesc('collection_date')
        ->get();

    foreach ($monitorings as $record) {
        $analytics[] = [
            'type' => 'Collection Activity',
            'date' => $formatDate($record->collection_date),
            'area' => $record->area_route ?? '',
            'status' => $record->collection_status ?? '',
            'outcome' => $record->collection_outcome ?? '',
            'category' => '',
            'summary' => 'Collection Activity - ' . (
                $record->activity_id ?? ''
            ),
            'relatedId' => (string) ($record->activity_id ?? ''),
            'worker' => '',
            'remarks' => $record->remarks ?? '',
        ];
    }

    // WORKER ASSIGNMENTS
    $assignments = WorkerAssignment::select(
        'id',
        'collection_date',
        'area_route',
        'assigned_workers',
        'status'
    )
        ->orderByDesc('collection_date')
        ->get();

    foreach ($assignments as $record) {
        $analytics[] = [
            'type' => 'Worker Assignment',
            'date' => $formatDate($record->collection_date),
            'area' => $record->area_route ?? '',
            'status' => $record->status ?? '',
            'outcome' => '',
            'category' => '',
            'summary' => 'Workers Assigned - ' . (
                $record->area_route ?? ''
            ),
            'relatedId' => 'WA-' . $record->id,
            'worker' => $record->assigned_workers ?? '',
            'remarks' => '',
        ];
    }

    // COLLECTION ALERTS
    $alerts = CollectionAlert::select(
        'id',
        'sent_at',
        'area',
        'type',
        'message',
        'status'
    )
        ->orderByDesc('sent_at')
        ->get();

    foreach ($alerts as $record) {
        $analytics[] = [
            'type' => 'Alert Sent',
            'date' => $formatDate($record->sent_at),
            'area' => $record->area ?? '',
            'status' => $record->status ?? '',
            'outcome' => '',
            'category' => $record->type ?? '',
            'summary' => $record->message ?? 'Alert Sent',
            'relatedId' => 'A-' . $record->id,
            'worker' => '',
            'remarks' => '',
        ];
    }

    // COLLECTION PROBLEM REPORTS
    $problems = CollectionProblemReport::select(
        'id',
        'report_id',
        'report_date',
        'area',
        'type',
        'status',
        'notes'
    )
        ->orderByDesc('report_date')
        ->get();

    foreach ($problems as $record) {
        $analytics[] = [
            'type' => 'Problem Report',
            'date' => $formatDate($record->report_date),
            'area' => $record->area ?? '',
            'status' => $record->status ?? '',
            'outcome' => '',
            'category' => $record->type ?? 'Unspecified',
            'summary' => $record->notes
                ?: 'Problem Reported - ' . ($record->report_id ?? ''),
            'relatedId' => (string) ($record->report_id ?? ''),
            'worker' => '',
            'remarks' => $record->notes ?? '',
        ];
    }

    // REPORT ACTION RESOLUTIONS
    $resolutions = ReportActionResolution::select(
        'id',
        'report_id',
        'action_date',
        'zone',
        'final_status',
        'action_taken',
        'action_details',
        'resolution_details'
    )
        ->orderByDesc('action_date')
        ->get();

    foreach ($resolutions as $record) {
        $analytics[] = [
            'type' => 'Action Taken',
            'date' => $formatDate($record->action_date),
            'area' => $record->zone ?? '',
            'status' => $record->final_status ?? '',
            'outcome' => '',
            'category' => '',
            'summary' => $record->action_taken
                ?: ($record->action_details ?: 'Action Taken'),

            // Use the actual report ID to link the action to its report.
            'relatedId' => (string) ($record->report_id ?? ''),

            'worker' => '',
            'remarks' => $record->resolution_details ?? '',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | 3. Dynamic Area Options
    |--------------------------------------------------------------------------
    */

    $areaMap = [];

    foreach ($analytics as $record) {
        $area = trim((string) ($record['area'] ?? ''));

        if ($area === '') {
            continue;
        }

        $normalized = mb_strtolower(
            preg_replace(
                '/\s+/',
                ' ',
                str_replace(['–', '—', '−'], '-', $area)
            )
        );

        if (!isset($areaMap[$normalized])) {
            $areaMap[$normalized] = $area;
        }
    }

    $areaOptions = array_values($areaMap);

    sort($areaOptions, SORT_NATURAL | SORT_FLAG_CASE);

    /*
    |--------------------------------------------------------------------------
    | 4. Return Data to Blade
    |--------------------------------------------------------------------------
    */

    return view('admin.service-history', [
        'historyRecords' => $historyRecords,
        'analytics' => $analytics,
        'areaOptions' => $areaOptions,
    ]);
}

    // =====================================================
    // NOTIFICATIONS
    // =====================================================

    public function notifications()
    {
        $adminId = Auth::id();

        $clearedReports = AdminNotificationState::where('user_id', $adminId)
            ->whereNotNull('cleared_at')
            ->select('collection_problem_report_id');

        $reports = CollectionProblemReport::whereNotIn(
            'id',
            $clearedReports
        )
            ->orderByDesc('report_date')
            ->get();

        $states = AdminNotificationState::where('user_id', $adminId)
            ->whereIn(
                'collection_problem_report_id',
                $reports->pluck('id')
            )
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

        return back()->with(
            'success',
            'All notifications marked as read.'
        );
    }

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

    public function clearReadNotifications()
    {
        AdminNotificationState::where('user_id', Auth::id())
            ->whereNotNull('read_at')
            ->whereNull('cleared_at')
            ->update([
                'cleared_at' => now(),
                'updated_at' => now(),
            ]);

        return back()->with(
            'success',
            'Read notifications cleared.'
        );
    }

    // =====================================================
    // ACCOUNT SETTINGS
    // =====================================================

   
public function accountSettings()
{
    return view('admin.accountsettings', [
        'user' => Auth::user(),
    ]);
}

public function updateAccountSettings(Request $request)
{
    $validated = $request->validate([
        'phone' => ['nullable', 'string', 'max:30'],
        'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        'language' => ['required', Rule::in(['en-US', 'en-UK', 'fil-PH'])],
    ]);

   $user = User::query()->findOrFail(Auth::id());

    $user->phone = $validated['phone'] ?? null;
    $user->notify_approaching = $request->boolean('notify_approaching');
    $user->notify_delays = $request->boolean('notify_delays');
    $user->newsletter = $request->boolean('newsletter');
    $user->language = $validated['language'];

    if ($request->hasFile('avatar')) {
        if ($user->avatar_path) {
            Storage::disk('public')->delete($user->avatar_path);
        }

        $user->avatar_path = $request->file('avatar')
            ->store('admin-avatars', 'public');
    }

    $user->save();

    return response()->json([
        'success' => true,
        'message' => 'Account settings saved successfully!',
        'avatar_url' => $user->avatar_path
            ? asset('storage/' . $user->avatar_path)
            : null,
    ]);
}

public function updateAccountPassword(Request $request)
{
    $validated = $request->validate([
        'current_password' => ['required', 'current_password'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
    ]);
$user = User::query()->findOrFail(Auth::id());

    // The User model's hashed cast hashes the new password.
    $user->password = $validated['password'];
    $user->save();

    return response()->json([
        'success' => true,
        'message' => 'Password changed successfully!',
    ]);
}

}
