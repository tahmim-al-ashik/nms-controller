<?php

namespace Database\Seeders;

use App\Models\Isp;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class IspSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $isps = [
            'BTCL',
            'Grameenphone',
            'Robi Axiata',
            'Banglalink',
            'Amber IT',
            'Link3 Technologies',
            'Carnival Internet',
        ];

        foreach ($isps as $ispName) {
            Isp::firstOrCreate(['name' => $ispName]);
        }
    }
}
