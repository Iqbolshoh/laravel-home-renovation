<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_seeder_reads_demo_passwords_from_the_environment(): void
    {
        $this->assertStringNotContainsString(
            "bcrypt('",
            file_get_contents(database_path('seeders/RolePermissionSeeder.php'))
        );
        $this->assertNotNull(User::where('email', 'admin@iqbolshoh.uz')->first()?->password);
    }

    public function test_superadmin_can_open_the_panel_outside_local(): void
    {
        $this->assertNotSame('local', app()->environment());

        $admin = User::where('email', 'admin@iqbolshoh.uz')->firstOrFail();
        $project = Project::firstOrFail();

        $this->actingAs($admin);
        $this->get('/admin')->assertOk();
        $this->get('/admin/projects')->assertOk();
        $this->get('/admin/projects/create')->assertOk();
        $this->get("/admin/projects/{$project->id}/edit")->assertOk();
        $this->get('/admin/users')->assertOk();
        $this->get('/admin/roles')->assertOk();
        $this->get('/admin/about-studios')->assertOk();
    }

    public function test_user_without_a_role_is_refused(): void
    {
        $user = User::create(['name' => 'Nobody', 'email' => 'nobody@example.com', 'password' => 'secret-password']);

        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_read_only_user_cannot_open_create_or_edit_pages(): void
    {
        $user = User::where('email', 'user@iqbolshoh.uz')->firstOrFail();
        $project = Project::firstOrFail();

        $this->actingAs($user);
        $this->get('/admin/projects')->assertOk();
        $this->get('/admin/consultations')->assertOk();
        $this->get('/admin/projects/create')->assertForbidden();
        $this->get("/admin/projects/{$project->id}/edit")->assertForbidden();
        $this->get('/admin/tariffs/1/edit')->assertForbidden();
        $this->get('/admin/contacts/1/edit')->assertForbidden();
        $this->get('/admin/telegram-bot-users/create')->assertForbidden();
        $this->get('/admin/users')->assertForbidden();
        $this->get('/admin/roles')->assertForbidden();
    }
}
