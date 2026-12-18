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
use App\Models\SystemActivity;
use App\Models\AdminNotificationState;
use App\Models\Barangay;
use App\Models\User;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class AdminController extends Controller
{
    // =====================================================
    // HELPER METHODS
    // =====================================================

    /**
     * Generate a public URL for an uploaded file.
     *
     * Files must be stored using Laravel's public disk.
     */
    private function publicStorageUrl(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        return asset('storage/' . ltrim($path, '/'));
    }

    // =====================================================
    // DASHBOARD
    // =====================================================

    public function dashboard()
    {
        $todayAssignments = WorkerAssignment::whereDate(
            'collection_date',
            today()
        )->orderBy('id')->get();

        $monitorings = CollectionMonitoring::whereIn(
            'worker_assignment_id',
            $todayAssignments->pluck('id')
        )->get()->keyBy('worker_assignment_id');

        $collectionRoutes = $todayAssignments->map(
            function ($assignment) use ($monitorings) {
                $monitoring = $monitorings->get($assignment->id);

                $status = $monitoring?->collection_status
                    ?? $assignment->status
                    ?? 'Pending';

                $progress = match ($status) {
                    'Completed' => 100,
                    'In Progress' => 50,
                    'Delayed' => 25,
                    default => 0,
                };

                $recordKey = $monitoring?->activity_id
                    ?? 'WA-' . str_pad($assignment->id, 5, '0', STR_PAD_LEFT);

                return (object) [
                    'id' => $assignment->id,
                    'record_key' => $recordKey,
                    'area' => $assignment->area_route ?? 'Unspecified Area',
                    'route_number' => $recordKey,
                    'status' => $status,
                    'progress' => $progress,
                    'team' => $monitoring?->assigned_worker
                        ?? $assignment->assigned_workers
                        ?? 'Not assigned',
                ];
            }
        );

        $newReportCount = CollectionProblemReport::where(
            'status',
            'New'
        )->count();

        $newReports = CollectionProblemReport::where(
            'status',
            'New'
        )->orderByDesc('created_at')->take(5)->get();

        // Recent system updates
        $updates = collect();

        foreach (
            SystemActivity::orderByDesc('occurred_at')->take(10)->get()
            as $activity
        ) {
            $updates->push((object) [
                'message' => $activity->message,
                'occurred_at' => $activity->occurred_at,
            ]);
        }

        foreach (CollectionProblemReport::latest()->take(10)->get() as $report) {
            $updates->push((object) [
                'message' => 'New resident report submitted: '
                    . ($report->report_id ?? $report->id)
                    . ' - ' . ($report->type ?? 'Unspecified problem'),
                'occurred_at' => $report->created_at,
            ]);
        }

        foreach (WorkerAssignment::latest()->take(10)->get() as $assignment) {
            $updates->push((object) [
                'message' => 'Worker assignment created for '
                    . ($assignment->area_route ?? 'Unspecified area')
                    . '. Assigned personnel: '
                    . ($assignment->assigned_workers ?? 'Not assigned'),
                'occurred_at' => $assignment->created_at,
            ]);
        }

        foreach (
            CollectionMonitoring::latest('updated_at')->take(10)->get()
            as $monitoring
        ) {
            $updates->push((object) [
                'message' => 'Collection status updated for '
                    . ($monitoring->area_route ?? 'Unspecified area')
                    . ': ' . ($monitoring->collection_status ?? 'Pending'),
                'occurred_at' => $monitoring->updated_at,
            ]);
        }

        foreach (CollectionAlert::latest('sent_at')->take(10)->get() as $alert) {
            $updates->push((object) [
                'message' => 'Collection alert sent to '
                    . ($alert->area ?? 'Unspecified area')
                    . ': ' . ($alert->message ?? ''),
                'occurred_at' => $alert->sent_at,
            ]);
        }

        foreach (
            ReportActionResolution::latest('action_date')->take(10)->get()
            as $resolution
        ) {
            $updates->push((object) [
                'message' => 'Report ' . ($resolution->report_id ?? '')
                    . ' action updated: '
                    . ($resolution->final_status ?? 'Updated'),
                'occurred_at' => $resolution->action_date,
            ]);
        }

        $systemActivities = $updates
            ->filter(fn ($item) => !empty($item->occurred_at))
            ->sortByDesc(
                fn ($item) => Carbon::parse($item->occurred_at)->timestamp
            )
            ->take(10)
            ->values();

        $activeRoutes = $todayAssignments->filter(
            function ($assignment) use ($monitorings) {
                $monitoring = $monitorings->get($assignment->id);

                $status = $monitoring?->collection_status
                    ?? $assignment->status
                    ?? 'Pending';

                return in_array(
                    $status,
                    ['Active', 'Pending', 'In Progress', 'Delayed'],
                    true
                );
            }
        )->count();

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

        return view('admin.collection-areas', compact('areas', 'barangays'));
    }

    public function storeCollectionArea(Request $request)
    {
        $validated = $request->validate([
            'zone_name' => [
                'required',
                'string',
                Rule::exists('barangays', 'barangay_name')
                    ->where('status', 'Active'),
            ],
            'route_description' => ['required', 'string', 'max:191'],
            'collection_day' => [
                'required',
                Rule::in([
                    'Monday', 'Tuesday', 'Wednesday', 'Thursday',
                    'Friday', 'Saturday', 'Sunday',
                ]),
            ],
            'frequency' => [
                'required',
                Rule::in(['Weekly', 'Twice a Week']),
            ],
            'status' => [
                'required',
                Rule::in(['Active', 'Inactive']),
            ],
        ]);

        CollectionArea::create($validated);

        return redirect()
            ->route('admin.collection-areas')
            ->with('success', 'Barangay collection area successfully added.');
    }

    public function updateCollectionArea(
        Request $request,
        CollectionArea $area
    ) {
        $validated = $request->validate([
            'zone_name' => [
                'required',
                'string',
                Rule::exists('barangays', 'barangay_name')
                    ->where('status', 'Active'),
            ],
            'route_description' => ['required', 'string', 'max:191'],
            'collection_day' => [
                'required',
                Rule::in([
                    'Monday', 'Tuesday', 'Wednesday', 'Thursday',
                    'Friday', 'Saturday', 'Sunday',
                ]),
            ],
            'frequency' => [
                'required',
                Rule::in(['Weekly', 'Twice a Week']),
            ],
            'status' => [
                'required',
                Rule::in(['Active', 'Inactive']),
            ],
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

        $barangays = Barangay::where('status', 'Active')
            ->orderBy('barangay_name')
            ->get();

        return view('admin.worker-assignments', compact(
            'assignments',
            'barangays'
        ));
    }

    private function syncMonitoringForAssignment(
        WorkerAssignment $assignment
    ) {
        $monitoring = CollectionMonitoring::firstOrNew([
            'worker_assignment_id' => $assignment->id,
        ]);

        if (!$monitoring->exists) {
            $activityId = 'WA-' . str_pad(
                $assignment->id,
                5,
                '0',
                STR_PAD_LEFT
            );

            if (CollectionMonitoring::where('activity_id', $activityId)->exists()) {
                $activityId = 'WA-' . $assignment->id . '-' . now()->format('His');
            }

            $monitoring->activity_id = $activityId;
            $monitoring->collection_status = 'Pending';
            $monitoring->collection_outcome = 'Not Started';
            $monitoring->remarks = null;
        }

        $monitoring->area_route = $assignment->area_route;

        $monitoring->assigned_worker = mb_substr(
            (string) $assignment->assigned_workers,
            0,
            150
        );

        $monitoring->collection_date = Carbon::parse(
            $assignment->collection_date
        )->format('Y-m-d');

        $monitoring->assignment_details = $assignment->assignment_details;

        $monitoring->save();

        return $monitoring;
    }

    public function storeWorkerAssignment(Request $request)
    {
        $validated = $request->validate([
            'collection_date' => ['required', 'date'],
            'barangay_id' => [
                'required',
                Rule::exists('barangays', 'id')->where('status', 'Active'),
            ],
            'assigned_workers' => ['required', 'string', 'max:1000'],
            'assignment_details' => [
                'required',
                Rule::in(['Morning Shift', 'Afternoon Shift', 'Night Shift']),
            ],
            'status' => [
                'required',
                Rule::in(['Active', 'Completed', 'Pending']),
            ],
        ]);

        $barangay = Barangay::findOrFail($validated['barangay_id']);

        $assignment = WorkerAssignment::create([
            'collection_date' => Carbon::parse(
                $validated['collection_date']
            )->format('Y-m-d'),
            'barangay_id' => $barangay->id,
            'purok_id' => null,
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

    public function updateWorkerAssignment(
        Request $request,
        WorkerAssignment $assignment
    ) {
        $validated = $request->validate([
            'collection_date' => ['required', 'date'],
            'barangay_id' => [
                'required',
                Rule::exists('barangays', 'id')->where('status', 'Active'),
            ],
            'assigned_workers' => ['required', 'string', 'max:1000'],
            'assignment_details' => [
                'required',
                Rule::in(['Morning Shift', 'Afternoon Shift', 'Night Shift']),
            ],
            'status' => [
                'required',
                Rule::in(['Active', 'Completed', 'Pending']),
            ],
        ]);

        $barangay = Barangay::findOrFail($validated['barangay_id']);

        $assignment->update([
            'collection_date' => Carbon::parse(
                $validated['collection_date']
            )->format('Y-m-d'),
            'barangay_id' => $barangay->id,
            'purok_id' => null,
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
        $assignment->delete();

        return redirect()
            ->route('admin.worker-assignments')
            ->with('success', 'Worker assignment deleted.');
    }

    // =====================================================
    // COLLECTION MONITORING
    // =====================================================

    public function collectionMonitoring()
    {
        $assignments = WorkerAssignment::orderBy('id')->get();

        foreach ($assignments as $assignment) {
            $this->syncMonitoringForAssignment($assignment);
        }

        $monitoringData = CollectionMonitoring::orderByDesc(
            'created_at'
        )->get();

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
                Rule::in(['Pending', 'In Progress', 'Completed', 'Delayed']),
            ],
            'collection_outcome' => [
                'required',
                Rule::in([
                    'Not Started',
                    'Successfully Collected',
                    'Partially Collected',
                    'Not Collected',
                    'Collection Issue Encountered',
                    'Fully Collected',
                ]),
            ],
            'remarks' => ['nullable', 'string', 'max:1000'],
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

    // =====================================================
    // COLLECTION ALERTS
    // =====================================================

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
                Rule::exists('barangays', 'barangay_name')
                    ->where('status', 'Active'),
            ],
            'type' => [
                'required',
                Rule::in(['Approaching', 'Ongoing', 'Completed', 'Delayed']),
            ],
            'message' => ['required', 'string', 'max:1000'],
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

                    // FIXED: Use the actual report photo path.
                    'photo_url' => $this->publicStorageUrl(
                        $report->photo
                    ),

                    'latitude' => $report->latitude,
                    'longitude' => $report->longitude,
                    'location_accuracy' => $report->location_accuracy,
                ];
            });

        $barangays = Barangay::where('status', 'Active')
            ->orderBy('barangay_name')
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
        $actionData = ReportActionResolution::query()
            ->leftJoin(
                'collection_problem_reports',
                'report_action_resolutions.report_id',
                '=',
                'collection_problem_reports.report_id'
            )
            ->select([
                'report_action_resolutions.*',
                'collection_problem_reports.report_id as original_report_id',
                'collection_problem_reports.photo as before_photo',
            ])
            ->orderByDesc('report_action_resolutions.action_date')
            ->get()
            ->map(function ($item) {

                // FIXED: Generate public URLs without Storage::url().
                $beforePhotoUrl = $this->publicStorageUrl(
                    $item->before_photo
                );

                $afterPhotoUrl = $this->publicStorageUrl(
                    $item->after_photo
                );

                return [
                    // Resolution table primary key: needed for updating.
                    'resolutionId' => $item->id,

                    // Resident report identifier.
                    'id' => $item->original_report_id ?? $item->report_id,
                    'report_id' => $item->original_report_id ?? $item->report_id,

                    'problem' => $item->problem ?? '',
                    'zone' => $item->zone ?? '',

                    'reportDate' => $item->report_date
                        ? Carbon::parse($item->report_date)->format('F d, Y')
                        : '',

                    'reportDateValue' => $item->report_date
                        ? Carbon::parse($item->report_date)->format('Y-m-d')
                        : '',

                    'action' => $item->action_taken ?? '',
                    'actionDetails' => $item->action_details ?? '',

                    'date' => $item->action_date
                        ? Carbon::parse($item->action_date)->format('M. d, Y')
                        : '',

                    'dateValue' => $item->action_date
                        ? Carbon::parse($item->action_date)->format('Y-m-d')
                        : '',

                    'status' => $item->final_status ?? '',
                    'statusClass' => $item->final_status === 'Resolved'
                        ? 'resolved'
                        : 'action-taken',

                    'resolutionDetails' => $item->resolution_details ?? '',

                    // Evidence image URLs.
                    'beforePhotoUrl' => $beforePhotoUrl,
                    'afterPhotoUrl' => $afterPhotoUrl,
                ];
            })
            ->values();

        /*
         * Only reports without an existing action-resolution record
         * can be selected for a new action.
         */
        $recordedReportIds = ReportActionResolution::query()
            ->select('report_id');

        $problemReports = CollectionProblemReport::query()
            ->whereNotNull('report_id')
            ->whereNotIn('report_id', $recordedReportIds)
            ->where('status', '!=', 'Resolved')
            ->orderByDesc('created_at')
            ->get();

        return view('admin.action-resolution', compact(
            'actionData',
            'problemReports'
        ));
    }

    /**
     * Save a new action-resolution record.
     */
    public function storeActionResolution(Request $request)
    {
        $validated = $request->validate([
            'report_id' => [
                'required',
                'string',
                'exists:collection_problem_reports,report_id',
                Rule::unique('report_action_resolutions', 'report_id'),
            ],
            'action_taken' => ['required', 'string', 'max:255'],
            'action_details' => ['nullable', 'string', 'max:1000'],
            'action_date' => ['required', 'date'],
            'final_status' => [
                'required',
                Rule::in(['Resolved', 'Action Taken']),
            ],
            'resolution_details' => ['nullable', 'string', 'max:1000'],
            'after_photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $report = CollectionProblemReport::where(
            'report_id',
            $validated['report_id']
        )->firstOrFail();

        // Store the admin's after-action evidence photo.
        $newPhotoPath = null;

        if ($request->hasFile('after_photo')) {
            $newPhotoPath = $request->file('after_photo')->store(
                'action-resolution',
                'public'
            );
        }

        try {
            DB::transaction(function () use (
                $validated,
                $report,
                $newPhotoPath
            ) {
                ReportActionResolution::create([
                    'report_id' => $report->report_id,
                    'problem' => $report->type ?? '',
                    'zone' => $report->area ?? '',
                    'report_date' => $report->report_date,
                    'action_taken' => $validated['action_taken'],
                    'action_details' => $validated['action_details'] ?? null,
                    'action_date' => $validated['action_date'],
                    'final_status' => $validated['final_status'],
                    'resolution_details' => $validated['resolution_details'] ?? null,
                    'after_photo' => $newPhotoPath,
                ]);

                $report->status = $validated['final_status'] === 'Resolved'
                    ? 'Resolved'
                    : 'Under Review';

                $report->save();
            });
        } catch (\Throwable $e) {
            if ($newPhotoPath) {
                Storage::disk('public')->delete($newPhotoPath);
            }

            throw $e;
        }

        return redirect()
            ->route('admin.action-resolution')
            ->with('success', 'Action resolution successfully recorded.');
    }

    /**
     * Update an existing action-resolution record.
     */
    public function updateActionResolution(
        Request $request,
        int $resolution
    ) {
        $action = ReportActionResolution::findOrFail($resolution);

        $validated = $request->validate([
            'action_taken' => ['required', 'string', 'max:255'],
            'action_details' => ['nullable', 'string', 'max:1000'],
            'action_date' => ['required', 'date'],
            'final_status' => [
                'required',
                Rule::in(['Resolved', 'Action Taken']),
            ],
            'resolution_details' => ['nullable', 'string', 'max:1000'],
            'after_photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $newPhotoPath = null;

        if ($request->hasFile('after_photo')) {
            $newPhotoPath = $request->file('after_photo')->store(
                'action-resolution',
                'public'
            );
        }

        $oldPhotoPath = null;

        try {
            DB::transaction(function () use (
                $action,
                $validated,
                $newPhotoPath,
                &$oldPhotoPath
            ) {
                $action->action_taken = $validated['action_taken'];
                $action->action_details = $validated['action_details'] ?? null;
                $action->action_date = $validated['action_date'];
                $action->final_status = $validated['final_status'];
                $action->resolution_details =
                    $validated['resolution_details'] ?? null;

                // Replace the previous photo only when a new one is uploaded.
                if ($newPhotoPath) {
                    $oldPhotoPath = $action->after_photo;
                    $action->after_photo = $newPhotoPath;
                }

                $action->save();

                CollectionProblemReport::where(
                    'report_id',
                    $action->report_id
                )->update([
                    'status' => $validated['final_status'] === 'Resolved'
                        ? 'Resolved'
                        : 'Under Review',
                ]);
            });
        } catch (\Throwable $e) {
            if ($newPhotoPath) {
                Storage::disk('public')->delete($newPhotoPath);
            }

            throw $e;
        }

        // Delete the previous image only after the database update succeeds.
        if ($oldPhotoPath) {
            Storage::disk('public')->delete($oldPhotoPath);
        }

        return redirect()
            ->route('admin.action-resolution')
            ->with('success', 'Action resolution successfully updated.');
    }

  public function serviceHistory()
{
    // =====================================================
    // 1. DATE FORMAT HELPERS
    // =====================================================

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

    $getSortTimestamp = function ($value) {
        if (empty($value)) {
            return 0;
        }

        try {
            return Carbon::parse($value)->timestamp;
        } catch (\Throwable $e) {
            return 0;
        }
    };

    // =====================================================
    // 2. INITIALIZE HISTORY AND ANALYTICS
    // =====================================================

    $historyRecords = [];
    $analytics = [];

    /*
     * Add a record to the main service history.
     * These records are also used by the PDF export.
     */
    $addHistoryRecord = function (
        $type,
        $summary,
        $relatedId,
        $dateValue,
        $area = '',
        $status = '',
        $beforePhotoUrl = null,
        $afterPhotoUrl = null
    ) use (
        &$historyRecords,
        $formatDate,
        $formatTimestamp,
        $getSortTimestamp
    ) {
        $badgeClasses = [
            'Collection Activity' => 'badge-activity',
            'Worker Assignment' => 'badge-worker',
            'Alert Sent' => 'badge-alert',
            'Problem Report' => 'badge-problem',
            'Action Taken' => 'badge-action',
        ];

        $historyRecords[] = [
            'timestamp' => $formatTimestamp($dateValue),
            'type' => $type,
            'badgeClass' => $badgeClasses[$type] ?? 'badge-action',

            'summary' => $summary ?: 'No description available.',
            'description' => $summary ?: 'No description available.',

            'relatedId' => (string) $relatedId,
            'related_id' => (string) $relatedId,
            'id' => (string) $relatedId,

            'date' => $formatDate($dateValue),
            'area' => $area ?? '',
            'status' => $status ?? '',

            // Before and after evidence photos for PDF export.
            'beforePhotoUrl' => $beforePhotoUrl,
            'before_photo_url' => $beforePhotoUrl,

            'afterPhotoUrl' => $afterPhotoUrl,
            'after_photo_url' => $afterPhotoUrl,

            // Used internally for sorting.
            '_sort' => $getSortTimestamp($dateValue),
        ];
    };

    // =====================================================
    // 3. EXISTING SERVICE HISTORY RECORDS
    // =====================================================

    $savedHistory = ServiceHistory::select(
        'record_type',
        'summary',
        'related_id',
        'recorded_at',
        'activity_date'
    )
        ->orderByDesc('recorded_at')
        ->get();

    foreach ($savedHistory as $record) {
        $addHistoryRecord(
            $record->record_type ?? 'Other',
            $record->summary ?? 'No description available.',
            $record->related_id ?? '',
            $record->recorded_at ?? $record->activity_date
        );
    }

    // =====================================================
    // 4. COLLECTION MONITORING
    // =====================================================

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
        $activityId = $record->activity_id
            ?: 'CM-' . $record->id;

        $summary = 'Collection Activity - ' . $activityId;

        if (!empty($record->collection_outcome)) {
            $summary .= ' - ' . $record->collection_outcome;
        }

        if (!empty($record->remarks)) {
            $summary .= '. ' . $record->remarks;
        }

        $addHistoryRecord(
            'Collection Activity',
            $summary,
            $activityId,
            $record->collection_date,
            $record->area_route,
            $record->collection_status
        );

        $analytics[] = [
            'type' => 'Collection Activity',
            'date' => $formatDate($record->collection_date),
            'area' => $record->area_route ?? '',
            'status' => $record->collection_status ?? '',
            'outcome' => $record->collection_outcome ?? '',
            'category' => '',
            'summary' => $summary,
            'relatedId' => (string) $activityId,
            'worker' => '',
            'remarks' => $record->remarks ?? '',
        ];
    }

    // =====================================================
    // 5. WORKER ASSIGNMENTS
    // =====================================================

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
        $assignmentId = 'WA-' . str_pad(
            $record->id,
            5,
            '0',
            STR_PAD_LEFT
        );

        $summary = 'Workers Assigned - '
            . ($record->area_route ?? 'Unspecified Area');

        $addHistoryRecord(
            'Worker Assignment',
            $summary,
            $assignmentId,
            $record->collection_date,
            $record->area_route,
            $record->status
        );

        $analytics[] = [
            'type' => 'Worker Assignment',
            'date' => $formatDate($record->collection_date),
            'area' => $record->area_route ?? '',
            'status' => $record->status ?? '',
            'outcome' => '',
            'category' => '',
            'summary' => $summary,
            'relatedId' => $assignmentId,
            'worker' => $record->assigned_workers ?? '',
            'remarks' => '',
        ];
    }

    // =====================================================
    // 6. COLLECTION ALERTS
    // =====================================================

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
        $alertId = 'A-' . $record->id;

        $summary = $record->message ?: 'Collection Alert Sent';

        $addHistoryRecord(
            'Alert Sent',
            $summary,
            $alertId,
            $record->sent_at,
            $record->area,
            $record->status
        );

        $analytics[] = [
            'type' => 'Alert Sent',
            'date' => $formatDate($record->sent_at),
            'area' => $record->area ?? '',
            'status' => $record->status ?? '',
            'outcome' => '',
            'category' => $record->type ?? '',
            'summary' => $summary,
            'relatedId' => $alertId,
            'worker' => '',
            'remarks' => '',
        ];
    }

    // =====================================================
    // 7. RESIDENT PROBLEM REPORTS
    // =====================================================

    $problems = CollectionProblemReport::select(
        'id',
        'report_id',
        'report_date',
        'area',
        'type',
        'status',
        'notes',
        'photo'
    )
        ->orderByDesc('report_date')
        ->get();

    foreach ($problems as $record) {
        $reportId = $record->report_id ?: 'R-' . $record->id;

        $summary = $record->notes
            ?: 'Problem Reported - ' . ($record->type ?? 'Unspecified');

        // Resident-submitted before photo.
        $beforePhotoUrl = $this->publicStorageUrl(
            $record->photo
        );

        $addHistoryRecord(
            'Problem Report',
            $summary,
            $reportId,
            $record->report_date ?? $record->created_at,
            $record->area,
            $record->status,
            $beforePhotoUrl
        );

        $analytics[] = [
            'type' => 'Problem Report',
            'date' => $formatDate(
                $record->report_date ?? $record->created_at
            ),
            'area' => $record->area ?? '',
            'status' => $record->status ?? '',
            'outcome' => '',
            'category' => $record->type ?? 'Unspecified',
            'summary' => $summary,
            'relatedId' => (string) $reportId,
            'worker' => '',
            'remarks' => $record->notes ?? '',

            // Evidence photo.
            'beforePhotoUrl' => $beforePhotoUrl,
            'before_photo_url' => $beforePhotoUrl,
        ];
    }

    // =====================================================
    // 8. ACTION AND RESOLUTION
    // =====================================================

    /*
     * Join the resident report table to retrieve the original
     * resident photo for the before-and-after documentation.
     */
    $resolutions = ReportActionResolution::query()
        ->leftJoin(
            'collection_problem_reports',
            'report_action_resolutions.report_id',
            '=',
            'collection_problem_reports.report_id'
        )
        ->select([
            'report_action_resolutions.id',
            'report_action_resolutions.report_id',
            'report_action_resolutions.action_date',
            'report_action_resolutions.zone',
            'report_action_resolutions.final_status',
            'report_action_resolutions.action_taken',
            'report_action_resolutions.action_details',
            'report_action_resolutions.resolution_details',
            'report_action_resolutions.after_photo',

            'collection_problem_reports.photo as resident_photo',
        ])
        ->orderByDesc('report_action_resolutions.action_date')
        ->get();

    foreach ($resolutions as $record) {
        $reportId = $record->report_id ?? '';

        $summary = $record->action_taken
            ?: ($record->action_details ?: 'Action Taken');

        // Original resident-submitted photo.
        $beforePhotoUrl = $this->publicStorageUrl(
            $record->resident_photo
        );

        // Admin-uploaded after-action photo.
        $afterPhotoUrl = $this->publicStorageUrl(
            $record->after_photo
        );

        $addHistoryRecord(
            'Action Taken',
            $summary,
            $reportId,
            $record->action_date,
            $record->zone,
            $record->final_status,
            $beforePhotoUrl,
            $afterPhotoUrl
        );

        $analytics[] = [
            'type' => 'Action Taken',
            'date' => $formatDate($record->action_date),
            'area' => $record->zone ?? '',
            'status' => $record->final_status ?? '',
            'outcome' => '',
            'category' => '',
            'summary' => $summary,
            'relatedId' => (string) $reportId,
            'worker' => '',
            'remarks' => $record->resolution_details ?? '',

            // Before and after photo evidence.
            'beforePhotoUrl' => $beforePhotoUrl,
            'before_photo_url' => $beforePhotoUrl,
            'afterPhotoUrl' => $afterPhotoUrl,
            'after_photo_url' => $afterPhotoUrl,
        ];
    }

    // =====================================================
    // 9. SORT HISTORY RECORDS
    // =====================================================

    usort($historyRecords, function ($a, $b) {
        return ($b['_sort'] ?? 0) <=> ($a['_sort'] ?? 0);
    });

    // Remove the internal sorting field before sending JSON to Blade.
    $historyRecords = array_map(function ($record) {
        unset($record['_sort']);

        return $record;
    }, $historyRecords);

    $historyRecords = array_values($historyRecords);

    // =====================================================
    // 10. DYNAMIC AREA OPTIONS
    // =====================================================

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

    // =====================================================
    // 11. DYNAMIC SUMMARY STATISTICS
    // =====================================================

    $totalActivities = count($analytics);

    $completedActivities = collect($analytics)
        ->filter(function ($record) {
            return in_array(
                strtolower(trim((string) ($record['status'] ?? ''))),
                ['completed', 'resolved'],
                true
            );
        })
        ->count();

    $delayedActivities = collect($analytics)
        ->filter(function ($record) {
            return strtolower(
                trim((string) ($record['status'] ?? ''))
            ) === 'delayed';
        })
        ->count();

    $pendingActivities = collect($analytics)
        ->filter(function ($record) {
            return in_array(
                strtolower(trim((string) ($record['status'] ?? ''))),
                ['pending', 'under review', 'under verification'],
                true
            );
        })
        ->count();

    $totalProblems = CollectionProblemReport::count();

    $resolvedProblems = CollectionProblemReport::where(
        'status',
        'Resolved'
    )->count();

    $stats = [
        'totalActivities' => $totalActivities,
        'completedActivities' => $completedActivities,
        'delayedActivities' => $delayedActivities,
        'pendingActivities' => $pendingActivities,
        'totalProblems' => $totalProblems,
        'resolvedProblems' => $resolvedProblems,
    ];

    // =====================================================
    // 12. RETURN SERVICE HISTORY VIEW
    // =====================================================

    return view('admin.service-history', [
        'historyRecords' => $historyRecords,
        'analytics' => $analytics,
        'areaOptions' => $areaOptions,
        'stats' => $stats,
    ]);
}

    // =====================================================
    // NOTIFICATIONS
    // =====================================================

    public function notifications()
    {
        $adminId = Auth::id();

        $clearedReports = AdminNotificationState::where(
            'user_id',
            $adminId
        )
            ->whereNotNull('cleared_at')
            ->select('collection_problem_report_id');

        $reports = CollectionProblemReport::whereNotIn(
            'id',
            $clearedReports
        )->orderByDesc('report_date')->get();

        $states = AdminNotificationState::where(
            'user_id',
            $adminId
        )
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

        $clearedReports = AdminNotificationState::where(
            'user_id',
            $adminId
        )
            ->whereNotNull('cleared_at')
            ->select('collection_problem_report_id');

        CollectionProblemReport::whereNotIn(
            'id',
            $clearedReports
        )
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
        AdminNotificationState::where(
            'user_id',
            Auth::id()
        )
            ->whereNotNull('read_at')
            ->whereNull('cleared_at')
            ->update([
                'cleared_at' => now(),
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Read notifications cleared.');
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
            'avatar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
            'language' => [
                'required',
                Rule::in(['en-US', 'en-UK', 'fil-PH']),
            ],
        ]);

        $user = User::query()->findOrFail(Auth::id());

        $user->phone = $validated['phone'] ?? null;
        $user->notify_approaching = $request->boolean('notify_approaching');
        $user->notify_delays = $request->boolean('notify_delays');
        $user->newsletter = $request->boolean('newsletter');
        $user->language = $validated['language'];

        if ($request->hasFile('avatar')) {
            $oldAvatar = $user->avatar_path;

            $newAvatar = $request->file('avatar')->store(
                'admin-avatars',
                'public'
            );

            $user->avatar_path = $newAvatar;

            if ($oldAvatar) {
                Storage::disk('public')->delete($oldAvatar);
            }
        }

        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Account settings saved successfully!',

            // FIXED: Use the helper instead of Storage::disk()->url().
            'avatar_url' => $this->publicStorageUrl(
                $user->avatar_path
            ),
        ]);
    }

    public function updateAccountPassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        $user = User::query()->findOrFail(Auth::id());

        $user->password = Hash::make($validated['password']);
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Password changed successfully!',
        ]);
    }
}
