<?php
//database seeder
namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
public function run(): void {
    $this->call([
          MinistrySeeder::class,
        PermissionSeeder::class,
        SuperAdminSeeder::class,
        IspSeeder::class,
        //  AddressDataSeeder::class,
         DivisionSeeder::class,
        DistrictSeeder::class,
            UpazilaSeeder::class,
         UnionSeeder::class,
     
         
    ]);
}
}
