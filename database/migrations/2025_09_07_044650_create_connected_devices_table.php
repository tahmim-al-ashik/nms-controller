<?php

// in database/migrations/..._create_connected_devices_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('connected_devices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('router_id')->constrained()->cascadeOnDelete();
            $table->string('hostname')->nullable();
            $table->string('mac_address');
            $table->string('ip_address');
            $table->timestamp('last_seen_at');
        });
    }
    public function down(): void {
        Schema::dropIfExists('connected_devices');
    }
};