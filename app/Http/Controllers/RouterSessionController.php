<?php

namespace App\Http\Controllers;

use App\Models\Router;
use App\Models\RouterOutage;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RouterSessionController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'activated']);
        // Add any permissions if necessary, e.g., 'permission:router.view'
    }

    /**
     * Show the main session log page for a router.
     */
   // In app/Http/Controllers/RouterSessionController.php

public function show(Router $router): View
{
    // Eager-load the latest telemetry record along with the router
    $router->load('latestTelemetry'); 
    
    return view('edcpanel.routers.session-log', compact('router'));
}

    /**
     * Provide the JSON data for the uptime/downtime chart.
     */
    public function getData(Request $request, Router $router): JsonResponse
    {
        $period = $request->query('period', 'daily');
        $tz = config('app.timezone');
        $now = Carbon::now($tz);

        switch ($period) {
            case 'weekly':
                $startOfPeriod = $now->copy()->startOfWeek();
                break;
            case 'monthly':
                $startOfPeriod = $now->copy()->startOfMonth();
                break;
            default: // daily
                $startOfPeriod = $now->copy()->startOfDay();
                break;
        }
        $endOfPeriod = $now->copy();

        // Fetch outages for the router within the selected period
        $outages = RouterOutage::where('router_id', $router->id)
            ->where('outage_started_at', '<', $endOfPeriod)
            ->where(function ($q) use ($startOfPeriod) {
                $q->where('outage_ended_at', '>', $startOfPeriod)
                  ->orWhereNull('outage_ended_at');
            })
            ->orderBy('outage_started_at', 'asc')
            ->get();

        $onlineSeries = [];
        $offlineSeries = [];
        $cursor = $startOfPeriod->copy();

        foreach ($outages as $outage) {
            $outageStart = $outage->outage_started_at;
            $outageEnd = $outage->outage_ended_at ?? $endOfPeriod;

            // Clamp times to the view window
            $oStart = $outageStart->max($startOfPeriod);
            $oEnd   = $outageEnd->min($endOfPeriod);

            // Online period before this outage
            if ($cursor->lt($oStart)) {
                $onlineSeries[] = [
                    'start' => $cursor->toIso8601String(),
                    'end'   => $oStart->toIso8601String(),
                ];
            }

            // The outage itself is an offline period
            $offlineSeries[] = [
                'start' => $oStart->toIso8601String(),
                'end'   => $oEnd->toIso8601String(),
            ];
            
            // Move the cursor forward
            $cursor = $oEnd->copy();
        }

        // Final online period after the last outage
        if ($cursor->lt($endOfPeriod)) {
            $onlineSeries[] = [
                'start' => $cursor->toIso8601String(),
                'end'   => $endOfPeriod->toIso8601String(),
            ];
        }

        // Handle case with no outages at all
        if ($outages->isEmpty()) {
            $onlineSeries[] = [
                'start' => $startOfPeriod->toIso8601String(),
                'end'   => $endOfPeriod->toIso8601String(),
            ];
        }

        return response()->json([
            'online_series'  => $onlineSeries,
            'offline_series' => $offlineSeries,
            'min'            => $startOfPeriod->toIso8601String(),
            'max'            => $endOfPeriod->toIso8601String(),
        ]);
    }
}