<?php

namespace Tests\Feature;

use App\Models\AiGeneration;
use App\Models\Career;
use App\Models\Competency;
use App\Models\DevelopmentActivity;
use App\Models\DevelopmentPlan;
use App\Models\Evidence;
use App\Models\InstitutionAnalyticsProjection;
use App\Models\ReassessmentDiffProjection;
use App\Models\StudentReadinessProjection;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class OverhaulWorkflowsTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_projections_are_populated_by_seeder_and_rebuild_command(): void
    {
        $this->assertGreaterThan(0, StudentReadinessProjection::count());
        $this->assertGreaterThan(0, ReassessmentDiffProjection::count());
        $this->assertGreaterThan(0, InstitutionAnalyticsProjection::count());

        $this->artisan('icl:rebuild-projections')->assertExitCode(0);
    }

    public function test_student_cannot_complete_activity_without_evidence_or_reflection(): void
    {
        $student = User::where('email', 'student@itats.ac.id')->firstOrFail();
        $this->actingAs($student);

        $plan = DevelopmentPlan::where('user_id', $student->id)->firstOrFail();
        $activity = DevelopmentActivity::where('plan_id', $plan->id)
            ->where('status', '!=', 'completed')
            ->firstOrFail();

        $res = $this->put("/development-plans/activities/{$activity->id}", [
            'status' => 'completed',
        ]);

        $res->assertSessionHasErrors(['reflection']);
        $this->assertNotEquals('completed', $activity->fresh()->status);

        // Completing with attached evidence succeeds and writes activity_evidence pivot
        $evidence = $student->evidence()->firstOrFail();
        $okRes = $this->put("/development-plans/activities/{$activity->id}", [
            'status' => 'completed',
            'evidence_ids' => [$evidence->id],
        ]);
        $okRes->assertRedirect('/development-plans');
        $this->assertEquals('completed', $activity->fresh()->status);
        $this->assertDatabaseHas('activity_evidence', [
            'activity_id' => $activity->id,
            'evidence_id' => $evidence->id,
        ]);
    }

    public function test_student_can_generate_accept_and_reject_ai_suggestions(): void
    {
        $student = User::where('email', 'student@itats.ac.id')->firstOrFail();
        $this->actingAs($student);

        $comp = Competency::firstOrFail();

        // Standard HTML form POST redirects cleanly instead of dumping raw JSON
        $res = $this->post('/development-plans/ai-suggest', [
            'competency_id' => $comp->id,
            'gap' => 1.5,
        ]);
        $res->assertRedirect('/development-plans');

        $gen = AiGeneration::where('user_id', $student->id)->latest()->firstOrFail();
        $this->assertEquals('deterministic-fallback', $gen->provider);
        $this->assertEquals('generated', $gen->status);

        // Accept creates real DevelopmentActivity
        $acceptRes = $this->post("/ai-generations/{$gen->id}/accept");
        $acceptRes->assertRedirect('/development-plans');
        $this->assertEquals('accepted', $gen->fresh()->status);

        // Second generation rejected
        $this->post('/development-plans/ai-suggest', ['competency_id' => $comp->id, 'gap' => 1.0]);
        $gen2 = AiGeneration::where('user_id', $student->id)->where('status', 'generated')->latest()->firstOrFail();
        $this->post("/ai-generations/{$gen2->id}/reject")->assertRedirect('/development-plans');
        $this->assertEquals('rejected', $gen2->fresh()->status);
    }

    public function test_student_can_revise_needs_revision_evidence_and_cannot_delete_verified(): void
    {
        $student = User::where('email', 'student@itats.ac.id')->firstOrFail();
        $this->actingAs($student);

        $revisionEv = $student->evidence()->where('validation_status', 'needs_revision')->firstOrFail();
        $comp = $revisionEv->competencies()->firstOrFail();

        $this->get("/evidence/{$revisionEv->id}/edit")->assertStatus(200);

        $updateRes = $this->put("/evidence/{$revisionEv->id}", [
            'title' => 'Dokumentasi Endpoint REST API Revisi Final',
            'type' => 'portfolio',
            'description' => 'Sudah menambahkan uji otorisasi 403 dan rate limiter.',
            'source_url' => 'https://github.com/example-itats/api-security-v2',
            'competency_ids' => [$comp->id],
        ]);
        $updateRes->assertRedirect('/evidence');

        $revisionEv->refresh();
        $this->assertEquals('pending', $revisionEv->validation_status);
        $this->assertEquals('Dokumentasi Endpoint REST API Revisi Final', $revisionEv->title);

        // Cannot delete verified evidence
        $verifiedEv = $student->evidence()->where('validation_status', 'verified')->firstOrFail();
        $this->delete("/evidence/{$verifiedEv->id}")->assertStatus(403);
    }

    public function test_settings_password_and_privacy_persist_and_public_portfolio_toggles(): void
    {
        $student = User::where('email', 'student@itats.ac.id')->firstOrFail();
        $this->actingAs($student);

        // Update password
        $this->put('/settings/password', [
            'current_password' => 'password',
            'password' => 'new-secure-pass-2026',
            'password_confirmation' => 'new-secure-pass-2026',
        ])->assertRedirect('/settings/account');
        $this->assertTrue(Hash::check('new-secure-pass-2026', $student->fresh()->password));

        // Update privacy & enable public portfolio
        $this->put('/settings/privacy', [
            'reviewer_visibility' => '1',
            'ai_consent' => '0',
            'public_portfolio_enabled' => '1',
        ])->assertRedirect('/settings/privacy');

        $student->refresh();
        $this->assertFalse($student->ai_consent);
        $this->assertTrue($student->public_portfolio_enabled);
        $this->assertNotNull($student->public_portfolio_slug);

        // Public portfolio is accessible without login
        $this->get("/p/{$student->public_portfolio_slug}")
            ->assertStatus(200)
            ->assertSee($student->name);

        // Disabling hides public portfolio with 404
        $this->put('/settings/privacy', [
            'reviewer_visibility' => '1',
            'ai_consent' => '1',
            'public_portfolio_enabled' => '0',
        ]);
        $this->get("/p/{$student->public_portfolio_slug}")->assertStatus(404);
    }

    public function test_support_ticket_persists_and_admin_can_manage_it(): void
    {
        $res = $this->post('/support', [
            'name' => 'Rizqi Penguji',
            'email' => 'rizqi@itats.ac.id',
            'category' => 'evidence',
            'message' => 'Mohon bantuan pengecekan format PDF bukti sertifikat.',
        ]);
        $res->assertRedirect('/support');

        $ticket = SupportTicket::where('email', 'rizqi@itats.ac.id')->firstOrFail();
        $this->assertEquals('open', $ticket->status);

        $admin = User::where('email', 'admin@itats.ac.id')->firstOrFail();
        $this->actingAs($admin);

        $this->get('/admin/support-tickets')->assertStatus(200)->assertSee('Rizqi Penguji');
        $this->put("/admin/support-tickets/{$ticket->id}", [
            'status' => 'resolved',
            'admin_note' => 'Format PDF maksimal 10MB sudah diverifikasi.',
        ])->assertRedirect('/admin/support-tickets');

        $this->assertEquals('resolved', $ticket->fresh()->status);
    }

    public function test_admin_can_update_career_mappings_assessments_and_view_analytics(): void
    {
        $admin = User::where('email', 'admin@itats.ac.id')->firstOrFail();
        $this->actingAs($admin);

        $career = Career::where('slug', 'devops-cloud-engineer')->firstOrFail();
        $comp = Competency::firstOrFail();

        $this->put("/admin/careers/{$career->id}", [
            'name' => 'DevOps & Cloud Engineer',
            'description' => 'Updated cloud infrastructure description.',
            'status' => 'published',
            'bump_version' => '1',
        ])->assertRedirect('/admin/careers');
        $this->assertEquals(2, $career->fresh()->version);

        $this->get("/admin/careers/{$career->id}/mappings")->assertStatus(200);
        $this->put("/admin/careers/{$career->id}/mappings", [
            'mappings' => [
                $comp->id => [
                    'enabled' => '1',
                    'required_level' => 4.5,
                    'priority' => 'high',
                    'weight' => 1.5,
                ],
            ],
        ])->assertRedirect("/admin/careers/{$career->id}/mappings");

        $this->get("/admin/careers/{$career->id}/assessments")->assertStatus(200);
        $this->post("/admin/careers/{$career->id}/assessments/items", [
            'competency_id' => $comp->id,
            'prompt' => 'Sejauh mana Anda mengelola pipeline CI/CD produksi?',
            'max_score' => 5.0,
        ])->assertRedirect("/admin/careers/{$career->id}/assessments");

        $this->get('/admin/analytics')->assertStatus(200)->assertSee('Analitik Kesiapan Program Studi');
        $this->post('/admin/analytics/rebuild')->assertRedirect('/admin/analytics');
    }

    public function test_reassessment_export_and_reviewer_history_and_student_inspector_work(): void
    {
        $student = User::where('email', 'student@itats.ac.id')->firstOrFail();
        $this->actingAs($student);

        $this->get('/reassessments')->assertStatus(200)->assertSee('Perbandingan Before / After');
        $this->get('/reassessments/export')->assertStatus(200)->assertSee('Laporan Ringkasan Progres Kompetensi');

        $this->post('/notifications/mark-read')->assertRedirect('/notifications');

        $reviewer = User::where('email', 'reviewer@itats.ac.id')->firstOrFail();
        $this->actingAs($reviewer);

        $this->get('/reviewer?tab=history')->assertStatus(200)->assertSee('Riwayat Verifikasi');
        $this->get("/reviewer/students/{$student->id}")->assertStatus(200)->assertSee($student->name);
    }
}
