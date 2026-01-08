<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[
           \Spatie\Permission\PermissionRegistrar::class

        ]->forgetCachedPermissions();

        // create permissions
        $arrayOfPermissionNames = [
            // Invoices
            'access invoices',
            'create invoices',
            'update invoices',
            'delete invoices',
            'update status',
            // Users
            'access users',
            'create users',
            'update users',
            'delete users',
        ];
        $permissions = collect($arrayOfPermissionNames)->map(function ($permission) {
            return ['name' => $permission, 'guard_name' => 'api'];
        });

        Permission::insert($permissions->toArray());

        // create role and give it permissions

         // Roles
        $admin = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'api',
        ]);

        $editor = Role::firstOrCreate([
            'name' => 'editor',
            'guard_name' => 'api',
        ]);
        // Assign roles to users in this case user id -> 1 & 2

         $admin->givePermissionTo(Permission::all());
         $editor->givePermissionTo([
            'access invoices',
            'create invoices',
            'update invoices',
        ]);

        // // Assign roles to users

        // if ($user = User::find(1)) {
        //     $user->assignRole('admin');
        // }

        // if ($user = User::find(2)) {
        //     $user->assignRole('editor');
        // }
    }
}
