<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PasswordController extends Controller
{
    /**
     * Update the user's password.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $request->validateWithBag('updatePassword', [
            'current_password' => [
                'required',
                'string',
                function (string $attribute, mixed $value, \Closure $fail) use ($user): void {
                    $matches = filled($user->password)
                        ? Hash::check((string) $value, $user->password)
                        : ($user->birth_date !== null && hash_equals($user->birth_date->format('dmy'), (string) $value));

                    if (! $matches) {
                        $fail(__('auth.password'));
                    }
                },
            ],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        $user->update([
            'password' => $request->string('password')->toString(),
        ]);

        return back()->with('status', 'password-updated');
    }
}
