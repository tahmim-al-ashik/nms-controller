<?php

namespace App\Jobs;

use App\Models\Router;
use App\Services\GenieAcsService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FetchRouterDataJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The number of times the job may be attempted.
     * @var int
     */
    public $tries = 3;

    /**
     * The number of seconds the job can run before timing out.
     * @var int
     */
    public $timeout = 180;

    public function __construct(public Router $router)
    {
    }

// In app/Jobs/FetchRouterDataJob.php

public function handle(GenieAcsService $acs): void
{
    $router = Router::find($this->router->id);
    if (!$router) {
        Log::error("[FetchRouterDataJob] Router #{$this->router->id} not found. Deleting job.");
        $this->delete();
        return;
    }

    Log::info("--- [FetchRouterDataJob] Starting for Router ID #{$router->id} ---");

    try {
        $device = $acs->findActiveDeviceForRouter($router);

        if (!$device) {
            $this->updateRouterStatus($router->id, 'unreachable');
            return;
        }

        $result = $device;
        $get = fn(string $path) => GenieAcsService::getParam($result, $path);

        $status = 'offline';
        if (($result['_lastInform'] ?? null) && strtotime($result['_lastInform']) > (time() - 300)) { // 5 minute threshold
            $status = 'online';
        }

        // --- START: MOST ROBUST DATA FETCHING LOGIC ---
        $ipAddress = $get('WANDevice.1.WANConnectionDevice.1.WANPPPConnection.1.ExternalIPAddress')
            ?? $get('WANDevice.1.WANConnectionDevice.1.WANIPConnection.1.ExternalIPAddress');

        // Uptime is almost always at DeviceInfo.UpTime
        $uptime = $get('DeviceInfo.UpTime');

        // **CRITICAL FIX**: Check all common locations for byte counters
        $bytesSent = $get('WANDevice.1.WANCommonInterfaceConfig.TotalBytesSent')
            ?? $get('WANDevice.1.WANConnectionDevice.1.WANPPPConnection.1.Stats.TotalBytesSent')
            ?? $get('WANDevice.1.WANConnectionDevice.1.WANIPConnection.1.Stats.TotalBytesSent')
            ?? null; // Set to null if not found

        $bytesReceived = $get('WANDevice.1.WANCommonInterfaceConfig.TotalBytesReceived')
            ?? $get('WANDevice.1.WANConnectionDevice.1.WANPPPConnection.1.Stats.TotalBytesReceived')
            ?? $get('WANDevice.1.WANConnectionDevice.1.WANIPConnection.1.Stats.TotalBytesReceived')
            ?? null; // Set to null if not found
            
        $connectedClientsCount = GenieAcsService::getConnectedClientsCount($result);
        $acsModel = $get('_deviceId._ProductClass');
        // --- END: ROBUST DATA FETCHING ---

        // Update the main router table
        $router->update([
            'tr069_status'    => $status,
            'acs_product_class' => $acsModel,
            'serial_number'     => $get('_deviceId._SerialNumber') ?? $router->serial_number,
            'software_version'  => $get('DeviceInfo.SoftwareVersion') ?? $router->software_version,
            'hardware_version'  => $get('DeviceInfo.HardwareVersion') ?? $router->hardware_version,
            'ipv4_address'      => $ipAddress ?? $router->ipv4_address,
        ]);

        // Only insert telemetry if we have valid numbers
        if (is_numeric($bytesSent) && is_numeric($bytesReceived)) {
             DB::table('router_telemetry')->insert([
                'router_id'         => $router->id,
                'status'            => $status,
                'uptime_seconds'    => (int)($uptime ?? 0),
                'bytes_sent'        => (int)($bytesSent),
                'bytes_received'    => (int)($bytesReceived),
                'connected_clients' => $connectedClientsCount,
                'created_at'        => now(),
                'updated_at'        => now(),
            ]);
        } else {
            Log::warning("[FetchRouterDataJob] Could not find byte counters for Router #{$router->id}. Skipping telemetry insert.");
        }
        
        // (Device sync logic remains the same)
        if ($connectedClientsCount > 0) {
            $devicesData = [];
            for ($i = 1; $i <= $connectedClientsCount; $i++) {
                if ($mac = $get("LANDevice.1.Hosts.Host.{$i}.MACAddress")) {
                    $devicesData[] = [ 'router_id' => $router->id, 'hostname' => $get("LANDevice.1.Hosts.Host.{$i}.HostName"), 'mac_address' => $mac, 'ip_address' => $get("LANDevice.1.Hosts.Host.{$i}.IPAddress"), 'last_seen_at' => now() ];
                }
            }
            if (!empty($devicesData)) {
                DB::transaction(function () use ($router, $devicesData) {
                    DB::table('connected_devices')->where('router_id', $router->id)->delete();
                    DB::table('connected_devices')->insert($devicesData);
                });
            }
        } else { DB::table('connected_devices')->where('router_id', $router->id)->delete(); }

        Log::info("--- [FetchRouterDataJob] Successfully updated data for Router ID #{$router->id} ---");

    } catch (\Throwable $e) {
        Log::error("FetchRouterDataJob CRASHED for router ID #{$this->router->id}: {$e->getMessage()}", ['exception' => $e]);
        $this->updateRouterStatus($this->router->id, 'error');
        $this->fail($e);
    }
}
    /**
     * A helper to update status and create a minimal telemetry entry on failure.
     */
    private function updateRouterStatus(int $routerId, string $status): void
    {
        Router::where('id', $routerId)->update(['tr069_status' => $status]);
        DB::table('router_telemetry')->insert([
            'router_id' => $routerId,
            'status'    => $status,
            'created_at'=> now(),
            'updated_at'=> now(),
        ]);
    }
}