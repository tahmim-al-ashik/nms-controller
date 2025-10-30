<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('routers', function (Blueprint $table) {
            $table->id();

            // Relationships
            $table->foreignId('ministry_id')->constrained('ministries')->cascadeOnDelete(); // <-- CORRECTED
            $table->foreignId('manager_id')->comment('Project Manager User ID')->constrained('users')->cascadeOnDelete();
            $table->foreignId('creator_id')->comment('Project Admin User ID')->constrained('users')->cascadeOnDelete();

            // Router Details from form
            $table->string('mac_address')->unique();
            $table->string('gateway')->nullable();
            $table->string('subnet_mask')->nullable();
            $table->string('dns_primary')->nullable();
            $table->string('dns_secondary')->nullable();
            $table->string('ipv4_address')->nullable();
            $table->boolean('icmp_enabled')->default(true);
            $table->string('router_model')->nullable();

            // Other Info
            $table->integer('tj_box_quantity')->nullable();
            $table->text('tj_box_remarks')->nullable();
            $table->integer('patch_cord_quantity')->nullable();
            $table->text('patch_cord_remarks')->nullable();
            $table->text('other_remarks')->nullable();

            // For TR-069 Protocol Status
            $table->string('tr069_status')->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('routers');
    }
};
