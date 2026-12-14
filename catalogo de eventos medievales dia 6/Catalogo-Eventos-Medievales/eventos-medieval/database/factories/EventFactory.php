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
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'event_date' => fake()->date(),
            'start_time' => '10:00',
            'end_time' => '18:00',
            'location' => fake()->city(),
            'theme' => 'Cultura medieval',
            'clothing_suggestion' => 'Opcional',
        ];
    }
}
