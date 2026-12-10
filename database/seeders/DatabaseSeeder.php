<?php

namespace Database\Seeders;

use App\Enums\EventStatus;
use App\Enums\EventType;
use App\Enums\RegistrationStatus;
use App\Enums\Role;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Poster acara dari Unsplash (URL eksternal, diverifikasi hidup).
     *
     * @var list<string>
     */
    private array $posters = [
        'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=900&q=80',
        'https://images.unsplash.com/photo-1505373877841-8d25f7d46678?w=900&q=80',
        'https://images.unsplash.com/photo-1587825140708-dfaf72ae4b04?w=900&q=80',
        'https://images.unsplash.com/photo-1475721027785-f74eccf877e2?w=900&q=80',
        'https://images.unsplash.com/photo-1591115765373-5207764f72e7?w=900&q=80',
        'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=900&q=80',
        'https://images.unsplash.com/photo-1552664730-d307ca884978?w=900&q=80',
        'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=900&q=80',
    ];

    public function run(): void
    {
        $this->makeUser([
            'name' => 'Administrator',
            'birth_date' => '1975-01-01',
            'email' => 'admin@siacara.test',
        ], Role::Admin);

        $panitia = $this->makeUser([
            'name' => 'Budi Panitia',
            'birth_date' => '1988-04-12',
            'class_name' => 'Guru',
            'email' => 'panitia@siacara.test',
        ], Role::Panitia);

        $peserta = $this->makeUser([
            'name' => 'Citra Peserta',
            'birth_date' => '2008-08-17',
            'class_name' => 'XI IPA 2',
            'email' => 'peserta@siacara.test',
        ], Role::Peserta);

        User::factory()->count(5)->create([
            'role' => Role::Peserta,
        ]);

        $eventData = [
            [
                'title' => 'Seminar Literasi Digital dan Keamanan Data Siswa',
                'description' => 'Seminar ini membahas cara menggunakan internet secara sehat, mengenali berita bohong, serta menjaga data pribadi di media sosial. Narasumber akan memberikan praktik langsung dan studi kasus yang dekat dengan kehidupan siswa.',
                'location' => 'Aula SMAN 3 Tangerang Selatan',
                'days' => 7,
                'quota' => 150,
            ],
            [
                'title' => 'Seminar Penguatan Pendidikan Karakter',
                'description' => 'Kegiatan ini mengajak siswa memahami pentingnya disiplin, integritas, dan rasa tanggung jawab dalam kehidupan sehari-hari. Diskusi dilakukan secara interaktif bersama guru dan pengurus OSIS.',
                'location' => 'Ruang Multimedia SMAN 3 Tangerang Selatan',
                'days' => 14,
                'quota' => 120,
            ],
            [
                'title' => 'Seminar Strategi Belajar Menjelang Ujian Akhir',
                'description' => 'Seminar ini memberikan tips mengatur waktu belajar, membuat catatan yang efektif, dan menjaga fokus saat menghadapi ujian akhir semester. Siswa akan mendapatkan lembar kerja belajar yang bisa langsung digunakan.',
                'location' => 'Aula SMAN 3 Tangerang Selatan',
                'days' => 21,
                'quota' => 200,
            ],
            [
                'title' => 'Seminar Kesehatan Mental Remaja',
                'description' => 'Melalui seminar ini, siswa diajak mengenali tanda stres, mengelola emosi, dan membangun kebiasaan sehat bersama teman sebaya. Sesi tanya jawab dibuka untuk membahas pengalaman siswa secara aman.',
                'location' => 'Ruang Bimbingan Konseling SMAN 3 Tangerang Selatan',
                'days' => 28,
                'quota' => 100,
            ],
            [
                'title' => 'Seminar Pengenalan Perguruan Tinggi dan Dunia Karier',
                'description' => 'Seminar ini membantu siswa kelas XII memahami pilihan perguruan tinggi, jurusan, dan prospek karier. Alumni SMAN 3 Tangerang Selatan akan berbagi pengalaman serta tips mempersiapkan masa depan.',
                'location' => 'Aula SMAN 3 Tangerang Selatan',
                'days' => 35,
                'quota' => 180,
            ],
        ];

        $events = collect($eventData)->map(function (array $data, int $index) use ($panitia): Event {
            $start = now()->addDays($data['days'])->setTime(8, 0);

            return Event::factory()->create([
                'title' => $data['title'],
                'description' => $data['description'],
                'type' => EventType::Seminar,
                'location' => $data['location'],
                'meeting_link' => null,
                'start_at' => $start,
                'end_at' => (clone $start)->addHours(3),
                'registration_deadline' => (clone $start)->subDay(),
                'quota' => $data['quota'],
                'poster_path' => $this->posters[$index % count($this->posters)],
                'status' => EventStatus::Published,
                'created_by' => $panitia,
            ]);
        });

        foreach ($events->take(2) as $event) {
            Registration::factory()->count(3)->create([
                'event_id' => $event->id,
                'status' => RegistrationStatus::Confirmed,
            ]);
        }

        Registration::factory()->create([
            'event_id' => $events->first()->id,
            'user_id' => $peserta->id,
            'status' => RegistrationStatus::Confirmed,
        ]);
    }

    /**
     * Buat user dengan role eksplisit (role tidak mass-assignable).
     *
     * @param  array<string, mixed>  $attributes
     */
    private function makeUser(array $attributes, Role $role): User
    {
        $attributes['password'] ??= Carbon::parse($attributes['birth_date'])->format('dmy');

        $user = User::query()
            ->where('name', $attributes['name'])
            ->whereDate('birth_date', $attributes['birth_date'])
            ->first()
            ?? User::query()
                ->where('name', $attributes['name'])
                ->whereNull('birth_date')
                ->first()
            ?? new User(['name' => $attributes['name']]);

        $user->fill($attributes);
        $user->role = $role;
        $user->save();

        return $user;
    }
}
