<?php

namespace App\Exports;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class RegistrationsExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(private readonly Event $event) {}

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function collection(): Collection
    {
        return $this->event->registrations()
            ->with(['user', 'attendance', 'certificate'])
            ->get()
            ->sortBy(fn ($r) => [$r->status !== 'confirmed', $r->user->name])
            ->values();
    }

    /**
     * @return array<int, string>
     */
    public function headings(): array
    {
        return [
            'No',
            'Nama',
            'Kelas',
            'Tanggal Lahir',
            'Kode Registrasi',
            'Status',
            'Terdaftar Pada',
            'Hadir',
            'Jam Presensi',
            'No. Sertifikat',
        ];
    }

    /**
     * @param  Registration  $row
     * @return array<int, mixed>
     */
    public function map($row): array
    {
        return [
            $row->id,
            $row->user->name,
            $row->user->class_name ?? '-',
            $row->user->birth_date?->translatedFormat('d/m/Y') ?? '-',
            $row->code,
            $row->status->label(),
            $row->registered_at?->translatedFormat('d/m/Y H:i') ?? '-',
            $row->attendance ? 'Ya' : 'Tidak',
            $row->attendance?->checked_in_at->format('H:i') ?? '-',
            $row->certificate?->certificate_no ?? '-',
        ];
    }
}
