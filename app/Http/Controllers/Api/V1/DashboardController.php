<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $summary = [
            'server_time'         => now()->toIso8601String(),
            'assigned_ministries' => method_exists($user, 'ministries') ? $user->ministries()->count() : 0,
            // Add more KPIs as you like:
            // 'assigned_projects' => ...
            // 'active_routers'    => ...
            // 'alerts_today'      => ...
        ];

        return response()->json([
            'success' => true,
            'user'    => new UserResource($user),
            'summary' => $summary,
        ], 200);
    }
}
