<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Validator;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Normalize the name before validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->input('name')),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'birth_date' => ['required', 'date', 'before:today'],
            'class_name' => ['nullable', 'string', 'max:50'],
        ];
    }

    /**
     * Ensure the name and birth date combination remains unique.
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny(['name', 'birth_date'])) {
                    return;
                }

                $duplicate = User::query()
                    ->whereRaw('LOWER(name) = ?', [Str::lower((string) $this->input('name'))])
                    ->whereDate('birth_date', (string) $this->input('birth_date'))
                    ->whereKeyNot($this->user()->getKey())
                    ->exists();

                if ($duplicate) {
                    $validator->errors()->add(
                        'birth_date',
                        'Nama dan tanggal lahir ini sudah dipakai akun lain.',
                    );
                }
            },
        ];
    }
}
