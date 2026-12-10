<?php

namespace Tests\Feature;

use App\Enums\EventStatus;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_closed_event_is_visible_to_guest_with_closed_notice(): void
    {
        $event = Event::factory()->create(['status' => EventStatus::Closed]);

        $this->get(route('events.show', $event))
            ->assertOk()
            ->assertSee('Acara ini telah ditutup')
            ->assertSee('Masuk untuk mendaftar');
    }

    public function test_closed_event_shuts_down_registration_form_for_peserta(): void
    {
        $peserta = User::factory()->create();
        $event = Event::factory()->create(['status' => EventStatus::Closed]);

        $this->actingAs($peserta)
            ->get(route('events.show', $event))
            ->assertOk()
            ->assertSee('Acara ini telah ditutup')
            ->assertSee('Acara ditutup')
            ->assertDontSee('Daftar Sekarang');
    }

    public function test_closed_event_is_visible_to_registered_peserta(): void
    {
        $peserta = User::factory()->create();
        $event = Event::factory()->create(['status' => EventStatus::Closed]);
        Registration::factory()->create([
            'event_id' => $event->id,
            'user_id' => $peserta->id,
        ]);

        $this->actingAs($peserta)
            ->get(route('events.show', $event))
            ->assertOk()
            ->assertSee('Acara ini telah ditutup')
            ->assertDontSee('Daftar Sekarang');
    }

    public function test_draft_event_returns_404_for_guest(): void
    {
        $event = Event::factory()->create(['status' => EventStatus::Draft]);

        $this->get(route('events.show', $event))->assertNotFound();
    }
}
