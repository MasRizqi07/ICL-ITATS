<?php

namespace App\Traits;

use App\Models\Career;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

trait ResolvesCareer
{
    /**
     * Resolves the current active target career dynamically.
     *
     * Order of resolution:
     * 1. Explicit query parameter (?career=slug) for transient browsing.
     * 2. Authenticated user's persisted target_career_id.
     * 3. Session ('selected_career_slug') fallback for guests / legacy state.
     * 4. First published career in database.
     */
    protected function getCurrentCareer(?Request $request = null): Career
    {
        $req = $request ?? (request()->has('career') ? request() : null);

        if ($req && $req->attributes->has('resolved_current_career')) {
            $cached = $req->attributes->get('resolved_current_career');
            if ($cached instanceof Career) {
                return $cached;
            }
        }

        // 1. Explicit query param (?career=slug) — browsing view, does not alter permanent target
        if ($req && $req->filled('career')) {
            $career = Career::where('slug', $req->query('career'))->first();
            if ($career) {
                $req->attributes->set('resolved_current_career', $career);

                return $career;
            }
        }

        // 2. Auth::user()->target_career_id if user is logged in and target is set
        $user = Auth::user();
        if ($user && $user->target_career_id) {
            $career = Career::find($user->target_career_id);
            if ($career) {
                $req?->attributes->set('resolved_current_career', $career);

                return $career;
            }
        }

        // 3. Session ('selected_career_slug') — fallback for guest or before column is set
        $sessionSlug = session('selected_career_slug');
        if ($sessionSlug) {
            $career = Career::where('slug', $sessionSlug)->first();
            if ($career) {
                $req?->attributes->set('resolved_current_career', $career);

                return $career;
            }
        }

        // 4. First published career
        $fallback = Career::where('status', 'published')->first() ?? Career::firstOrFail();
        $req?->attributes->set('resolved_current_career', $fallback);

        return $fallback;
    }
}
