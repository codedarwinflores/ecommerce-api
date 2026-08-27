<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Usuario de prueba para probar el flujo completo (login -> catálogo -> orden -> pago).
        User::updateOrCreate(
            ['email' => 'cliente@demo.com'],
            [
                'name' => 'Cliente Demo',
                'password' => Hash::make('password123'),
                'phone' => '+503 7000-0000',
                'address' => 'San Salvador, El Salvador',
            ]
        );

        $this->call([
            ProductSeeder::class,
        ]);
    }
}
