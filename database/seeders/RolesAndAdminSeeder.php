<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndAdminSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'posts.viewAny',
            'posts.view',
            'posts.create',
            'posts.update',
            'posts.delete',
        ];

        foreach ($permissions as $permissionName) {
            Permission::firstOrCreate(['name' => $permissionName]);
        }

        $adminRole = Role::firstOrCreate(['name' => 'Administrador']);
        $editorRole = Role::firstOrCreate(['name' => 'Editor']);
        $collaboratorRole = Role::firstOrCreate(['name' => 'Colaborador']);
        Role::firstOrCreate(['name' => 'Usuario']);

        $adminRole->syncPermissions($permissions);
        $editorRole->syncPermissions([
            'posts.viewAny',
            'posts.view',
            'posts.create',
            'posts.update',
            'posts.delete',
        ]);
        $collaboratorRole->syncPermissions([
            'posts.viewAny',
            'posts.view',
            'posts.create',
        ]);

        $admin = User::updateOrCreate(
            ['email' => 'admin@constructora.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('password'),
            ]
        );

        $admin->syncRoles(['Administrador']);
    }
}
