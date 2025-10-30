<?php
//MinistrySeeder::
namespace Database\Seeders;

use App\Models\Ministry;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MinistrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

     public function run(): void
    {
        $names = [
          'Primary Education',
          'Sec & Higher Edu',
          'Health Service',
          'Madrasa Education',
          'Social Services',
          'Land Reform Board',
          'Diabetic Association',
          'National University',
          'Technical Education',
          'Ministry of Law',
          'Govt. Organization',
        ];
        foreach ($names as $n) {
            Ministry::firstOrCreate(['name' => $n]); // This now works correctly
        }
    }

}
