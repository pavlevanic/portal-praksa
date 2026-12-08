<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        $name = fake()->name();

        return [
            'name' => $name,
            'email' => fake()->unique()->safeEmail(),
            'github_id' => (string) fake()->unique()->numberBetween(10000000, 999999999),
            'github_username' => fake()->unique()->userName(),
            'avatar_url' => null,
            'role' => 'student',
        ];
    }
}