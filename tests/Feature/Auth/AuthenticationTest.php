<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_with_name_and_password(): void
    {
        $user = User::factory()->create([
            'name' => 'Rina Siswa',
            'birth_date' => '2008-02-05',
            'password' => '050208',
        ]);

        $response = $this->post('/login', [
            'name' => 'Rina Siswa',
            'password' => '050208',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_login_is_case_insensitive_for_name(): void
    {
        $user = User::factory()->create([
            'name' => 'Rina Siswa',
            'birth_date' => '2008-02-05',
            'password' => '050208',
        ]);

        $this->post('/login', [
            'name' => 'rina siswa',
            'password' => '050208',
        ]);

        $this->assertAuthenticatedAs($user);
    }

    public function test_legacy_users_without_password_can_login_with_birth_date(): void
    {
        $user = User::factory()->create([
            'name' => 'Rina Siswa',
            'birth_date' => '2008-02-05',
            'password' => null,
        ]);

        $this->post('/login', [
            'name' => 'Rina Siswa',
            'password' => '050208',
        ]);

        $this->assertAuthenticatedAs($user);
        $this->assertTrue(Hash::check('050208', $user->fresh()->password));
    }

    public function test_users_cannot_authenticate_with_wrong_password(): void
    {
        User::factory()->create([
            'name' => 'Rina Siswa',
            'birth_date' => '2008-02-05',
            'password' => '050208',
        ]);

        $this->post('/login', [
            'name' => 'Rina Siswa',
            'password' => 'salah',
        ])->assertSessionHasErrors('name');

        $this->assertGuest();
    }

    public function test_users_cannot_authenticate_with_unknown_name(): void
    {
        $this->post('/login', [
            'name' => 'Tidak Ada',
            'password' => '050208',
        ])->assertSessionHasErrors('name');

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
