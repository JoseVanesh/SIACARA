<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register_with_name_birth_date_and_class(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'birth_date' => '2008-02-14',
            'class_name' => 'XI IPA 2',
        ]);

        $this->assertAuthenticated();
        $user = User::firstWhere('name', 'Test User');
        $this->assertSame('2008-02-14', $user->birth_date->format('Y-m-d'));
        $this->assertSame('XI IPA 2', $user->class_name);
        $this->assertTrue(Hash::check('140208', $user->password));
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_duplicate_name_and_birth_date_cannot_register(): void
    {
        $this->post('/register', [
            'name' => 'Test User',
            'birth_date' => '2008-02-14',
            'class_name' => 'XI IPA 2',
        ]);

        $this->post('/logout');

        $this->post('/register', [
            'name' => 'Test User',
            'birth_date' => '2008-02-14',
            'class_name' => 'XI IPA 3',
        ])->assertSessionHasErrors('name');

        $this->assertDatabaseCount('users', 1);
    }
}
