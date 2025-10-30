<?php

namespace App\Services;

use App\Models\Router;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GenieAcsService
{
    protected string $apiUrl;

    public function __construct()
    {
        $this->apiUrl = rtrim(config('genieacs.api_url', ''), '/');
        if (!$this->apiUrl) {
            throw new \RuntimeException('GenieACS API URL not configured.');
        }
    }

    public function findDevicesByQuery(array $query): ?array
    {
        if (empty($query)) return null;
        $url = "{$this->apiUrl}/devices?query=" . urlencode(json_encode($query));
        try {
            $response = Http::timeout(20)->get($url);
            if (!$response->successful()) {
                Log::error("[GenieACS] Failed to get device data. URL: {$url}. Response: " . $response->body());
                return null;
            }
            $data = $response->json();
            return is_array($data) && !empty($data) ? $data : null;
        } catch (\Exception $e) {
            Log::error("[GenieACS] Connection Exception: " . $e->getMessage());
            return null;
        }
    }

    public function findActiveDeviceForRouter(Router $router): ?array
    {
    // Try Serial first
    if ($router->serial_number) {
        $devices = $this->findDevicesByQuery(['_deviceId._SerialNumber' => $router->serial_number]);
        if (!empty($devices)) {
            return $this->processFoundDevices($devices, $router);
        }
    }

    // Try MAC fallback
    if ($router->mac_address) {
        Log::warning("[GenieACS] Could not find by Serial for Router #{$router->id}, searching by MAC {$router->mac_address}");

        $macQueries = [
            ['InternetGatewayDevice.WANDevice.1.WANConnectionDevice.1.WANPPPConnection.1.MACAddress._value' => $router->mac_address],
            ['InternetGatewayDevice.WANDevice.1.WANConnectionDevice.1.WANIPConnection.1.MACAddress._value' => $router->mac_address],
        ];

        foreach ($macQueries as $query) {
            $devices = $this->findDevicesByQuery($query);
            if (!empty($devices)) {
                return $this->processFoundDevices($devices, $router);
            }
        }
    }

    // Last resort: scan all devices
    $allDevices = $this->findDevicesByQuery([]);
    if ($allDevices) {
        foreach ($allDevices as $dev) {
            $sn  = Arr::get($dev, '_deviceId._SerialNumber');
            $mac = Arr::get($dev, 'InternetGatewayDevice.LANDevice.1.WLANConfiguration.1.MACAddress._value');
            if ($sn === $router->serial_number || strcasecmp($mac, $router->mac_address) === 0) {
                return $this->processFoundDevices([$dev], $router);
            }
        }
    }

    Log::error("[GenieACS] Exhaustive search failed for Router #{$router->id}. No device found for SN '{$router->serial_number}' or MAC '{$router->mac_address}'.");
    return null;
}



    private function processFoundDevices(array $devices, Router $router): ?array
    {
        if (count($devices) > 1) {
            Log::warning("[GenieACS] Multiple devices found for Router #{$router->id}. Selecting the most recently active session.");
            usort($devices, fn ($a, $b) => strtotime($b['_lastInform'] ?? 0) <=> strtotime($a['_lastInform'] ?? 0));
        }

        $activeDevice = $devices[0];
        $activeDeviceId = $activeDevice['_id'];
        $activeSerialNumber = $activeDevice['_deviceId']['_SerialNumber'] ?? null;

        // Self-Healing Logic: Update local DB if data is stale or missing.
        if ($router->genieacs_id !== $activeDeviceId || ($activeSerialNumber && $router->serial_number !== $activeSerialNumber)) {
            Log::info("[GenieACS] Self-Healing: Updating data for Router #{$router->id}. New GenieID: {$activeDeviceId}, New SN: {$activeSerialNumber}");
            $router->update([
                'genieacs_id' => $activeDeviceId,
                'serial_number' => $activeSerialNumber ?? $router->serial_number
            ]);
        }
        
        return $activeDevice;
    }

    public function triggerRefresh(string $deviceId): bool
    {
        if (!$deviceId) return false;
        $task = ['name' => 'refreshObject', 'objectName' => 'InternetGatewayDevice.'];
        $response = Http::asJson()->timeout(5)->post("{$this->apiUrl}/devices/{$deviceId}/tasks?connection_request", $task);
        return $response->successful();
    }
    
    public static function getParam(?array $tree, string $path)
    {
        if (is_null($tree)) return null;
        if (str_starts_with($path, '_')) return Arr::get($tree, $path);
        $fullPath = 'InternetGatewayDevice.' . $path . '._value';
        return Arr::get($tree, $fullPath);
    }

public function getSingleDeviceData(string $deviceId): ?array
{
    if (!$deviceId) return null;

    try {
        $url = "{$this->apiUrl}/devices/{$deviceId}";
        $response = Http::timeout(15)->get($url);

        if (!$response->successful()) {
            Log::error("[GenieACS] Failed to fetch device. URL: {$url}. Status: {$response->status()}. Body: " . $response->body());
            return null;
        }

        return $response->json();
    } catch (\Throwable $e) {
        Log::error("[GenieACS] Exception fetching device {$deviceId}: " . $e->getMessage());
        return null;
    }
}


    
    public static function getConnectedClientsCount(?array $tree): int
    {
        if (is_null($tree)) return 0;
        
        $count = self::getParam($tree, 'LANDevice.1.Hosts.HostNumberOfEntries');
        if (!is_null($count)) {
            return (int)$count;
        }

        $hosts = Arr::get($tree, 'InternetGatewayDevice.LANDevice.1.Hosts.Host');
        $manualCount = 0;
        if (is_array($hosts)) {
            foreach (array_keys($hosts) as $key) {
                if (is_numeric($key)) {
                    $manualCount++;
                }
            }
        }
        return $manualCount;
    }


    public function forceRefreshSpecificParameters(string $deviceId, array $parameters): bool
    {
        if (!$deviceId || empty($parameters)) {
            return false;
        }

        $task = [
            'name' => 'getParameterValues',
            'parameterNames' => $parameters,
        ];

        $url = "{$this->apiUrl}/devices/{$deviceId}/tasks?connection_request";

        try {
            // Use a longer timeout as this can take time for the router to respond
            $response = Http::timeout(30)->post($url, $task);

            if ($response->successful()) {
                Log::info("[GenieACS] Successfully queued getParameterValues task for device {$deviceId}.");
                return true;
            } else {
                Log::error("[GenieACS] Failed to queue getParameterValues task for device {$deviceId}. Status: " . $response->status());
                return false;
            }
        } catch (\Exception $e) {
            Log::error("[GenieACS] Exception during forceRefreshSpecificParameters for device {$deviceId}: " . $e->getMessage());
            return false;
        }
    }
} 
