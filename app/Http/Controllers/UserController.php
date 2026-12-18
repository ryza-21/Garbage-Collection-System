<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

use App\Models\Barangay;
use App\Models\CollectionArea;
use App\Models\WorkerAssignment;
use App\Models\CollectionProblemReport;
use App\Models\User;
class UserController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | RESIDENT INFORMATION
    |--------------------------------------------------------------------------
    */

    private function getResidentBarangay(): ?Barangay
    {
        $authUser = Auth::user();

        if (!$authUser || !$authUser->barangay_id) {
            return null;
        }

        return Barangay::find($authUser->barangay_id);
    }

    private function getUserData(): array
    {
        $authUser = Auth::user();
        $barangay = $this->getResidentBarangay();

        return [
            'name' => $authUser->name,
            'zone' => $barangay->barangay_name ?? 'No Barangay selected',
            'account' => $authUser->email,
            'role' => 'Resident',
            'phone' => $authUser->phone,
            'avatar' => $authUser->avatar_path
                ? asset('storage/' . $authUser->avatar_path)
                : asset('assets/images/images.jpg'),
            'notify_approaching' => $authUser->notify_approaching,
            'notify_delays' => $authUser->notify_delays,
            'newsletter' => $authUser->newsletter,
            'language' => $authUser->language ?? 'en-US',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | RESIDENT AREA NAMES
    |--------------------------------------------------------------------------
    */

    private function getResidentAreaNames(?Barangay $barangay): array
    {
        if (!$barangay) {
            return [];
        }

        $areas = [$barangay->barangay_name];

        if (Schema::hasColumn('worker_assignments', 'barangay_id')) {
            $routes = DB::table('worker_assignments')
                ->where('barangay_id', $barangay->id)
                ->whereNotNull('area_route')
                ->pluck('area_route')
                ->toArray();

            $areas = array_merge($areas, $routes);
        }

        return array_values(array_unique(array_filter(
            array_map(
                fn ($area) => mb_strtolower(trim((string) $area)),
                $areas
            )
        )));
    }

    /*
    |--------------------------------------------------------------------------
    | GET RESIDENT ASSIGNMENT
    |--------------------------------------------------------------------------
    */

    private function getResidentAssignment(?Barangay $barangay): ?WorkerAssignment
    {
        if (!$barangay) {
            return null;
        }

        if (Schema::hasColumn('worker_assignments', 'barangay_id')) {
            return WorkerAssignment::where('barangay_id', $barangay->id)
                ->whereRaw('LOWER(TRIM(status)) = ?', ['active'])
                ->orderByDesc('id')
                ->first();
        }

        return WorkerAssignment::whereRaw(
            'LOWER(TRIM(area_route)) = ?',
            [mb_strtolower(trim($barangay->barangay_name))]
        )
            ->whereRaw('LOWER(TRIM(status)) = ?', ['active'])
            ->orderByDesc('id')
            ->first();
    }

    /*
    |--------------------------------------------------------------------------
    | GET RESIDENT COLLECTION AREA
    |--------------------------------------------------------------------------
    */

    private function getResidentCollectionArea(?Barangay $barangay): ?CollectionArea
    {
        if (!$barangay) {
            return null;
        }

        return CollectionArea::whereRaw(
            'LOWER(TRIM(zone_name)) = ?',
            [mb_strtolower(trim($barangay->barangay_name))]
        )
            ->whereRaw('LOWER(TRIM(status)) = ?', ['active'])
            ->orderByDesc('id')
            ->first();
    }

    /*
    |--------------------------------------------------------------------------
    | OPTIONAL ASSIGNMENT FIELD
    |--------------------------------------------------------------------------
    */

    private function getAssignmentField(
        ?WorkerAssignment $assignment,
        array $columns
    ): mixed {
        if (!$assignment) {
            return null;
        }

        foreach ($columns as $column) {
            if (
                Schema::hasColumn('worker_assignments', $column) &&
                !empty($assignment->{$column})
            ) {
                return $assignment->{$column};
            }
        }

        return null;
    }

    /*
    |--------------------------------------------------------------------------
    | FREQUENCY DESCRIPTION
    |--------------------------------------------------------------------------
    */

    private function getFrequencyDescription(?string $frequency): string
    {
        $normalizedFrequency = strtolower(trim($frequency ?? ''));

        return match ($normalizedFrequency) {
            'weekly' => 'Collection is scheduled once every week.',
            'twice a week' => 'Collection is scheduled two times each week.',
            'bi-weekly' => 'Collection is scheduled every two weeks.',
            default => 'No collection frequency has been set.',
        };
    }

    /*
    |--------------------------------------------------------------------------
    | DATE FORMATTING
    |--------------------------------------------------------------------------
    */

    private function formatDate(
        mixed $date,
        string $format = 'M. d, Y'
    ): string {
        if (!$date) {
            return 'Not available';
        }

        try {
            return Carbon::parse($date)->format($format);
        } catch (\Throwable $e) {
            return 'Not available';
        }
    }

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    public function dashboard()
    {

        return view('user.dashboard', $this->getDashboardData());
    }

    public function dashboardData()
    {
        return response()->json($this->getDashboardData());
    }

    private function getDashboardData(): array
    {
        $authUser = Auth::user();
        $barangay = $this->getResidentBarangay();
        $assignment = $this->getResidentAssignment($barangay);
        $areaNames = $this->getResidentAreaNames($barangay);

        $user = [
            'name' => $authUser->name,
            'zone' => $barangay->barangay_name ?? 'No Barangay selected',
            'account' => $authUser->email,
        ];

        if (!$barangay) {
            return [
                'user' => $user,
                'currentCollection' => [
                    'date' => 'No schedule available',
                    'time' => 'Not available',
                    'status' => 'No Barangay selected',
                ],
                'activeAlert' => null,
                'activities' => [],
                'notificationCount' => 0,
            ];
        }

        $currentCollection = [
            'date' => $assignment
                ? $this->formatDate($assignment->collection_date)
                : 'No schedule available',

            'time' => $assignment?->assignment_details ?? 'Not available',

            'status' => $assignment?->status ?? 'No active assignment',
        ];

        $activeAlert = null;
        $notificationCount = 0;

        if (!empty($areaNames)) {
            $activeAlert = DB::table('collection_alerts')
                ->whereIn(DB::raw('LOWER(TRIM(area))'), $areaNames)
                ->whereRaw('LOWER(TRIM(status)) = ?', ['delivered'])
                ->orderByDesc('sent_at')
                ->first();

            $notificationCount = DB::table('collection_alerts')
                ->whereIn(DB::raw('LOWER(TRIM(area))'), $areaNames)
                ->whereRaw('LOWER(TRIM(status)) = ?', ['delivered'])
                ->count();
        }

        $monitorings = collect();

        if (!empty($areaNames)) {
            $monitorings = DB::table('collection_monitorings')
                ->whereIn(
                    DB::raw('LOWER(TRIM(area_route))'),
                    $areaNames
                )
                ->orderByDesc('created_at')
                ->limit(10)
                ->get()
                ->map(function ($item) {
                    return [
                        'item' => $item->activity_id ?? null,
                        'date' => $this->formatDate($item->created_at),
                        'type' => 'Collection',
                        'status' => $item->collection_status ?? 'Not available',
                        'status_color' => 'bg-blue-100 text-blue-800',
                        'resolution' => $item->collection_outcome
                            ?? $item->remarks
                            ?? 'No update',
                        'icon' => 'truck',
                    ];
                });
        }

        $reports = CollectionProblemReport::where(
            'resident',
            $authUser->name
        )
            ->orderByDesc('created_at')
            ->limit(10)
            ->get()
            ->map(function ($report) {
                return [
                    'item' => $report->report_id,
                    'date' => $this->formatDate($report->report_date),
                    'type' => 'Problem Report',
                    'status' => $report->status,
                    'status_color' => 'bg-amber-100 text-amber-800',
                    'resolution' => $report->notes ?? 'Awaiting update',
                    'icon' => 'alert',
                ];
            });

        $activities = $monitorings
            ->concat($reports)
            ->sortByDesc(function ($item) {
                try {
                    return Carbon::parse($item['date'])->timestamp;
                } catch (\Throwable $e) {
                    return 0;
                }
            })
            ->take(10)
            ->values();

        return [
            'user' => $user,
            'currentCollection' => $currentCollection,

            'activeAlert' => $activeAlert ? [
                'type' => $activeAlert->type,
                'message' => $activeAlert->message,
                'area' => $activeAlert->area,
            ] : null,

            'activities' => $activities,
            'notificationCount' => $notificationCount,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | MY COLLECTION
    |--------------------------------------------------------------------------
    */

    public function collection()
    {
        $data = $this->getDashboardData();

        $barangay = $this->getResidentBarangay();
        $assignment = $this->getResidentAssignment($barangay);
        $collectionArea = $this->getResidentCollectionArea($barangay);
        $areaNames = $this->getResidentAreaNames($barangay);

        $latestCollection = null;

        if (!empty($areaNames)) {
            $latestCollection = DB::table('collection_monitorings')
                ->whereIn(
                    DB::raw('LOWER(TRIM(area_route))'),
                    $areaNames
                )
                ->orderByDesc('created_at')
                ->first();
        }

        $collectionDay = $collectionArea?->collection_day;

        if (!$collectionDay && $assignment?->collection_date) {
            try {
                $collectionDay = Carbon::parse(
                    $assignment->collection_date
                )->format('l');
            } catch (\Throwable $e) {
                $collectionDay = null;
            }
        }

        $frequency = $collectionArea?->frequency
            ?? $this->getAssignmentField(
                $assignment,
                ['frequency', 'collection_frequency', 'schedule_frequency']
            );

        $frequencyDescription = $this->getFrequencyDescription($frequency);

        $collectionDetails = [
            'area' => $barangay->barangay_name ?? 'No Barangay selected',
            'sector' => $assignment?->area_route ?? 'Not available',
            'day' => $collectionDay ?: 'Not available',
            'time' => $assignment?->assignment_details ?? 'Not available',
            'frequency' => $frequency ?? 'Not available',
            'frequency_desc' => $frequencyDescription,

            'latest_status' => $latestCollection->collection_status
                ?? 'No collection record',

            'latest_date' => $latestCollection
                ? $this->formatDate(
                    $latestCollection->created_at,
                    'M. d, Y h:i A'
                )
                : 'Not available',

            'type' => $this->getAssignmentField(
                $assignment,
                ['collection_type', 'waste_type']
            ) ?? 'Not available',

            'crew' => $assignment?->assigned_workers ?? 'Not available',

            'service_id' => $this->getAssignmentField(
                $assignment,
                ['service_id']
            ) ?? 'Not available',
        ];

        $instructions = [
            'Place your garbage in the designated collection area.',
            'Separate biodegradable and non-biodegradable waste.',
            'Use properly sealed garbage bags or containers.',
            'Put your garbage out before the scheduled collection time.',
            'Keep the collection area clean and accessible.',
        ];

        return view('user.collection', array_merge(
            $data,
            [
                'collectionDetails' => $collectionDetails,
                'instructions' => $instructions,
            ]
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | REPORT COLLECTION PROBLEM FORM
    |--------------------------------------------------------------------------
    */

    public function reportProblem()
    {
        $user = $this->getUserData();

        $issueTypes = [
            'Uncollected Bin',
            'Partially Collected',
            'Spillage',
            'Missed Street',
        ];

        $collectionAreas = CollectionArea::whereRaw(
            'LOWER(TRIM(status)) = ?',
            ['active']
        )
            ->orderBy('zone_name')
            ->get();

        return view('user.report-problem', compact(
            'user',
            'issueTypes',
            'collectionAreas'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | SUBMIT PROBLEM REPORT
    |--------------------------------------------------------------------------
    */

    public function submitReportProblem(Request $request)
    {
        $validated = $request->validate([
            'location' => 'required|integer|exists:collection_areas,id',

            'issue_type' => [
                'required',
                'in:Uncollected Bin,Partially Collected,Spillage,Missed Street',
            ],

            'description' => 'required|string|max:5000',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'location_accuracy' => 'required|numeric|min:0',

        ], [
            'latitude.required' => 'Please allow GPS location access before submitting.',
            'longitude.required' => 'Please allow GPS location access before submitting.',
            'location_accuracy.required' => 'GPS accuracy information is missing. Please retry location detection.',
        ]);

        $area = CollectionArea::where(
            'id',
            $validated['location']
        )
            ->whereRaw('LOWER(TRIM(status)) = ?', ['active'])
            ->first();

        if (!$area) {
            return back()->withInput()->withErrors([
                'location' => 'The selected collection area is unavailable or inactive.',
            ]);
        }

        do {
            $reportId = 'R'
                . now()->format('ymdHis')
                . random_int(1000, 9999);

        } while (
            CollectionProblemReport::where('report_id', $reportId)->exists()
        );

        $reportData = [
            'report_id' => $reportId,
            'report_date' => now()->toDateString(),
            'resident' => Auth::user()->name,
            'area' => $area->route_description,
            'type' => $validated['issue_type'],
            'status' => 'New',
            'notes' => $validated['description'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'location_accuracy' => $validated['location_accuracy'],
        ];

        if (Schema::hasColumn('collection_problem_reports', 'user_id')) {
            $reportData['user_id'] = Auth::id();
        }

        if ($request->hasFile('photo')) {
            $reportData['photo'] = $request->file('photo')
                ->store('problem-reports', 'public');
        }

        CollectionProblemReport::create($reportData);

        return redirect()
            ->route('user.reports')
            ->with(
                'success',
                'Your report has been submitted successfully. Tracking ID: '
                . $reportId
            );
    }

    /*
    |--------------------------------------------------------------------------
    | RESIDENT REPORT HISTORY
    |--------------------------------------------------------------------------
    */

    public function reports()
    {
        $user = $this->getUserData();

        $reports = CollectionProblemReport::where(
            'resident',
            Auth::user()->name
        )
            ->latest('created_at')
            ->get()
            ->map(function ($report) {
                $statusColors = [
                    'New' => 'bg-blue-100 text-blue-700',
                    'Under Review' => 'bg-yellow-100 text-yellow-700',
                    'Under Verification' => 'bg-amber-100 text-amber-800',
                    'Resolved' => 'bg-green-100 text-green-700',
                    'Closed' => 'bg-gray-100 text-gray-700',
                    'Escalated' => 'bg-red-100 text-red-700',
                ];

                return [
                    'id' => $report->report_id,

                    'date_reported' => $report->report_date
                        ? $this->formatDate($report->report_date)
                        : 'N/A',

                    'area' => $report->area,
                    'type' => $report->type,
                    'status' => $report->status,

                    'status_bg' => $statusColors[$report->status]
                        ?? 'bg-gray-100 text-gray-700',

                    'admin_remarks' => $report->admin_remarks
                        ?? 'No remarks yet.',

                    'follow_up' => $report->follow_up
                        ?? ($report->status === 'Resolved'
                            ? 'Issue resolved.'
                            : 'Awaiting review.'),

                    'resolution_date' => $report->resolution_date
                        ? $this->formatDate($report->resolution_date)
                        : '(Pending)',
                ];
            });

        return view('user.reports', compact('user', 'reports'));
    }

    /*
    |--------------------------------------------------------------------------
    | NOTIFICATION AREA MATCHING
    |--------------------------------------------------------------------------
    */

    private function getAlertAreaNames(): array
    {
        return $this->getResidentAreaNames(
            $this->getResidentBarangay()
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RESIDENT NOTIFICATION QUERY
    |--------------------------------------------------------------------------
    */

    private function getResidentAlertsQuery()
    {
        $areaNames = $this->getAlertAreaNames();

        return DB::table('collection_alerts as alerts')
            ->leftJoin('user_collection_alert_reads as reads', function ($join) {
                $join->on('alerts.id', '=', 'reads.alert_id')
                    ->where('reads.user_id', '=', Auth::id());
            })
            ->whereRaw('LOWER(TRIM(alerts.status)) = ?', ['delivered'])
            ->whereIn(
                DB::raw('LOWER(TRIM(alerts.area))'),
                $areaNames
            );
    }

    /*
    |--------------------------------------------------------------------------
    | COLLECTION ALERTS PAGE
    |--------------------------------------------------------------------------
    */

    public function userCollectionAlerts()
    {
        $user = $this->getUserData();

        $alerts = $this->getResidentAlertsQuery()
            ->select(
                'alerts.id',
                'alerts.area',
                'alerts.type',
                'alerts.message',
                'alerts.sent_at',
                'alerts.sent_by',
                'reads.read_at'
            )
            ->orderByDesc('alerts.sent_at')
            ->get()
            ->map(function ($alert) {
                $alert->is_read = !is_null($alert->read_at);

                return $alert;
            });

        $notificationCount = $alerts->where('is_read', false)->count();

        return view('user.collection-alerts', compact(
            'user',
            'alerts',
            'notificationCount'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | AJAX NOTIFICATION POLLING
    |--------------------------------------------------------------------------
    */

    public function pollCollectionAlerts()
    {
        $alerts = $this->getResidentAlertsQuery()
            ->select(
                'alerts.id',
                'alerts.area',
                'alerts.type',
                'alerts.message',
                'alerts.sent_at',
                'alerts.sent_by',
                'reads.read_at'
            )
            ->orderByDesc('alerts.sent_at')
            ->get()
            ->map(function ($alert) {
                $alert->is_read = !is_null($alert->read_at);

                return $alert;
            });

        return response()->json([
            'success' => true,
            'alerts' => $alerts,
            'unread_count' => $alerts->where('is_read', false)->count(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | MARK NOTIFICATION AS READ
    |--------------------------------------------------------------------------
    */

    public function markCollectionAlertAsRead(int $alertId)
    {
        $alert = $this->getResidentAlertsQuery()
            ->where('alerts.id', $alertId)
            ->select('alerts.id')
            ->first();

        if (!$alert) {
            return response()->json([
                'success' => false,
                'message' => 'Notification not found.',
            ], 404);
        }

        DB::table('user_collection_alert_reads')->insertOrIgnore([
            'user_id' => Auth::id(),
            'alert_id' => $alertId,
            'read_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Notification marked as read.',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | ACCOUNT SETTINGS PAGE
    |--------------------------------------------------------------------------
    */

    public function accountSettings()
    {
        $user = $this->getUserData();

        return view('user.accountsettings', compact('user'));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE ACCOUNT SETTINGS
    |--------------------------------------------------------------------------
    */

    public function updateAccountSettings(Request $request)
    {
        $validated = $request->validate([
            'phone' => ['nullable', 'string', 'max:30'],

            'language' => [
                'required',
                Rule::in(['en-US', 'en-UK', 'fil-PH']),
            ],

            'avatar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ]);

        $user = User::findOrFail(Auth::id());   
        $user->phone = $validated['phone'] ?? null;
        $user->language = $validated['language'];

        $user->notify_approaching = $request->boolean('notify_approaching');
        $user->notify_delays = $request->boolean('notify_delays');
        $user->newsletter = $request->boolean('newsletter');

        if ($request->hasFile('avatar')) {
            if ($user->avatar_path) {
                Storage::disk('public')->delete($user->avatar_path);
            }

            $user->avatar_path = $request->file('avatar')
                ->store('user-avatars', 'public');
        }

        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Account Settings saved successfully!',

            'avatar_url' => $user->avatar_path
                ? asset('storage/' . $user->avatar_path)
                : asset('assets/images/images.jpg'),
        ]);
    }
}
