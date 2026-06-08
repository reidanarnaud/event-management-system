<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventFactory extends Factory
{
    protected $model = Event::class;

    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'Dream Wedding',
                'Corporate Summit',
                'Birthday Bash',
                'Tech Conference',
                'Anniversary Gala',
                'Music Festival',
                'Award Ceremony',
                'Networking Mixer',
            ]),
            'date' => fake()->dateTimeBetween('now', '+6 months'),
            'location' => fake()->city(),
            'description' => fake()->paragraph(),
            'type' => fake()->randomElement(['wedding', 'conference', 'party']),
            'user_id' => User::factory(),
        ];
    }
}
