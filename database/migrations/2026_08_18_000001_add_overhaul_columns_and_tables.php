<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('reviewer_visibility')->default(true)->after('target_career_id');
            $table->boolean('ai_consent')->default(true)->after('reviewer_visibility');
            $table->boolean('public_portfolio_enabled')->default(false)->after('ai_consent');
            $table->string('public_portfolio_slug')->nullable()->unique()->after('public_portfolio_enabled');
            $table->json('portfolio_links')->nullable()->after('public_portfolio_slug');
        });

        Schema::table('feedback', function (Blueprint $table) {
            $table->string('decision_status')->nullable()->after('body');
            $table->timestamp('read_at')->nullable()->after('decision_status');
        });

        Schema::table('development_activities', function (Blueprint $table) {
            $table->text('override_reason')->nullable()->after('reflection');
        });

        Schema::create('support_tickets', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name');
            $table->string('email');
            $table->string('category');
            $table->text('message');
            $table->string('status')->default('open')->index();
            $table->text('admin_note')->nullable();
            $table->timestamps();
        });

        Schema::create('student_readiness_projections', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignUuid('career_id')->constrained('careers')->cascadeOnDelete();
            $table->decimal('readiness_score', 5, 2)->default(0);
            $table->decimal('weighted_current_avg', 4, 2)->default(0);
            $table->decimal('weighted_required_avg', 4, 2)->default(0);
            $table->unsignedInteger('total_competencies')->default(0);
            $table->unsignedInteger('met_count')->default(0);
            $table->unsignedInteger('verified_count')->default(0);
            $table->unsignedInteger('gap_count')->default(0);
            $table->foreignUuid('top_gap_competency_id')->nullable()->constrained('competencies')->nullOnDelete();
            $table->string('top_gap_competency_name')->nullable();
            $table->decimal('top_gap_value', 4, 2)->default(0);
            $table->unsignedInteger('verified_evidence_count')->default(0);
            $table->unsignedInteger('pending_evidence_count')->default(0);
            $table->unsignedInteger('needs_revision_count')->default(0);
            $table->unsignedInteger('active_plan_completed')->default(0);
            $table->unsignedInteger('active_plan_total')->default(0);
            $table->foreignUuid('latest_reassessment_id')->nullable()->constrained('reassessments')->nullOnDelete();
            $table->decimal('latest_delta', 5, 2)->default(0);
            $table->string('rule_version')->default('v1.1');
            $table->timestamp('rebuilt_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'career_id']);
        });

        Schema::create('reassessment_diff_projections', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('reassessment_id')->constrained('reassessments')->cascadeOnDelete();
            $table->foreignUuid('previous_reassessment_id')->nullable()->constrained('reassessments')->nullOnDelete();
            $table->foreignUuid('competency_id')->constrained('competencies')->cascadeOnDelete();
            $table->decimal('previous_level', 4, 2)->default(0);
            $table->decimal('current_level', 4, 2)->default(0);
            $table->decimal('delta_level', 5, 2)->default(0);
            $table->decimal('previous_gap', 4, 2)->default(0);
            $table->decimal('current_gap', 4, 2)->default(0);
            $table->decimal('delta_gap', 5, 2)->default(0);
            $table->string('previous_status')->nullable();
            $table->string('current_status');
            $table->timestamps();

            $table->unique(['reassessment_id', 'competency_id']);
        });

        Schema::create('institution_analytics_projections', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('program')->index();
            $table->foreignUuid('career_id')->constrained('careers')->cascadeOnDelete();
            $table->unsignedInteger('students_count')->default(0);
            $table->decimal('avg_readiness_score', 5, 2)->default(0);
            $table->unsignedInteger('verified_evidence_total')->default(0);
            $table->unsignedInteger('pending_evidence_total')->default(0);
            $table->string('top_bottleneck_competency')->nullable();
            $table->decimal('top_bottleneck_avg_gap', 4, 2)->default(0);
            $table->timestamp('rebuilt_at')->nullable();
            $table->timestamps();

            $table->unique(['program', 'career_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('institution_analytics_projections');
        Schema::dropIfExists('reassessment_diff_projections');
        Schema::dropIfExists('student_readiness_projections');
        Schema::dropIfExists('support_tickets');

        Schema::table('development_activities', function (Blueprint $table) {
            $table->dropColumn('override_reason');
        });

        Schema::table('feedback', function (Blueprint $table) {
            $table->dropColumn(['decision_status', 'read_at']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'reviewer_visibility',
                'ai_consent',
                'public_portfolio_enabled',
                'public_portfolio_slug',
                'portfolio_links',
            ]);
        });
    }
};
