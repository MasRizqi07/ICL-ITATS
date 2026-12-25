<?php

namespace App\Http\Controllers;

use App\Models\Career;
use App\Models\Competency;
use App\Projections\InstitutionAnalyticsProjector;
use App\Projections\StudentReadinessProjector;
use App\Services\ScoringService;
use App\Traits\ResolvesCareer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class CareerController extends Controller
{
    use ResolvesCareer;

    public function __construct(
        protected ScoringService $scoringService,
        protected StudentReadinessProjector $readinessProjector,
        protected InstitutionAnalyticsProjector $institutionProjector
    ) {}

    public function index(Request $request)
    {
        $user = Auth::user();
        $search = trim((string) $request->query('q', ''));

        $careersQuery = Career::where('status', 'published')
            ->with('competencies')
            ->withCount('competencies');

        if ($search !== '') {
            $careersQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $careers = $careersQuery->orderBy('name')->get();
        $readinessByCareer = [];

        if ($user && $user->isStudent()) {
            foreach ($careers as $careerItem) {
                $gaps = $this->scoringService->calculateGap($user, $careerItem);
                $readinessByCareer[$careerItem->id] = $this->scoringService->summarizeReadiness($gaps);
            }
        }

        return view('pages.career.index', compact('careers', 'search', 'readinessByCareer'));
    }

    public function show(string $slug)
    {
        $career = Career::where('slug', $slug)->with('competencies')->firstOrFail();
        Gate::authorize('view', $career);

        $user = Auth::user();
        $gaps = $user ? $this->scoringService->calculateGap($user, $career) : [];
        $summary = $this->scoringService->summarizeReadiness($gaps);
        $isActiveTarget = $user && $user->target_career_id === $career->id;

        return view('pages.career.show', compact('career', 'gaps', 'summary', 'isActiveTarget'));
    }

    public function select(Request $request, string $slug)
    {
        $user = Auth::user();
        $career = Career::where('slug', $slug)->firstOrFail();
        Gate::authorize('select', $career);

        $user->update(['target_career_id' => $career->id]);
        session(['selected_career_slug' => $career->slug]);

        $this->readinessProjector->rebuildForStudent($user, $career);
        $this->institutionProjector->rebuildAll();

        return redirect()
            ->route('careers.show', $career->slug)
            ->with('success', "Target karier aktif berhasil diubah ke {$career->name}.");
    }

    public function map(Request $request)
    {
        $user = Auth::user();
        $career = $this->getCurrentCareer($request);
        $domainFilter = trim((string) $request->query('domain', ''));

        $career?->load('competencies');
        $allGaps = $career ? $this->scoringService->calculateGap($user, $career) : [];
        $domains = collect($allGaps)->pluck('domain')->unique()->values();
        $gaps = $domainFilter !== ''
            ? array_values(array_filter($allGaps, fn (array $g) => $g['domain'] === $domainFilter))
            : $allGaps;
        $summary = $this->scoringService->summarizeReadiness($allGaps);

        return view('pages.competency.map', compact('career', 'gaps', 'allGaps', 'domains', 'domainFilter', 'summary'));
    }

    public function competencyDetail(string $slug)
    {
        $user = Auth::user();
        $competency = Competency::where('slug', $slug)
            ->with(['careers' => function ($q) use ($user) {
                if (! $user || ! $user->isAdmin()) {
                    $q->where('status', 'published');
                }
            }])
            ->firstOrFail();

        $relatedEvidence = $user->isStudent()
            ? $user->evidence()
                ->whereHas('competencies', fn ($q) => $q->where('competencies.id', $competency->id))
                ->with('reviewer')
                ->latest()
                ->get()
            : $competency->evidence()
                ->with('user', 'reviewer')
                ->latest()
                ->take(8)
                ->get();

        return view('pages.competency.detail', compact('competency', 'relatedEvidence'));
    }
}
