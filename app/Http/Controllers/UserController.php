<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\CollectionProblemReport;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
  private function getUserData()
{
    $authUser = Auth::user();

    $area = null;

    if ($authUser->collection_area_id) {
        $area = DB::table('collection_areas')
            ->where('id', $authUser->collection_area_id)
            ->first();
    }

    return [
        'name' => $authUser->name,
        'zone' => $area->zone_name ?? 'No area assigned',
        'account' => $authUser->email,
        'role' => 'Resident',
        'avatar' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=150',
    ];
}

    
public function dashboard()
{
    $data = $this->getDashboardData();

    return view('user.dashboard', $data);
}

public function dashboardData()
{
    return response()->json($this->getDashboardData());
}

private function getDashboardData()
{
    $authUser = Auth::user();

    $area = null;

    if ($authUser->collection_area_id) {
        $area = DB::table('collection_areas')
            ->where('id', $authUser->collection_area_id)
            ->first();
    }

    $user = [
        'name' => $authUser->name,
        'zone' => $area->zone_name ?? 'No area assigned',
        'account' => $authUser->email,
    ];

    if (!$area) {
        return [
            'user' => $user,
            'currentCollection' => [
                'date' => 'No schedule available',
                'time' => 'Not specified',
                'status' => 'No collection area assigned',
            ],
            'activeAlert' => null,
            'activities' => [],
            'notificationCount' => 0,
        ];
    }

    $areaNames = array_values(array_unique(array_filter([
        $area->zone_name,
        $area->route_description,
    ])));

    $assignments = DB::table('worker_assignments')
        ->whereIn('area_route', $areaNames)
        ->orderByDesc('id')
        ->get();

    $assignment = $assignments->first();

    $currentCollection = [
        'date' => $assignment->collection_date ?? $area->collection_day,
        'time' => 'Not specified',
        'status' => $assignment->status ?? $area->status,
    ];

    $activeAlert = DB::table('collection_alerts')
        ->whereIn('area', $areaNames)
        ->where('status', 'delivered')
        ->orderByDesc('sent_at')
        ->first();

    $notificationCount = DB::table('collection_alerts')
        ->whereIn('area', $areaNames)
        ->where('status', 'delivered')
        ->count();

    $monitorings = DB::table('collection_monitorings')
        ->whereIn('area_route', $areaNames)
        ->orderByDesc('created_at')
        ->limit(10)
        ->get()
        ->map(function ($item) {
            return [
                'item' => $item->activity_id,
                'date' => $item->created_at
                    ? date('M. d, Y', strtotime($item->created_at))
                    : 'N/A',
                'type' => 'Collection',
                'status' => $item->collection_status,
                'status_color' => 'bg-blue-100 text-blue-800',
                'resolution' => $item->collection_outcome ?? $item->remarks ?? 'No update',
                'icon' => 'truck',
            ];
        });

    $reports = DB::table('collection_problem_reports')
        ->where('resident', $authUser->name)
        ->whereIn('area', $areaNames)
        ->orderByDesc('created_at')
        ->limit(10)
        ->get()
        ->map(function ($report) {
            return [
                'item' => $report->report_id,
                'date' => $report->report_date
                    ? date('M. d, Y', strtotime($report->report_date))
                    : 'N/A',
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
            return strtotime($item['date']);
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


    public function reportProblem()
    {
        $user = $this->getUserData();

        $issueTypes = [
            'Uncollected Bin',
            'Partially Collected',
            'Spillage',
            'Missed Street'
        ];

        return view('user.report-problem', compact(
            'user',
            'issueTypes'
        ));
    }

    public function collection()
{
    $data = $this->getDashboardData();

    $instructions = [
        'Place your garbage in the designated collection area.',
        'Separate biodegradable and non-biodegradable waste.',
        'Use properly sealed garbage bags or containers.',
        'Put your garbage out before the scheduled collection time.',
        'Keep the collection area clean and accessible.',
    ];

    return view('user.collection', array_merge($data, [
        'instructions' => $instructions,
    ]));
}

    public function submitReportProblem(Request $request)
    {
        $validated = $request->validate([
            'location' => 'required|string|max:191',
            'expected_date' => 'nullable|string|max:100',
            'issue_type' => 'required|string|max:100',
            'description' => 'nullable|string|max:5000',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        do {
            $reportId = 'R' . now()->format('ymdHis') . random_int(1000, 9999);
        } while (
            CollectionProblemReport::where('report_id', $reportId)->exists()
        );

        CollectionProblemReport::create([
            'report_id' => $reportId,
            'report_date' => now()->toDateString(),
            'resident' => Auth::user()->name,
            'area' => $validated['location'],
            'type' => $validated['issue_type'],
            'status' => 'New',
            'notes' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('user.reports')
            ->with('success', 'Your collection problem report has been submitted successfully.');
    }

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
                        ? $report->report_date->format('M. d, Y')
                        : 'N/A',

                    'area' => $report->area,

                    'type' => $report->type,

                    'status' => $report->status,

                    'status_bg' => $statusColors[$report->status]
                        ?? 'bg-gray-100 text-gray-700',

                    'admin_remarks' => $report->notes
                        ?? 'No remarks yet.',

                    'follow_up' => $report->status === 'Resolved'
                        ? 'Issue resolved.'
                        : 'Awaiting review.',

                    'resolution_date' => $report->status === 'Resolved'
                        ? $report->updated_at->format('M. d, Y')
                        : '(Pending)',
                ];
            });

        return view('user.reports', compact(
            'user',
            'reports'
        ));
    }

    public function userCollectionAlerts()
    {
        $user = $this->getUserData();

        return view('user.collection-alerts', compact('user'));
    }

    public function accountSettings()
    {
        $user = $this->getUserData();

        return view('user.accountsettings', compact('user'));
    }
}
