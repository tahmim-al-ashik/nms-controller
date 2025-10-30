<?php
//SuperAdminSeeder
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure the role exists (guard_name=web)
        $role = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);

        // Create or update default Super Admin
        $user = User::updateOrCreate(
            // If you prefer 'auth_id', change this match key accordingly
            ['username' => 'admin'],
            [
                'name' => 'Super Admin',
                'email' => 'admin@example.com',

                'password' => Hash::make('secure123'), // change after first login
                  'password_plain' => 'secure123',
                'is_active' => true,
            ]
        );

        if (!$user->hasRole('super_admin')) {
            $user->assignRole('super_admin');
        }
    }
}
