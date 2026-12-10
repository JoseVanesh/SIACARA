<?php

namespace Database\Factories;

use App\Enums\RegistrationStatus;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Registration>
 */
class RegistrationFactory extends Factory
{
    protected $model = Registration::class;

    public function definition(): array
    {
        return [
            'event_id' => Event::factory(),
            'user_id' => User::factory(),
            'code' => strtoupper(substr(md5((string) fake()->unique()->uuid()), 0, 8)),
            'status' => RegistrationStatus::Confirmed,
            'registered_at' => fake()->dateTimeBetween('-30 days'),
            'cancelled_at' => null,
        ];
    }

    public function cancelled(): static
    {
        return $this->state(fn () => [
            'status' => RegistrationStatus::Cancelled,
            'cancelled_at' => fake()->dateTimeBetween('-10 days'),
        ]);
    }
}
