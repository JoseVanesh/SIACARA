<?php

namespace App\Http\Requests;

use App\Models\Event;
use Illuminate\Foundation\Http\FormRequest;

class StoreEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Event::class) ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type' => ['required', 'in:seminar,webinar'],
            'location' => ['required_if:type,seminar', 'nullable', 'string', 'max:255'],
            'meeting_link' => ['required_if:type,webinar', 'nullable', 'url', 'max:255'],
            'start_at' => ['required', 'date'],
            'end_at' => ['required', 'date', 'after:start_at'],
            'registration_deadline' => ['nullable', 'date', 'before_or_equal:start_at'],
            'quota' => ['nullable', 'integer', 'min:1'],
            'poster' => ['nullable', 'image', 'max:2048'],
            'status' => ['required', 'in:draft,published,closed'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'start_at' => 'waktu mulai',
            'end_at' => 'waktu selesai',
            'registration_deadline' => 'batas pendaftaran',
            'meeting_link' => 'link webinar',
        ];
    }
}
