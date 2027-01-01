<?php

namespace Tests\Feature;

use App\Models\About;
use App\Models\AboutStudio;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_pages_render(): void
    {
        $this->seed();

        $this->get('/')->assertOk()->assertSee('Home Renovation');
        $this->get('/projects')->assertOk();

        $project = Project::first();
        $this->get('/project/' . $project->id)->assertOk()->assertSee($project->title);
    }

    public function test_home_page_renders_on_an_empty_database(): void
    {
        // Other test classes may have seeded the shared in-memory database.
        About::query()->delete();
        AboutStudio::query()->delete();
        Project::query()->delete();

        $this->get('/')->assertOk();
        $this->get('/projects')->assertOk();
    }

    public function test_unknown_project_returns_404(): void
    {
        $this->get('/project/999')->assertNotFound();
    }
}
