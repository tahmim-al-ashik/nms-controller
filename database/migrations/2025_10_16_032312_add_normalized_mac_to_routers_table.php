<?php

use App\Models\Router;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;


return new class extends Migration
{
    public function up(): void
    {
        Schema::table('routers', function (Blueprint $table) {
            $table->string('mac_address_normalized', 12)->nullable()->after('mac_address')->index();
        });


        // The data update logic is still correct, we just remove the console output.
        // This will run silently, which is normal for a migration.
        Router::chunk(200, function ($routers) {
            foreach ($routers as $router) {
                DB::table('routers')
                    ->where('id', $router->id)
                    ->update(['mac_address_normalized' => Router::normalizeMacAddress($router->mac_address)]);
            }
        });
    }


    public function down(): void
    {
        Schema::table('routers', function (Blueprint $table) {
            $table->dropColumn('mac_address_normalized');
        });
    }
};
