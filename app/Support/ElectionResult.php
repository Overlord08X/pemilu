<?php

namespace App\Support;

use App\Models\Candidate;
use App\Models\ElectionSetting;
use App\Models\User;
use App\Models\Vote;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ElectionResult
{
    /**
     * Ringkasan hasil agregat lengkap untuk panel internal admin/superadmin dan berita acara.
     * Tidak pernah menyentuh identitas pemilih.
     */
    public static function summary(ElectionSetting $election): array
    {
        $election->loadMissing('confirmer:id,name');

        $totalVoters = User::query()->where('role', User::ROLE_USER)->count();
        $votedVoters = DB::table('election_user')->where('election_id', $election->id)->count();

        $voteCounts = Vote::query()
            ->selectRaw('candidate_id, COUNT(*) as total')
            ->where('election_id', $election->id)
            ->groupBy('candidate_id')
            ->pluck('total', 'candidate_id');

        $votesCast = (int) $voteCounts->sum();
        $confirmed = $election->isResultsConfirmed();
        $officialMap = $election->official_percentages ?? [];

        $candidates = Candidate::query()
            ->where('election_id', $election->id)
            ->orderBy('candidate_number')
            ->get()
            ->map(function (Candidate $candidate) use ($voteCounts, $votesCast, $confirmed, $officialMap) {
                $votes = (int) ($voteCounts[$candidate->id] ?? 0);
                $systemPct = $votesCast > 0 ? round($votes / $votesCast * 100, 2) : 0.0;
                $officialPct = $confirmed
                    ? (float) ($officialMap[(string) $candidate->id] ?? $officialMap[$candidate->id] ?? $systemPct)
                    : null;

                return [
                    'id' => $candidate->id,
                    'number' => $candidate->candidate_number,
                    'name' => $candidate->name,
                    'vice_name' => $candidate->vice_name,
                    'photo_url' => $candidate->photoUrl(),
                    'votes' => $votes,
                    'percentage' => $systemPct,
                    'official_percentage' => $officialPct,
                ];
            });

        $participation = $totalVoters > 0
            ? round($votedVoters / $totalVoters * 100, 2)
            : 0.0;

        return [
            'total_voters' => $totalVoters,
            'votes_cast' => $votesCast,
            'voted_voters' => $votedVoters,
            'participation' => $participation,
            'confirmed' => $confirmed,
            'confirmation' => $confirmed ? [
                'mode' => $election->results_calculation_mode ?: 'system',
                'mode_label' => $election->results_calculation_mode === 'manual'
                    ? 'Perhitungan Manual Panitia'
                    : 'Dihitung Otomatis Sistem',
                'denominator' => (int) ($election->results_denominator ?: $votesCast),
                'note' => $election->results_note,
                'confirmed_by' => $election->confirmer?->name ?? 'Panitia',
                'confirmed_at' => DualTime::format($election->results_confirmed_at),
            ] : null,
            'candidates' => $candidates,
        ];
    }

    /**
     * Payload khusus halaman publik: sebelum panitia mengonfirmasi perhitungan resmi,
     * persentase & partisipasi tidak diekspos agar sesuai kebijakan pemilihan.
     */
    public static function publicSummary(ElectionSetting $election, int $ttlSeconds = 3): array
    {
        $summary = static::cachedSummary($election, $ttlSeconds);
        $confirmed = (bool) $summary['confirmed'];

        return [
            'total_voters' => $summary['total_voters'],
            'votes_cast' => $summary['votes_cast'],
            'voted_voters' => $summary['voted_voters'],
            'confirmed' => $confirmed,
            'participation' => $summary['participation'],
            'confirmation' => $confirmed ? $summary['confirmation'] : null,
            'candidates' => $summary['candidates']->map(fn (array $candidate) => [
                'id' => $candidate['id'],
                'number' => $candidate['number'],
                'name' => $candidate['name'],
                'photo_url' => $candidate['photo_url'],
                'votes' => $candidate['votes'],
                'percentage' => $confirmed
                    ? ($candidate['official_percentage'] ?? $candidate['percentage'])
                    : $candidate['percentage'],
                'system_percentage' => $candidate['percentage'],
            ])->values(),
        ];
    }

    /**
     * Ringkasan hasil yang di-cache singkat untuk melindungi DB saat ratusan pengguna polling bersamaan.
     */
    public static function cachedSummary(ElectionSetting $election, int $ttlSeconds = 3): array
    {
        return Cache::remember(
            self::cacheKey($election->id),
            $ttlSeconds,
            fn () => static::summary($election)
        );
    }

    public static function clearCache(int $electionId): void
    {
        Cache::forget(self::cacheKey($electionId));
    }

    private static function cacheKey(int $electionId): string
    {
        return "election_result.{$electionId}";
    }
}
