<?php

namespace App\Services\Ai;

interface AiProviderInterface
{
    public function providerName(): string;

    public function modelName(): string;

    /**
     * @param  array<string, mixed>  $context
     * @return array{summary: string, recommended_activities: array<int, array{title: string, description: string, expected_evidence: string, priority: string, estimated_weeks: int}>}
     */
    public function generate(string $purpose, array $context): array;
}
