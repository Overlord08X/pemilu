<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\ElectionSetting;
use App\Support\ElectionResult;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $elections = ElectionSetting::query()->latest('id')->get();
        $election = $this->resolve($request, $elections);

        return view('superadmin.report', [
            'settings' => $election,
            'elections' => $elections,
            'summary' => ElectionResult::summary($election),
            'generatedAt' => now(),
        ]);
    }

    public function csv(Request $request): StreamedResponse
    {
        $election = $this->resolve($request);
        $summary = ElectionResult::summary($election);

        return response()->streamDownload(function () use ($summary) {
            $out = fopen('php://output', 'wb');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['nomor_urut', 'nama_calon', 'jumlah_suara', 'persentase']);

            foreach ($summary['candidates'] as $candidate) {
                $pct = $summary['confirmed']
                    ? ($candidate['official_percentage'] ?? $candidate['percentage'])
                    : $candidate['percentage'];

                fputcsv($out, [
                    $candidate['number'],
                    $candidate['name'],
                    $candidate['votes'],
                    $pct.'%',
                ]);
            }

            fputcsv($out, ['TOTAL', '', $summary['votes_cast'], $summary['participation'].'% partisipasi']);

            fclose($out);
        }, 'hasil-pemilihan-'.$election->id.'-'.now()->format('YmdHis').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Pemilihan yang diminta lewat ?election_id=, jika tidak ada gunakan yang aktif.
     */
    private function resolve(Request $request, $elections = null): ElectionSetting
    {
        $id = (int) $request->query('election_id');

        if ($id > 0) {
            $elections ??= ElectionSetting::query()->latest('id')->get();

            return $elections->firstWhere('id', $id) ?? ElectionSetting::current();
        }

        return ElectionSetting::current();
    }
}
