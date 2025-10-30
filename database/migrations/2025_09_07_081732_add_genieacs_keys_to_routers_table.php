<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('routers', function (Blueprint $table) {
            // Store the unique ID from GenieACS for fast lookups
            $table->string('genieacs_id')->nullable()->unique()->after('id');
        });
    }
    public function down(): void {
        Schema::table('routers', function (Blueprint $table) {
            $table->dropColumn('genieacs_id');
        });
    }
};
