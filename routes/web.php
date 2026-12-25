<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DevelopmentPlanController;
use App\Http\Controllers\EvidenceController;
use App\Http\Controllers\GapAnalysisController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicPortfolioController;
use App\Http\Controllers\ReassessmentController;
use App\Http\Controllers\ReviewerController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SupportController;
use App\Models\Career;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', function () {
    $previewCareer = null;
    $publishedCareersCount = 0;

    try {
        $previewCareer = Career::where('status', 'published')
            ->with('competencies')
            ->withCount('competencies')
            ->orderBy('created_at')
            ->first();

        $publishedCareersCount = Career::where('status', 'published')->count();
    } catch (Throwable) {
        $previewCareer = null;
        $publishedCareersCount = 0;
    }

    return view('pages.landing', compact('previewCareer', 'publishedCareersCount'));
})->name('landing');

Route::get('/about', [SupportController::class, 'about'])->name('about');
Route::get('/flow', [SupportController::class, 'flow'])->name('flow');
Route::get('/help', [SupportController::class, 'help'])->name('help');
Route::get('/support', [SupportController::class, 'contact'])->name('support');
Route::post('/support', [SupportController::class, 'storeTicket'])->middleware('throttle:10,1')->name('support.store');
Route::get('/p/{slug}', [PublicPortfolioController::class, 'show'])->name('portfolio.public');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.post');
Route::get('/login/quick/{role}', [AuthController::class, 'quickLogin'])->name('login.quick');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/careers', [CareerController::class, 'index'])->name('careers.index');
    Route::get('/careers/{slug}', [CareerController::class, 'show'])->name('careers.show');
    Route::get('/peta-kompetensi', [CareerController::class, 'map'])->name('competency.map');
    Route::get('/kompetensi/{slug}', [CareerController::class, 'competencyDetail'])->name('competency.detail');

    Route::get('/evidence/{id}/download', [EvidenceController::class, 'download'])->name('evidence.download');

    Route::middleware(['role:student'])->group(function () {
        Route::post('/careers/{slug}/select', [CareerController::class, 'select'])->name('careers.select');

        Route::get('/assessment', [AssessmentController::class, 'show'])->name('assessment.show');
        Route::post('/assessment', [AssessmentController::class, 'store'])->name('assessment.store');

        Route::get('/evidence', [EvidenceController::class, 'index'])->name('evidence.index');
        Route::get('/evidence/create', [EvidenceController::class, 'create'])->name('evidence.create');
        Route::post('/evidence', [EvidenceController::class, 'store'])->name('evidence.store');
        Route::get('/evidence/{id}/edit', [EvidenceController::class, 'edit'])->name('evidence.edit');
        Route::put('/evidence/{id}', [EvidenceController::class, 'update'])->name('evidence.update');
        Route::delete('/evidence/{id}', [EvidenceController::class, 'destroy'])->name('evidence.destroy');

        Route::get('/skill-gaps', [GapAnalysisController::class, 'index'])->name('skill-gaps');

        Route::get('/development-plans', [DevelopmentPlanController::class, 'index'])->name('development-plans.index');
        Route::post('/development-plans/activities', [DevelopmentPlanController::class, 'storeActivity'])->name('development-plans.activities.store');
        Route::post('/development-plans/generate-from-gaps', [DevelopmentPlanController::class, 'generateFromGaps'])->name('development-plans.generate');
        Route::put('/development-plans/activities/{id}', [DevelopmentPlanController::class, 'updateActivityStatus'])->name('development-plans.activities.update');
        Route::delete('/development-plans/activities/{id}', [DevelopmentPlanController::class, 'destroyActivity'])->name('development-plans.activities.destroy');
        Route::post('/development-plans/ai-suggest', [DevelopmentPlanController::class, 'aiSuggest'])->middleware('throttle:30,1')->name('development-plans.ai-suggest');
        Route::post('/ai-generations/{id}/accept', [DevelopmentPlanController::class, 'acceptAiSuggestion'])->name('ai-generations.accept');
        Route::post('/ai-generations/{id}/reject', [DevelopmentPlanController::class, 'rejectAiSuggestion'])->name('ai-generations.reject');

        Route::get('/reassessments', [ReassessmentController::class, 'index'])->name('reassessments.index');
        Route::post('/reassessments/trigger', [ReassessmentController::class, 'trigger'])->name('reassessments.trigger');
        Route::get('/reassessments/export', [ReassessmentController::class, 'export'])->name('reassessments.export');
    });

    Route::middleware(['role:reviewer'])->group(function () {
        Route::get('/reviewer', [ReviewerController::class, 'index'])->name('reviewer.index');
        Route::get('/reviewer/evidence/{id}', [ReviewerController::class, 'showEvidence'])->name('reviewer.evidence.show');
        Route::post('/reviewer/evidence/{id}', [ReviewerController::class, 'reviewEvidence'])->name('reviewer.evidence.review');
        Route::get('/reviewer/students/{id}', [ReviewerController::class, 'showStudent'])->name('reviewer.students.show');
    });

    Route::middleware(['role:admin'])->group(function () {
        Route::get('/admin/careers', [AdminController::class, 'careers'])->name('admin.careers');
        Route::post('/admin/careers', [AdminController::class, 'storeCareer'])->name('admin.careers.store');
        Route::put('/admin/careers/{id}', [AdminController::class, 'updateCareer'])->name('admin.careers.update');
        Route::get('/admin/careers/{id}/mappings', [AdminController::class, 'mappings'])->name('admin.careers.mappings');
        Route::put('/admin/careers/{id}/mappings', [AdminController::class, 'syncMappings'])->name('admin.careers.mappings.sync');
        Route::get('/admin/careers/{id}/assessments', [AdminController::class, 'assessments'])->name('admin.careers.assessments');
        Route::post('/admin/careers/{id}/assessments/items', [AdminController::class, 'storeAssessmentItem'])->name('admin.careers.assessments.store');
        Route::delete('/admin/careers/{careerId}/assessments/items/{itemId}', [AdminController::class, 'destroyAssessmentItem'])->name('admin.careers.assessments.destroy');

        Route::get('/admin/competencies', [AdminController::class, 'competencies'])->name('admin.competencies');
        Route::post('/admin/competencies', [AdminController::class, 'storeCompetency'])->name('admin.competencies.store');
        Route::put('/admin/competencies/{id}', [AdminController::class, 'updateCompetency'])->name('admin.competencies.update');
        Route::delete('/admin/competencies/{id}', [AdminController::class, 'destroyCompetency'])->name('admin.competencies.destroy');

        Route::get('/admin/analytics', [AdminController::class, 'analytics'])->name('admin.analytics');
        Route::post('/admin/analytics/rebuild', [AdminController::class, 'rebuildAnalytics'])->name('admin.analytics.rebuild');

        Route::get('/admin/support-tickets', [AdminController::class, 'supportTickets'])->name('admin.support-tickets');
        Route::put('/admin/support-tickets/{id}', [AdminController::class, 'updateSupportTicket'])->name('admin.support-tickets.update');
    });

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/settings/account', [SettingsController::class, 'account'])->name('settings.account');
    Route::put('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.password.update');
    Route::get('/settings/privacy', [SettingsController::class, 'privacy'])->name('settings.privacy');
    Route::put('/settings/privacy', [SettingsController::class, 'updatePrivacy'])->name('settings.privacy.update');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/mark-read', [NotificationController::class, 'markAllRead'])->name('notifications.mark-read');
});
