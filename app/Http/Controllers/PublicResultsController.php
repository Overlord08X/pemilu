<?php

namespace App\Http\Controllers;

use App\Models\ElectionSetting;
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
            'state' => $settings->state(),
            'summary' => $published ? ElectionResult::cachedSummary($settings, 3) : null,
        ]);
    }

    public function stats(): JsonResponse
    {
        $settings = ElectionSetting::current();

        if (! $settings->show_live_results) {
            return response()->json([
                'published' => false,
                'state' => $settings->state(),
                'updated_at' => now()->translatedFormat('H:i:s').' WIB',
            ]);
        }

        return response()->json([
            'published' => true,
            'state' => $settings->state(),
            'updated_at' => now()->translatedFormat('H:i:s').' WIB',
            'summary' => ElectionResult::cachedSummary($settings, 3),
        ]);
    }
}
