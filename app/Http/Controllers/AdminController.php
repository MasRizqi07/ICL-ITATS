<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCareerRequest;
use App\Http\Requests\StoreCompetencyRequest;
use App\Models\Assessment;
use App\Models\AssessmentItem;
use App\Models\Career;
use App\Models\CareerCompetency;
use App\Models\Competency;
use App\Models\CompetencySnapshot;
use App\Models\InstitutionAnalyticsProjection;
use App\Models\SupportTicket;
use App\Projections\InstitutionAnalyticsProjector;
use App\Services\ScoringService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function __construct(protected InstitutionAnalyticsProjector $institutionProjector) {}

    public function careers()
    {
        $careers = Career::withCount('competencies', 'assessments')->latest()->get();

        return view('pages.admin.careers', compact('careers'));
    }

    public function storeCareer(StoreCareerRequest $request)
    {
        $validated = $request->validated();
        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $counter = 1;

        while (Career::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        Career::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'],
            'status' => $validated['status'],
            'source_notes' => $request->input('source_notes'),
            'version' => 1,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('admin.careers')->with('success', 'Profil karier baru berhasil ditambahkan.');
    }

    public function updateCareer(Request $request, string $id)
    {
        $career = Career::findOrFail($id);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'status' => ['required', 'string', Rule::in(['draft', 'published', 'archived'])],
            'source_notes' => ['nullable', 'string', 'max:2000'],
            'bump_version' => ['nullable', 'boolean'],
        ]);

        $career->update([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'status' => $validated['status'],
            'source_notes' => $validated['source_notes'] ?? $career->source_notes,
            'version' => $request->boolean('bump_version') ? $career->version + 1 : $career->version,
        ]);

        $this->institutionProjector->rebuildAll();

        return redirect()->route('admin.careers')->with('success', "Profil karier {$career->name} berhasil diperbarui.");
    }

    public function mappings(string $id)
    {
        $career = Career::with('competencies')->findOrFail($id);
        $allCompetencies = Competency::orderBy('domain')->orderBy('name')->get();
        $mapped = $career->competencies->keyBy('id');

        return view('pages.admin.career_mappings', compact('career', 'allCompetencies', 'mapped'));
    }

    public function syncMappings(Request $request, string $id)
    {
        $career = Career::findOrFail($id);
        $validated = $request->validate([
            'mappings' => ['nullable', 'array'],
            'mappings.*.enabled' => ['nullable'],
            'mappings.*.required_level' => ['nullable', 'numeric', 'min:1', 'max:5'],
            'mappings.*.priority' => ['nullable', Rule::in(['high', 'medium', 'low'])],
            'mappings.*.weight' => ['nullable', 'numeric', 'min:0.1', 'max:5'],
            'mappings.*.source_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $rows = $validated['mappings'] ?? [];

        DB::transaction(function () use ($career, $rows) {
            CareerCompetency::where('career_id', $career->id)->delete();

            foreach ($rows as $competencyId => $config) {
                if (empty($config['enabled'])) {
                    continue;
                }
                if (! Competency::where('id', $competencyId)->exists()) {
                    continue;
                }

                CareerCompetency::create([
                    'career_id' => $career->id,
                    'competency_id' => $competencyId,
                    'required_level' => (float) ($config['required_level'] ?? 4.0),
                    'priority' => $config['priority'] ?? 'medium',
                    'weight' => (float) ($config['weight'] ?? 1.0),
                    'rule_version' => ScoringService::RULE_VERSION,
                    'source_notes' => $config['source_notes'] ?? null,
                ]);
            }
        });

        $this->institutionProjector->rebuildAll();

        return redirect()->route('admin.careers.mappings', $career->id)->with('success', 'Pemetaan kompetensi dan bobot karier berhasil disimpan.');
    }

    public function assessments(string $id)
    {
        $career = Career::with('competencies')->findOrFail($id);
        $assessment = Assessment::firstOrCreate(
            ['career_id' => $career->id, 'version' => 'v1.0'],
            ['title' => "Asesmen Mandiri {$career->name}", 'status' => 'published']
        );
        $assessment->load(['items' => fn ($q) => $q->orderBy('position')->with('competency')]);
        $competencies = $career->competencies->isNotEmpty()
            ? $career->competencies
            : Competency::orderBy('name')->get();

        return view('pages.admin.career_assessments', compact('career', 'assessment', 'competencies'));
    }

    public function storeAssessmentItem(Request $request, string $id)
    {
        $career = Career::findOrFail($id);
        $assessment = Assessment::firstOrCreate(
            ['career_id' => $career->id, 'version' => 'v1.0'],
            ['title' => "Asesmen Mandiri {$career->name}", 'status' => 'published']
        );

        $validated = $request->validate([
            'competency_id' => ['required', 'uuid', 'exists:competencies,id'],
            'prompt' => ['required', 'string', 'max:2000'],
            'max_score' => ['required', 'numeric', 'min:1', 'max:5'],
        ]);

        $nextPosition = ((int) $assessment->items()->max('position')) + 1;

        AssessmentItem::updateOrCreate(
            ['assessment_id' => $assessment->id, 'competency_id' => $validated['competency_id']],
            [
                'prompt' => $validated['prompt'],
                'max_score' => (float) $validated['max_score'],
                'item_type' => 'scale',
                'position' => $nextPosition,
            ]
        );

        return redirect()->route('admin.careers.assessments', $career->id)->with('success', 'Butir instrumen asesmen berhasil disimpan.');
    }

    public function destroyAssessmentItem(string $careerId, string $itemId)
    {
        $career = Career::findOrFail($careerId);
        $item = AssessmentItem::whereHas('assessment', fn ($q) => $q->where('career_id', $career->id))->findOrFail($itemId);
        $item->delete();

        return redirect()->route('admin.careers.assessments', $career->id)->with('success', 'Butir instrumen asesmen berhasil dihapus.');
    }

    public function competencies()
    {
        $competencies = Competency::withCount('careers')->orderBy('domain')->orderBy('name')->get();

        return view('pages.admin.competencies', compact('competencies'));
    }

    public function storeCompetency(StoreCompetencyRequest $request)
    {
        $validated = $request->validated();
        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $counter = 1;

        while (Competency::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        Competency::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'domain' => $validated['domain'],
            'description' => $validated['description'],
        ]);

        return redirect()->route('admin.competencies')->with('success', 'Kompetensi kurikulum baru berhasil ditambahkan.');
    }

    public function updateCompetency(Request $request, string $id)
    {
        $competency = Competency::findOrFail($id);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'domain' => ['required', 'string', Rule::in(['Technical', 'SoftSkill', 'Management', 'Tooling'])],
            'description' => ['required', 'string', 'max:5000'],
        ]);

        $competency->update($validated);

        return redirect()->route('admin.competencies')->with('success', "Kompetensi {$competency->name} berhasil diperbarui.");
    }

    public function destroyCompetency(string $id)
    {
        $competency = Competency::findOrFail($id);

        if (CompetencySnapshot::where('competency_id', $competency->id)->exists()) {
            return redirect()->route('admin.competencies')->with('error', 'Kompetensi tidak dapat dihapus karena sudah terekam pada riwayat reassessment snapshot.');
        }

        $competency->delete();

        return redirect()->route('admin.competencies')->with('success', 'Kompetensi berhasil dihapus dari kamus kurikulum.');
    }

    public function analytics()
    {
        $projections = InstitutionAnalyticsProjection::with('career')->orderByDesc('students_count')->get();
        if ($projections->isEmpty()) {
            $this->institutionProjector->rebuildAll();
            $projections = InstitutionAnalyticsProjection::with('career')->orderByDesc('students_count')->get();
        }

        return view('pages.admin.analytics', compact('projections'));
    }

    public function rebuildAnalytics()
    {
        $this->institutionProjector->rebuildAll();

        return redirect()->route('admin.analytics')->with('success', 'Read-model proyeksi analitik institusi berhasil diperbarui.');
    }

    public function supportTickets()
    {
        $tickets = SupportTicket::with('user')->latest()->paginate(15);

        return view('pages.admin.support_tickets', compact('tickets'));
    }

    public function updateSupportTicket(Request $request, string $id)
    {
        $ticket = SupportTicket::findOrFail($id);
        $validated = $request->validate([
            'status' => ['required', Rule::in(['open', 'in_progress', 'resolved'])],
            'admin_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $ticket->update($validated);

        return redirect()->route('admin.support-tickets')->with('success', 'Status tiket dukungan berhasil diperbarui.');
    }
}
