<?php

namespace Database\Seeders;

use Carbon\Carbon;
use App\Models\User;
use App\Enum\RolesEnum;
use App\Enum\GenericActionEnum;
use App\Enum\UserSpecificActionEnum;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $superAdminRole = Role::create(['name' => RolesEnum::SuperAdmin->value]);
        $adminRole      = Role::create(['name' => RolesEnum::Admin->value]);
        $userRole       = Role::create(['name' => RolesEnum::User->value]);

        // ── Original user permissions ─────────────────────
        $userModels = ['user'];
        $permissions = [];

        foreach ($userModels as $model) {
            foreach (GenericActionEnum::cases() as $action) {
                $permissions[] = "{$action->value}_{$model}";
            }
        }

        foreach (UserSpecificActionEnum::cases() as $action) {
            $permissions[] = $action->value;
        }

        // ── CMS permissions ────────────────────────────────
        $cmsModels = ['post', 'category', 'tag', 'media'];

        foreach ($cmsModels as $model) {
            foreach (GenericActionEnum::cases() as $action) {
                $permissions[] = "{$action->value}_{$model}";
            }
        }

        // Extra granular post/media ownership permissions
        $permissions[] = 'edit_any_post';
        $permissions[] = 'delete_any_post';
        $permissions[] = 'edit_any_media';
        $permissions[] = 'delete_any_media';

        // Site settings permission
        $permissions[] = 'manage_site_settings';

        // Create all permissions
        foreach (array_unique($permissions) as $permission) {
            Permission::create(['name' => $permission]);
        }

        // ── Role assignments ───────────────────────────────
        $superAdminRole->syncPermissions($permissions);

        // Admin gets all CMS permissions + user view
        $adminPerms = array_filter($permissions, fn ($p) =>
            ! str_contains($p, '_user') ||
            str_starts_with($p, 'view_user')
        );
        $adminRole->syncPermissions($adminPerms);

        // User role: read-only
        $readPermissions = array_filter($permissions, fn ($p) => str_starts_with($p, 'view_'));
        $userRole->syncPermissions($readPermissions);

        // ── Seed users ─────────────────────────────────────
        User::create([
            'username'          => 'superadmin',
            'name'              => 'Super Admin',
            'email'             => 'superadmin@example.com',
            'password'          => Hash::make('password'),
            'email_verified_at' => Carbon::now(),
        ])->assignRole(RolesEnum::SuperAdmin);

        User::create([
            'username'          => 'admin',
            'name'              => 'Admin',
            'email'             => 'admin@example.com',
            'password'          => Hash::make('password'),
            'email_verified_at' => Carbon::now(),
        ])->assignRole(RolesEnum::Admin);

        User::create([
            'username'          => 'user',
            'name'              => 'User',
            'email'             => 'user@example.com',
            'password'          => Hash::make('password'),
            'email_verified_at' => Carbon::now(),
        ])->assignRole(RolesEnum::User);

        // ── Seed default site settings ─────────────────────
        $this->call(SiteSettingSeeder::class);
    }
}
