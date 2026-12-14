<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Child>
 */
class ChildFactory extends Factory
{
    public function definition(): array
    {
        return [
            'parent_id' => User::factory(),
            'name' => fake()->firstName(),
            'date_of_birth' => now()->subMonths(20)->toDateString(),
            'gender' => fake()->randomElement(['male', 'female']),
        ];
    }
}
