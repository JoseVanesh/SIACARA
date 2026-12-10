<?php

namespace Database\Factories;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $birthDate = fake()->dateTimeBetween('-18 years', '-15 years');

        return [
            'name' => fake()->name(),
            'birth_date' => $birthDate->format('Y-m-d'),
            'class_name' => fake()->randomElement(['X-1', 'X-2', 'XI IPA 1', 'XI IPS 2', 'XII IPA 3']),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => $birthDate->format('dmy'),
            'role' => Role::Peserta,
            'remember_token' => Str::random(10),
        ];
    }

    public function admin(): static
    {
        return $this->state(fn () => ['role' => Role::Admin]);
    }

    public function panitia(): static
    {
        return $this->state(fn () => ['role' => Role::Panitia]);
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
