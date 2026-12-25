<?php

namespace App\Services;

use App\Models\Career;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CareerContextService
{
    /**
     * Resolve the active career context safely for the current request and user.
     * Non-admin users only resolve published careers to prevent draft/archived leakage.
     */
    public function resolve(?Request $request = null, ?User $user = null): ?Career
    {
        $req = $request ?? request();
        $actor = $user ?? Auth::user();
        $allowUnpublished = $actor instanceof User && $actor->isAdmin();

        if ($req && $req->attributes->has('resolved_current_career')) {
            $cached = $req->attributes->get('resolved_current_career');
            if ($cached instanceof Career && ($allowUnpublished || $cached->status === 'published')) {
                return $cached;
            }
        }

        $career = null;

        if ($req && $req->filled('career')) {
            $career = $this->findBySlug((string) $req->query('career'), $allowUnpublished);
        }

        if (! $career && $actor instanceof User && $actor->target_career_id) {
            $career = $this->findById($actor->target_career_id, $allowUnpublished);
        }

        if (! $career && session()->isStarted() && session('selected_career_slug')) {
            $career = $this->findBySlug((string) session('selected_career_slug'), $allowUnpublished);
        }

        if (! $career) {
            $career = Career::where('status', 'published')->orderBy('created_at')->first();
        }

        if (! $career && $allowUnpublished) {
            $career = Career::orderBy('created_at')->first();
        }

        if ($career && $req) {
            $req->attributes->set('resolved_current_career', $career);
        }

        return $career;
    }

    private function findBySlug(string $slug, bool $allowUnpublished): ?Career
    {
        $query = Career::where('slug', $slug);
        if (! $allowUnpublished) {
            $query->where('status', 'published');
        }

        return $query->first();
    }

    private function findById(string $id, bool $allowUnpublished): ?Career
    {
        $query = Career::where('id', $id);
        if (! $allowUnpublished) {
            $query->where('status', 'published');
        }

        return $query->first();
    }
}
