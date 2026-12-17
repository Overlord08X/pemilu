<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\ElectionSetting;
use App\Support\ElectionResult;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $election = ElectionSetting::currentFresh();
        $summary = ElectionResult::summary($election);

        return view('admin.dashboard', [
            'election' => $election,
            'state' => $election->state(),
            'canConfirm' => $this->canConfirm($election, $summary),
            'summary' => $summary,
        ]);
    }

    public function stats(): JsonResponse
    {
        $election = ElectionSetting::current();
        $summary = ElectionResult::cachedSummary($election, 2);

        return response()->json($summary + [
            'state' => $election->state(),
            'can_confirm' => $this->canConfirm($election, $summary),
        ]);
    }

    public function confirmResults(Request $request): RedirectResponse
    {
        $election = ElectionSetting::currentFresh();
        $summary = ElectionResult::summary($election);

        if (! $this->canConfirm($election, $summary)) {
            return back()->withErrors([
                'results' => 'Perhitungan persentase hanya dapat dikonfirmasi setelah pemilihan berakhir.',
            ]);
        }

        $data = $request->validate([
            'mode' => ['required', Rule::in(['system', 'manual'])],
            'denominator' => ['nullable', 'integer', 'min:1', 'max:10000000'],
            'percentages' => ['nullable', 'array'],
            'percentages.*' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'note' => ['nullable', 'string', 'max:1000'],
        ], [], [
            'mode' => 'metode perhitungan',
            'denominator' => 'pembagi suara',
            'percentages.*' => 'persentase kandidat',
            'note' => 'catatan transparansi',
        ]);

        $denominator = (int) ($data['denominator'] ?? $summary['votes_cast']);
        if ($denominator <= 0 && $summary['votes_cast'] > 0) {
            $denominator = $summary['votes_cast'];
        }

        $officialPercentages = [];

        foreach ($summary['candidates'] as $candidate) {
            $cid = (string) $candidate['id'];

            if ($data['mode'] === 'system') {
                $officialPercentages[$cid] = $denominator > 0
                    ? round($candidate['votes'] / $denominator * 100, 2)
                    : 0.0;
                continue;
            }

            $rawValue = $data['percentages'][$cid] ?? null;
            if ($rawValue === null || $rawValue === '') {
                return back()
                    ->withErrors(['percentages' => "Persentase manual untuk {$candidate['name']} wajib diisi."])
                    ->withInput();
            }

            $officialPercentages[$cid] = round((float) $rawValue, 2);
        }

        $election->forceFill([
            'show_live_results' => true,
            'results_confirmed_at' => now(),
            'results_confirmed_by' => $request->user()->id,
            'results_calculation_mode' => $data['mode'],
            'results_denominator' => $denominator,
            'results_note' => filled($data['note'] ?? null) ? trim((string) $data['note']) : null,
            'official_percentages' => $officialPercentages,
        ])->save();

        ElectionSetting::clearCache($election->id);
        ElectionResult::clearCache($election->id);

        $modeLabel = $data['mode'] === 'manual' ? 'manual panitia' : 'otomatis sistem';
        AuditLog::record(
            'election.confirm_results',
            "Mengonfirmasi & mempublikasikan persentase hasil ({$modeLabel}) untuk {$election->election_title}."
        );

        return back()->with('status', 'Perhitungan persentase resmi berhasil dikonfirmasi dan ditampilkan secara transparan ke publik.');
    }

    public function unconfirmResults(): RedirectResponse
    {
        $election = ElectionSetting::currentFresh();

        $election->forceFill([
            'results_confirmed_at' => null,
            'results_confirmed_by' => null,
            'results_calculation_mode' => null,
            'results_denominator' => null,
            'results_note' => null,
            'official_percentages' => null,
        ])->save();

        ElectionSetting::clearCache($election->id);
        ElectionResult::clearCache($election->id);

        AuditLog::record(
            'election.unconfirm_results',
            "Menarik kembali pengesahan persentase resmi untuk {$election->election_title}."
        );

        return back()->with('status', 'Pengesahan persentase resmi ditarik kembali. Halaman publik kembali menampilkan persentase hitungan langsung sistem.');
    }

    private function canConfirm(ElectionSetting $election, array $summary): bool
    {
        $state = $election->state();

        return $state === 'ended' || ($state === 'closed' && $summary['votes_cast'] > 0);
    }
}
