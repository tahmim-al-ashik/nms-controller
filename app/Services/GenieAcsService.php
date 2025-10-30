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

private const BYTE_SENT_PATHS = [
    // TR-098
    'WANDevice.1.WANCommonInterfaceConfig.TotalBytesSent',
    'WANDevice.1.WANConnectionDevice.1.WANPPPConnection.1.Stats.TotalBytesSent',
    'WANDevice.1.WANConnectionDevice.1.WANIPConnection.1.Stats.TotalBytesSent',
    // TR-181 (common on newer firmwares)
    'IP.Interface.1.Stats.BytesSent',
    'IP.Interface.2.Stats.BytesSent',
];

private const BYTE_RECV_PATHS = [
    // TR-098
    'WANDevice.1.WANCommonInterfaceConfig.TotalBytesReceived',
    'WANDevice.1.WANConnectionDevice.1.WANPPPConnection.1.Stats.TotalBytesReceived',
    'WANDevice.1.WANConnectionDevice.1.WANIPConnection.1.Stats.TotalBytesReceived',
    // TR-181
    'IP.Interface.1.Stats.BytesReceived',
    'IP.Interface.2.Stats.BytesReceived',
];

private const UPTIME_PATHS = [
    // Most reliable
    'DeviceInfo.UpTime',
    // Fallbacks
    'WANDevice.1.WANConnectionDevice.1.WANPPPConnection.1.Uptime',
    'WANDevice.1.WANConnectionDevice.1.WANIPConnection.1.Uptime',
];

/**
 * First non-null param among a list of paths.
 */
public static function firstNonNull(?array $tree, array $paths): mixed
{
    foreach ($paths as $p) {
        $v = self::getParam($tree, $p);
        if ($v !== null && $v !== '') return $v;
    }
    return null;
}

public static function extractCounters(array $device): array
{
    $get = fn($p) => self::getParam($device, $p);

    // Try a custom aggregator if you push these via provision script
    $rx = $get('X_EDCPanel.BytesReceived');
    $tx = $get('X_EDCPanel.BytesSent');

    // TR-098 fast-moving PPP counters first
    if ($rx === null && $tx === null) {
        $rx = $get('WANDevice.1.WANConnectionDevice.1.WANPPPConnection.1.Stats.EthernetBytesReceived');
        $tx = $get('WANDevice.1.WANConnectionDevice.1.WANPPPConnection.1.Stats.EthernetBytesSent');
    }

    // TR-098 WAN totals
    if ($rx === null && $tx === null) {
        $rx = $get('WANDevice.1.WANCommonInterfaceConfig.TotalBytesReceived');
        $tx = $get('WANDevice.1.WANCommonInterfaceConfig.TotalBytesSent');
    }

    // TR-181: scan IP.Interface.* for the most active interface (likely WAN)
    if ($rx === null && $tx === null) {
        $best = null; $bestSum = -1;
        for ($i = 1; $i <= 8; $i++) {
            $ri = $get("IP.Interface.$i.Stats.BytesReceived");
            $ti = $get("IP.Interface.$i.Stats.BytesSent");
            if ($ri !== null || $ti !== null) {
                $sum = (int)($ri ?? 0) + (int)($ti ?? 0);
                if ($sum > $bestSum) {
                    $best = ['rx' => (int)($ri ?? 0), 'tx' => (int)($ti ?? 0)];
                    $bestSum = $sum;
                }
            }
        }
        if ($best) {
            $rx = $best['rx'];
            $tx = $best['tx'];
        }
    }

    // LAN/WLAN totals final fallback (rarely ideal for WAN usage)
    if ($rx === null && $tx === null) {
        $rx = $get('LANDevice.1.LANEthernetInterfaceConfig.2.Stats.BytesReceived')
           ?: $get('LANDevice.1.WLANConfiguration.1.TotalBytesReceived')
           ?: $get('LANDevice.1.WLANConfiguration.2.TotalBytesReceived');

        $tx = $get('LANDevice.1.LANEthernetInterfaceConfig.2.Stats.BytesSent')
           ?: $get('LANDevice.1.WLANConfiguration.1.TotalBytesSent')
           ?: $get('LANDevice.1.WLANConfiguration.2.TotalBytesSent');
    }

    $uptime = $get('DeviceInfo.UpTime')
        ?? $get('WANDevice.1.WANConnectionDevice.1.WANPPPConnection.1.Uptime')
        ?? $get('WANDevice.1.WANConnectionDevice.1.WANIPConnection.1.Uptime')
        ?? 0;

    return [
        'bytes_received' => (int)($rx ?? 0),
        'bytes_sent'     => (int)($tx ?? 0),
        '_lastInform'    => $device['_lastInform'] ?? null,
        'uptime'         => (int)$uptime,
    ];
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
        // 1) Prefer Serial Number
        if ($router->serial_number) {
            $devices = $this->findDevicesByQuery(['_deviceId._SerialNumber' => $router->serial_number]);
            if (!empty($devices)) {
                return $this->processFoundDevices($devices, $router);
            }
        }

        // 2) Fallback: MAC address across common paths (lowercase, colon-separated)
        if ($router->mac_address) {
            $apiFormattedMac = strtolower(str_replace('-', ':', $router->mac_address));
            Log::warning("[GenieACS] Could not find by Serial for Router #{$router->id}, trying by MAC: {$apiFormattedMac}");

           $macPaths = [
    // TR-098 (existing)
    'InternetGatewayDevice.WANDevice.1.WANConnectionDevice.1.WANPPPConnection.1.MACAddress._value',
    'InternetGatewayDevice.WANDevice.1.WANConnectionDevice.1.WANIPConnection.1.MACAddress._value',
    'InternetGatewayDevice.LANDevice.1.LANEthernetInterfaceConfig.1.MACAddress._value',
    'InternetGatewayDevice.LANDevice.1.WLANConfiguration.1.MACAddress._value',

    // TR-181 (additional guesses across common interfaces)
    'Device.Ethernet.Interface.1.MACAddress._value',
    'Device.Ethernet.Interface.2.MACAddress._value',
    'Device.WiFi.Radio.1.MACAddress._value',
    'Device.WiFi.Radio.2.MACAddress._value',
    'Device.WiFi.SSID.1.MACAddress._value',
    'Device.WiFi.SSID.2.MACAddress._value',
];


            foreach ($macPaths as $path) {
                Log::info("[GenieACS] Trying MAC path for Router #{$router->id}: {$path}");
                $devices = $this->findDevicesByQuery([$path => $apiFormattedMac]);
                if (!empty($devices)) {
                    return $this->processFoundDevices($devices, $router);
                }
            }
        }

        Log::error("[GenieACS] Exhaustive search failed for Router #{$router->id}. No device found for SN '{$router->serial_number}' or MAC '{$router->mac_address}'.");
        return null;
    }

    private function processFoundDevices(array $devices, Router $router): ?array
    {
        if (count($devices) > 1) {
            usort($devices, fn ($a, $b) => strtotime($b['_lastInform'] ?? 0) <=> strtotime($a['_lastInform'] ?? 0));
        }

        $activeDevice      = $devices[0];
        $activeDeviceId    = $activeDevice['_id'];
        $activeSerial      = $activeDevice['_deviceId']['_SerialNumber'] ?? null;

        if ($router->genieacs_id !== $activeDeviceId || ($activeSerial && $router->serial_number !== $activeSerial)) {
            $router->update([
                'genieacs_id'    => $activeDeviceId,
                'serial_number'  => $activeSerial ?? $router->serial_number,
            ]);
        }

        return $activeDevice;
    }


   public function triggerRefresh(string $deviceId, ?array $device = null): bool
{
    if (!$deviceId) return false;

    // Prefer to decide from the actual device tree we already fetched
    $roots = [];
    if ($device) {
        if (isset($device['Device'])) $roots[] = 'Device.';
        if (isset($device['InternetGatewayDevice'])) $roots[] = 'InternetGatewayDevice.';
    }
    // Fallback: try both, TR-181 first
    if (!$roots) $roots = ['Device.', 'InternetGatewayDevice.'];

    foreach ($roots as $root) {
        $task = ['name' => 'refreshObject', 'objectName' => $root];
        $resp = \Http::asJson()->timeout(10)
            ->post("{$this->apiUrl}/devices/{$deviceId}/tasks?connection_request", $task);

        if ($resp->successful()) return true;

        \Log::warning("[GenieACS] refreshObject failed for {$deviceId} using root {$root}: ".
                      "{$resp->status()} {$resp->body()}");
    }
    return false;
}

    // public function triggerRefresh(string $deviceId): bool
    // {
    //     if (!$deviceId) return false;
    //     $task = ['name' => 'refreshObject', 'objectName' => 'InternetGatewayDevice.'];
    //     $response = Http::asJson()->timeout(5)->post("{$this->apiUrl}/devices/{$deviceId}/tasks?connection_request", $task);
    //     return $response->successful();
    // }

    /**
     * Robust getter for values in the GenieACS device tree.
     * - For meta fields (paths starting with "_"), read directly.
     * - Otherwise, try both IGD and Device roots:
     *   InternetGatewayDevice.<path>._value  and  Device.<path>._value
     */
    public static function getParam(?array $tree, string $path)
    {
        if (is_null($tree) || !$path) return null;

        if (str_starts_with($path, '_')) {
            return Arr::get($tree, $path);
        }

        $tryPaths = [
            'InternetGatewayDevice.' . $path . '._value',
            'Device.' . $path . '._value',
        ];

        foreach ($tryPaths as $p) {
            $val = Arr::get($tree, $p);
            if ($val !== null && $val !== '') return $val;
        }

        return null;
    }

    public static function getConnectedClientsCount(?array $tree): int
    {
        if (is_null($tree)) return 0;

        $count = self::getParam($tree, 'LANDevice.1.Hosts.HostNumberOfEntries');
        if (!is_null($count)) return (int)$count;

        $hosts = Arr::get($tree, 'InternetGatewayDevice.LANDevice.1.Hosts.Host');
        $manualCount = 0;
        if (is_array($hosts)) {
            foreach (array_keys($hosts) as $key) {
                if (is_numeric($key)) $manualCount++;
            }
        }
        return $manualCount;
    }


    /**
     * Trigger a *targeted* task to refresh only the bandwidth counters.
     * This uses 'getParameterValues' which seems more reliable for counters
     * than 'refreshObject'.
     */
    // public function forceRefreshBandwidthCounters(string $deviceId): bool
    // {
    //     if (!$deviceId) return false;

    //     // These are all the possible counters we might read.
    //     // Let's ask the router to refresh all of them.
    //     $parameters = [
    //         // Preferred counters (TR-098)
    //         'InternetGatewayDevice.WANDevice.1.WANConnectionDevice.1.WANPPPConnection.1.Stats.EthernetBytesReceived',
    //         'InternetGatewayDevice.WANDevice.1.WANConnectionDevice.1.WANPPPConnection.1.Stats.EthernetBytesSent',
            
    //         // Main WAN fallback (TR-098)
    //         'InternetGatewayDevice.WANDevice.1.WANCommonInterfaceConfig.TotalBytesReceived',
    //         'InternetGatewayDevice.WANDevice.1.WANCommonInterfaceConfig.TotalBytesSent',

    //         // TR-181 Fallbacks
    //         'Device.IP.Interface.1.Stats.BytesReceived',
    //         'Device.IP.Interface.1.Stats.BytesSent',
    //         'Device.IP.Interface.2.Stats.BytesReceived',
    //         'Device.IP.Interface.2.Stats.BytesSent',

    //         // LAN/WLAN Fallbacks
    //         'InternetGatewayDevice.LANDevice.1.LANEthernetInterfaceConfig.2.Stats.BytesReceived',
    //         'InternetGatewayDevice.LANDevice.1.LANEthernetInterfaceConfig.2.Stats.BytesSent',
    //         'InternetGatewayDevice.LANDevice.1.WLANConfiguration.1.TotalBytesReceived',
    //         'InternetGatewayDevice.LANDevice.1.WLANConfiguration.1.TotalBytesSent',
    //     ];

    //     $task = [
    //         'name' => 'getParameterValues',
    //         'parameterNames' => $parameters,
    //     ];

    //     $url = "{$this->apiUrl}/devices/{$deviceId}/tasks?connection_request";

    //     try {
    //         $response = Http::timeout(10)->post($url, $task);
    //         if (!$response->successful()) {
    //             Log::error("[GenieACS] Failed to queue getParameterValues task for {$deviceId}. Status: " . $response->status());
    //             return false;
    //         }
    //         return true;
    //     } catch (\Exception $e) {
    //         Log::error("[GenieACS] Exception in forceRefreshBandwidthCounters for {$deviceId}: " . $e->getMessage());
    //         return false;
    //     }
    // }


 public function forceRefreshBandwidthCounters(string $deviceId, ?array $device = null): bool
{
    if (!$deviceId) return false;

    $is181 = $device && isset($device['Device']);
    $params = $is181
        ? [
            // TR-181
            'Device.IP.Interface.1.Stats.BytesReceived',
            'Device.IP.Interface.1.Stats.BytesSent',
            'Device.IP.Interface.2.Stats.BytesReceived',
            'Device.IP.Interface.2.Stats.BytesSent',
        ]
        : [
            // TR-098
            'InternetGatewayDevice.WANDevice.1.WANConnectionDevice.1.WANPPPConnection.1.Stats.EthernetBytesReceived',
            'InternetGatewayDevice.WANDevice.1.WANConnectionDevice.1.WANPPPConnection.1.Stats.EthernetBytesSent',
            'InternetGatewayDevice.WANDevice.1.WANCommonInterfaceConfig.TotalBytesReceived',
            'InternetGatewayDevice.WANDevice.1.WANCommonInterfaceConfig.TotalBytesSent',
        ];

    $task = ['name' => 'getParameterValues', 'parameterNames' => $params];
    $url  = "{$this->apiUrl}/devices/{$deviceId}/tasks?connection_request";

    try {
        $r = \Http::timeout(30)->post($url, $task);
        if ($r->successful()) return true;
        \Log::error("[GenieACS] getParameterValues failed for {$deviceId}: {$r->status()} {$r->body()}");
        return false;
    } catch (\Throwable $e) {
        \Log::error("[GenieACS] forceRefreshBandwidthCounters exception: ".$e->getMessage());
        return false;
    }
}


    public function forceRefreshSpecificParameters(string $deviceId, array $parameters): bool
    {
        if (!$deviceId || empty($parameters)) return false;

        $task = [
            'name'            => 'getParameterValues',
            'parameterNames'  => $parameters,
        ];

        $url = "{$this->apiUrl}/devices/{$deviceId}/tasks?connection_request";

        try {
            $response = Http::timeout(30)->post($url, $task);

            if ($response->successful()) {
                Log::info("[GenieACS] Successfully queued getParameterValues task for device {$deviceId}.");
                return true;
            }

            Log::error("[GenieACS] Failed to queue getParameterValues task for device {$deviceId}. Status: " . $response->status());
            return false;

        } catch (\Exception $e) {
            Log::error("[GenieACS] Exception during forceRefreshSpecificParameters for device {$deviceId}: " . $e->getMessage());
            return false;
        }
    }
}
