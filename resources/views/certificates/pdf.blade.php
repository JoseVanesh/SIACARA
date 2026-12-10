<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Sertifikat - {{ $certificate->certificate_no }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #1f2937;
        }

        .page {
            width: 297mm;
            height: 210mm;
            padding: 10mm;
            position: relative;
        }

        .border-outer {
            border: 3px solid #4338ca;
            width: 100%;
            height: 100%;
            padding: 4mm;
        }

        .border-inner {
            border: 1px solid #a5b4fc;
            width: 100%;
            height: 100%;
            padding: 10mm 14mm;
            position: relative;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #4338ca;
            padding-bottom: 6mm;
            margin-bottom: 8mm;
        }

        .header .org {
            font-size: 12pt;
            color: #4338ca;
            font-weight: bold;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .header h1 {
            font-size: 30pt;
            color: #312e81;
            font-weight: bold;
            letter-spacing: 6px;
            margin-top: 2mm;
            text-transform: uppercase;
        }

        .given {
            text-align: center;
            font-size: 12pt;
            color: #6b7280;
            margin-bottom: 3mm;
        }

        .name {
            text-align: center;
            font-size: 28pt;
            font-weight: bold;
            color: #111827;
            margin-bottom: 6mm;
        }

        .desc {
            text-align: center;
            font-size: 11.5pt;
            color: #374151;
            line-height: 1.7;
            max-width: 210mm;
            margin: 0 auto;
        }

        .desc .event-title {
            font-size: 15pt;
            font-weight: bold;
            color: #4338ca;
        }

        .meta {
            text-align: center;
            font-size: 10.5pt;
            color: #6b7280;
            margin-top: 3mm;
        }

        .cert-no {
            text-align: center;
            font-size: 10pt;
            color: #9ca3af;
            margin-top: 6mm;
            letter-spacing: 1px;
        }

        .footer {
            position: absolute;
            left: 14mm;
            right: 14mm;
            bottom: 10mm;
            display: table;
            width: calc(100% - 28mm);
        }

        .footer .left {
            display: table-cell;
            vertical-align: bottom;
            width: 40%;
        }

        .footer .right {
            display: table-cell;
            vertical-align: bottom;
            text-align: right;
            width: 60%;
        }

        .qr {
            width: 26mm;
            height: 26mm;
        }

        .qr-label {
            font-size: 7.5pt;
            color: #9ca3af;
            margin-top: 1mm;
            text-align: center;
            width: 26mm;
        }

        .signature {
            display: inline-block;
            text-align: center;
            font-size: 10.5pt;
            color: #374151;
        }

        .signature .role {
            color: #6b7280;
            font-size: 9.5pt;
        }

        .signature .sign-name {
            font-weight: bold;
            font-size: 12pt;
            color: #111827;
            margin-top: 14mm;
            border-top: 1px solid #9ca3af;
            padding-top: 1.5mm;
            min-width: 55mm;
        }

        .signature .date {
            font-size: 9.5pt;
            color: #6b7280;
            margin-top: 1mm;
        }
    </style>
</head>
<body>
<div class="page">
    <div class="border-outer">
        <div class="border-inner">

            <div class="header">
                <div class="org">{{ config('app.name', 'SIACARA SMAN 3 Tangerang Selatan') }}</div>
                <h1>Sertifikat</h1>
                <div style="font-size: 10pt; color: #6b7280; letter-spacing: 2px; margin-top: 1mm;">PENGHADIRAN ACARA</div>
            </div>

            <div class="given">Diberikan kepada:</div>
            <div class="name">{{ $participant->name }}</div>

            <div class="desc">
                Telah mengikuti acara
                <br>
                <span class="event-title">{{ $event->title }}</span>
                <br>
                yang diselenggarakan pada
                {{ $event->start_at->translatedFormat('d F Y') }}
                @if (! $event->start_at->isSameDay($event->end_at))
                    s.d. {{ $event->end_at->translatedFormat('d F Y') }}
                @endif
                @if ($event->type->value === 'webinar')
                    <br>secara daring (webinar)
                @elseif ($event->location)
                    <br>di {{ $event->location }}
                @endif
            </div>

            <div class="meta">
                Nomor Registrasi: {{ $registration->code }} &nbsp;·&nbsp; Kehadiran Terverifikasi
            </div>

            <div class="cert-no">No. {{ $certificate->certificate_no }}</div>

            <div class="footer">
                <div class="left">
                    <img src="{{ $qrDataUri }}" class="qr" alt="QR">
                    <div class="qr-label">Scan untuk verifikasi</div>
                </div>
                <div class="right">
                    <div class="signature">
                        <div class="role">Panitia Penyelenggara</div>
                        <div class="sign-name">{{ $event->creator?->name ?? 'Panitia' }}</div>
                        <div class="date">
                            Diterbitkan pada {{ $certificate->issued_at->translatedFormat('d F Y') }}
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
</body>
</html>
