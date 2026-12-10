<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Certificate;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use App\Notifications\CertificateReady;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CertificateIssueTest extends TestCase
{
    use RefreshDatabase;

    public function test_issue_is_rejected_without_attendance(): void
    {
        $panitia = User::factory()->panitia()->create();
        $event = Event::factory()->published()->create(['created_by' => $panitia->id]);
        $registration = Registration::factory()->create(['event_id' => $event->id]);

        $this->actingAs($panitia)
            ->post(route('admin.certificates.store', [$event, $registration]))
            ->assertSessionHasErrors('certificate');

        $this->assertDatabaseCount('certificates', 0);
    }

    public function test_issue_creates_certificate_for_attended_registration(): void
    {
        Notification::fake();
        Storage::fake('local');

        $panitia = User::factory()->panitia()->create();
        $event = Event::factory()->published()->create(['created_by' => $panitia->id]);
        $peserta = User::factory()->create();
        $registration = Registration::factory()->create([
            'event_id' => $event->id,
            'user_id' => $peserta->id,
        ]);

        Attendance::create([
            'registration_id' => $registration->id,
            'checked_in_at' => now(),
            'checked_by' => $panitia->id,
        ]);

        $this->actingAs($panitia)
            ->post(route('admin.certificates.store', [$event, $registration]))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('certificates', [
            'registration_id' => $registration->id,
        ]);

        $certificate = Certificate::first();
        $this->assertMatchesRegularExpression('/^CERT-\d{4}-\d{4}$/', $certificate->certificate_no);
        Storage::disk('local')->assertExists($certificate->pdf_path);

        Notification::assertSentTo($peserta, CertificateReady::class);
    }

    public function test_owner_can_download_certificate_pdf(): void
    {
        Storage::fake('local');

        $panitia = User::factory()->panitia()->create();
        $event = Event::factory()->published()->create(['created_by' => $panitia->id]);
        $peserta = User::factory()->create();
        $registration = Registration::factory()->create([
            'event_id' => $event->id,
            'user_id' => $peserta->id,
        ]);

        $certificate = Certificate::create([
            'registration_id' => $registration->id,
            'certificate_no' => 'CERT-2026-0001',
            'issued_at' => now(),
        ]);

        $this->actingAs($peserta)
            ->get(route('peserta.certificate.download', $certificate))
            ->assertOk()
            ->assertDownload();
    }

    public function test_non_owner_cannot_download_certificate_pdf(): void
    {
        Storage::fake('local');

        $owner = User::factory()->create();
        $event = Event::factory()->published()->create();
        $registration = Registration::factory()->create([
            'event_id' => $event->id,
            'user_id' => $owner->id,
        ]);

        $certificate = Certificate::create([
            'registration_id' => $registration->id,
            'certificate_no' => 'CERT-2026-0002',
            'issued_at' => now(),
        ]);

        $intruder = User::factory()->create();

        $this->actingAs($intruder)
            ->get(route('peserta.certificate.download', $certificate))
            ->assertForbidden();
    }

    public function test_verification_page_renders_valid_certificate(): void
    {
        $event = Event::factory()->published()->create();
        $registration = Registration::factory()->create(['event_id' => $event->id]);
        $certificate = Certificate::create([
            'registration_id' => $registration->id,
            'certificate_no' => 'CERT-2026-0003',
            'issued_at' => now(),
        ]);

        $this->get(route('certificates.verify', $certificate->certificate_no))
            ->assertOk()
            ->assertSee('Sertifikat valid')
            ->assertSee($registration->user->name);
    }

    public function test_verification_page_rejects_unknown_certificate_number(): void
    {
        $this->get(route('certificates.verify', 'CERT-0000-0000'))
            ->assertOk()
            ->assertSee('Tidak ditemukan');
    }
}
