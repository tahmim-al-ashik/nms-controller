<?php

namespace App\Http\Controllers;

use App\Models\Router;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'activated']);
        $this->middleware('permission:report.view');
    }

    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Router::with('ministry'); // Eager load ministry for display

        // Apply the same role-based data scoping as the dashboard
        if ($user->hasAnyRole(['project_admin', 'project_manager', 'project_supervisor'])) {
            $projectAdmin = $user->hasRole('project_admin') ? $user : $user->creator;
            if ($projectAdmin && $projectAdmin->isp_id) {
                $ispId = $projectAdmin->isp_id;
                $query->whereHas('creator', fn($q) => $q->where('isp_id', $ispId));
            } else {
                $query->whereRaw('1 = 0');
            }
        } elseif ($user->hasAnyRole(['ministry_admin', 'ministry_manager'])) {
            $ministryIds = $user->ministries()->pluck('ministries.id');
            $query->whereIn('ministry_id', $ministryIds);
        }

        $routers = $query->latest()->paginate(25)->withQueryString();

        return view('edcpanel.reports.index', compact('routers'));
    }
}
