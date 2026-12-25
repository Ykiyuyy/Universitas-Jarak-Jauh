<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_gets_403_on_user_management(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->get(route('admin.pengguna.index'))
            ->assertForbidden();
    }

    public function test_admin_can_view_user_management(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Admin Utama']);
        $editor = User::factory()->editor()->create(['name' => 'Editor Utama']);

        $this->actingAs($admin)
            ->get(route('admin.pengguna.index'))
            ->assertOk()
            ->assertSee('Admin Utama')
            ->assertSee('Editor Utama');
    }

    public function test_guest_is_redirected_to_login_on_user_management(): void
    {
        $this->get(route('admin.pengguna.index'))
            ->assertRedirect(route('login'));
    }

    public function test_editor_can_access_dashboard(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->get(route('admin.dashboard'))
            ->assertOk();
    }

    public function test_user_policies_match_their_roles(): void
    {
        $admin = User::factory()->admin()->create();
        $editor = User::factory()->editor()->create();

        $this->assertTrue($admin->can('viewAny', User::class));
        $this->assertFalse($editor->can('viewAny', User::class));

        $this->assertFalse($editor->can('viewAny', \App\Models\Page::class));
        $this->assertTrue($editor->can('viewAny', \App\Models\News::class));
        $this->assertTrue($editor->can('viewAny', \App\Models\Faq::class));
        $this->assertTrue($admin->can('viewAny', \App\Models\Facility::class));
    }
}
