<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use App\Notifications\CertificateReady;
use App\Services\CertificateService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AttendanceCheckInTest extends TestCase
{
    use RefreshDatabase;

    public function test_check_in_creates_attendance_for_confirmed_registration(): void
    {
        $panitia = User::factory()->panitia()->create();
        $event = Event::factory()->published()->create(['created_by' => $panitia->id]);
        $peserta = User::factory()->create();
        $registration = Registration::factory()->create([
            'event_id' => $event->id,
            'user_id' => $peserta->id,
        ]);

        $this->actingAs($panitia)
            ->postJson(route('admin.attendances.checkIn', $event), [
                'code' => $registration->code,
            ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('name', $peserta->name);

        $this->assertDatabaseHas('attendances', [
            'registration_id' => $registration->id,
            'checked_by' => $panitia->id,
        ]);
    }

    public function test_duplicate_check_in_returns_409(): void
    {
        $panitia = User::factory()->panitia()->create();
        $event = Event::factory()->published()->create(['created_by' => $panitia->id]);
        $registration = Registration::factory()->create(['event_id' => $event->id]);

        Attendance::create([
            'registration_id' => $registration->id,
            'checked_in_at' => now()->subMinutes(5),
            'checked_by' => $panitia->id,
        ]);

        $this->actingAs($panitia)
            ->postJson(route('admin.attendances.checkIn', $event), [
                'code' => $registration->code,
            ])
            ->assertStatus(409)
            ->assertJsonPath('success', false);

        $this->assertSame(1, Attendance::count());
    }

    public function test_unknown_code_returns_404(): void
    {
        $panitia = User::factory()->panitia()->create();
        $event = Event::factory()->published()->create(['created_by' => $panitia->id]);

        $this->actingAs($panitia)
            ->postJson(route('admin.attendances.checkIn', $event), [
                'code' => 'TIDAKADA',
            ])
            ->assertStatus(404)
            ->assertJsonPath('success', false);

        $this->assertDatabaseCount('attendances', 0);
    }

    public function test_cancelled_registration_is_rejected(): void
    {
        $panitia = User::factory()->panitia()->create();
        $event = Event::factory()->published()->create(['created_by' => $panitia->id]);
        $registration = Registration::factory()->cancelled()->create([
            'event_id' => $event->id,
        ]);

        $this->actingAs($panitia)
            ->postJson(route('admin.attendances.checkIn', $event), [
                'code' => $registration->code,
            ])
            ->assertStatus(422)
            ->assertJsonPath('success', false);

        $this->assertDatabaseCount('attendances', 0);
    }

    public function test_peserta_role_is_forbidden_from_check_in(): void
    {
        $peserta = User::factory()->create();
        $event = Event::factory()->published()->create();
        $registration = Registration::factory()->create(['event_id' => $event->id]);

        $this->actingAs($peserta)
            ->postJson(route('admin.attendances.checkIn', $event), [
                'code' => $registration->code,
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('attendances', 0);
    }

    public function test_panitia_cannot_check_in_for_another_panitia_event(): void
    {
        $owner = User::factory()->panitia()->create();
        $otherPanitia = User::factory()->panitia()->create();
        $event = Event::factory()->published()->create(['created_by' => $owner->id]);
        $registration = Registration::factory()->create(['event_id' => $event->id]);

        $this->actingAs($otherPanitia)
            ->postJson(route('admin.attendances.checkIn', $event), [
                'code' => $registration->code,
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('attendances', 0);
    }

    public function test_check_in_auto_issues_certificate(): void
    {
        Notification::fake();

        $panitia = User::factory()->panitia()->create();
        $event = Event::factory()->published()->create(['created_by' => $panitia->id]);
        $peserta = User::factory()->create();
        $registration = Registration::factory()->create([
            'event_id' => $event->id,
            'user_id' => $peserta->id,
        ]);

        $this->actingAs($panitia)
            ->postJson(route('admin.attendances.checkIn', $event), [
                'code' => $registration->code,
            ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('certificate_no', fn ($no) => is_string($no) && str_starts_with($no, 'CERT-'));

        $this->assertDatabaseHas('certificates', [
            'registration_id' => $registration->id,
        ]);

        Notification::assertSentTo($peserta, CertificateReady::class);
    }

    public function test_revoking_attendance_removes_certificate(): void
    {
        Notification::fake();

        $panitia = User::factory()->panitia()->create();
        $event = Event::factory()->published()->create(['created_by' => $panitia->id]);
        $registration = Registration::factory()->create(['event_id' => $event->id]);
        $attendance = Attendance::create([
            'registration_id' => $registration->id,
            'checked_in_at' => now(),
            'checked_by' => $panitia->id,
        ]);

        app(CertificateService::class)->issue($registration->load(['event', 'user']));
        $this->assertDatabaseCount('certificates', 1);

        $this->actingAs($panitia)
            ->delete(route('admin.attendances.destroy', [$event, $attendance]))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseCount('attendances', 0);
        $this->assertDatabaseCount('certificates', 0);
    }

    public function test_qr_page_redirects_to_certificate_download_when_attended(): void
    {
        Notification::fake();

        $peserta = User::factory()->create();
        $event = Event::factory()->published()->create();
        $registration = Registration::factory()->create([
            'event_id' => $event->id,
            'user_id' => $peserta->id,
        ]);

        Attendance::create([
            'registration_id' => $registration->id,
            'checked_in_at' => now(),
            'checked_by' => $event->created_by,
        ]);

        $certificate = app(CertificateService::class)->issue($registration->load(['event', 'user']));

        $this->actingAs($peserta)
            ->get(route('peserta.qr', $registration))
            ->assertRedirect(route('peserta.certificate.download', $certificate));
    }

    public function test_my_events_shows_download_instead_of_qr_after_attendance(): void
    {
        Notification::fake();

        $peserta = User::factory()->create();
        $event = Event::factory()->published()->create();
        $registration = Registration::factory()->create([
            'event_id' => $event->id,
            'user_id' => $peserta->id,
        ]);

        Attendance::create([
            'registration_id' => $registration->id,
            'checked_in_at' => now(),
            'checked_by' => $event->created_by,
        ]);

        app(CertificateService::class)->issue($registration->load(['event', 'user']));

        $this->actingAs($peserta)
            ->get(route('peserta.my-events'))
            ->assertOk()
            ->assertSee('Unduh sertifikat')
            ->assertDontSee('QR Presensi');
    }

    public function test_my_events_lazily_issues_missing_certificate_for_attended_registration(): void
    {
        Notification::fake();

        $peserta = User::factory()->create();
        $event = Event::factory()->published()->create();
        $registration = Registration::factory()->create([
            'event_id' => $event->id,
            'user_id' => $peserta->id,
        ]);

        Attendance::create([
            'registration_id' => $registration->id,
            'checked_in_at' => now(),
            'checked_by' => $event->created_by,
        ]);

        $this->assertDatabaseCount('certificates', 0);

        $this->actingAs($peserta)
            ->get(route('peserta.my-events'))
            ->assertOk()
            ->assertSee('Unduh sertifikat');

        $this->assertDatabaseHas('certificates', [
            'registration_id' => $registration->id,
        ]);

        Notification::assertSentTo($peserta, CertificateReady::class);
    }
}
