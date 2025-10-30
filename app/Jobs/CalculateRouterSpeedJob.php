<?php

namespace App\Jobs;

use App\Models\Router;
use App\Services\GenieAcsService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class CalculateRouterSpeedJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    // Add reasonable timeouts
    public $tries = 2;
    public $timeout = 60;

    public function __construct(public Router $router)
    {
    }

   public function handle(GenieAcsService $acs): void
    {
        $cacheKey = "speed_result_{$this->router->id}";
        Log::info("Speed calculation job started for router #{$this->router->id}");

        try {
            // Find the device on the ACS first to get its ID
            $initialDevice = $acs->findActiveDeviceForRouter($this->router);
            if (!$initialDevice || empty($initialDevice['_id'])) {
                Log::warning("Speed calc failed: Could not find ACS device for router #{$this->router->id}");
                return;
            }
            $deviceId = $initialDevice['_id'];

            
            // 1. Refresh parameters and get initial values
            Log::info("Speed calc [Router #{$this->router->id}]: Refreshing (1st call)");
            
            // *** THIS IS THE CHANGE ***
           $acs->forceRefreshBandwidthCounters($deviceId, $initialDevice);
            // **************************

            sleep(2); // Give the router 2 seconds to respond to the refresh
            
            $device1 = $acs->findActiveDeviceForRouter($this->router); // Get the fresh data
            if (!$device1) {
                Log::warning("Speed calc failed: Device {$deviceId} not found at start.");
                return;
            }
            $totals1 = GenieAcsService::extractCounters($device1);
            Log::info("Speed calc [Router #{$this->router->id}]: Totals 1 (RX: {$totals1['bytes_received']}, TX: {$totals1['bytes_sent']})");

            // 2. Wait for the measurement interval
            $interval = 4; // 4-second interval
            Log::info("Speed calc [Router #{$this->router->id}]: Sleeping for {$interval} seconds.");
            sleep($interval);

            // 3. Refresh parameters and get final values
            Log::info("Speed calc [Router #{$this->router->id}]: Refreshing (2nd call)");

            // *** THIS IS THE CHANGE ***
            $acs->forceRefreshBandwidthCounters($deviceId);
            // **************************

            sleep(2); // Give the router 2 seconds to respond
            
            $device2 = $acs->findActiveDeviceForRouter($this->router); // Get the final fresh data
            if (!$device2) {
                Log::warning("Speed calc failed: Device {$deviceId} not found at end.");
                return;
            }
            $totals2 = GenieAcsService::extractCounters($device2);
            Log::info("Speed calc [Router #{$this->router->id}]: Totals 2 (RX: {$totals2['bytes_received']}, TX: {$totals2['bytes_sent']})");

            // 4. Calculate speed in Bytes Per Second, handling counter resets
            $rx_diff = $totals2['bytes_received'] - $totals1['bytes_received'];
            $tx_diff = $totals2['bytes_sent'] - $totals1['bytes_sent'];
            
            // If counters reset (negative diff), use the new value as the diff
            $rx_speed = $rx_diff >= 0 ? ($rx_diff / $interval) : ($totals2['bytes_received'] / $interval);
            $tx_speed = $tx_diff >= 0 ? ($tx_diff / $interval) : ($totals2['bytes_sent'] / $interval);

            // Ensure speed is not negative
            $rx_speed = max(0, $rx_speed);
            $tx_speed = max(0, $tx_speed);

            $result = [
                'rx_bytes_per_second' => $rx_speed,
                'tx_bytes_per_second' => $tx_speed,
                'status' => 'success',
                'timestamp' => now()->timestamp,
            ];

            // 5. Store result in cache
            Cache::put($cacheKey, $result, now()->addMinutes(1));
            Log::info("Speed calc finished for router #{$this->router->id}", $result);

        } catch (\Throwable $e) {
            Log::error("Speed calc job crashed for router #{$this->router->id}: " . $e->getMessage());
            Cache::put($cacheKey, ['status' => 'error', 'message' => $e->getMessage()], now()->addMinutes(1));
        }
    }
}