<?php

namespace Database\Factories;

use App\Models\Tarea;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tarea>
 */
class TareaFactory extends Factory
{
    protected $model = Tarea::class;
    public function definition(): array
    {
        return [
            'titulo' => $this->faker->sentence(3),
            'descripcion' => $this->faker->paragraph(),
            'responsable' => $this->faker->name(),
            'fecha_limite' => $this->faker->date(),
            'estado' => $this->faker->randomElement(['pendiente', 'en proceso', 'completada']),
        ];
    }
}
