<?php

namespace Tests\Feature;

use App\Models\AiGeneration;
use App\Models\Career;
use App\Models\Competency;
use App\Models\DevelopmentActivity;
use App\Models\DevelopmentPlan;
use App\Models\Evidence;
use App\Models\Reassessment;
use App\Models\User;
use App\Services\Ai\DeterministicFallbackProvider;
use App\Services\Ai\GeminiAiProvider;
use App\Services\AiSupportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AiProviderAndSecurityEdgeCasesTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_gemini_provider_parses_structured_json_response_via_http_fake(): void
    {
        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'text' => json_encode([
                                'summary' => 'Fokuskan latihan pada pengujian policy otorisasi dan sanitasi input.',
                                'recommended_activities' => [[
                                    'title' => 'Bangun Suite Uji Policy Laravel',
                                    'description' => 'Tulis test positif dan negatif untuk seluruh endpoint sensitif.',
                                    'expected_evidence' => 'Repositori GitHub dengan laporan PHPUnit hijau.',
                                    'priority' => 'high',
                                    'estimated_weeks' => 2,
                                ]],
                            ]),
                        ]],
                    ],
                ]],
            ], 200),
        ]);

        $student = User::where('email', 'student@itats.ac.id')->firstOrFail();
        $career = Career::where('slug', 'fullstack-web-developer')->firstOrFail();
        $comp = Competency::where('slug', 'restful-api-security-standard')->firstOrFail();

        $service = new AiSupportService(
            new GeminiAiProvider('fake-test-key', 'gemini-2.5-flash'),
            new DeterministicFallbackProvider
        );

        $res = $service->generateSuggestions($student, $comp->name, 2.0, $career, $comp);

        $this->assertEquals('gemini-api', $res['provider']);
        $this->assertEquals('gemini-2.5-flash', $res['model']);
        $this->assertFalse($res['used_fallback']);
        $this->assertCount(1, $res['recommended_activities']);
        $this->assertEquals('Bangun Suite Uji Policy Laravel', $res['recommended_activities'][0]['title']);
    }

    public function test_gemini_provider_failure_gracefully_falls_back_to_deterministic_provider(): void
    {
        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response(['error' => 'quota exceeded'], 503),
        ]);

        $student = User::where('email', 'student@itats.ac.id')->firstOrFail();
        $career = Career::where('slug', 'fullstack-web-developer')->firstOrFail();
        $comp = Competency::where('slug', 'postgresql-database-design')->firstOrFail();

        $service = new AiSupportService(
            new GeminiAiProvider('fake-test-key', 'gemini-2.5-flash'),
            new DeterministicFallbackProvider
        );

        $res = $service->generateSuggestions($student, $comp->name, 1.5, $career, $comp);

        $this->assertEquals('deterministic-fallback', $res['provider']);
        $this->assertTrue($res['used_fallback']);
        $this->assertNotEmpty($res['recommended_activities']);
    }

    public function test_ai_consent_disabled_never_calls_external_http_provider(): void
    {
        Http::fake();

        $student = User::where('email', 'student@itats.ac.id')->firstOrFail();
        $student->update(['ai_consent' => false]);
        $career = Career::where('slug', 'fullstack-web-developer')->firstOrFail();
        $comp = Competency::firstOrFail();

        $service = new AiSupportService(
            new GeminiAiProvider('fake-test-key', 'gemini-2.5-flash'),
            new DeterministicFallbackProvider
        );

        $res = $service->generateSuggestions($student, $comp->name, 1.0, $career, $comp);

        Http::assertNothingSent();
        $this->assertEquals('deterministic-fallback', $res['provider']);
        $this->assertFalse($res['ai_consent']);
    }

    public function test_student_cannot_accept_or_reject_another_students_ai_generation(): void
    {
        $student1 = User::where('email', 'student@itats.ac.id')->firstOrFail();
        $student2 = User::where('email', 'student2@itats.ac.id')->firstOrFail();

        $gen = AiGeneration::create([
            'user_id' => $student1->id,
            'purpose' => 'development_activity_suggestion',
            'input_reference' => ['competency_name' => 'Laravel'],
            'output_text' => 'Draft saran',
            'provider' => 'deterministic-fallback',
            'model' => 'icl-rule-advisor-v1',
            'status' => 'generated',
        ]);

        $this->actingAs($student2);
        $this->post("/ai-generations/{$gen->id}/accept")->assertStatus(403);
        $this->post("/ai-generations/{$gen->id}/reject")->assertStatus(403);
    }

    public function test_student_cannot_edit_or_delete_another_students_evidence(): void
    {
        $student1 = User::where('email', 'student@itats.ac.id')->firstOrFail();
        $student2 = User::where('email', 'student2@itats.ac.id')->firstOrFail();
        $ev = Evidence::where('user_id', $student1->id)->where('validation_status', 'pending')->firstOrFail();

        $this->actingAs($student2);
        $this->get("/evidence/{$ev->id}/edit")->assertStatus(403);
        $this->delete("/evidence/{$ev->id}")->assertStatus(403);
    }

    public function test_student_can_generate_activities_from_gaps_and_delete_activity(): void
    {
        $student = User::where('email', 'student@itats.ac.id')->firstOrFail();
        $this->actingAs($student);

        $this->post('/development-plans/generate-from-gaps')->assertRedirect('/development-plans');

        $plan = DevelopmentPlan::where('user_id', $student->id)->firstOrFail();
        $activity = DevelopmentActivity::where('plan_id', $plan->id)->latest()->firstOrFail();

        $this->delete("/development-plans/activities/{$activity->id}")->assertRedirect('/development-plans');
        $this->assertDatabaseMissing('development_activities', ['id' => $activity->id]);
    }

    public function test_password_update_rejects_wrong_current_password(): void
    {
        $student = User::where('email', 'student@itats.ac.id')->firstOrFail();
        $this->actingAs($student);

        $this->put('/settings/password', [
            'current_password' => 'wrong-password',
            'password' => 'new-password-2026',
            'password_confirmation' => 'new-password-2026',
        ])->assertSessionHasErrors(['current_password']);
    }

    public function test_admin_cannot_delete_competency_used_in_snapshots_but_can_edit_it(): void
    {
        $admin = User::where('email', 'admin@itats.ac.id')->firstOrFail();
        $this->actingAs($admin);

        $comp = Competency::where('slug', 'php-laravel-framework')->firstOrFail();

        $this->put("/admin/competencies/{$comp->id}", [
            'name' => 'PHP & Laravel Framework',
            'domain' => 'Technical',
            'description' => 'Updated competency standard description for 2026.',
        ])->assertRedirect('/admin/competencies');

        $this->delete("/admin/competencies/{$comp->id}")->assertRedirect('/admin/competencies')->assertSessionHas('error');
        $this->assertDatabaseHas('competencies', ['id' => $comp->id]);
    }

    public function test_reassessment_index_supports_explicit_snapshot_comparison_query(): void
    {
        $student = User::where('email', 'student@itats.ac.id')->firstOrFail();
        $this->actingAs($student);

        $reassessments = Reassessment::where('user_id', $student->id)->orderByDesc('created_at')->get();
        $this->assertGreaterThanOrEqual(2, $reassessments->count());

        $this->get('/reassessments?current='.$reassessments[0]->id.'&previous='.$reassessments[1]->id)
            ->assertStatus(200)
            ->assertSee('Perbandingan Before / After');
    }
}
