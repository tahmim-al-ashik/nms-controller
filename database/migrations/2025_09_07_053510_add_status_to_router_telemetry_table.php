<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('router_telemetry', function (Blueprint $table) {
            // Add the missing 'status' column
            if (!Schema::hasColumn('router_telemetry', 'status')) {
                $table->string('status')->default('unknown')->after('connected_clients');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('router_telemetry', function (Blueprint $table) {
            if (Schema::hasColumn('router_telemetry', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};