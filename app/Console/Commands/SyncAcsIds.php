<?php

namespace App\Console\Commands;

use App\Models\Router;
use App\Services\GenieAcsService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SyncAcsIds extends Command
{
    protected $signature = 'acs:sync-ids';
    protected $description = 'Scans all local routers without a genieacs_id and tries to find their match in the ACS using multiple fast queries.';

    public function handle(GenieAcsService $acs)
    {
        $this->info("Starting sync process for routers missing a GenieACS ID...");

        $routersToSync = Router::whereNull('genieacs_id')->get();
        if ($routersToSync->isEmpty()) {
            $this->info("✓ All routers already have a GenieACS ID. Nothing to do.");
            return 0;
        }

        $this->info("Found " . $routersToSync->count() . " routers to sync.");
        $progressBar = $this->output->createProgressBar($routersToSync->count());
        $progressBar->start();

        $syncedCount = 0;
        $failedCount = 0;

        foreach ($routersToSync as $router) {
            $foundDevice = $this->findDeviceWithFastQueries($acs, $router);

            if ($foundDevice && !empty($foundDevice['_id'])) {
                $router->update(['genieacs_id' => $foundDevice['_id']]);
                $syncedCount++;
            } else {
                Log::error("[SyncAcsIds] FAILED to find a match for Router ID #{$router->id} (MAC: {$router->mac_address}, Serial: {$router->serial_number}). Please verify this data in the ACS.");
                $failedCount++;
            }
            $progressBar->advance();
        }

        $progressBar->finish();
        $this->line("\n");

        $this->info("Sync complete!");
        $this->info("Successfully synced: {$syncedCount}");
        $this->error("Failed to find: {$failedCount}");
        if ($failedCount > 0) {
            $this->comment("Please check your log file for a list of routers that could not be found and verify their data.");
        }
        return 0;
    }

    /**
     * Tries multiple fast query methods to find a device without downloading the entire device list.
     */
    private function findDeviceWithFastQueries(GenieAcsService $acs, Router $router): ?array
    {
        // Attempt 1: Query by Serial Number (most reliable)
        if ($router->serial_number) {
            $device = $acs->getSingleDeviceData(null, ['_deviceId._SerialNumber' => $router->serial_number]);
            if ($device) return $device;
        }

        // Attempt 2: Query by MAC address in various common locations
        if ($router->mac_address) {
            // A comprehensive list of common paths where a MAC address can be found
            $macPaths = [
                'InternetGatewayDevice.WANDevice.1.WANConnectionDevice.1.WANIPConnection.1.MACAddress._value',
                'InternetGatewayDevice.WANDevice.1.WANConnectionDevice.1.WANPPPConnection.1.MACAddress._value',
                'InternetGatewayDevice.LANDevice.1.LANEthernetInterfaceConfig.1.MACAddress._value',
                'InternetGatewayDevice.LANDevice.1.WLANConfiguration.1.MACAddress._value',
                'InternetGatewayDevice.DeviceInfo.X_TP_MACAddress._value', // Vendor-specific example
            ];

            foreach ($macPaths as $path) {
                // Important: GenieACS queries on `_value` fields require the exact path
                $device = $acs->getSingleDeviceData(null, [$path => $router->mac_address]);
                if ($device) return $device;
            }

            // Attempt 3: Query if the MAC address is part of the main Device ID
            $macForRegex = str_replace([':', '-'], '', $router->mac_address);
            $device = $acs->getSingleDeviceData(null, ['_id' => ['$regex' => $macForRegex, '$options' => 'i']]);
            if ($device) return $device;
        }
        
        return null;
    }
}