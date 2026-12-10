<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response->assertOk();
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create([
            'name' => 'Nama Lama',
            'birth_date' => '2008-01-01',
        ]);

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Nama Baru',
                'birth_date' => '2008-05-20',
                'class_name' => 'XII IPA 1',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('Nama Baru', $user->name);
        $this->assertSame('2008-05-20', $user->birth_date->format('Y-m-d'));
        $this->assertSame('XII IPA 1', $user->class_name);
    }

    public function test_profile_cannot_use_another_users_name_and_birth_date(): void
    {
        User::factory()->create([
            'name' => 'Rina Siswa',
            'birth_date' => '2008-05-17',
        ]);

        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->patch('/profile', [
                'name' => 'Rina Siswa',
                'birth_date' => '2008-05-17',
                'class_name' => 'XI IPA 2',
            ]);

        $response->assertSessionHasErrors('birth_date');
    }

    public function test_user_can_delete_their_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->delete('/profile');

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertNull($user->fresh());
    }

    public function test_user_can_change_password(): void
    {
        $user = User::factory()->create(['password' => '010108']);

        $response = $this
            ->actingAs($user)
            ->put('/password', [
                'current_password' => '010108',
                'password' => 'password-baru',
                'password_confirmation' => 'password-baru',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'password-updated');

        $this->assertTrue(Hash::check('password-baru', $user->fresh()->password));
    }

    public function test_current_password_must_be_correct_to_change_password(): void
    {
        $user = User::factory()->create(['password' => '010108']);

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->put('/password', [
                'current_password' => 'salah',
                'password' => 'password-baru',
                'password_confirmation' => 'password-baru',
            ]);

        $response
            ->assertSessionHasErrorsIn('updatePassword', 'current_password')
            ->assertRedirect('/profile');

        $this->assertTrue(Hash::check('010108', $user->fresh()->password));
    }
}
