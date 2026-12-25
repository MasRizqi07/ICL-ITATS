<?php

namespace Tests\Unit;

use App\Models\Career;
use App\Models\CareerCompetency;
use App\Models\Competency;
use App\Models\Evidence;
use App\Models\User;
use App\Services\ScoringService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScoringServiceV11Test extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_verified_and_provisional_bonuses_are_capped_and_relevance_scaled(): void
    {
        $student = User::create([
            'name' => 'Cap Test Student',
            'email' => 'captest@itats.ac.id',
            'password' => 'password',
            'role' => 'student',
        ]);

        $career = Career::create([
            'name' => 'Test Engineering Track',
            'slug' => 'test-engineering-track',
            'description' => 'Testing weighted scoring rules',
            'status' => 'published',
        ]);

        $compHigh = Competency::create([
            'name' => 'Core Systems Testing',
            'slug' => 'core-systems-testing',
            'description' => 'Systems testing',
            'domain' => 'Technical',
        ]);

        $compLow = Competency::create([
            'name' => 'Basic Documentation',
            'slug' => 'basic-documentation',
            'description' => 'Docs',
            'domain' => 'SoftSkill',
        ]);

        CareerCompetency::create([
            'career_id' => $career->id,
            'competency_id' => $compHigh->id,
            'required_level' => 4.5,
            'priority' => 'high',
            'weight' => 2.0,
            'rule_version' => 'v1.1',
        ]);

        CareerCompetency::create([
            'career_id' => $career->id,
            'competency_id' => $compLow->id,
            'required_level' => 3.0,
            'priority' => 'low',
            'weight' => 1.0,
            'rule_version' => 'v1.1',
        ]);

        // Attach 4 verified evidences (raw +4.0, must be capped at +2.0)
        for ($i = 1; $i <= 4; $i++) {
            $ev = Evidence::create([
                'user_id' => $student->id,
                'title' => "Verified Project {$i}",
                'type' => 'project',
                'description' => 'Verified evidence item',
                'source_url' => "https://example.com/p{$i}",
                'validation_status' => 'verified',
            ]);
            $ev->competencies()->attach($compHigh->id, ['relevance' => 1.0]);
        }

        // Attach 3 pending evidences (raw +1.5, must be capped at +1.0)
        for ($i = 1; $i <= 3; $i++) {
            $ev = Evidence::create([
                'user_id' => $student->id,
                'title' => "Pending Project {$i}",
                'type' => 'project',
                'description' => 'Pending evidence item',
                'source_url' => "https://example.com/pend{$i}",
                'validation_status' => 'pending',
            ]);
            $ev->competencies()->attach($compHigh->id, ['relevance' => 1.0]);
        }

        $service = new ScoringService;
        $gaps = $service->calculateGap($student, $career);

        // Priority high with open gap must sort first
        $this->assertEquals($compHigh->id, $gaps[0]['competency_id']);
        $this->assertEquals(2.0, $gaps[0]['breakdown']['verified_bonus']);
        $this->assertEquals(1.0, $gaps[0]['breakdown']['provisional_bonus']);
        $this->assertEquals(3.0, $gaps[0]['current_level']);
        $this->assertEquals(1.5, $gaps[0]['gap']);
        $this->assertEquals(3.0, $gaps[0]['weighted_gap']);
        $this->assertEquals(ScoringService::RULE_VERSION, $gaps[0]['rule_version']);

        $summary = $service->summarizeReadiness($gaps);
        $this->assertGreaterThan(0, $summary['readiness_score']);
        $this->assertEquals(2, $summary['total_competencies']);
    }
}
