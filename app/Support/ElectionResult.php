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
     * Ringkasan hasil agregat untuk satu pemilihan. Tidak pernah menyentuh identitas pemilih.
     */
    public static function summary(ElectionSetting $election): array
    {
        $totalVoters = User::query()->where('role', User::ROLE_USER)->count();
        $votedVoters = DB::table('election_user')->where('election_id', $election->id)->count();

        $voteCounts = Vote::query()
            ->selectRaw('candidate_id, COUNT(*) as total')
            ->where('election_id', $election->id)
            ->groupBy('candidate_id')
            ->pluck('total', 'candidate_id');

        $votesCast = (int) $voteCounts->sum();

        $candidates = Candidate::query()
            ->where('election_id', $election->id)
            ->orderBy('candidate_number')
            ->get()
            ->map(function (Candidate $candidate) use ($voteCounts, $votesCast) {
                $votes = (int) ($voteCounts[$candidate->id] ?? 0);

                return [
                    'id' => $candidate->id,
                    'number' => $candidate->candidate_number,
                    'name' => $candidate->name,
                    'vice_name' => $candidate->vice_name,
                    'votes' => $votes,
                    'percentage' => $votesCast > 0
                        ? round($votes / $votesCast * 100, 2)
                        : 0.0,
                ];
            });

        return [
            'total_voters' => $totalVoters,
            'votes_cast' => $votesCast,
            'voted_voters' => $votedVoters,
            'participation' => $totalVoters > 0
                ? round($votedVoters / $totalVoters * 100, 2)
                : 0.0,
            'candidates' => $candidates,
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
