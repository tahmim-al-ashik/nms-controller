<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // --- 1. CLEAN UP PREVIOUS PERMISSIONS AND ROLES ---
        $this->command->info('Truncating User, Role and Permission tables...');
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('model_has_permissions')->truncate();
        DB::table('model_has_roles')->truncate();
        DB::table('role_has_permissions')->truncate();
        Permission::truncate();
        Role::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // --- 2. DEFINE PERMISSIONS WITH CONSISTENT NAMING ---
        $permissions = [
            'dashboard.view',
            'user.view.any', 'user.view', 'user.create', 'user.update', 'user.delete', 'user.activate', 'user.update.permissions',
            'router.view.any', 'router.view', 'router.update', 'router.refresh.data',
            'institution.view.any', 'institution.view', 'institution.create', 'institution.update', 'institution.delete',
            'report.view',
            'institution.bulk.add',
            'user.bulk.add', // <-- ADD THIS NEW PERMISSION
            'system.bulk_import', // <-- ADD THIS NEW PERMISSION
            'qc.view', 'qc.submit',
            'qos.view',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }
        $this->command->info('All permissions have been created.');

        // --- 3. CREATE ROLES ---
        Role::create(['name' => 'super_admin']);
        $adminRole = Role::create(['name' => 'admin']);
        $projectAdminRole = Role::create(['name' => 'project_admin']);
        $ministryAdminRole = Role::create(['name' => 'ministry_admin']);
        $projectManagerRole = Role::create(['name' => 'project_manager']);
        $ministryManagerRole = Role::create(['name' => 'ministry_manager']);
        $projectSupervisorRole = Role::create(['name' => 'project_supervisor']);
        $supervisorRole = Role::create(['name' => 'supervisor']);
        $this->command->info('All roles have been created.');

        // --- 4. ASSIGN PERMISSIONS TO ROLES ---
        $adminRole->givePermissionTo([
            'dashboard.view', 'user.view.any', 'user.view', 'user.create', 'user.update', 'user.delete', 'user.activate', 'user.update.permissions',
            'router.view.any', 'router.view', 'router.update', 'router.refresh.data', 'institution.view.any', 'institution.view',
            'institution.create', 'institution.update', 'institution.delete', 'report.view', 'qc.view', 'qos.view', 'institution.bulk.add','user.bulk.add',  'system.bulk_import', // <-- ADD PERMISSION TO ADMIN ROLE
        ]);



        $projectAdminRole->givePermissionTo([
            'dashboard.view',
            'user.view.any',
            'user.create',
            'user.update',
            'user.delete',
            'user.activate',
            'institution.view.any',
            'institution.create',
            'institution.update',
            'institution.delete',
            'report.view',
            'qos.view',
            'qc.view',
            'router.view.any' // <-- ADD THIS LINE
        ]);
        $ministryAdminRole->givePermissionTo([
            'dashboard.view',
            'user.view.any',        // To see/manage their Ministry Managers
            'user.create',          // To create Ministry Managers
            'user.update',          // To edit them
            'user.delete',          // To delete them
            'user.activate',        // To activate/suspend them
            'institution.view.any', // To see the Institutions menu and list
            'router.view.any',      // To see the Router, QoS, and QC lists
            'qos.view',             // To see the QoS page
            'qc.view',              // To see the QC page
            'report.view'
        ]);

        $ministryManagerRole->givePermissionTo([
            'dashboard.view',
            'institution.view.any', // Allows them to see the "Institutions" menu
            'router.view.any',      // Allows them to access the Router, QoS, and QC pages
            'qos.view',
            'qc.view'
        ]);

        $projectSupervisorRole->givePermissionTo([
            'dashboard.view',
            'institution.view.any', // This allows them to see the Institutions menu and list
             'user.view.any'
        ]);

        $projectManagerRole->givePermissionTo([
            'dashboard.view', 'router.view.any', 'router.view', 'institution.view.any', 'institution.view',
        ]);

        $supervisorRole->givePermissionTo([
            'dashboard.view',
            'institution.view.any', // Can view all institutions
            'qc.view',              // Can view QC pages
            'qc.submit',             // Can submit QC reports
            'router.view.any',
            'router.view',
        ]);

        $this->command->info('Permissions have been assigned to roles.');
    }
}
