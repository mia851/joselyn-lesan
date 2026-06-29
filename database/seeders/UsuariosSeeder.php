<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuariosSeeder extends Seeder
{
    public function run(): void
    {
        // Administrador general de la tienda
        User::updateOrCreate(
            ['email' => 'admin@zapatillas.pe'],
            [
                'name' => 'Administrador',
                'telefono' => '999888777',
                'password' => Hash::make('admin123'),
                'es_admin' => true,
                'rol' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // Trabajadores internos (roles de la documentación)
        $staff = [
            ['email' => 'ventas@joselynlesan.pe', 'name' => 'Encargado de Ventas', 'rol' => 'ventas'],
            ['email' => 'atencion@joselynlesan.pe', 'name' => 'Atención al Cliente', 'rol' => 'atencion'],
            ['email' => 'inventario@joselynlesan.pe', 'name' => 'Encargado de Inventario', 'rol' => 'inventario'],
        ];
        foreach ($staff as $s) {
            User::updateOrCreate(['email' => $s['email']], [
                'name' => $s['name'],
                'telefono' => '900000000',
                'password' => Hash::make('staff123'),
                'es_admin' => true,
                'rol' => $s['rol'],
                'email_verified_at' => now(),
            ]);
        }

        // Cliente demo (normal)
        User::updateOrCreate(
            ['email' => 'cliente@demo.pe'],
            [
                'name' => 'Cliente Demo',
                'telefono' => '988777666',
                'password' => Hash::make('cliente123'),
                'es_admin' => false,
                'vip_level' => 0,
                'email_verified_at' => now(),
            ]
        );

        // Cliente VIP Nivel 3 demo (ve preventas y exclusivos)
        User::updateOrCreate(
            ['email' => 'vip@demo.pe'],
            [
                'name' => 'Cliente VIP',
                'telefono' => '977666555',
                'password' => Hash::make('vip123'),
                'es_admin' => false,
                'vip_level' => 3,
                'email_verified_at' => now(),
            ]
        );
    }
}
