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
        $published = $settings->show_live_results;

        return view('public.dashboard', [
            'settings' => $settings,
            'published' => $published,
            'confirmed' => $settings->isResultsConfirmed(),
            'state' => $settings->state(),
            'summary' => $published ? ElectionResult::publicSummary($settings, 3) : null,
        ]);
    }

    public function stats(): JsonResponse
    {
        $settings = ElectionSetting::current();
        $confirmed = $settings->isResultsConfirmed();

        if (! $settings->show_live_results) {
            return response()->json([
                'published' => false,
                'confirmed' => $confirmed,
                'state' => $settings->state(),
                'updated_at' => DualTime::clock(now()),
            ]);
        }

        return response()->json([
            'published' => true,
            'confirmed' => $confirmed,
            'state' => $settings->state(),
            'updated_at' => DualTime::clock(now()),
            'summary' => ElectionResult::publicSummary($settings, 3),
        ]);
    }
}
