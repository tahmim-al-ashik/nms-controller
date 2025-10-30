<?php

// <timestamp>_add_isp_id_to_users_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'isp_id')) {
                // Add the column after 'id', can be placed anywhere
                $table->foreignId('isp_id')
                      ->nullable()
                      ->after('id')
                      ->constrained('isps')
                      ->onUpdate('cascade')
                      ->onDelete('set null'); // Or cascade, depending on your needs
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'isp_id')) {
                $table->dropForeign(['isp_id']);
                $table->dropColumn('isp_id');
            }
        });
    }
};
