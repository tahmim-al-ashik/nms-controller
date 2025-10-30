<?php

namespace App\Console\Commands;

use App\Jobs\FetchRouterDataJob;
use App\Models\Router;
use Illuminate\Console\Command;

class PollAcsDevices extends Command
{
    protected $signature = 'acs:poll-all';
    protected $description = 'Dispatches a FetchRouterDataJob for every active router in the system.';

    public function handle()
    {
        $this->info("Starting to queue refresh jobs for all active routers...");

        // We only want to poll routers that have been activated.
        $routersToPoll = Router::where('is_active', true)->get();

        if ($routersToPoll->isEmpty()) {
            $this->info("No active routers to poll. Exiting.");
            return 0;
        }

        $this->info("Found " . $routersToPoll->count() . " active routers to poll.");
        $progressBar = $this->output->createProgressBar($routersToPoll->count());
        $progressBar->start();

        foreach ($routersToPoll as $router) {
            FetchRouterDataJob::dispatch($router);
            $progressBar->advance();
        }

        $progressBar->finish();
        $this->line("\n"); // Newline after progress bar
        $this->info("✓ All jobs have been dispatched to the queue.");
        return 0;
    }
}