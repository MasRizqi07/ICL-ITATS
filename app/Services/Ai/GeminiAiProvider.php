<?php

namespace App\Services\Ai;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class GeminiAiProvider implements AiProviderInterface
{
    public function __construct(
        private readonly string $apiKey,
        private readonly string $model = 'gemini-2.5-flash'
    ) {}

    public function providerName(): string
    {
        return 'gemini-api';
    }

    public function modelName(): string
    {
        return $this->model;
    }

    public function generate(string $purpose, array $context): array
    {
        $prompt = $this->buildPrompt($purpose, $context);
        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$this->model}:generateContent";

        $response = Http::timeout(15)
            ->retry(1, 300)
            ->withQueryParameters(['key' => $this->apiKey])
            ->post($url, [
                'contents' => [
                    ['parts' => [['text' => $prompt]]],
                ],
                'generationConfig' => [
                    'responseMimeType' => 'application/json',
                    'temperature' => 0.3,
                ],
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('Gemini API request failed with HTTP '.$response->status());
        }

        $rawText = (string) data_get($response->json(), 'candidates.0.content.parts.0.text', '');
        $cleaned = trim(preg_replace('/^```(?:json)?\s*|\s*```$/m', '', $rawText) ?? '');
        $decoded = json_decode($cleaned, true);

        if (! is_array($decoded) || ! isset($decoded['summary']) || ! is_string($decoded['summary'])) {
            throw new RuntimeException('Gemini API returned invalid structured JSON payload.');
        }

        $activities = [];
        foreach (($decoded['recommended_activities'] ?? []) as $act) {
            if (! is_array($act) || empty($act['title']) || empty($act['description'])) {
                continue;
            }
            $priority = in_array($act['priority'] ?? '', ['high', 'medium', 'low'], true)
                ? $act['priority']
                : 'medium';

            $activities[] = [
                'title' => mb_substr((string) $act['title'], 0, 200),
                'description' => mb_substr((string) $act['description'], 0, 1000),
                'expected_evidence' => mb_substr((string) ($act['expected_evidence'] ?? 'Repositori proyek atau sertifikat relevan'), 0, 500),
                'priority' => $priority,
                'estimated_weeks' => max(1, min(16, (int) ($act['estimated_weeks'] ?? 2))),
            ];
        }

        return [
            'summary' => $decoded['summary'],
            'recommended_activities' => $activities,
        ];
    }

    private function buildPrompt(string $purpose, array $context): string
    {
        $jsonContext = json_encode($context, JSON_UNESCAPED_UNICODE);

        return "Anda adalah penasihat pembelajaran karier universitas (non-otoritatif) untuk platform ICL ITATS.\n"
            ."Bahasa output: Bahasa Indonesia natural, lugas, tanpa em dash, tanpa kata promosi berlebihan.\n"
            ."Tujuan: {$purpose}\n"
            ."Konteks anonim (tanpa data pribadi): {$jsonContext}\n"
            ."Kembalikan HANYA JSON valid dengan struktur tepat:\n"
            .'{"summary":"ringkasan 2-3 kalimat berbasis data konteks","recommended_activities":[{"title":"judul konkret","description":"langkah kerja jelas","expected_evidence":"artefak bukti terukur","priority":"high|medium|low","estimated_weeks":2}]}';
    }
}
