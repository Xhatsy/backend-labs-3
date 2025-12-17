<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class SubscriptionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'id' => Str::uuid(),
            'subscriber_id' => null,
            'service' => fake()->randomElement(['Netflix', 'Spotify', 'YouTube Premium', 'Amazon Prime', 'Disney+', 'HBO Max']),
            'topic' => fake()->word(),
            'payload' => json_encode([
                'plan' => fake()->randomElement(['basic', 'premium', 'family', 'student']),
                'price' => fake()->randomFloat(2, 5, 30),
                'auto_renew' => fake()->boolean(),
            ]),
            'expired_at' => fake()->dateTimeBetween('+1 month', '+1 year'),
        ];
    }
}