<?php

namespace App\Http\Controllers;

use App\Models\ElectionSetting;
use App\Support\DualTime;
use App\Support\ElectionResult;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class PublicResultsController extends Controller
{
    public function __invoke(): View
    {
        $settings = ElectionSetting::current();

        return view('public.dashboard', [
            'settings' => $settings,
            'published' => true,
            'confirmed' => $settings->isResultsConfirmed(),
            'state' => $settings->state(),
            'summary' => ElectionResult::publicSummary($settings, 3),
        ]);
    }

    public function stats(): JsonResponse
    {
        $settings = ElectionSetting::current();

        return response()->json([
            'published' => true,
            'confirmed' => $settings->isResultsConfirmed(),
            'state' => $settings->state(),
            'updated_at' => DualTime::clock(now()),
            'summary' => ElectionResult::publicSummary($settings, 3),
        ]);
    }
}
