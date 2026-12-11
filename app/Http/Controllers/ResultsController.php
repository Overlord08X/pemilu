<?php

namespace App\Http\Controllers;

use App\Models\ElectionSetting;
use App\Support\ElectionResult;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ResultsController extends Controller
{
    public function __invoke(Request $request): View
    {
        $settings = ElectionSetting::current();
        $voter = $request->user();

        abort_unless(
            $settings->show_live_results || $voter->hasVotedIn($settings),
            403,
            'Hasil pemilihan belum dipublikasikan.'
        );

        return view('vote.results', [
            'settings' => $settings,
            'summary' => ElectionResult::cachedSummary($settings, 3),
        ]);
    }
}
