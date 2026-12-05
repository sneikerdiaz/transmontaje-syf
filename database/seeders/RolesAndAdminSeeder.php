<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;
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

        Role::firstOrCreate(['name' => 'Administrador']);
        Role::firstOrCreate(['name' => 'Editor']);
        Role::firstOrCreate(['name' => 'Colaborador']);
        Role::firstOrCreate(['name' => 'Usuario']);

        $email = config('admin.email');
        $password = config('admin.password');

        if (! is_string($email) || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Define ADMIN_EMAIL con un correo válido antes de ejecutar RolesAndAdminSeeder.');
        }

        if (! is_string($password) || mb_strlen($password) < 12 || in_array($password, ['password', 'cambia_esto'], true)) {
            throw new RuntimeException('Define ADMIN_PASSWORD con una contraseña de al menos 12 caracteres (no "password" ni "cambia_esto").');
        }

        $admin = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => config('admin.name', 'Administrador'),
                'password' => bcrypt($password),
            ]
        );

        $admin->syncRoles(['Administrador']);
    }
}
