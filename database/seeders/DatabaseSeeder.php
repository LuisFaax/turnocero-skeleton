<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeder base — crea un usuario para login.
 *
 * En el Módulo 1 del curso crearás un DemoSeeder
 * que también genera el negocio y la suscripción.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'demo@turnocero.com'],
            [
                'name' => 'Demo Owner',
                'password' => Hash::make('password'),
            ]
        );

        $this->command->info('Usuario demo creado: demo@turnocero.com / password');
    }
}
