<?php

namespace App\Http\Controllers;

use App\Models\Competency;
use App\Models\DevelopmentActivity;
use App\Models\DevelopmentPlan;
use App\Services\AiSupportService;
use App\Traits\ResolvesCareer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class DevelopmentPlanController extends Controller
{
    use ResolvesCareer;

    public function __construct(protected AiSupportService $aiSupportService) {}

    public function index(Request $request)
    {
        $user = Auth::user();
        $career = $this->getCurrentCareer($request);
        $plan = DevelopmentPlan::firstOrCreate(
            ['user_id' => $user->id, 'career_id' => $career->id],
            ['status' => 'active']
        );

        $activities = $plan->activities()->with('competency')->latest()->get();
        $competencies = Competency::all();

        return view('pages.development.index', compact('career', 'plan', 'activities', 'competencies'));
    }

    public function storeActivity(Request $request)
    {
        $user = Auth::user();
        $career = $this->getCurrentCareer($request);
        $plan = DevelopmentPlan::firstOrCreate(
            ['user_id' => $user->id, 'career_id' => $career->id],
            ['status' => 'active']
        );

        $validated = $request->validate([
            'competency_id' => ['required', 'uuid', 'exists:competencies,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'expected_evidence' => ['nullable', 'string', 'max:5000'],
            'priority' => ['required', 'string', Rule::in(['high', 'medium', 'low'])],
            'target_date' => ['nullable', 'date'],
        ]);

        DevelopmentActivity::create([
            'plan_id' => $plan->id,
            'competency_id' => $validated['competency_id'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'expected_evidence' => $validated['expected_evidence'] ?? null,
            'priority' => $validated['priority'],
            'status' => 'in_progress',
            'target_date' => $validated['target_date'] ?? null,
        ]);

        return redirect()->route('development-plans.index')->with('success', 'Aktivitas pengembangan berhasil ditambahkan.');
    }

    public function updateActivityStatus(Request $request, string $id)
    {
        $user = Auth::user();
        $activity = DevelopmentActivity::whereHas('plan', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->findOrFail($id);

        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(['not_started', 'in_progress', 'blocked', 'completed'])],
            'reflection' => ['nullable', 'string', 'max:5000'],
        ]);

        $status = $validated['status'];

        $activity->update([
            'status' => $status,
            'completed_at' => $status === 'completed' ? now() : null,
            'reflection' => $validated['reflection'] ?? $activity->reflection,
        ]);

        return redirect()->route('development-plans.index')->with('success', 'Status aktivitas berhasil diperbarui.');
    }

    public function aiSuggest(Request $request)
    {
        $user = Auth::user();
        $validated = $request->validate([
            'competency_id' => ['nullable', 'uuid', 'exists:competencies,id'],
            'gap' => ['nullable', 'numeric', 'min:0', 'max:5'],
        ]);

        $competency = ! empty($validated['competency_id']) ? Competency::find($validated['competency_id']) : null;
        $gap = isset($validated['gap']) ? (float) $validated['gap'] : 1.5;

        $res = $this->aiSupportService->generateSuggestions(
            $user,
            $competency ? $competency->name : 'General Competency',
            $gap
        );

        return response()->json($res);
    }
}
