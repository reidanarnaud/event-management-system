<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Client;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookingFactory extends Factory
{
    protected $model = Booking::class;

    public function definition(): array
    {
        $amount = fake()->randomFloat(2, 100, 10000);

        return [
            'client_id' => Client::factory(),
            'event_id' => Event::factory(),
            'status' => fake()->randomElement(['pending', 'confirmed', 'cancelled', 'completed']),
            'guest_count' => fake()->numberBetween(10, 500),
            'notes' => fake()->optional()->sentence(),
            'amount' => $amount,
            'paid_amount' => fake()->randomFloat(2, 0, $amount),
            'user_id' => User::factory(),
        ];
    }
}
