<?php

namespace App\Http\Controllers;

use App\Models\Router;
use App\Models\Ministry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'activated']);
    }

    public function index(Request $request)
    {
        $request->validate([
            'ministry' => ['nullable', 'integer', 'exists:ministries,id'],
            'division' => ['nullable', 'string'],
            'district' => ['nullable', 'string'],
            'upazila'  => ['nullable', 'string'],
            'union'    => ['nullable', 'string'],
        ]);

        $user = auth()->user();
        $baseQuery = Router::query();

        // ======================== [ START: REWRITTEN SCOPING LOGIC ] ========================
        // Group 1: ISP-based roles (Project Admin, Manager, Supervisor)
        if ($user->hasAnyRole(['project_admin', 'project_manager', 'project_supervisor'])) {
            // Find the responsible Project Admin to get the ISP ID
            $projectAdmin = $user->hasRole('project_admin') ? $user : $user->creator;

            if ($projectAdmin && $projectAdmin->isp_id) {
                $ispId = $projectAdmin->isp_id;
                $baseQuery->whereHas('creator', fn($q) => $q->where('isp_id', $ispId));
            } else {
                $baseQuery->whereRaw('1 = 0'); // No ISP link found, so show nothing
            }
        }
        // Group 2: Ministry-based roles
        elseif ($user->hasAnyRole(['ministry_admin', 'ministry_manager'])) {
            $ministryIds = $user->ministries()->pluck('ministries.id');
            $baseQuery->whereIn('ministry_id', $ministryIds);
        }
        // Group 3 (super_admin, admin, supervisor) are not filtered and see everything by default.
        // The `hasAnyRole` check handles this implicitly.
        // ========================= [ END: REWRITTEN SCOPING LOGIC ] =========================

        // Apply user-selected filters from the form
        if ($request->filled('ministry')) { $baseQuery->where('ministry_id', $request->input('ministry')); }
        if ($request->filled('division')) { $baseQuery->where('division', $request->input('division')); }
        if ($request->filled('district')) { $baseQuery->where('district', $request->input('district')); }
        if ($request->filled('upazila')) { $baseQuery->where('upazila', $request->input('upazila')); }
        if ($request->filled('union')) { $baseQuery->where('union', $request->input('union')); }

        // --- STATS CALCULATIONS (No changes needed below this line) ---
        $inactiveStatuses = ['offline', 'unreachable'];

        $totalRouters = (clone $baseQuery)->count();
        $totalActive = (clone $baseQuery)->where('is_active', true)->count();
        $totalInactive = (clone $baseQuery)->whereIn('tr069_status', $inactiveStatuses)->count();
        $totalPending = (clone $baseQuery)->where('is_active', false)->whereNotIn('tr069_status', $inactiveStatuses)->count();
        $totalActiveAndOnline = $totalRouters - $totalInactive - $totalPending;
        $activationRate = ($totalRouters > 0) ? round(($totalActive / $totalRouters) * 100, 2) : 0;

        $ministryQuery = Ministry::withCount(['routers' => function ($query) use ($baseQuery) {
            $query->whereIn('id', $baseQuery->pluck('id'));
        }]);

        if (!$user->hasAnyRole(['super_admin', 'admin', 'supervisor'])) {
            if ($user->hasAnyRole(['project_admin', 'project_manager', 'project_supervisor'])) {
                $projectAdmin = $user->hasRole('project_admin') ? $user : $user->creator;
                if($projectAdmin && $projectAdmin->isp_id) {
                    $ministryIds = Router::whereHas('creator', fn($q) => $q->where('isp_id', $projectAdmin->isp_id))
                        ->select('ministry_id')->distinct()->pluck('ministry_id');
                    $ministryQuery->whereIn('id', $ministryIds);
                }
            } else {
                $userMinistryIds = $user->ministries()->pluck('ministries.id');
                $ministryQuery->whereIn('id', $userMinistryIds);
            }
        }

        $ministryStats = $ministryQuery->orderBy('name', 'asc')
            ->get()
            ->map(function ($ministry) use ($baseQuery, $inactiveStatuses) {
                $ministryScopedQuery = (clone $baseQuery)->where('ministry_id', $ministry->id);
                $total = (clone $ministryScopedQuery)->count(); // Use scoped query for total
                $active = (clone $ministryScopedQuery)->where('is_active', true)->count();
                $inactive = (clone $ministryScopedQuery)->whereIn('tr069_status', $inactiveStatuses)->count();
                $pending = (clone $ministryScopedQuery)->where('is_active', false)->whereNotIn('tr069_status', $inactiveStatuses)->count();
                $activeOnline = $total - $inactive - $pending;

               return [
//                     'id' => $ministry->id,
                    'name' => $ministry->name,
                    'total' => $total,
                    'active_total' => $active,
                    'pending' => $pending,
                    'inactive' => $inactive,
                    'active_online' => $activeOnline,
                    'activationRate' => ($total > 0) ? round(($active / $total) * 100, 2) : 0,
                ];
            });

        // Data for filter dropdowns
        $ministries = Ministry::orderBy('name')->get();
        $divisions = DB::table('divisions')->orderBy('name')->get();
        $districts = DB::table('districts')->orderBy('name')->get();
        $upazilas = DB::table('upazilas')->orderBy('name')->get();
        $unions = DB::table('unions')->orderBy('name')->get();

        return view('edcpanel.dashboard', [
            'totalRouters' => $totalRouters,
            'totalActive' => $totalActive,
            'totalPending' => $totalPending,
            'totalInactive' => $totalInactive,
            'totalActiveOnline' => $totalActiveAndOnline,
            'activationRate' => $activationRate,
            'ministryStats' => $ministryStats,
            'ministries' => $ministries,
            'divisions' => $divisions,
            'districts' => $districts,
            'upazilas' => $upazilas,
            'unions' => $unions,
        ]);
    }
}
