<?php

namespace App\Http\Controllers\Admin;

use App\Exports\RegistrationsExport;
use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Support\Facades\Gate;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ExportController extends Controller
{
    public function registrations(Event $event): BinaryFileResponse
    {
        Gate::authorize('manage', $event);

        $filename = 'peserta-'.preg_replace('/[^a-z0-9]+/i', '-', $event->title).'.xlsx';

        return Excel::download(new RegistrationsExport($event), $filename);
    }
}
