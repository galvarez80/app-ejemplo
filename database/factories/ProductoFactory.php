<?php

namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Categoria;
use App\Models\Producto;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class ProductoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //'categoria_id' => Categoria::factory(),
            'categoria_id' => Categoria::inRandomOrder()->first()->id,
            'nombre' => $this->faker->unique()->words(2, true), // Genera 2 palabras únicas
            'descripcion' => $this->faker->optional()->text(500),
            'precio' => $this->faker->randomFloat(2, 1, 999),
            'iva' => $this->faker->boolean(80),
            'stock' => $this->faker->numberBetween(0, 1000),
        ];
    }
}
