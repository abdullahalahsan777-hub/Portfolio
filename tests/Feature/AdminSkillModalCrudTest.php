<?php

namespace Tests\Feature;

use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSkillModalCrudTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
            'email' => 'admin@portfolio.local',
        ]);
    }

    public function test_separate_create_and_edit_pages_are_removed(): void
    {
        $admin = $this->createAdmin();
        $skill = Skill::create([
            'name' => 'Laravel 12',
            'category' => 'Backend',
            'percentage' => 95,
            'theme' => 'laravel_developer',
        ]);

        $this->assertFalse(\Illuminate\Support\Facades\Route::has('admin.skills.create'));
        $this->assertFalse(\Illuminate\Support\Facades\Route::has('admin.skills.edit'));
        $this->assertTrue(in_array($this->actingAs($admin)->get('/admin/skills/create')->status(), [404, 405], true));
        $this->actingAs($admin)->get("/admin/skills/{$skill->id}/edit")->assertNotFound();
    }

    public function test_skills_index_renders_create_and_edit_popup_modal(): void
    {
        $admin = $this->createAdmin();
        $skill = Skill::create([
            'name' => 'Tailwind CSS',
            'category' => 'Frontend',
            'percentage' => 92,
            'theme' => 'developer',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.skills.index'));

        $response->assertOk();
        $response->assertSee('id="skillModal"', false);
        $response->assertSee('openSkillCreateModal()', false);
        $response->assertSee('openSkillEditModal(', false);
        $response->assertDontSee('/admin/skills/create');
        $response->assertDontSee("/admin/skills/{$skill->id}/edit");
    }

    public function test_admin_can_create_update_and_delete_skill_via_modal_endpoints(): void
    {
        $admin = $this->createAdmin();

        $createResponse = $this->actingAs($admin)->post(route('admin.skills.store'), [
            'name' => 'PostgreSQL',
            'category' => 'Database',
            'percentage' => 88,
            'theme' => 'developer',
        ]);

        $createResponse->assertRedirect(route('admin.skills.index', ['theme' => 'developer']));

        $skill = Skill::where('name', 'PostgreSQL')->firstOrFail();
        $this->assertSame(88, (int) $skill->percentage);
        $this->assertSame('Database', $skill->category);

        $updateResponse = $this->actingAs($admin)->put(route('admin.skills.update', $skill), [
            'name' => 'PostgreSQL 16',
            'category' => 'Architecture',
            'percentage' => 94,
            'theme' => 'all',
        ]);

        $updateResponse->assertRedirect(route('admin.skills.index', ['theme' => 'all']));

        $skill->refresh();
        $this->assertSame('PostgreSQL 16', $skill->name);
        $this->assertSame(94, (int) $skill->percentage);
        $this->assertSame('all', $skill->theme);

        $deleteResponse = $this->actingAs($admin)->delete(route('admin.skills.destroy', $skill));
        $deleteResponse->assertRedirect(route('admin.skills.index', ['theme' => 'all']));
        $this->assertDatabaseMissing('skills', ['id' => $skill->id]);
    }
}
