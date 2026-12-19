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
        $state = $settings->state();

        return view('public.dashboard', [
            'settings' => $settings,
            'published' => $published,
            'confirmed' => $settings->isResultsConfirmed(),
            'state' => $state,
            'timing' => $this->timingPayload($settings, $state),
            'summary' => $published ? ElectionResult::publicSummary($settings, 3) : null,
        ]);
    }

    public function stats(): JsonResponse
    {
        $settings = ElectionSetting::current();
        $confirmed = $settings->isResultsConfirmed();
        $state = $settings->state();
        $timing = $this->timingPayload($settings, $state);

        if (! $settings->show_live_results) {
            return response()->json([
                'published' => false,
                'confirmed' => $confirmed,
                'state' => $state,
                'timing' => $timing,
                'updated_at' => DualTime::clock(now()),
            ]);
        }

        return response()->json([
            'published' => true,
            'confirmed' => $confirmed,
            'state' => $state,
            'timing' => $timing,
            'updated_at' => DualTime::clock(now()),
            'summary' => ElectionResult::publicSummary($settings, 3),
        ]);
    }

    /**
     * Payload waktu server dan batas pemungutan suara agar hitung mundur sinkron di semua perangkat.
     *
     * @return array<string, mixed>
     */
    private function timingPayload(ElectionSetting $settings, string $state): array
    {
        $now = now();
        $endReason = match (true) {
            $settings->ended_early_at !== null => 'early',
            $state === 'ended' && $now->lte($settings->end_time) => 'all_voted',
            default => 'expired',
        };

        return [
            'state' => $state,
            'end_reason' => $endReason,
            'server_now_ms' => (int) $now->getTimestampMs(),
            'start_at_ms' => (int) $settings->start_time->getTimestampMs(),
            'end_at_ms' => (int) $settings->end_time->getTimestampMs(),
            'start_label' => DualTime::format($settings->start_time, 'd M, H:i'),
            'end_label' => DualTime::format($settings->end_time, 'd M, H:i'),
        ];
    }
}
