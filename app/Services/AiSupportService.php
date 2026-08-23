<?php

namespace App\Services;

use App\Models\AiGeneration;
use App\Models\User;

class AiSupportService
{
    /**
     * Generate non-authoritative AI activity recommendations & gap summaries with contextual heuristics.
     */
    public function generateSuggestions(User $user, string $competencyName, float $gap): array
    {
        $compLower = strtolower($competencyName);
        $contextualAdvice = "";

        if (str_contains($compLower, 'data') || str_contains($compLower, 'sql') || str_contains($compLower, 'postgres')) {
            $contextualAdvice = "• Pelajari perancangan schema normalisasi & indexing performa tinggi pada PostgreSQL/MySQL.\n• Bangun proyek analisis data nyata atau query optimizer benchmark.";
        } elseif (str_contains($compLower, 'web') || str_contains($compLower, 'php') || str_contains($compLower, 'laravel') || str_contains($compLower, 'backend')) {
            $contextualAdvice = "• Pelajari pola desain Repository/Service Layer, Eloquent ORM, dan pengamanan endpoint RESTful API.\n• Buat aplikasi web monolitik/microservice terintegrasi dengan validasi dan otentikasi lengkap.";
        } elseif (str_contains($compLower, 'cloud') || str_contains($compLower, 'devops') || str_contains($compLower, 'docker')) {
            $contextualAdvice = "• Praktikkan kontainerisasi aplikasi multi-service dengan Docker Compose dan otomatisasi CI/CD GitHub Actions.\n• Terapkan deployment pada platform cloud (Railway/Nixpacks/VPS).";
        } elseif (str_contains($compLower, 'ui') || str_contains($compLower, 'ux') || str_contains($compLower, 'design') || str_contains($compLower, 'frontend')) {
            $contextualAdvice = "• Desain user flow & wireframe sistem di Figma dengan standar Design System (Shadcn/Tailwind).\n• Implementasikan komponen responsif dual-mode (Light/Dark) dengan aksesibilitas tinggi.";
        } else {
            $contextualAdvice = "• Ikuti modul pembelajaran terstruktur dan sertifikasi kompetensi terkait {$competencyName}.\n• Dokumentasikan implementasi studi kasus nyata dalam portofolio digital.";
        }

        $output = "Rekomendasi Rencana Pengembangan Mandiri (AI Learning Advisor):\n"
            . "--------------------------------------------------------\n"
            . "Target Kompetensi: {$competencyName} (Kesenjangan Level: +{$gap})\n\n"
            . "Langkah Aksi Rekomendasi:\n"
            . "1. Pendalaman Materi Teori & Fundamental:\n   {$contextualAdvice}\n"
            . "2. Implementasi Proyek Portofolio:\n   • Selesaikan minimal 1 proyek praktis yang mendemonstrasikan penguasaan {$competencyName}.\n"
            . "3. Verifikasi Bukti Kompetensi:\n   • Unggah repositori Git, sertifikat, atau dokumen laporan proyek ke menu 'Tambah Bukti' di ICL ITATS agar ditinjau oleh Career Reviewer.\n"
            . "--------------------------------------------------------\n"
            . "Estimasi Waktu Penyelesaian Gap: " . max(2, ceil($gap * 4)) . " Minggu (4-6 jam/minggu).";

        $generation = AiGeneration::create([
            'user_id' => $user->id,
            'purpose' => 'development_activity_suggestion',
            'input_reference' => ['competency' => $competencyName, 'gap' => $gap],
            'output_text' => $output,
            'provider' => 'icl-heuristic-ai-v2',
            'model' => 'gpt-4o-mini-compatible',
            'status' => 'generated',
        ]);

        return [
            'id' => $generation->id,
            'output' => $output,
            'status' => $generation->status,
        ];
    }
}
