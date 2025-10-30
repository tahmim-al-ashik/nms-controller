<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class SyncRoutersFromAcs extends Command
{
        protected $signature = 'acs:find-device {mac : The MAC address of the device to find}';
        protected $description = 'Performs a deep scan of the entire GenieACS device list to find a specific device\'s ID and Serial Number.';

        private function normalizeMac(?string $mac): ?string
        {
            if (!$mac) return null;
            return strtolower(str_replace(['-', ':'], '', trim($mac)));
        }

        public function handle()
        {
            $macToFind = $this->argument('mac');
            $this->info("Starting deep scan for MAC address: {$macToFind}...");

            $apiUrl = rtrim(config('genieacs.api_url', ''), '/');
            if (!$apiUrl) {
                $this->error('GenieACS API URL is not configured in your .env file.');
                return 1;
            }

            $this->info("Downloading full device list from ACS (this may take several minutes)...");
            
            try {
                // Use a very long timeout to ensure the large download completes.
                $response = Http::timeout(300)->get("{$apiUrl}/devices");
            } catch (\Exception $e) {
                $this->error("Failed to connect to GenieACS API: " . $e->getMessage());
                return 1;
            }

            if (!$response->successful()) {
                $this->error("Failed to fetch device list from GenieACS. Status: {$response->status()}");
                return 1;
            }
            
            $this->info("Download complete. Searching for MAC address...");
            $devices = $response->json();
            $normalizedTargetMac = $this->normalizeMac($macToFind);
            
            foreach ($devices as $device) {
                if (!is_array($device)) continue;

                $iterator = new \RecursiveIteratorIterator(new \RecursiveArrayIterator($device));
                foreach ($iterator as $key => $value) {
                    if ($key === '_value' && is_string($value)) {
                        if ($this->normalizeMac($value) === $normalizedTargetMac) {
                            $deviceId = $device['_id'] ?? 'N/A';
                            $serialNumber = $device['_deviceId']['_SerialNumber'] ?? 'N/A';

                            $this->info("✓ Match Found!");
                            $this->line("--------------------------------------------------");
                            $this->line("Please update your 'routers' table with this info:");
                            $this->line("  For MAC Address:   <fg=yellow>{$macToFind}</>");
                            $this->line("  GenieACS ID (_id): <fg=cyan>{$deviceId}</>");
                            $this->line("  Serial Number:     <fg=cyan>{$serialNumber}</>");
                            $this->line("--------------------------------------------------");
                            return 0;
                        }
                    }
                }
            }

            $this->error("X No match found. The MAC address '{$macToFind}' does not exist in any device on the ACS server.");
            return 1;
        }
}
