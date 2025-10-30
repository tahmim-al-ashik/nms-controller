<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('router_telemetry', function (Blueprint $table) {
            if (!Schema::hasColumn('router_telemetry', 'status')) {
                $table->string('status')->default('unknown')->after('connected_clients');
            }
            if (!Schema::hasColumn('router_telemetry', 'created_at')) {
                $table->timestamp('created_at')->nullable()->after('status');
            }
            if (!Schema::hasColumn('router_telemetry', 'updated_at')) {
                $table->timestamp('updated_at')->nullable()->after('created_at');
            }
        });
    }

    public function down(): void {
        // Optional: drop added columns (usually not needed)
        Schema::table('router_telemetry', function (Blueprint $table) {
            if (Schema::hasColumn('router_telemetry', 'updated_at')) $table->dropColumn('updated_at');
            if (Schema::hasColumn('router_telemetry', 'created_at')) $table->dropColumn('created_at');
            if (Schema::hasColumn('router_telemetry', 'status')) $table->dropColumn('status');
        });
    }
};
