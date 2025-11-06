<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Segment;

class BidFactory extends Factory
{
    public function definition(): array
    {
        return [
            'reference_number' => 'TN-' . $this->faker->unique()->numerify('2025-###'),
            'details' => $this->faker->paragraph,
            'submission_deadline' => $this->faker->dateTimeBetween('+1 month', '+2 months')->format('Y-m-d'),
            'is_open' => $this->faker->boolean(70), // 70% chance it's open
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function ($bid) {
            $segments = Segment::inRandomOrder()->take(1)->get();
            $bid->segments()->attach($segments->pluck('id'));
        });
    }
}
