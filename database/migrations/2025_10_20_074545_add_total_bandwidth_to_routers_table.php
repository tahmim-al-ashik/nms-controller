<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('routers', function (Blueprint $table) {
            $table->unsignedBigInteger('total_bytes_received')->default(0)->nullable(false)->after('is_active');
            $table->unsignedBigInteger('total_bytes_sent')->default(0)->nullable(false)->after('total_bytes_received');
        });
    }

    public function down(): void
    {
        Schema::table('routers', function (Blueprint $table) {
            $table->dropColumn(['total_bytes_received', 'total_bytes_sent']);
        });
    }
};