<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Categoria; // Importa el modelo Categoria
use App\Models\Producto;  // Importa el modelo Producto

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        /*
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        */
        Categoria::factory()
            ->count(10) // Crea 10 categorías de prueba
            ->create();

        Producto::factory()
            ->count(100) // Crea 100 productos de prueba
            ->create();
    }
}
