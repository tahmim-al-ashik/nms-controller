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

    public $tries = 3;
    public $timeout = 180;

    public function __construct(public Router $router) {}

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
            if (($result['_lastInform'] ?? null) && strtotime($result['_lastInform']) > (time() - 300)) {
                $status = 'online';
            }

            $counters = GenieAcsService::extractCounters($result);
            $newBytesReceived = $counters['bytes_received'];
            $newBytesSent = $counters['bytes_sent'];
            $uptime = $counters['uptime'];
            $connectedClientsCount = GenieAcsService::getConnectedClientsCount($result);

            // ** START: CORRECTION **
            // Define the IP address variable before using it
            $ipAddress = 
                $get('WANDevice.1.WANConnectionDevice.1.WANPPPConnection.1.ExternalIPAddress') ??
                $get('WANDevice.1.WANConnectionDevice.1.WANIPConnection.1.ExternalIPAddress');
            // ** END: CORRECTION **

            $lastTelemetry = DB::table('router_telemetry')->where('router_id', $router->id)->latest('created_at')->first();
            $bytesReceivedDiff = 0;
            $bytesSentDiff = 0;

            if ($lastTelemetry) {
                $bytesReceivedDiff = ($newBytesReceived < $lastTelemetry->bytes_received) ? $newBytesReceived : ($newBytesReceived - $lastTelemetry->bytes_received);
                $bytesSentDiff = ($newBytesSent < $lastTelemetry->bytes_sent) ? $newBytesSent : ($newBytesSent - $lastTelemetry->bytes_sent);
            } else {
                $bytesReceivedDiff = $newBytesReceived;
                $bytesSentDiff = $newBytesSent;
            }
            
            $bytesReceivedDiff = max(0, $bytesReceivedDiff);
            $bytesSentDiff = max(0, $bytesSentDiff);

            DB::transaction(function () use ($router, $status, $get, $uptime, $newBytesReceived, $newBytesSent, $bytesReceivedDiff, $bytesSentDiff, $connectedClientsCount, $ipAddress) {
                DB::table('routers')->where('id', $router->id)->update([
                    'tr069_status' => $status,
                    'acs_product_class' => $get('_deviceId._ProductClass'),
                    'serial_number' => $get('_deviceId._SerialNumber') ?? $router->serial_number,
                    'software_version'  => $get('DeviceInfo.SoftwareVersion') ?? $router->software_version,
                    'hardware_version'  => $get('DeviceInfo.HardwareVersion') ?? $router->hardware_version,
                    'ipv4_address'      => $ipAddress ?? $router->ipv4_address, // Use the defined variable
                    'total_bytes_received' => DB::raw("total_bytes_received + $bytesReceivedDiff"),
                    'total_bytes_sent' => DB::raw("total_bytes_sent + $bytesSentDiff"),
                    'updated_at' => now(),
                ]);

                DB::table('router_telemetry')->insert([
                    'router_id' => $router->id,
                    'status' => $status,
                    'uptime_seconds' => (int)($uptime ?? 0),
                    'bytes_sent' => (int)$newBytesSent,
                    'bytes_received' => (int)$newBytesReceived,
                    'connected_clients' => (int)$connectedClientsCount,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            });
            
            if ($connectedClientsCount > 0) {
                $devicesData = [];
                for ($i = 1; $i <= $connectedClientsCount; $i++) {
                    if ($mac = $get("LANDevice.1.Hosts.Host.{$i}.MACAddress")) {
                        $devicesData[] = [
                            'router_id'   => $router->id,
                            'hostname'    => $get("LANDevice.1.Hosts.Host.{$i}.HostName"),
                            'mac_address' => $mac,
                            'ip_address'  => $get("LANDevice.1.Hosts.Host.{$i}.IPAddress"),
                            'last_seen_at'=> now(),
                        ];
                    }
                }
                if (!empty($devicesData)) {
                    DB::transaction(function () use ($router, $devicesData) {
                        DB::table('connected_devices')->where('router_id', $router->id)->delete();
                        DB::table('connected_devices')->insert($devicesData);
                    });
                }
            } else {
                DB::table('connected_devices')->where('router_id', $router->id)->delete();
            }

            Log::info("--- [FetchRouterDataJob] Successfully updated data for Router ID #{$router->id} ---");

        } catch (\Throwable $e) {
            Log::error("FetchRouterDataJob CRASHED for router ID #{$this->router->id}: {$e->getMessage()}", ['exception' => $e]);
            $this->updateRouterStatus($this->router->id, 'error');
            $this->fail($e);
        }
    }
    
    private function updateRouterStatus(int $routerId, string $status): void
    {
        Router::where('id', $routerId)->update(['tr069_status' => $status]);
    }
}