<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('routers', function (Blueprint $table) {
            $table->string('serial_number')->nullable()->after('mac_address');
            $table->string('software_version')->nullable()->after('router_model');
            $table->string('hardware_version')->nullable()->after('software_version');
            $table->string('ssid')->nullable()->after('hardware_version');
            $table->string('tr069_username')->nullable()->after('ssid');
            $table->string('oui')->nullable()->after('tr069_username');
            $table->integer('warranty_period_months')->default(12)->after('other_remarks');
            $table->timestamp('activation_date')->nullable()->after('warranty_period_months');
        });
    }
    public function down(): void {
        Schema::table('routers', function (Blueprint $table) {
            $table->dropColumn(['serial_number', 'software_version', 'hardware_version', 'ssid', 'tr069_username', 'oui', 'warranty_period_months', 'activation_date']);
        });
    }
};