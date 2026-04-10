<?php

namespace Database\Seeders;

use Carbon\Carbon;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use App\Enum\RolesEnum;
use App\Enum\GenericActionEnum;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Enum\UserSpecificActionEnum;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        /**
         * Generate roles & permissions
         */
        $superAdminRole = Role::create(['name' => RolesEnum::SuperAdmin->value]);
        $adminRole = Role::create(['name' => RolesEnum::Admin->value]);
        $userRole = Role::create(['name' => RolesEnum::User->value]);

        $models = ['user'];

        $permissions = [];

        foreach ($models as $model) {
            foreach (GenericActionEnum::cases() as $action) {
                $permissions[] = "{$action->value}_{$model}";
            }
        }

        foreach (UserSpecificActionEnum::cases() as $action) {
            $permissions[] = $action->value;
        }

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        $superAdminRole->syncPermissions($permissions);
        $adminRole->syncPermissions($permissions);
        $readPermissions = array_filter($permissions, fn($p) => str_starts_with($p, 'view_'));
        $userRole->syncPermissions($readPermissions);

        $superadmin = User::create([
            'username' => 'superadmin',
            'name' => 'Super Admin',
            'email' => 'superadmin@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => Carbon::now()
        ])->assignRole(RolesEnum::SuperAdmin);

        $admin = User::create([
            'username' => 'admin',
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => Carbon::now()
        ])->assignRole(RolesEnum::Admin);

        $user = User::create([
            'username' => 'User',
            'name' => 'user',
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => Carbon::now()
        ])->assignRole(RolesEnum::User);
    }
}
