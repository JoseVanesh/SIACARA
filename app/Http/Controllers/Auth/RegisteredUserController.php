<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'name' => trim((string) $request->input('name')),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'birth_date' => ['required', 'date', 'before:today'],
            'class_name' => ['required', 'string', 'max:50'],
        ]);

        $alreadyRegistered = User::query()
            ->whereRaw('LOWER(name) = ?', [Str::lower($validated['name'])])
            ->whereDate('birth_date', $validated['birth_date'])
            ->exists();

        if ($alreadyRegistered) {
            throw ValidationException::withMessages([
                'name' => 'Nama dan tanggal lahir ini sudah terdaftar. Silakan masuk.',
            ]);
        }

        $validated['password'] = Carbon::parse($validated['birth_date'])->format('dmy');

        $user = User::create($validated);

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
