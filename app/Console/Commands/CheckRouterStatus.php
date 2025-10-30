<?php

namespace App\Console\Commands;

use App\Models\Router;
use App\Models\RouterOutage;
use App\Services\GenieAcsService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CheckRouterStatus extends Command
{
    protected $signature = 'router:check-status';
    protected $description = 'Checks router online status and logs outages.';
    const OFFLINE_THRESHOLD_MINUTES = 5;

    public function handle(): int
    {
        Log::info('--- [Scheduler] Starting router status check ---');

        $threshold = now()->subMinutes(self::OFFLINE_THRESHOLD_MINUTES);

        // Fetch all local routers that have a GenieACS ID for efficient checking
        $localRouters = Router::whereNotNull('genieacs_id')->get()->keyBy('genieacs_id');
        if ($localRouters->isEmpty()) {
            Log::info('[Scheduler] No routers with GenieACS IDs to check.');
            return 0;
        }
        
        // Fetch all device statuses from GenieACS in a single API call
        $apiUrl = rtrim(config('genieacs.api_url'), '/');
        $apiDevicesResponse = Http::timeout(30)->get($apiUrl . '/devices?projection=_id,_lastInform');

        if (!$apiDevicesResponse->successful()) {
            Log::error('[Scheduler] Failed to fetch device statuses from GenieACS.');
            return 1;
        }
        $apiDevices = collect($apiDevicesResponse->json())->keyBy('_id');

        foreach ($localRouters as $deviceId => $router) {
            $apiDevice = $apiDevices->get($deviceId);
            $lastInformRaw = data_get($apiDevice, '_lastInform');
            $lastInform = $lastInformRaw ? Carbon::parse($lastInformRaw) : null;

            $isOnline = $lastInform && $lastInform->gte($threshold);
            $newStatus = $isOnline ? 'online' : 'offline';

            // IMPORTANT: Update the status on the main routers table
            if ($router->tr069_status !== $newStatus) {
                $router->tr069_status = $newStatus;
                $router->save();
            }

            // Now, manage the outage log
            $openOutage = RouterOutage::where('router_id', $router->id)
                ->whereNull('outage_ended_at')
                ->latest('outage_started_at')
                ->first();

            if (!$isOnline && !$openOutage) {
                Log::warning("[Scheduler] Router #{$router->id} is now OFFLINE. Creating outage record.");
                RouterOutage::create([
                    'router_id' => $router->id,
                    'outage_started_at' => $lastInform ?? now()->subMinutes(self::OFFLINE_THRESHOLD_MINUTES + 1),
                ]);
            }
            elseif ($isOnline && $openOutage) {
                Log::info("[Scheduler] Router #{$router->id} is back ONLINE. Closing outage record.");
                $openOutage->update(['outage_ended_at' => $lastInform]);
            }
        }

        Log::info('--- [Scheduler] Router status check complete ---');
        return 0;
    }
}