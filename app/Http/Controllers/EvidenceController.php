<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEvidenceRequest;
use App\Models\Competency;
use App\Models\Evidence;
use App\Projections\InstitutionAnalyticsProjector;
use App\Projections\StudentReadinessProjector;
use App\Services\ReassessmentService;
use App\Traits\ResolvesCareer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EvidenceController extends Controller
{
    use ResolvesCareer;

    public function __construct(
        protected ReassessmentService $reassessmentService,
        protected StudentReadinessProjector $readinessProjector,
        protected InstitutionAnalyticsProjector $institutionProjector
    ) {}

    public function index(Request $request)
    {
        $user = Auth::user();
        $statusFilter = trim((string) $request->query('status', ''));
        $typeFilter = trim((string) $request->query('type', ''));
        $search = trim((string) $request->query('q', ''));

        $baseQuery = $user->evidence();
        $counts = [
            'all' => (clone $baseQuery)->count(),
            'verified' => (clone $baseQuery)->where('validation_status', 'verified')->count(),
            'pending' => (clone $baseQuery)->where('validation_status', 'pending')->count(),
            'needs_revision' => (clone $baseQuery)->where('validation_status', 'needs_revision')->count(),
        ];

        $query = $user->evidence()->with('competencies', 'reviewer');

        if (in_array($statusFilter, ['draft', 'pending', 'verified', 'needs_revision'], true)) {
            $query->where('validation_status', $statusFilter);
        }

        if (in_array($typeFilter, ['project', 'portfolio', 'test', 'certificate', 'reflection', 'other'], true)) {
            $query->where('type', $typeFilter);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $evidence = $query->latest()->paginate(10)->withQueryString();

        return view('pages.evidence.index', compact('evidence', 'counts', 'statusFilter', 'typeFilter', 'search'));
    }

    public function create(Request $request)
    {
        $competencies = Competency::orderBy('domain')->orderBy('name')->get();
        $preselectedCompetency = (string) $request->query('competency', '');

        return view('pages.evidence.create', compact('competencies', 'preselectedCompetency'));
    }

    public function store(StoreEvidenceRequest $request)
    {
        $user = Auth::user();
        $validated = $request->validated();

        $storageKey = null;
        if ($request->hasFile('evidence_file')) {
            $storageKey = $request->file('evidence_file')->store('evidence', 'local');
        }

        try {
            DB::transaction(function () use ($user, $validated, $storageKey, $request) {
                $ev = Evidence::create([
                    'user_id' => $user->id,
                    'title' => $validated['title'],
                    'type' => $validated['type'],
                    'description' => $validated['description'],
                    'source_url' => $validated['source_url'] ?? null,
                    'storage_key' => $storageKey,
                    'obtained_at' => $validated['obtained_at'] ?? now(),
                    'validation_status' => 'pending',
                ]);

                foreach ($validated['competency_ids'] as $compId) {
                    $ev->competencies()->attach($compId, ['relevance' => 1.0]);
                }

                $career = $this->getCurrentCareer($request);
                if ($career) {
                    $this->reassessmentService->createSnapshot($user, $career);
                }
            });
        } catch (\Throwable $e) {
            if ($storageKey && Storage::disk('local')->exists($storageKey)) {
                Storage::disk('local')->delete($storageKey);
            }
            throw $e;
        }

        return redirect()->route('evidence.index')->with('success', 'Bukti kemampuan berhasil diunggah dan masuk antrean verifikasi reviewer.');
    }

    public function edit(string $id)
    {
        $evidence = Evidence::with('competencies')->findOrFail($id);
        Gate::authorize('update', $evidence);

        $competencies = Competency::orderBy('domain')->orderBy('name')->get();
        $selectedCompetencies = $evidence->competencies->pluck('id')->all();

        return view('pages.evidence.edit', compact('evidence', 'competencies', 'selectedCompetencies'));
    }

    public function update(Request $request, string $id)
    {
        $user = Auth::user();
        $evidence = Evidence::findOrFail($id);
        Gate::authorize('update', $evidence);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', Rule::in(['project', 'portfolio', 'test', 'certificate', 'reflection', 'other'])],
            'description' => ['required', 'string', 'max:5000'],
            'source_url' => ['nullable', 'url:http,https', 'max:2048'],
            'evidence_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,zip', 'max:10240'],
            'obtained_at' => ['nullable', 'date'],
            'competency_ids' => ['required', 'array', 'min:1'],
            'competency_ids.*' => ['required', 'exists:competencies,id'],
        ]);

        if (empty($validated['source_url']) && ! $request->hasFile('evidence_file') && ! $evidence->storage_key) {
            return back()->withErrors(['source_url' => 'Sertakan minimal tautan URL atau berkas bukti.'])->withInput();
        }

        $oldStorageKey = $evidence->storage_key;
        $newStorageKey = $oldStorageKey;
        if ($request->hasFile('evidence_file')) {
            $newStorageKey = $request->file('evidence_file')->store('evidence', 'local');
        }

        try {
            DB::transaction(function () use ($user, $evidence, $validated, $newStorageKey, $request) {
                $evidence->update([
                    'title' => $validated['title'],
                    'type' => $validated['type'],
                    'description' => $validated['description'],
                    'source_url' => $validated['source_url'] ?? null,
                    'storage_key' => $newStorageKey,
                    'obtained_at' => $validated['obtained_at'] ?? $evidence->obtained_at,
                    'validation_status' => 'pending',
                ]);

                $syncData = [];
                foreach ($validated['competency_ids'] as $compId) {
                    $syncData[$compId] = ['relevance' => 1.0];
                }
                $evidence->competencies()->sync($syncData);

                $career = $this->getCurrentCareer($request);
                if ($career) {
                    $this->readinessProjector->rebuildForStudent($user, $career);
                    $this->institutionProjector->rebuildAll();
                }
            });

            if ($newStorageKey !== $oldStorageKey && $oldStorageKey && Storage::disk('local')->exists($oldStorageKey)) {
                Storage::disk('local')->delete($oldStorageKey);
            }
        } catch (\Throwable $e) {
            if ($newStorageKey !== $oldStorageKey && $newStorageKey && Storage::disk('local')->exists($newStorageKey)) {
                Storage::disk('local')->delete($newStorageKey);
            }
            throw $e;
        }

        return redirect()->route('evidence.index')->with('success', 'Bukti kemampuan berhasil diperbarui dan diajukan ulang ke reviewer.');
    }

    public function destroy(Request $request, string $id)
    {
        $user = Auth::user();
        $evidence = Evidence::findOrFail($id);
        Gate::authorize('delete', $evidence);

        $storageKey = $evidence->storage_key;

        DB::transaction(function () use ($user, $evidence, $request) {
            $evidence->delete();
            $career = $this->getCurrentCareer($request);
            if ($career) {
                $this->readinessProjector->rebuildForStudent($user, $career);
                $this->institutionProjector->rebuildAll();
            }
        });

        if ($storageKey && Storage::disk('local')->exists($storageKey)) {
            Storage::disk('local')->delete($storageKey);
        }

        return redirect()->route('evidence.index')->with('success', 'Bukti kemampuan berhasil dihapus.');
    }

    public function download(string $id)
    {
        $evidence = Evidence::findOrFail($id);
        Gate::authorize('view', $evidence);

        if (! $evidence->storage_key || ! Storage::disk('local')->exists($evidence->storage_key)) {
            abort(404, 'Berkas bukti tidak ditemukan di penyimpanan.');
        }

        $extension = pathinfo($evidence->storage_key, PATHINFO_EXTENSION);
        $slug = Str::slug($evidence->title);
        $baseName = $slug !== '' ? $slug : 'evidence-'.$evidence->id;
        $filename = $baseName.($extension ? '.'.$extension : '');

        return Storage::disk('local')->download($evidence->storage_key, $filename);
    }
}
