<?php

namespace App\Traits;

use App\Models\Career;
use App\Services\CareerContextService;
use Illuminate\Http\Request;

trait ResolvesCareer
{
    protected function getCurrentCareer(?Request $request = null): ?Career
    {
        return app(CareerContextService::class)->resolve($request);
    }
}
