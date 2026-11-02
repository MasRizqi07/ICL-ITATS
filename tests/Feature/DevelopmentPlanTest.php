<?php

namespace Tests\Feature;

use App\Models\Competency;
use App\Models\DevelopmentActivity;
use App\Models\DevelopmentPlan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DevelopmentPlanTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_student_can_view_development_plans_page(): void
    {
        $student = User::where('email', 'student@itats.ac.id')->firstOrFail();
        $this->actingAs($student);

        $response = $this->get('/development-plans');
        $response->assertStatus(200);
        $response->assertSee('Rencana Pengembangan Diri');
    }

    public function test_student_can_store_development_activity(): void
    {
        $student = User::where('email', 'student@itats.ac.id')->firstOrFail();
        $this->actingAs($student);

        $comp = Competency::firstOrFail();

        $response = $this->post('/development-plans/activities', [
            'competency_id' => $comp->id,
            'title' => 'Mengerjakan Modul Lanjutan Docker',
            'description' => 'Membangun multi-container dengan docker-compose',
            'expected_evidence' => 'File docker-compose.yml di github',
            'priority' => 'high',
            'target_date' => now()->addWeeks(2)->toDateString(),
        ]);

        $response->assertRedirect('/development-plans');
        $this->assertDatabaseHas('development_activities', [
            'title' => 'Mengerjakan Modul Lanjutan Docker',
            'priority' => 'high',
            'status' => 'in_progress',
        ]);
    }

    public function test_student_cannot_store_activity_with_invalid_priority(): void
    {
        $student = User::where('email', 'student@itats.ac.id')->firstOrFail();
        $this->actingAs($student);

        $comp = Competency::firstOrFail();

        $response = $this->post('/development-plans/activities', [
            'competency_id' => $comp->id,
            'title' => 'Activity with bad priority',
            'description' => 'Description test',
            'priority' => 'super_urgent_invalid',
        ]);

        $response->assertSessionHasErrors(['priority']);
    }

    public function test_student_can_update_activity_status_and_reflection(): void
    {
        $student = User::where('email', 'student@itats.ac.id')->firstOrFail();
        $this->actingAs($student);

        $plan = DevelopmentPlan::where('user_id', $student->id)->firstOrFail();
        $activity = DevelopmentActivity::where('plan_id', $plan->id)->firstOrFail();

        $response = $this->put("/development-plans/activities/{$activity->id}", [
            'status' => 'completed',
            'reflection' => 'Saya berhasil menguasai topik ini dengan baik.',
        ]);

        $response->assertRedirect('/development-plans');
        $activity->refresh();
        $this->assertEquals('completed', $activity->status);
        $this->assertNotNull($activity->completed_at);
        $this->assertEquals('Saya berhasil menguasai topik ini dengan baik.', $activity->reflection);
    }

    public function test_student_cannot_update_activity_with_invalid_status(): void
    {
        $student = User::where('email', 'student@itats.ac.id')->firstOrFail();
        $this->actingAs($student);

        $plan = DevelopmentPlan::where('user_id', $student->id)->firstOrFail();
        $activity = DevelopmentActivity::where('plan_id', $plan->id)->firstOrFail();

        $response = $this->put("/development-plans/activities/{$activity->id}", [
            'status' => 'malicious_status_x',
        ]);

        $response->assertSessionHasErrors(['status']);
    }

    public function test_ai_suggest_endpoint_returns_json_recommendations(): void
    {
        $student = User::where('email', 'student@itats.ac.id')->firstOrFail();
        $this->actingAs($student);

        $comp = Competency::firstOrFail();

        $response = $this->postJson('/development-plans/ai-suggest', [
            'competency_id' => $comp->id,
            'gap' => 2.0,
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'id',
            'output',
            'status',
        ]);
    }
}

