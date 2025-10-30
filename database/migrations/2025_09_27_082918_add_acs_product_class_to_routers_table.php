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
        Schema::table('routers', function (Blueprint $table) {
            // This adds the new column to store the model name from GenieACS
            $table->string('acs_product_class')->nullable()->after('router_model');
        });
    }

    public function down(): void
    {
        Schema::table('routers', function (Blueprint $table) {
            $table->dropColumn('acs_product_class');
        });
    }
};
