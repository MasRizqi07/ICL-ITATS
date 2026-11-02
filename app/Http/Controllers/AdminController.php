<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCareerRequest;
use App\Http\Requests\StoreCompetencyRequest;
use App\Models\Career;
use App\Models\Competency;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function careers()
    {
        $careers = Career::withCount('competencies')->get();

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
            'version' => 1,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('admin.careers')->with('success', 'Profil karier baru berhasil ditambahkan.');
    }

    public function competencies()
    {
        $competencies = Competency::withCount('careers')->get();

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
}
