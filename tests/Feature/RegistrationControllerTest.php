<?php

namespace Tests\Feature;

use App\Enums\RegistrationStatus;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use App\Notifications\RegistrationConfirmed;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class RegistrationControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_registering(): void
    {
        $event = Event::factory()->published()->create();

        $this->post(route('registrations.store', $event))
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_user_creates_confirmed_registration(): void
    {
        Notification::fake();

        $user = User::factory()->create();
        $event = Event::factory()->published()->create();

        $this->actingAs($user)
            ->post(route('registrations.store', $event))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('registrations', [
            'event_id' => $event->id,
            'user_id' => $user->id,
            'status' => RegistrationStatus::Confirmed->value,
        ]);

        Notification::assertSentTo($user, RegistrationConfirmed::class);
    }

    public function test_registration_is_rejected_when_quota_is_full(): void
    {
        $event = Event::factory()->published()->create(['quota' => 1]);
        $first = User::factory()->create();

        Registration::factory()->create([
            'event_id' => $event->id,
            'user_id' => $first->id,
        ]);

        $second = User::factory()->create();

        $this->actingAs($second)
            ->post(route('registrations.store', $event))
            ->assertSessionHasErrors('registration');

        $this->assertDatabaseMissing('registrations', [
            'event_id' => $event->id,
            'user_id' => $second->id,
        ]);
    }

    public function test_duplicate_registration_is_rejected(): void
    {
        $user = User::factory()->create();
        $event = Event::factory()->published()->create();

        Registration::factory()->create([
            'event_id' => $event->id,
            'user_id' => $user->id,
        ]);

        $this->actingAs($user)
            ->post(route('registrations.store', $event))
            ->assertSessionHasErrors('registration');

        $this->assertSame(1, $event->registrations()->count());
    }

    public function test_registration_is_rejected_after_deadline(): void
    {
        $user = User::factory()->create();
        $event = Event::factory()->published()->create([
            'registration_deadline' => now()->subDay(),
        ]);

        $this->actingAs($user)
            ->post(route('registrations.store', $event))
            ->assertSessionHasErrors('registration');

        $this->assertDatabaseMissing('registrations', ['user_id' => $user->id]);
    }

    public function test_cancel_sets_status_to_cancelled(): void
    {
        $user = User::factory()->create();
        $event = Event::factory()->published()->create();
        $registration = Registration::factory()->create([
            'event_id' => $event->id,
            'user_id' => $user->id,
        ]);

        $this->actingAs($user)
            ->post(route('peserta.cancel', $registration))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame(RegistrationStatus::Cancelled, $registration->fresh()->status);
    }

    public function test_cancel_forbids_another_users_registration(): void
    {
        $owner = User::factory()->create();
        $event = Event::factory()->published()->create();
        $registration = Registration::factory()->create([
            'event_id' => $event->id,
            'user_id' => $owner->id,
        ]);

        $intruder = User::factory()->create();

        $this->actingAs($intruder)
            ->post(route('peserta.cancel', $registration))
            ->assertForbidden();

        $this->assertSame(RegistrationStatus::Confirmed, $registration->fresh()->status);
    }

    public function test_staff_cannot_register_for_events(): void
    {
        $event = Event::factory()->published()->create();

        $this->actingAs(User::factory()->admin()->create())
            ->post(route('registrations.store', $event))
            ->assertSessionHasErrors('registration');

        $this->actingAs(User::factory()->panitia()->create())
            ->post(route('registrations.store', $event))
            ->assertSessionHasErrors('registration');

        $this->assertDatabaseCount('registrations', 0);
    }

    public function test_staff_sees_notice_instead_of_register_form(): void
    {
        $event = Event::factory()->published()->create();

        $this->actingAs(User::factory()->panitia()->create())
            ->get(route('events.show', $event))
            ->assertOk()
            ->assertSee('tidak mendaftar sebagai peserta')
            ->assertDontSee('Daftar Sekarang');
    }
}
