<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Event> */
class EventFactory extends Factory
{
    protected $model = Event::class;

    public function definition(): array
    {
        return [
            'titulo' => fake()->sentence(4),
            'descripcion' => fake()->paragraph(),
            'fecha_evento' => fake()->date(),
            'hora_inicio' => '10:00',
            'hora_fin' => '18:00',
            'lugar' => fake()->city(),
            'tematica' => 'Cultura medieval',
            'vestimenta_sugerida' => 'Opcional',
        ];
    }
}
