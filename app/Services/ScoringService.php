<?php

namespace App\Services;

use App\Models\Career;
use App\Models\User;

class ScoringService
{
    public const RULE_VERSION = 'v1.1';

    private const MAX_VERIFIED_BONUS = 2.0;

    private const MAX_PROVISIONAL_BONUS = 1.0;

    private const PRIORITY_RANK = [
        'high' => 3,
        'medium' => 2,
        'low' => 1,
    ];

    /**
     * Calculate deterministic, weighted competency gaps for a user against a target career.
     * Verified evidence adds +1.0 * relevance (capped at +2.0); pending adds +0.5 * relevance (capped at +1.0).
     */
    public function calculateGap(User $user, Career $career): array
    {
        $career->loadMissing('competencies');

        $userEvidence = $user->evidence()
            ->with('competencies')
            ->get();

        $latestAttempt = $user->assessmentAttempts()
            ->where('career_id', $career->id)
            ->with('results')
            ->latest('submitted_at')
            ->latest('created_at')
            ->first();

        $results = [];

        foreach ($career->competencies as $competency) {
            $requiredLevel = (float) $competency->pivot->required_level;
            $weight = max(0.1, (float) ($competency->pivot->weight ?? 1.0));
            $priority = (string) ($competency->pivot->priority ?? 'medium');

            $assessmentScore = 0.0;
            if ($latestAttempt) {
                $itemResult = $latestAttempt->results->firstWhere('competency_id', $competency->id);
                if ($itemResult) {
                    $assessmentScore = (float) $itemResult->score;
                }
            }

            $verifiedBonus = 0.0;
            $provisionalBonus = 0.0;
            $verifiedCount = 0;
            $pendingCount = 0;
            $needsRevisionCount = 0;

            foreach ($userEvidence as $ev) {
                $matchingComp = $ev->competencies->firstWhere('id', $competency->id);
                if (! $matchingComp) {
                    continue;
                }

                $relevance = min(1.0, max(0.1, (float) ($matchingComp->pivot->relevance ?? 1.0)));

                if ($ev->validation_status === 'verified') {
                    $verifiedCount++;
                    $verifiedBonus += 1.0 * $relevance;
                } elseif ($ev->validation_status === 'pending') {
                    $pendingCount++;
                    $provisionalBonus += 0.5 * $relevance;
                } elseif ($ev->validation_status === 'needs_revision') {
                    $needsRevisionCount++;
                }
            }

            $verifiedBonus = min(self::MAX_VERIFIED_BONUS, round($verifiedBonus, 2));
            $provisionalBonus = min(self::MAX_PROVISIONAL_BONUS, round($provisionalBonus, 2));
            $evidenceCount = $verifiedCount + $pendingCount;
            $verifiedLevel = min(5.0, round($assessmentScore + $verifiedBonus, 2));
            $currentLevel = min(5.0, round($assessmentScore + $verifiedBonus + $provisionalBonus, 2));

            if ($currentLevel == 0.0 && $evidenceCount === 0 && ! $latestAttempt) {
                $status = 'belum_dinilai';
            } elseif ($verifiedCount > 0 && $verifiedLevel >= $requiredLevel) {
                $status = 'terverifikasi';
            } elseif ($currentLevel >= $requiredLevel) {
                $status = 'memenuhi';
            } else {
                $status = 'perlu_ditingkatkan';
            }

            $gap = max(0.0, round($requiredLevel - $currentLevel, 2));
            $weightedGap = round($gap * $weight, 2);

            $results[] = [
                'competency_id' => $competency->id,
                'name' => $competency->name,
                'slug' => $competency->slug,
                'domain' => $competency->domain,
                'priority' => $priority,
                'weight' => $weight,
                'required_level' => $requiredLevel,
                'current_level' => $currentLevel,
                'verified_level' => $verifiedLevel,
                'gap' => $gap,
                'weighted_gap' => $weightedGap,
                'status' => $status,
                'evidence_count' => $evidenceCount,
                'verified_evidence_count' => $verifiedCount,
                'pending_evidence_count' => $pendingCount,
                'needs_revision_count' => $needsRevisionCount,
                'rule_version' => self::RULE_VERSION,
                'breakdown' => [
                    'assessment_score' => round($assessmentScore, 2),
                    'verified_bonus' => $verifiedBonus,
                    'provisional_bonus' => $provisionalBonus,
                    'weight' => $weight,
                    'rule_version' => self::RULE_VERSION,
                ],
                'explanation' => $this->generateExplanation(
                    $competency->name,
                    $requiredLevel,
                    $currentLevel,
                    $gap,
                    $status,
                    $verifiedCount,
                    $pendingCount,
                    $assessmentScore
                ),
            ];
        }

        usort($results, function (array $a, array $b): int {
            $gapCompare = ($b['gap'] > 0 ? 1 : 0) <=> ($a['gap'] > 0 ? 1 : 0);
            if ($gapCompare !== 0) {
                return $gapCompare;
            }

            $priorityCompare = (self::PRIORITY_RANK[$b['priority']] ?? 0) <=> (self::PRIORITY_RANK[$a['priority']] ?? 0);
            if ($priorityCompare !== 0) {
                return $priorityCompare;
            }

            return $b['weighted_gap'] <=> $a['weighted_gap'];
        });

        return $results;
    }

    /**
     * Compute weighted readiness metrics (0 to 100%) from calculated gap rows.
     */
    public function summarizeReadiness(array $gaps): array
    {
        if (empty($gaps)) {
            return [
                'readiness_score' => 0.0,
                'weighted_current_avg' => 0.0,
                'weighted_required_avg' => 0.0,
                'total_competencies' => 0,
                'met_count' => 0,
                'verified_count' => 0,
                'gap_count' => 0,
                'top_gap' => null,
            ];
        }

        $totalWeight = 0.0;
        $weightedCurrentSum = 0.0;
        $weightedRequiredSum = 0.0;
        $weightedAttainmentSum = 0.0;
        $metCount = 0;
        $verifiedCount = 0;
        $gapCount = 0;

        foreach ($gaps as $item) {
            $weight = (float) ($item['weight'] ?? 1.0);
            $req = (float) $item['required_level'];
            $curr = (float) $item['current_level'];

            $totalWeight += $weight;
            $weightedCurrentSum += $curr * $weight;
            $weightedRequiredSum += $req * $weight;
            $ratio = $req > 0 ? min(1.0, $curr / $req) : 1.0;
            $weightedAttainmentSum += $ratio * $weight;

            if ($item['status'] === 'terverifikasi') {
                $verifiedCount++;
                $metCount++;
            } elseif ($item['status'] === 'memenuhi') {
                $metCount++;
            } else {
                $gapCount++;
            }
        }

        $topGap = collect($gaps)->first(fn (array $g) => $g['gap'] > 0);

        return [
            'readiness_score' => $totalWeight > 0 ? round(($weightedAttainmentSum / $totalWeight) * 100, 1) : 0.0,
            'weighted_current_avg' => $totalWeight > 0 ? round($weightedCurrentSum / $totalWeight, 2) : 0.0,
            'weighted_required_avg' => $totalWeight > 0 ? round($weightedRequiredSum / $totalWeight, 2) : 0.0,
            'total_competencies' => count($gaps),
            'met_count' => $metCount,
            'verified_count' => $verifiedCount,
            'gap_count' => $gapCount,
            'top_gap' => $topGap,
        ];
    }

    private function generateExplanation(
        string $name,
        float $req,
        float $curr,
        float $gap,
        string $status,
        int $verifiedCount,
        int $pendingCount,
        float $assessmentScore
    ): string {
        if ($status === 'terverifikasi') {
            return "Memenuhi standar ({$curr}/{$req}) melalui asesmen {$assessmentScore} dan {$verifiedCount} bukti terverifikasi dosen (Rule ".self::RULE_VERSION.').';
        }
        if ($status === 'memenuhi') {
            return "Mencapai target ({$curr}/{$req}) secara provisional dengan {$pendingCount} bukti menunggu verifikasi reviewer (Rule ".self::RULE_VERSION.').';
        }
        if ($status === 'belum_dinilai') {
            return "Belum ada asesmen atau bukti kemampuan untuk kompetensi {$name}. Mulai dari asesmen mandiri atau unggah bukti awal.";
        }

        return "Selisih {$gap} tingkat ({$curr} dari target {$req}; asesmen {$assessmentScore}, {$verifiedCount} terverifikasi, {$pendingCount} menunggu review). Perlu aktivitas belajar dan bukti baru.";
    }
}
