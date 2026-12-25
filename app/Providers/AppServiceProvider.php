<?php

namespace App\Providers;

use App\Models\AiGeneration;
use App\Models\Career;
use App\Models\DevelopmentActivity;
use App\Models\Evidence;
use App\Models\Feedback;
use App\Policies\AiGenerationPolicy;
use App\Policies\CareerPolicy;
use App\Policies\DevelopmentActivityPolicy;
use App\Policies\EvidencePolicy;
use App\Services\Ai\AiProviderInterface;
use App\Services\Ai\DeterministicFallbackProvider;
use App\Services\Ai\GeminiAiProvider;
use App\Services\CareerContextService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(AiProviderInterface::class, function () {
            $apiKey = config('services.gemini.api_key');

            // Never issue live external HTTP calls during automated test runs.
            if (! app()->runningUnitTests() && is_string($apiKey) && trim($apiKey) !== '') {
                return new GeminiAiProvider(
                    $apiKey,
                    (string) config('services.gemini.model', 'gemini-2.5-flash')
                );
            }

            return new DeterministicFallbackProvider;
        });
    }

    public function boot(): void
    {
        Gate::policy(Career::class, CareerPolicy::class);
        Gate::policy(Evidence::class, EvidencePolicy::class);
        Gate::policy(DevelopmentActivity::class, DevelopmentActivityPolicy::class);
        Gate::policy(AiGeneration::class, AiGenerationPolicy::class);

        View::composer(['layouts.app', 'layouts.guest', 'pages.*'], function ($view) {
            $currentCareer = null;
            $unreadNotificationCount = 0;

            try {
                $currentCareer = app(CareerContextService::class)->resolve();

                if (Auth::check()) {
                    $user = Auth::user();
                    if ($user->isStudent()) {
                        $unreadNotificationCount = Feedback::where('student_id', $user->id)
                            ->whereNull('read_at')
                            ->count();
                    } elseif ($user->isReviewer()) {
                        $unreadNotificationCount = Evidence::where('validation_status', 'pending')->count();
                    }
                }
            } catch (\Throwable) {
                $currentCareer = null;
                $unreadNotificationCount = 0;
            }

            $view->with([
                'currentCareer' => $currentCareer,
                'unreadNotificationCount' => $unreadNotificationCount,
            ]);
        });
    }
}
