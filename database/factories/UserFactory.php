<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<User> */
class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => '09'.fake()->numerify('########'),
            'address' => fake()->address(),
            'password' => 'password',
        ];
    }

    public function admin(): static
    {
        return $this->afterMaking(fn (User $user) => $user->role = 'admin');
    }

    public function locked(): static
    {
        return $this->afterMaking(fn (User $user) => $user->is_active = false);
    }
}
