<?php

namespace Database\Factories;

use App\Enums\EventStatus;
use App\Enums\EventType;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    protected $model = Event::class;

    public function definition(): array
    {
        $type = fake()->randomElement([EventType::Seminar, EventType::Webinar]);
        $start = fake()->dateTimeBetween('+7 days', '+60 days');
        $end = (clone $start)->modify('+2 hours');

        return [
            'title' => fake()->sentence(4),
            'slug' => '',
            'description' => fake()->paragraphs(3, true),
            'type' => $type,
            'location' => $type === EventType::Seminar ? fake()->address() : null,
            'meeting_link' => $type === EventType::Webinar ? 'https://meet.google.com/'.fake()->regexify('[a-z]{3}-[a-z]{4}-[a-z]{3}') : null,
            'start_at' => $start,
            'end_at' => $end,
            'registration_deadline' => (clone $start)->modify('-1 day'),
            'quota' => fake()->randomElement([null, 50, 100, 200]),
            'poster_path' => null,
            'status' => fake()->randomElement([EventStatus::Published, EventStatus::Published, EventStatus::Draft]),
            'created_by' => User::factory(),
        ];
    }

    public function published(): static
    {
        return $this->state(fn () => ['status' => EventStatus::Published]);
    }

    public function webinar(): static
    {
        return $this->state(fn () => [
            'type' => EventType::Webinar,
            'location' => null,
            'meeting_link' => 'https://zoom.us/j/'.fake()->numberBetween(100000000, 999999999),
        ]);
    }

    public function seminar(): static
    {
        return $this->state(fn () => [
            'type' => EventType::Seminar,
            'meeting_link' => null,
            'location' => fake()->address(),
        ]);
    }
}
