<?php

namespace App\Console\Commands;

use App\Models\Router;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AcsSync extends Command
{
    protected $signature = 'acs:sync';
    protected $description = 'Performs a bulk sync from GenieACS to the local DB, updating genieacs_id and serial_number.';

    private function normalizeMac(?string $mac): ?string
    {
        if (!$mac) return null;
        return strtolower(str_replace(['-', ':'], '', trim($mac)));
    }

    public function handle()
    {
        $this->info("Starting master router sync from GenieACS...");
        $apiUrl = rtrim(config('genieacs.api_url', ''), '/');
        if (!$apiUrl) {
            $this->error('GenieACS API URL not configured.');
            return 1;
        }

        $this->info("Loading local routers that need syncing...");
        $routerLookupMap = Router::whereNull('genieacs_id')->get()->keyBy(fn($r) => $this->normalizeMac($r->mac_address));
        if ($routerLookupMap->isEmpty()) {
            $this->info("✓ All routers are already synced.");
            return 0;
        }
        $this->info("Found " . $routerLookupMap->count() . " routers to sync.");

        $this->info("Downloading lightweight device list from ACS (this may take a few minutes)...");
        $projection = [
            '_id' => 1,
            '_deviceId._SerialNumber' => 1,
            'InternetGatewayDevice.WANDevice' => 1,
            'InternetGatewayDevice.LANDevice' => 1,
        ];
        $url = "{$apiUrl}/devices?projection=" . urlencode(json_encode($projection));

        try {
            $response = Http::timeout(300)->get($url);
        } catch (\Exception $e) {
            $this->error("Failed to connect to GenieACS API: " . $e->getMessage());
            return 1;
        }

        if (!$response->successful()) {
            $this->error("Failed to fetch device list from GenieACS. Status: {$response->status()}");
            return 1;
        }

        $this->info("Download complete. Processing " . count($response->json()) . " ACS devices...");
        $progressBar = $this->output->createProgressBar(count($response->json()));
        $progressBar->start();

        $updatedCount = 0;

        foreach ($response->json() as $device) {
            if (!is_array($device) || empty($device['_id'])) {
                $progressBar->advance();
                continue;
            }

            $iterator = new \RecursiveIteratorIterator(new \RecursiveArrayIterator($device));
            foreach ($iterator as $key => $value) {
                if ($key === '_value' && is_string($value) && preg_match('/^([0-9A-Fa-f]{2}[:-]){5}[0-9A-Fa-f]{2}$/i', $value)) {
                    $normalizedAcsMac = $this->normalizeMac($value);
                    if ($routerLookupMap->has($normalizedAcsMac)) {
                        $localRouter = $routerLookupMap->get($normalizedAcsMac);
                        $localRouter->update([
                            'genieacs_id' => $device['_id'],
                            'serial_number' => $device['_deviceId']['_SerialNumber'] ?? $localRouter->serial_number,
                        ]);
                        $updatedCount++;
                        $routerLookupMap->forget($normalizedAcsMac);
                        break; // Found a match, no need to check other MACs in this device
                    }
                }
            }
            $progressBar->advance();
        }

        $progressBar->finish();
        $this->line("\n\nMaster Sync Complete!");
        $this->info("Successfully synced: {$updatedCount} routers.");

        $notFoundCount = $routerLookupMap->count();
        if ($notFoundCount > 0) {
            $this->warn("Could not find a match on the ACS for {$notFoundCount} local routers:");
            foreach($routerLookupMap as $unfoundRouter) {
                $this->line("  - Router ID #{$unfoundRouter->id} (MAC: <fg=red>{$unfoundRouter->mac_address}</>)");
            }
            $this->comment("\nPlease verify the MAC addresses for the routers listed above are correct.");
        }

        return 0;
    }
}