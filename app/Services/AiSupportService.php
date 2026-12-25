<?php

namespace App\Services;

use App\Models\AiGeneration;
use App\Models\Career;
use App\Models\Competency;
use App\Models\DevelopmentActivity;
use App\Models\DevelopmentPlan;
use App\Models\User;
use App\Services\Ai\AiProviderInterface;
use App\Services\Ai\DeterministicFallbackProvider;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class AiSupportService
{
    public function __construct(
        protected AiProviderInterface $provider,
        protected DeterministicFallbackProvider $fallbackProvider
    ) {}

    /**
     * Staged AI pipeline: acquire minimized context -> prepare -> process (with fallback) -> parse -> persist.
     * PII such as student name, email, and bio is never transmitted to external providers.
     */
    public function generateSuggestions(
        User $user,
        string $competencyName,
        float $gap,
        ?Career $career = null,
        ?Competency $competency = null,
        string $purpose = 'development_activity_suggestion'
    ): array {
        $context = [
            'career_name' => $career?->name ?? 'Target Karier',
            'competency_id' => $competency?->id,
            'competency_name' => $competencyName,
            'competency_domain' => $competency?->domain,
            'gap' => round(max(0.0, $gap), 2),
        ];

        $allowExternal = (bool) ($user->ai_consent ?? true);
        $activeProvider = $allowExternal ? $this->provider : $this->fallbackProvider;
        $providerUsed = $activeProvider->providerName();
        $modelUsed = $activeProvider->modelName();
        $usedFallback = ! $allowExternal || $activeProvider instanceof DeterministicFallbackProvider;
        $cacheKey = 'icl_ai:'.md5($providerUsed.'|'.$purpose.'|'.json_encode($context));

        try {
            $structured = Cache::remember($cacheKey, now()->addMinutes(15), function () use ($activeProvider, $purpose, $context) {
                return $activeProvider->generate($purpose, $context);
            });
        } catch (\Throwable $e) {
            Log::warning('External AI provider failed; switching to deterministic fallback.', [
                'provider' => $providerUsed,
                'purpose' => $purpose,
                'error' => $e->getMessage(),
            ]);

            $structured = $this->fallbackProvider->generate($purpose, $context);
            $providerUsed = $this->fallbackProvider->providerName();
            $modelUsed = $this->fallbackProvider->modelName();
            $usedFallback = true;
        }

        $formattedOutput = $this->renderPlainText($competencyName, $gap, $structured);

        $generation = AiGeneration::create([
            'user_id' => $user->id,
            'purpose' => $purpose,
            'input_reference' => array_merge($context, [
                'structured' => $structured,
                'used_fallback' => $usedFallback,
            ]),
            'output_text' => $formattedOutput,
            'provider' => $providerUsed,
            'model' => $modelUsed,
            'status' => 'generated',
        ]);

        return [
            'id' => $generation->id,
            'output' => $formattedOutput,
            'summary' => $structured['summary'],
            'recommended_activities' => $structured['recommended_activities'],
            'provider' => $providerUsed,
            'model' => $modelUsed,
            'used_fallback' => $usedFallback,
            'ai_consent' => $allowExternal,
            'status' => $generation->status,
        ];
    }

    public function acceptSuggestion(User $user, AiGeneration $generation, Career $career, ?array $editedPayload = null): ?DevelopmentActivity
    {
        $inputRef = is_array($generation->input_reference) ? $generation->input_reference : [];
        $activities = data_get($inputRef, 'structured.recommended_activities', []);
        $first = $activities[0] ?? null;

        $competencyId = $editedPayload['competency_id']
            ?? ($inputRef['competency_id'] ?? null)
            ?? $career->competencies()->first()?->id
            ?? Competency::first()?->id;

        $title = $editedPayload['title'] ?? ($first['title'] ?? 'Tindak Lanjut Saran AI');
        $description = $editedPayload['description'] ?? ($first['description'] ?? $generation->output_text);
        $expectedEvidence = $editedPayload['expected_evidence'] ?? ($first['expected_evidence'] ?? 'Repositori proyek atau sertifikat relevan');
        $priority = $editedPayload['priority'] ?? ($first['priority'] ?? 'medium');
        $weeks = (int) ($first['estimated_weeks'] ?? 2);

        $created = null;
        if ($competencyId) {
            $plan = DevelopmentPlan::firstOrCreate(
                ['user_id' => $user->id, 'career_id' => $career->id],
                ['status' => 'active']
            );

            $created = DevelopmentActivity::create([
                'plan_id' => $plan->id,
                'competency_id' => $competencyId,
                'title' => mb_substr((string) $title, 0, 255),
                'description' => (string) $description,
                'expected_evidence' => (string) $expectedEvidence,
                'priority' => in_array($priority, ['high', 'medium', 'low'], true) ? $priority : 'medium',
                'status' => 'in_progress',
                'target_date' => now()->addWeeks(max(1, $weeks))->toDateString(),
            ]);
        }

        $generation->update([
            'status' => $editedPayload ? 'edited' : 'accepted',
            'output_text' => $editedPayload['description'] ?? $generation->output_text,
        ]);

        return $created;
    }

    public function rejectSuggestion(AiGeneration $generation): void
    {
        $generation->update(['status' => 'rejected']);
    }

    private function renderPlainText(string $competencyName, float $gap, array $structured): string
    {
        $lines = [
            "Ringkasan Saran untuk {$competencyName} (Selisih Gap: {$gap}):",
            $structured['summary'] ?? '',
        ];

        $activities = $structured['recommended_activities'] ?? [];
        if (! empty($activities)) {
            $lines[] = '';
            $lines[] = 'Rekomendasi Aktivitas:';
            foreach ($activities as $idx => $act) {
                $num = $idx + 1;
                $lines[] = "{$num}. {$act['title']} (Prioritas: {$act['priority']}, Estimasi: {$act['estimated_weeks']} minggu)";
                $lines[] = "   Langkah: {$act['description']}";
                $lines[] = "   Ekspektasi Bukti: {$act['expected_evidence']}";
            }
        }

        return implode("\n", $lines);
    }
}
