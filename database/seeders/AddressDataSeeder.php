<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AddressDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear tables before seeding to avoid duplicates
        DB::table('unions')->delete();
        DB::table('upazilas')->delete();
        DB::table('districts')->delete();
        DB::table('divisions')->delete();

        // Sample Data for Divisions
        DB::table('divisions')->insert([
            ['id' => 1, 'name' => 'Dhaka'],
            ['id' => 2, 'name' => 'Chittagong'],
            ['id' => 3, 'name' => 'Sylhet'],
        ]);

        // Sample Data for Districts
        DB::table('districts')->insert([
            // Dhaka Division
            ['id' => 1, 'division_id' => 1, 'name' => 'Dhaka'],
            ['id' => 2, 'division_id' => 1, 'name' => 'Gazipur'],
            // Chittagong Division
            ['id' => 3, 'division_id' => 2, 'name' => 'Comilla'],
            ['id' => 4, 'division_id' => 2, 'name' => 'Noakhali'],
             // Sylhet Division
            ['id' => 5, 'division_id' => 3, 'name' => 'Sylhet Sadar'],
        ]);

        // Sample Data for Upazilas
        DB::table('upazilas')->insert([
            // Dhaka District
            ['id' => 1, 'district_id' => 1, 'name' => 'Savar'],
            ['id' => 2, 'district_id' => 1, 'name' => 'Dhamrai'],
            // Gazipur District
            ['id' => 3, 'district_id' => 2, 'name' => 'Sreepur'],
            ['id' => 4, 'district_id' => 2, 'name' => 'Kaliakair'],
        ]);

        // Sample Data for Unions
        DB::table('unions')->insert([
            // Savar Upazila
            ['id' => 1, 'upazila_id' => 1, 'name' => 'Aminbazar'],
            ['id' => 2, 'upazila_id' => 1, 'name' => 'Tetuljhora'],
            // Sreepur Upazila
            ['id' => 3, 'upazila_id' => 3, 'name' => 'Telihati'],
            ['id' => 4, 'upazila_id' => 3, 'name' => 'Gazipur'],
        ]);
    }
}
