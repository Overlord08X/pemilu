<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ElectionSetting;
use App\Support\ElectionResult;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $election = ElectionSetting::current();

        return view('admin.dashboard', [
            'election' => $election,
            'summary'  => ElectionResult::cachedSummary($election, 2),
        ]);
    }

    public function stats(): JsonResponse
    {
        return response()->json(ElectionResult::cachedSummary(ElectionSetting::current(), 2));
    }
}
