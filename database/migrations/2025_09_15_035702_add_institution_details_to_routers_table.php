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
             // Institute Info
            $table->string('institution_name')->nullable()->after('id');
            $table->string('internet_id')->nullable()->after('institution_name');
            $table->string('connection_code')->nullable()->after('internet_id');
            $table->string('edc_book_sl_no')->nullable()->after('connection_code');
            $table->string('pop_code')->nullable()->after('edc_book_sl_no');
            $table->boolean('has_electricity')->default(true)->after('pop_code');
            $table->string('emis_code')->nullable()->after('has_electricity');
            
            // Contact Person Info
            $table->string('head_name')->nullable()->after('emis_code');
            $table->string('head_mobile')->nullable()->after('head_name');
            $table->string('assistant_name')->nullable()->after('head_mobile');
            $table->string('assistant_mobile')->nullable()->after('assistant_name');

            // Address Info
            $table->string('division')->nullable()->after('assistant_mobile');
            $table->string('district')->nullable()->after('division');
            $table->string('upazila')->nullable()->after('district');
            $table->string('union')->nullable()->after('upazila');
            $table->string('village')->nullable()->after('union');
            $table->string('address_direction')->nullable()->after('village');
            $table->decimal('latitude', 10, 8)->nullable()->after('address_direction');
            $table->decimal('longitude', 11, 8)->nullable()->after('latitude');
            
            // Comments (from last section of form)
            $table->text('comments')->nullable()->after('other_remarks');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('routers', function (Blueprint $table) {
            //
        });
    }
};
