<?php

namespace Database\Seeders;

use App\Models\Assessment;
use App\Models\AssessmentAttempt;
use App\Models\AssessmentItem;
use App\Models\AssessmentResult;
use App\Models\Career;
use App\Models\CareerCompetency;
use App\Models\Competency;
use App\Models\CompetencySnapshot;
use App\Models\DevelopmentActivity;
use App\Models\DevelopmentPlan;
use App\Models\Evidence;
use App\Models\Feedback;
use App\Models\Reassessment;
use App\Models\User;
use App\Projections\InstitutionAnalyticsProjector;
use App\Projections\ReassessmentDiffProjector;
use App\Services\ScoringService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Demo accounts (clearly labeled as demo data for GEMASTIK XIX evaluation)
        $student = User::firstOrCreate(
            ['email' => 'student@itats.ac.id'],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Budi Santoso (Demo Mahasiswa ITATS)',
                'password' => Hash::make('password'),
                'role' => 'student',
                'program' => 'Teknik Informatika',
                'semester' => 6,
                'bio' => 'Akun demo mahasiswa Teknik Informatika yang fokus pada rekayasa perangkat lunak web.',
                'reviewer_visibility' => true,
                'ai_consent' => true,
            ]
        );

        $student2 = User::firstOrCreate(
            ['email' => 'student2@itats.ac.id'],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Nadia Rahmawati (Demo Mahasiswa SI)',
                'password' => Hash::make('password'),
                'role' => 'student',
                'program' => 'Sistem Informasi',
                'semester' => 5,
                'bio' => 'Akun demo mahasiswa Sistem Informasi yang mengejar jalur rekayasa data dan analitik.',
                'reviewer_visibility' => true,
                'ai_consent' => true,
            ]
        );

        $reviewer = User::firstOrCreate(
            ['email' => 'reviewer@itats.ac.id'],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Dr. Ahmad Rizal, M.T. (Demo Reviewer)',
                'password' => Hash::make('password'),
                'role' => 'reviewer',
                'program' => 'Teknik Informatika',
                'bio' => 'Akun demo dosen penilai bukti kompetensi dan umpan balik karier.',
            ]
        );

        $admin = User::firstOrCreate(
            ['email' => 'admin@itats.ac.id'],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Administrator ICL ITATS',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'bio' => 'Pengelola kurikulum kompetensi dan profil karier institusi ITATS.',
            ]
        );

        // Competency dictionary
        $compLaravel = Competency::firstOrCreate(
            ['slug' => 'php-laravel-framework'],
            [
                'name' => 'PHP & Laravel Framework',
                'description' => 'Menguasai arsitektur MVC, Eloquent ORM, routing, middleware, policy otorisasi, dan pengujian otomatis PHPUnit di Laravel.',
                'domain' => 'Technical',
            ]
        );

        $compPostgres = Competency::firstOrCreate(
            ['slug' => 'postgresql-database-design'],
            [
                'name' => 'PostgreSQL & Database Design',
                'description' => 'Perancangan ERD relasional, normalisasi, indeksasi kueri, transaksi ACID, dan manajemen migrasi basis data.',
                'domain' => 'Technical',
            ]
        );

        $compFrontend = Competency::firstOrCreate(
            ['slug' => 'frontend-ui-saas-design-tokens'],
            [
                'name' => 'Frontend UI & SaaS Design Tokens',
                'description' => 'Penerapan HTML5 semantik, CSS responsif lintas breakpoint, Tailwind CSS, dan standar aksesibilitas WCAG 2.2 AA.',
                'domain' => 'Technical',
            ]
        );

        $compApiSec = Competency::firstOrCreate(
            ['slug' => 'restful-api-security-standard'],
            [
                'name' => 'RESTful API & Security Standard',
                'description' => 'Pengembangan endpoint API aman, autentikasi berbasis token/session, sanitasi input, pencegahan IDOR, dan rate limiting.',
                'domain' => 'Technical',
            ]
        );

        $compGit = Competency::firstOrCreate(
            ['slug' => 'git-version-control-workflow'],
            [
                'name' => 'Git & Version Control Workflow',
                'description' => 'Manajemen repositori Git, branching strategy, pull request code review, dan alur CI dasar.',
                'domain' => 'Management',
            ]
        );

        $compDocker = Competency::firstOrCreate(
            ['slug' => 'docker-containerization-ci-cd'],
            [
                'name' => 'Docker Containerization & CI/CD',
                'description' => 'Membangun image kontainer multi-stage, orkestrasi Docker Compose, dan pipeline integrasi berkelanjutan GitHub Actions.',
                'domain' => 'Tooling',
            ]
        );

        $compCloudOps = Competency::firstOrCreate(
            ['slug' => 'cloud-deployment-observability'],
            [
                'name' => 'Cloud Deployment & Observability',
                'description' => 'Konfigurasi lingkungan produksi, TLS/HTTPS, logging terstruktur, health check, dan prosedur backup-restore.',
                'domain' => 'Technical',
            ]
        );

        $compLinuxNet = Competency::firstOrCreate(
            ['slug' => 'linux-server-networking'],
            [
                'name' => 'Linux Server & Networking Fundamentals',
                'description' => 'Administrasi server Linux, reverse proxy, manajemen proses, firewall dasar, dan troubleshooting konektivitas.',
                'domain' => 'Technical',
            ]
        );

        $compDataEng = Competency::firstOrCreate(
            ['slug' => 'python-data-pipeline-analytics'],
            [
                'name' => 'Python Data Pipeline & Analytics',
                'description' => 'Pembersihan data, transformasi terstruktur, agregasi statistik, dan penyusunan pipeline ETL yang dapat diulang.',
                'domain' => 'Technical',
            ]
        );

        $compMlEval = Competency::firstOrCreate(
            ['slug' => 'applied-ml-model-evaluation'],
            [
                'name' => 'Applied ML & Model Evaluation',
                'description' => 'Pemilihan metrik evaluasi model, validasi silang, deteksi bias/overfitting, dan integrasi inferensi via API.',
                'domain' => 'Technical',
            ]
        );

        $compDataViz = Competency::firstOrCreate(
            ['slug' => 'data-storytelling-visualization'],
            [
                'name' => 'Data Storytelling & Visualization',
                'description' => 'Menyajikan temuan analitik melalui grafik yang jelas, bebas klaim menyesatkan, dan langsung dapat ditindaklanjuti.',
                'domain' => 'SoftSkill',
            ]
        );

        // Published Career 1: Fullstack Web Developer
        $careerFullstack = Career::firstOrCreate(
            ['slug' => 'fullstack-web-developer'],
            [
                'name' => 'Fullstack Web Developer',
                'description' => 'Mengembangkan aplikasi web end-to-end dari perancangan skema basis data, layanan backend aman, hingga antarmuka aksesibel.',
                'status' => 'published',
                'version' => 1,
                'source_notes' => 'Profil demo disusun mengacu pada kompetensi inti Software Engineering 2026.',
                'created_by' => $admin->id,
            ]
        );

        // Published Career 2: DevOps & Cloud Engineer
        $careerDevops = Career::firstOrCreate(
            ['slug' => 'devops-cloud-engineer'],
            [
                'name' => 'DevOps & Cloud Engineer',
                'description' => 'Mengelola kontainerisasi aplikasi, otomatisasi CI/CD, keandalan deployment cloud, dan observability sistem.',
                'status' => 'published',
                'version' => 1,
                'source_notes' => 'Profil demo jalur infrastruktur dan keandalan layanan cloud.',
                'created_by' => $admin->id,
            ]
        );

        // Published Career 3: Data & AI Systems Engineer
        $careerDataAi = Career::firstOrCreate(
            ['slug' => 'data-ai-systems-engineer'],
            [
                'name' => 'Data & AI Systems Engineer',
                'description' => 'Merancang pipeline data relasional, evaluasi model machine learning terapan, dan penyajian analitik keputusan.',
                'status' => 'published',
                'version' => 1,
                'source_notes' => 'Profil demo jalur rekayasa data dan sistem kecerdasan terapan.',
                'created_by' => $admin->id,
            ]
        );

        // Draft Career (verifies non-selectable rule for students)
        Career::firstOrCreate(
            ['slug' => 'mobile-flutter-engineer-draft'],
            [
                'name' => 'Mobile Flutter Engineer (Draft Kurikulum)',
                'description' => 'Draf profil karier pengembangan aplikasi lintas platform dengan Flutter dan Dart.',
                'status' => 'draft',
                'version' => 1,
                'source_notes' => 'Masih dalam tahap peninjauan kurikulum program studi.',
                'created_by' => $admin->id,
            ]
        );

        $student->update(['target_career_id' => $careerFullstack->id]);
        $student2->update(['target_career_id' => $careerDataAi->id]);

        // Map competencies for Career 1 (Fullstack)
        $fullstackMappings = [
            [$compLaravel, 4.5, 'high', 1.5],
            [$compPostgres, 4.0, 'high', 1.2],
            [$compFrontend, 4.0, 'medium', 1.0],
            [$compApiSec, 4.5, 'high', 1.3],
            [$compGit, 3.5, 'medium', 0.8],
        ];
        foreach ($fullstackMappings as [$comp, $req, $prio, $weight]) {
            CareerCompetency::firstOrCreate(
                ['career_id' => $careerFullstack->id, 'competency_id' => $comp->id, 'rule_version' => 'v1.0'],
                ['required_level' => $req, 'priority' => $prio, 'weight' => $weight]
            );
        }

        // Map competencies for Career 2 (DevOps)
        $devopsMappings = [
            [$compDocker, 4.5, 'high', 1.5],
            [$compCloudOps, 4.0, 'high', 1.3],
            [$compLinuxNet, 4.0, 'high', 1.2],
            [$compGit, 4.0, 'medium', 1.0],
        ];
        foreach ($devopsMappings as [$comp, $req, $prio, $weight]) {
            CareerCompetency::firstOrCreate(
                ['career_id' => $careerDevops->id, 'competency_id' => $comp->id, 'rule_version' => 'v1.0'],
                ['required_level' => $req, 'priority' => $prio, 'weight' => $weight]
            );
        }

        // Map competencies for Career 3 (Data & AI)
        $dataAiMappings = [
            [$compPostgres, 4.5, 'high', 1.4],
            [$compDataEng, 4.5, 'high', 1.5],
            [$compMlEval, 4.0, 'medium', 1.2],
            [$compDataViz, 3.5, 'medium', 1.0],
        ];
        foreach ($dataAiMappings as [$comp, $req, $prio, $weight]) {
            CareerCompetency::firstOrCreate(
                ['career_id' => $careerDataAi->id, 'competency_id' => $comp->id, 'rule_version' => 'v1.0'],
                ['required_level' => $req, 'priority' => $prio, 'weight' => $weight]
            );
        }

        // Seed Assessments & Items for all 3 Published Careers
        $assessmentFullstack = Assessment::firstOrCreate(
            ['career_id' => $careerFullstack->id, 'version' => 'v1.0'],
            ['title' => 'Asesmen Mandiri Fullstack Web Developer', 'status' => 'published']
        );
        $fullstackPrompts = [
            [$compLaravel, 1, 'Sejauh mana kemampuan Anda membangun aplikasi Laravel modular dengan Eloquent ORM, policy otorisasi, dan pengujian PHPUnit?'],
            [$compPostgres, 2, 'Sejauh mana Anda memahami perancangan skema relasional PostgreSQL, migrasi, indeksasi, dan transaksi ACID?'],
            [$compFrontend, 3, 'Sejauh mana Anda mampu mengimplementasikan antarmuka responsif berbasis Tailwind CSS yang memenuhi kontras WCAG AA?'],
            [$compApiSec, 4, 'Sejauh mana Anda memahami perancangan REST API aman dengan validasi input, rate limiting, dan perlindungan otorisasi?'],
            [$compGit, 5, 'Sejauh mana Anda menerapkan alur branching Git, pull request review, dan pengecekan CI otomatis?'],
        ];
        foreach ($fullstackPrompts as [$comp, $pos, $prompt]) {
            AssessmentItem::firstOrCreate(
                ['assessment_id' => $assessmentFullstack->id, 'competency_id' => $comp->id],
                ['prompt' => $prompt, 'max_score' => 5.0, 'position' => $pos]
            );
        }

        $assessmentDevops = Assessment::firstOrCreate(
            ['career_id' => $careerDevops->id, 'version' => 'v1.0'],
            ['title' => 'Asesmen Mandiri DevOps & Cloud Engineer', 'status' => 'published']
        );
        $devopsPrompts = [
            [$compDocker, 1, 'Sejauh mana Anda mampu menyusun Dockerfile multi-stage dan pipeline CI/CD otomatis?'],
            [$compCloudOps, 2, 'Sejauh mana pengalaman Anda mengelola deployment cloud, logging terstruktur, dan strategi rollback?'],
            [$compLinuxNet, 3, 'Sejauh mana pemahaman Anda terhadap administrasi server Linux, reverse proxy, dan keamanan jaringan dasar?'],
            [$compGit, 4, 'Sejauh mana Anda mengelola release tagging dan kolaborasi repositori tim secara disiplin?'],
        ];
        foreach ($devopsPrompts as [$comp, $pos, $prompt]) {
            AssessmentItem::firstOrCreate(
                ['assessment_id' => $assessmentDevops->id, 'competency_id' => $comp->id],
                ['prompt' => $prompt, 'max_score' => 5.0, 'position' => $pos]
            );
        }

        $assessmentDataAi = Assessment::firstOrCreate(
            ['career_id' => $careerDataAi->id, 'version' => 'v1.0'],
            ['title' => 'Asesmen Mandiri Data & AI Systems Engineer', 'status' => 'published']
        );
        $dataAiPrompts = [
            [$compPostgres, 1, 'Sejauh mana kemampuan Anda menulis kueri analitik SQL dan merancang model data terstruktur?'],
            [$compDataEng, 2, 'Sejauh mana pengalaman Anda membangun pipeline pembersihan dan transformasi data menggunakan Python?'],
            [$compMlEval, 3, 'Sejauh mana pemahaman Anda tentang validasi model machine learning dan pencegahan overfitting?'],
            [$compDataViz, 4, 'Sejauh mana kemampuan Anda menyajikan metrik analitik yang akurat dan mudah dipahami pemangku kepentingan?'],
        ];
        foreach ($dataAiPrompts as [$comp, $pos, $prompt]) {
            AssessmentItem::firstOrCreate(
                ['assessment_id' => $assessmentDataAi->id, 'competency_id' => $comp->id],
                ['prompt' => $prompt, 'max_score' => 5.0, 'position' => $pos]
            );
        }

        // Seed Student 1 Attempt & Results
        $attempt1 = AssessmentAttempt::firstOrCreate(
            ['user_id' => $student->id, 'assessment_id' => $assessmentFullstack->id, 'career_id' => $careerFullstack->id],
            ['status' => 'completed', 'submitted_at' => now()->subDays(10)]
        );
        $student1Scores = [
            [$compLaravel, 3.5, 'Mampu membangun aplikasi MVC Laravel dan pengujian fitur dasar.'],
            [$compPostgres, 3.5, 'Memahami relasi foreign key, indeks, dan SQL join.'],
            [$compFrontend, 3.0, 'Mampu menyusun layout responsif dengan Tailwind CSS.'],
            [$compApiSec, 2.5, 'Perlu memperkuat validasi kebijakan otorisasi dan audit keamanan endpoint.'],
            [$compGit, 3.5, 'Terbiasa menggunakan pull request dan branching terstruktur.'],
        ];
        foreach ($student1Scores as [$comp, $score, $expl]) {
            AssessmentResult::firstOrCreate(
                ['attempt_id' => $attempt1->id, 'competency_id' => $comp->id],
                ['score' => $score, 'max_score' => 5.0, 'explanation' => $expl]
            );
        }

        // Seed Student 2 Attempt & Results
        $attempt2 = AssessmentAttempt::firstOrCreate(
            ['user_id' => $student2->id, 'assessment_id' => $assessmentDataAi->id, 'career_id' => $careerDataAi->id],
            ['status' => 'completed', 'submitted_at' => now()->subDays(4)]
        );
        foreach ([[$compPostgres, 3.5], [$compDataEng, 3.0], [$compMlEval, 2.5], [$compDataViz, 3.5]] as [$comp, $score]) {
            AssessmentResult::firstOrCreate(
                ['attempt_id' => $attempt2->id, 'competency_id' => $comp->id],
                ['score' => $score, 'max_score' => 5.0, 'explanation' => 'Hasil asesmen mandiri awal (demo).']
            );
        }

        // Seed Evidence (verified, pending, and needs_revision samples)
        $evidence1 = Evidence::firstOrCreate(
            ['user_id' => $student->id, 'title' => 'Sertifikat Pemrograman Laravel Advanced (Demo)'],
            [
                'type' => 'certificate',
                'description' => 'Sertifikat kelulusan kelas pengembangan backend Laravel dengan fokus arsitektur service dan pengujian otomatis.',
                'source_url' => 'https://dicoding.com/certificates/EXAMPLE123',
                'obtained_at' => now()->subMonths(2),
                'validation_status' => 'verified',
                'reviewer_id' => $reviewer->id,
                'reviewer_note' => 'Sertifikat terverifikasi. Materi proyek akhir menunjukkan penerapan policy dan pengujian otomatis.',
            ]
        );
        $evidence1->competencies()->syncWithoutDetaching([
            $compLaravel->id => ['relevance' => 1.0, 'note' => 'Bukti penguasaan Laravel'],
        ]);

        $evidence2 = Evidence::firstOrCreate(
            ['user_id' => $student->id, 'title' => 'Portofolio Aplikasi E-Commerce Kampus (Demo)'],
            [
                'type' => 'project',
                'description' => 'Aplikasi transaksi kampus berbasis Laravel dan PostgreSQL dengan skema relasional dan migrasi lengkap.',
                'source_url' => 'https://github.com/example-itats/kampus-store',
                'obtained_at' => now()->subMonth(),
                'validation_status' => 'pending',
            ]
        );
        $evidence2->competencies()->syncWithoutDetaching([
            $compPostgres->id => ['relevance' => 1.0, 'note' => 'Implementasi skema PostgreSQL'],
        ]);

        $evidence3 = Evidence::firstOrCreate(
            ['user_id' => $student->id, 'title' => 'Dokumentasi Endpoint REST API Modul Tugas (Demo)'],
            [
                'type' => 'portfolio',
                'description' => 'Draf dokumentasi endpoint autentikasi dan validasi token yang masih memerlukan uji negatif 403.',
                'source_url' => 'https://github.com/example-itats/api-security-draft',
                'obtained_at' => now()->subDays(12),
                'validation_status' => 'needs_revision',
                'reviewer_id' => $reviewer->id,
                'reviewer_note' => 'Tambahkan uji negatif untuk akses lintas pengguna (403) dan aktifkan rate limiting sebelum diajukan ulang.',
            ]
        );
        $evidence3->competencies()->syncWithoutDetaching([
            $compApiSec->id => ['relevance' => 0.8, 'note' => 'Perlu revisi cakupan keamanan'],
        ]);

        $evidenceStudent2 = Evidence::firstOrCreate(
            ['user_id' => $student2->id, 'title' => 'Notebook Analisis Data Akademik Python (Demo)'],
            [
                'type' => 'project',
                'description' => 'Pipeline pembersihan dan visualisasi data kehadiran perkuliahan menggunakan Pandas dan PostgreSQL.',
                'source_url' => 'https://github.com/example-itats/academic-etl-demo',
                'obtained_at' => now()->subDays(6),
                'validation_status' => 'pending',
            ]
        );
        $evidenceStudent2->competencies()->syncWithoutDetaching([
            $compDataEng->id => ['relevance' => 1.0, 'note' => 'Pipeline ETL Python'],
            $compDataViz->id => ['relevance' => 0.8, 'note' => 'Grafik ringkasan'],
        ]);

        // Seed Feedback with decision status
        Feedback::firstOrCreate(
            [
                'reviewer_id' => $reviewer->id,
                'student_id' => $student->id,
                'evidence_id' => $evidence1->id,
                'competency_id' => $compLaravel->id,
            ],
            [
                'body' => 'Bukti sertifikat Laravel telah terverifikasi. Lanjutkan penguatan pada kompetensi RESTful API & Security Standard.',
                'decision_status' => 'verified',
                'read_at' => now()->subDays(2),
            ]
        );

        Feedback::firstOrCreate(
            [
                'reviewer_id' => $reviewer->id,
                'student_id' => $student->id,
                'evidence_id' => $evidence3->id,
                'competency_id' => $compApiSec->id,
            ],
            [
                'body' => 'Bukti Dokumentasi Endpoint REST API memerlukan revisi: sertakan pengujian otorisasi 403 dan konfigurasi throttle.',
                'decision_status' => 'needs_revision',
                'read_at' => null,
            ]
        );

        // Seed Development Plan & Activities
        $plan = DevelopmentPlan::firstOrCreate(
            ['user_id' => $student->id, 'career_id' => $careerFullstack->id],
            ['status' => 'active']
        );

        DevelopmentActivity::firstOrCreate(
            ['plan_id' => $plan->id, 'title' => 'Latihan Proteksi Endpoint REST API & Policy Authorization'],
            [
                'competency_id' => $compApiSec->id,
                'description' => 'Terapkan Laravel Policy, Form Request sanitization, rate limiter login, serta uji PHPUnit untuk skenario 403.',
                'expected_evidence' => 'Repositori GitHub proyek mini REST API dengan laporan PHPUnit hijau.',
                'priority' => 'high',
                'status' => 'in_progress',
                'target_date' => now()->addWeeks(2),
            ]
        );

        $completedAct = DevelopmentActivity::firstOrCreate(
            ['plan_id' => $plan->id, 'title' => 'Audit Kontras WCAG AA & Reflow Mobile Komponen UI'],
            [
                'competency_id' => $compFrontend->id,
                'description' => 'Verifikasi rasio kontras Light/Obsidian minimal 4.5:1 dan uji layout di lebar 375px, 768px, dan 1440px.',
                'expected_evidence' => 'Tautan demo UI dan hasil pengecekan rasio kontras.',
                'priority' => 'medium',
                'status' => 'completed',
                'completed_at' => now()->subDay(),
                'reflection' => 'Berhasil memperbaiki kontras teks sekunder dan menghapus overflow horizontal pada tabel mobile.',
            ]
        );
        $completedAct->evidence()->syncWithoutDetaching([$evidence1->id]);

        // Seed 2 Chained Reassessment Snapshots (Before & After) so delta comparison works out of the box
        $existingReassessments = Reassessment::where('user_id', $student->id)
            ->where('career_id', $careerFullstack->id)
            ->orderBy('created_at')
            ->get();

        if ($existingReassessments->isEmpty()) {
            $snap1 = Reassessment::create([
                'user_id' => $student->id,
                'career_id' => $careerFullstack->id,
                'previous_id' => null,
                'rule_version' => 'v1.0',
                'status' => 'completed',
                'completed_at' => now()->subDays(9),
                'created_at' => now()->subDays(9),
            ]);

            foreach ([
                [$compLaravel, 4.5, 3.5, 1.0, 'perlu_ditingkatkan', '0 terverifikasi, 0 menunggu review.', 'Skor asesmen awal sebelum unggah sertifikat.'],
                [$compPostgres, 4.0, 3.5, 0.5, 'perlu_ditingkatkan', '0 terverifikasi, 0 menunggu review.', 'Skor asesmen awal basis data relasional.'],
                [$compFrontend, 4.0, 3.0, 1.0, 'perlu_ditingkatkan', '0 terverifikasi, 0 menunggu review.', 'Skor asesmen awal antarmuka web.'],
                [$compApiSec, 4.5, 2.5, 2.0, 'perlu_ditingkatkan', '0 terverifikasi, 0 menunggu review.', 'Kesenjangan tertinggi pada keamanan API.'],
                [$compGit, 3.5, 3.5, 0.0, 'memenuhi', '0 terverifikasi, 0 menunggu review.', 'Memenuhi target dasar alur Git.'],
            ] as [$comp, $req, $curr, $gap, $status, $evSum, $expl]) {
                CompetencySnapshot::create([
                    'reassessment_id' => $snap1->id,
                    'competency_id' => $comp->id,
                    'required_level' => $req,
                    'current_level' => $curr,
                    'gap' => $gap,
                    'status' => $status,
                    'evidence_summary' => $evSum,
                    'explanation' => $expl,
                ]);
            }

            $snap2 = Reassessment::create([
                'user_id' => $student->id,
                'career_id' => $careerFullstack->id,
                'previous_id' => $snap1->id,
                'rule_version' => ScoringService::RULE_VERSION,
                'status' => 'completed',
                'completed_at' => now()->subDay(),
                'created_at' => now()->subDay(),
            ]);

            $scoringService = app(ScoringService::class);
            foreach ($scoringService->calculateGap($student, $careerFullstack) as $row) {
                CompetencySnapshot::create([
                    'reassessment_id' => $snap2->id,
                    'competency_id' => $row['competency_id'],
                    'required_level' => $row['required_level'],
                    'current_level' => $row['current_level'],
                    'gap' => $row['gap'],
                    'status' => $row['status'],
                    'evidence_summary' => "{$row['verified_evidence_count']} terverifikasi, {$row['pending_evidence_count']} menunggu review.",
                    'explanation' => $row['explanation'],
                ]);
            }

            $diffProjector = app(ReassessmentDiffProjector::class);
            $diffProjector->project($snap1);
            $diffProjector->project($snap2);
        }

        // Rebuild all read-model projections so dashboards load instantly
        app(InstitutionAnalyticsProjector::class)->rebuildAll();
    }
}
