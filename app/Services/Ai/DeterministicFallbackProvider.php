<?php

namespace App\Services\Ai;

class DeterministicFallbackProvider implements AiProviderInterface
{
    public function providerName(): string
    {
        return 'deterministic-fallback';
    }

    public function modelName(): string
    {
        return 'icl-rule-advisor-v1';
    }

    public function generate(string $purpose, array $context): array
    {
        $competency = (string) ($context['competency_name'] ?? 'Kompetensi Target');
        $gap = (float) ($context['gap'] ?? 1.0);
        $careerName = (string) ($context['career_name'] ?? 'Karier Target');
        $compLower = strtolower($competency);
        $weeks = max(2, (int) ceil($gap * 3));

        if ($purpose === 'gap_explanation') {
            return [
                'summary' => "Kesenjangan {$gap} tingkat pada {$competency} untuk jalur {$careerName} muncul karena skor asesmen dan jumlah bukti terverifikasi belum melampaui target minimum. Prioritaskan satu proyek portofolio terukur agar reviewer dapat memvalidasi peningkatan level.",
                'recommended_activities' => [],
            ];
        }

        if ($purpose === 'evidence_summary') {
            $evidenceCount = (int) ($context['evidence_count'] ?? 0);

            return [
                'summary' => "Tercatat {$evidenceCount} bukti untuk kompetensi {$competency}. Pastikan tautan repositori atau berkas sertifikat menyertakan deskripsi kontribusi teknis Anda agar proses verifikasi dosen berjalan cepat.",
                'recommended_activities' => [],
            ];
        }

        $activities = match (true) {
            str_contains($compLower, 'data') || str_contains($compLower, 'sql') || str_contains($compLower, 'postgres') => [
                [
                    'title' => "Optimasi Skema & Indexing Relasional untuk {$competency}",
                    'description' => 'Rancang skema ternormalisasi, uji EXPLAIN ANALYZE pada kueri agregasi, dan dokumentasikan perbandingan latensi sebelum serta sesudah penambahan indeks.',
                    'expected_evidence' => 'Repositori Git berisi file migrasi SQL, hasil benchmark EXPLAIN ANALYZE, dan diagram ERD.',
                    'priority' => $gap >= 1.5 ? 'high' : 'medium',
                    'estimated_weeks' => $weeks,
                ],
                [
                    'title' => "Studi Kasus Transaksi ACID & Migrasi Data {$careerName}",
                    'description' => 'Implementasikan transaksi atomik multi-tabel beserta uji regresi rollback saat terjadi galat input.',
                    'expected_evidence' => 'Tautan pull request atau repositori dengan automated test transaksi hijau.',
                    'priority' => 'medium',
                    'estimated_weeks' => max(2, $weeks - 1),
                ],
            ],
            str_contains($compLower, 'api') || str_contains($compLower, 'security') || str_contains($compLower, 'laravel') || str_contains($compLower, 'php') => [
                [
                    'title' => "Implementasi Endpoint Aman & Uji Otorisasi pada {$competency}",
                    'description' => 'Bangun modul REST API dengan Form Request validation, policy authorization, rate limiting, dan uji negatif 401/403/422 menggunakan PHPUnit.',
                    'expected_evidence' => 'Repositori GitHub proyek dengan dokumentasi OpenAPI/README dan laporan hasil PHPUnit.',
                    'priority' => $gap >= 1.5 ? 'high' : 'medium',
                    'estimated_weeks' => $weeks,
                ],
                [
                    'title' => "Audit Keamanan Input & Penanganan Eror {$competency}",
                    'description' => 'Review celah mass-assignment, IDOR, dan sanitasi unggahan berkas pada proyek web kampus, lalu terapkan perbaikan terukur.',
                    'expected_evidence' => 'Laporan audit singkat (PDF/Markdown) dan commit perbaikan di Git.',
                    'priority' => 'medium',
                    'estimated_weeks' => 2,
                ],
            ],
            str_contains($compLower, 'cloud') || str_contains($compLower, 'devops') || str_contains($compLower, 'docker') || str_contains($compLower, 'ci') => [
                [
                    'title' => "Kontainerisasi Multi-Service & Pipeline CI untuk {$competency}",
                    'description' => 'Susun Dockerfile multi-stage, docker-compose untuk aplikasi dan PostgreSQL, serta workflow GitHub Actions yang menjalankan build dan test otomatis.',
                    'expected_evidence' => 'Tautan repositori publik dengan workflow GitHub Actions berstatus passed.',
                    'priority' => $gap >= 1.5 ? 'high' : 'medium',
                    'estimated_weeks' => $weeks,
                ],
            ],
            default => [
                [
                    'title' => "Proyek Portofolio Terarah: {$competency}",
                    'description' => "Susun satu proyek terapan yang mempraktikkan indikator inti {$competency} sesuai standar {$careerName}, lengkap dengan dokumentasi arsitektur dan uji verifikasi.",
                    'expected_evidence' => 'Tautan repositori proyek atau laporan PDF beserta tangkapan layar hasil pengujian.',
                    'priority' => $gap >= 1.5 ? 'high' : 'medium',
                    'estimated_weeks' => $weeks,
                ],
            ],
        };

        return [
            'summary' => "Saran terstruktur (mode fallback deterministik) untuk menutup selisih {$gap} tingkat pada {$competency} dalam estimasi {$weeks} minggu (4 sampai 6 jam per minggu).",
            'recommended_activities' => $activities,
        ];
    }
}
