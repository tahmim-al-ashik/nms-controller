<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // Drop the old table if it exists to recreate it cleanly
        Schema::dropIfExists('router_telemetry');

        // Recreate the table with the correct schema
        Schema::create('router_telemetry', function (Blueprint $table) {
            $table->id();
            $table->foreignId('router_id')->constrained('routers')->cascadeOnDelete();
            $table->unsignedBigInteger('bytes_sent')->default(0);
            $table->unsignedBigInteger('bytes_received')->default(0);
            $table->unsignedInteger('uptime_seconds')->default(0);
            $table->unsignedInteger('connected_clients')->default(0);
            $table->string('status')->default('unknown');
            $table->timestamps(); // This correctly adds both created_at and updated_at
        });
    }

    public function down(): void {
        // To make this reversible, you would recreate the old schema
        Schema::dropIfExists('router_telemetry');
    }
};