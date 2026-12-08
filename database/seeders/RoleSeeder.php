<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $cuentas = [
            ['name' => 'Admin General',           'email' => 'admin@despanic.com',      'role' => 'Administrador General'],
            ['name' => 'Encargado de Recepción',  'email' => 'recepcion@despanic.com',  'role' => 'Encargado Recepcion'],
            ['name' => 'Encargado de Pilones',    'email' => 'pilones@despanic.com',    'role' => 'Encargado Pilones'],
            ['name' => 'Encargado de Despalillo', 'email' => 'despalillo@despanic.com', 'role' => 'Encargado Despalillo'],
            ['name' => 'Encargado de Secadero',   'email' => 'secadero@despanic.com',   'role' => 'Encargado Secadero'],
            ['name' => 'Encargado de Pacas',      'email' => 'pacas@despanic.com',      'role' => 'Encargado Pacas'],
        ];

        foreach ($cuentas as $datos) {
            $rol = Role::firstOrCreate([
                'name'       => $datos['role'],
                'guard_name' => 'web',
            ]);

            $usuario = User::updateOrCreate(
                ['email' => $datos['email']],
                [
                    'name'              => $datos['name'],
                    'password'          => Hash::make('password123'),
                    'email_verified_at' => now(),
                ]
            );

            $usuario->syncRoles([$rol]);
        }
    }
}
