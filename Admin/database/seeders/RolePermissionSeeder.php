<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Permissions
        $permissions = [
            ['name' => 'View Dashboard', 'slug' => 'view-dashboard', 'description' => 'Can view the dashboard'],
            ['name' => 'Manage Employees', 'slug' => 'manage-employees', 'description' => 'Can create, edit, and delete employees'],
            ['name' => 'View Employees', 'slug' => 'view-employees', 'description' => 'Can view employee list'],
            ['name' => 'Manage Roles', 'slug' => 'manage-roles', 'description' => 'Can create, edit, and delete roles'],
            ['name' => 'Manage Permissions', 'slug' => 'manage-permissions', 'description' => 'Can assign permissions to roles'],
            ['name' => 'View Reports', 'slug' => 'view-reports', 'description' => 'Can view reports'],
            ['name' => 'Manage Settings', 'slug' => 'manage-settings', 'description' => 'Can manage system settings'],
        ];

        foreach ($permissions as $permission) {
            Permission::create($permission);
        }

        // Create Roles
        $adminRole = Role::create([
            'name' => 'Admin',
            'slug' => 'admin',
            'description' => 'Full system access',
        ]);

        $managerRole = Role::create([
            'name' => 'Manager',
            'slug' => 'manager',
            'description' => 'Can manage employees and view reports',
        ]);

        $employeeRole = Role::create([
            'name' => 'Employee',
            'slug' => 'employee',
            'description' => 'Basic employee access',
        ]);

        // Assign all permissions to Admin
        $adminRole->permissions()->attach(Permission::all()->pluck('id'));

        // Assign specific permissions to Manager
        $managerRole->permissions()->attach(Permission::whereIn('slug', [
            'view-dashboard',
            'manage-employees',
            'view-employees',
            'view-reports',
        ])->pluck('id'));

        // Assign basic permissions to Employee
        $employeeRole->permissions()->attach(Permission::whereIn('slug', [
            'view-dashboard',
            'view-employees',
        ])->pluck('id'));
    }
}
