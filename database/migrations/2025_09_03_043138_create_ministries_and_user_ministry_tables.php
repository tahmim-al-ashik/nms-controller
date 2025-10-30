<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    if (!Schema::hasTable('ministries')) {
      Schema::create('ministries', function (Blueprint $table) {
        $table->id();
        $table->string('name')->unique();
        $table->timestamps();
      });
    }

    if (!Schema::hasTable('user_ministry')) {
      Schema::create('user_ministry', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->foreignId('ministry_id')->constrained('ministries')->cascadeOnDelete();
        $table->unique(['user_id','ministry_id']);
        $table->timestamps();
      });
    }
  }

  public function down(): void {
    Schema::dropIfExists('user_ministry');
    Schema::dropIfExists('ministries');
  }
};
