<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class JobVacancyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->jobTitle(),
            'workforce_id' => 'WF' . fake()->randomNumber(3),
            'description' => fake()->paragraph,
            'responsibilities' => [
                fake()->sentence,
                fake()->sentence(),
                fake()->sentence(),
            ],
            'qualifications' => [
                fake()->word . ' certification',
                'Experience in ' . fake()->word,
            ],
            'closing_date' => fake()->dateTimeBetween('-1 week', '+1 month')->format('Y-m-d'),
        ];
    }
}