<?php

namespace App\Http\Controllers;

use App\Models\Router;
use App\Models\User;
use App\Models\Ministry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QcController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'activated']);
        $this->middleware('permission:qc.view')->only('internalIndex');
    }

    public function internalIndex(Request $request)
    {
        $request->validate([
            'ministry' => ['nullable', 'integer', 'exists:ministries,id'],
            'status'   => ['nullable', 'string'],
            'q'        => ['nullable', 'string', 'max:100'],
            'per_page' => ['nullable', 'integer', 'in:10,25,50,100'],
        ]);

        // --- 2. Build the Base Query ---
        $user = auth()->user();
        $query = Router::query();

        // --- 3. Apply Scoping and Filters ---

        // ======================== [ START: NEW CODE ] ========================
        // Scope for Project Admins by ISP
        if ($user->hasRole('project_admin') && $user->isp_id) {
            $userIspId = $user->isp_id;
            $query->whereHas('creator', function ($q) use ($userIspId) {
                $q->where('isp_id', $userIspId);
            });
        }

        elseif ($user->hasRole('project_supervisor')) {
            $projectAdmin = $user->creator;
            if ($projectAdmin && $projectAdmin->isp_id) {
                $ispId = $projectAdmin->isp_id;
                $query->whereHas('creator', fn($q) => $q->where('isp_id', $ispId));
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        elseif ($user->hasRole('project_manager')) {
            $projectAdmin = $user->creator; // Get the manager's creator (the project_admin)
            if ($projectAdmin && $projectAdmin->isp_id) {
                $ispId = $projectAdmin->isp_id;
                $query->whereHas('creator', fn($q) => $q->where('isp_id', $ispId));
            } else {
                // If manager isn't properly linked to an ISP, show nothing
                $query->whereRaw('1 = 0');
            }
        }
        // ========================= [ END: NEW CODE ] =========================
        // Scope for other non-super-admins
        elseif (!$user->hasAnyRole(['super_admin', 'admin', 'supervisor'])) {
            $ministryIds = $user->ministries()->pluck('ministries.id');
            $query->whereIn('ministry_id', $ministryIds);
        }

        // Now, apply the filter from the URL if it exists
        if ($request->filled('ministry')) {
            $query->where('ministry_id', $request->input('ministry'));
        }
        // ======================== [END OF FIX] ================================

        if ($request->filled('q')) {
            $searchTerm = $request->input('q');
            $query->where(fn($qBuilder) =>
                $qBuilder->where('institution_name', 'like', "%{$searchTerm}%")
                         ->orWhere('mac_address', 'like', "%{$searchTerm}%")
                         ->orWhere('edc_book_sl_no', 'like', "%{$searchTerm}%")
            );
        }

        $perPage = $request->input('per_page', 10);

        $routers = $query->with(['ministry', 'confirmations.user', 'telemetry'])
                         ->latest('created_at')
                         ->paginate($perPage)
                         ->withQueryString();

        foreach ($routers as $router) {
            $router->last_telemetry = $router->telemetry->last();
            $router->last_qc_check = $router->confirmations
                ->whereIn('type', ['QC Passed', 'QC Failed'])
                ->sortByDesc('created_at')
                ->first();
            $router->online_7_days = $router->telemetry->where('status', 'online')->where('created_at', '>=', now()->subDays(7))->isNotEmpty();
            $router->online_15_days = $router->telemetry->where('status', 'online')->where('created_at', '>=', now()->subDays(15))->isNotEmpty();
            $router->online_30_days = $router->telemetry->where('status', 'online')->where('created_at', '>=', now()->subDays(30))->isNotEmpty();
        }

        $ministries = Ministry::orderBy('name')->get();
        $managers = User::role(['project_manager', 'ministry_manager'])->orderBy('name')->get();
        $divisions = DB::table('divisions')->orderBy('name')->get();
        $districts = DB::table('districts')->orderBy('name')->get();
        $upazilas = DB::table('upazilas')->orderBy('name')->get();
        $unions = DB::table('unions')->orderBy('name')->get();

        return view('edcpanel.qc.internal', compact(
            'routers', 'ministries', 'managers', 'divisions', 'districts', 'upazilas', 'unions'
        ));
    }
}

