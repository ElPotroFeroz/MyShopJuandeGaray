<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear un usuario administrador
        User::factory()->create([
            'name'  => 'Administrador',
            'email' => 'admin@example.com',
            'is_admin' => true,
        ]);

        // Crear un usuario específico con datos conocidos (usuario normal)
        User::factory()->create([
            'name'  => 'Usuario Demo',
            'email' => 'demo@example.com',
            'is_admin' => false,
        ]);

        // Crear usuarios adicionales con datos aleatorios
        User::factory(2)->create();
    }
}
