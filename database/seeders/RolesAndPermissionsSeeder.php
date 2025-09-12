<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Roles
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $userRole  = Role::firstOrCreate(['name' => 'user']);

        // Permissions
        $manageProducts = Permission::firstOrCreate(['name' => 'manage products']);
        $manageOrders   = Permission::firstOrCreate(['name' => 'manage orders']);
        $viewOrders     = Permission::firstOrCreate(['name' => 'view orders']);

        // Assign permissions to roles
        $adminRole->givePermissionTo([$manageProducts, $manageOrders, $viewOrders]);
        $userRole->givePermissionTo([$viewOrders]);

        // Assign roles to users
        $adminUser = User::where('email', 'admin@example.com')->first();
        $adminUser?->assignRole($adminRole);

        $regularUser = User::where('email', 'user@example.com')->first();
        $regularUser?->assignRole($userRole);
    }
}
