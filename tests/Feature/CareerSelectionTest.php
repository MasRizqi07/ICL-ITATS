<?php

namespace Tests\Feature;

use App\Models\Career;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CareerSelectionTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_viewing_career_details_is_read_only_and_explicit_post_sets_target_career(): void
    {
        $student = User::where('email', 'student@itats.ac.id')->firstOrFail();
        $initialCareerId = $student->target_career_id;
        $this->actingAs($student);

        $devops = Career::where('slug', 'devops-cloud-engineer')->firstOrFail();

        // GET /careers/{slug} must be read-only (no side-effect mutation)
        $getRes = $this->get("/careers/{$devops->slug}");
        $getRes->assertStatus(200);
        $getRes->assertSee($devops->name);
        $this->assertEquals($initialCareerId, $student->fresh()->target_career_id);

        // Explicit POST /careers/{slug}/select updates active target career
        $postRes = $this->post("/careers/{$devops->slug}/select");
        $postRes->assertRedirect("/careers/{$devops->slug}");
        $this->assertEquals($devops->slug, session('selected_career_slug'));
        $this->assertEquals($devops->id, $student->fresh()->target_career_id);

        // Dashboard and assessment both work cleanly for the newly selected career
        $this->get('/dashboard')->assertStatus(200)->assertSee($devops->name);
        $this->get('/assessment')->assertStatus(200)->assertSee('Asesmen Mandiri DevOps');
    }

    public function test_student_cannot_view_or_select_draft_career(): void
    {
        $student = User::where('email', 'student@itats.ac.id')->firstOrFail();
        $this->actingAs($student);

        $draft = Career::where('status', 'draft')->firstOrFail();

        $this->get("/careers/{$draft->slug}")->assertStatus(403);
        $this->post("/careers/{$draft->slug}/select")->assertStatus(403);
        $this->assertNotEquals($draft->id, $student->fresh()->target_career_id);
    }

    public function test_career_catalog_lists_only_published_careers(): void
    {
        $student = User::where('email', 'student@itats.ac.id')->firstOrFail();
        $this->actingAs($student);

        $res = $this->get('/careers');
        $res->assertStatus(200);
        $res->assertSee('Fullstack Web Developer');
        $res->assertSee('DevOps & Cloud Engineer');
        $res->assertSee('Data & AI Systems Engineer');
        $res->assertDontSee('Mobile Flutter Engineer (Draft Kurikulum)');
    }
}
