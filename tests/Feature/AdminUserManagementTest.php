<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_user_list(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['name' => 'Peserta Uji']);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Peserta Uji');
    }

    public function test_panitia_cannot_view_user_list(): void
    {
        $this->actingAs(User::factory()->panitia()->create())
            ->get(route('admin.users.index'))
            ->assertForbidden();
    }

    public function test_peserta_cannot_view_user_list(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.users.index'))
            ->assertForbidden();
    }

    public function test_admin_can_promote_user_to_panitia(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();

        $this->actingAs($admin)
            ->patch(route('admin.users.updateRole', $user), ['role' => 'panitia'])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame(Role::Panitia, $user->fresh()->role);
    }

    public function test_admin_can_demote_panitia_to_peserta(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->panitia()->create();

        $this->actingAs($admin)
            ->patch(route('admin.users.updateRole', $user), ['role' => 'peserta'])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame(Role::Peserta, $user->fresh()->role);
    }

    public function test_admin_cannot_change_own_role(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->patch(route('admin.users.updateRole', $admin), ['role' => 'peserta'])
            ->assertSessionHasErrors('role');

        $this->assertSame(Role::Admin, $admin->fresh()->role);
    }

    public function test_admin_cannot_promote_user_to_admin(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();

        $this->actingAs($admin)
            ->patch(route('admin.users.updateRole', $user), ['role' => 'admin'])
            ->assertSessionHasErrors('role');

        $this->assertSame(Role::Peserta, $user->fresh()->role);
    }
}
