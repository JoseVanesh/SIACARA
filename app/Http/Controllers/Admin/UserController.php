<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $keyword = trim((string) $request->query('q', ''));

        $users = User::query()
            ->when($keyword !== '', function ($query) use ($keyword) {
                $query->where(function ($query) use ($keyword) {
                    $query->where('name', 'like', "%{$keyword}%")
                        ->orWhere('class_name', 'like', "%{$keyword}%");
                });
            })
            ->withCount('registrations')
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'keyword' => $keyword,
        ]);
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->withErrors(['role' => 'Anda tidak dapat mengubah peran akun sendiri.']);
        }

        $validated = $request->validate([
            'role' => ['required', Rule::in([Role::Panitia->value, Role::Peserta->value])],
        ]);

        $user->role = Role::from($validated['role']);
        $user->save();

        return back()->with('success', "Peran {$user->name} diubah menjadi {$user->role->label()}.");
    }
}
