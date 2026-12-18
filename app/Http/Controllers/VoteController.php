<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Candidate;
use App\Models\ElectionSetting;
use App\Models\User;
use App\Models\Vote;
use App\Support\ElectionResult;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VoteController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $voter = $request->user();
        $settings = ElectionSetting::current();

        if ($voter->hasVotedIn($settings)) {
            return redirect()->route('vote.done');
        }

        $state = $settings->state();

        if ($state !== 'open') {
            return view('vote.status', compact('settings', 'state'));
        }

        $candidates = Candidate::cachedForElection($settings->id);

        return view('vote.index', compact('candidates', 'settings'));
    }

    public function store(Request $request): RedirectResponse
    {
        $settings = ElectionSetting::current();

        $data = $request->validate([
            'candidate_id' => [
                'required', 'integer',
                Rule::exists('candidates', 'id')->where('election_id', $settings->id),
            ],
        ], [], [
            'candidate_id' => 'kandidat',
        ]);

        $endedEarlyNow = false;
        $endedElectionId = $settings->id;

        $outcome = DB::transaction(function () use ($request, $data, &$endedEarlyNow, &$endedElectionId) {
            /** @var User $voter */
            $voter = User::query()->whereKey($request->user()->id)->lockForUpdate()->firstOrFail();
            $election = ElectionSetting::currentFresh();
            $endedElectionId = $election->id;

            if ($voter->hasVotedIn($election)) {
                return 'voted';
            }

            if (! $election->isOpen()) {
                return 'closed';
            }

            $candidate = Candidate::query()
                ->whereKey($data['candidate_id'])
                ->where('election_id', $election->id)
                ->first();

            if ($candidate === null) {
                return 'closed';
            }

            $vote = Vote::create([
                'election_id' => $election->id,
                'candidate_id' => $candidate->id,
            ]);

            // Kunci unik (election_id, user_id) mencegah suara ganda meski permintaan berulang.
            // Referensi suara dienkripsi agar suara bisa dibatalkan saat reset pemilih tanpa mengekspos pilihan di DB/UI.
            $voter->elections()->attach($election->id, [
                'voted_at' => now(),
                'vote_receipt' => Crypt::encryptString((string) $vote->id),
            ]);

            $totalVoters = User::query()->where('role', User::ROLE_USER)->count();
            $votedVoters = DB::table('election_user')->where('election_id', $election->id)->count();

            if ($totalVoters > 0 && $votedVoters >= $totalVoters && $election->ended_early_at === null) {
                $election->forceFill(['ended_early_at' => now()])->save();
                $endedEarlyNow = true;
            }

            return 'ok';
        });

        if ($endedEarlyNow) {
            ElectionSetting::clearCache($endedElectionId);
            ElectionResult::clearCache($endedElectionId);
            AuditLog::record('election.auto_ended', 'Pemilihan berakhir otomatis karena seluruh pemilih telah menggunakan hak pilih.');
        }

        return match ($outcome) {
            'ok' => redirect()->route('vote.done')
                ->with('status', 'Terima kasih. Suara Anda telah tercatat.'),
            'voted' => redirect()->route('vote.done')
                ->with('status', 'Anda sudah menggunakan hak pilih.'),
            default => redirect()->route('vote.index')
                ->withErrors(['vote' => 'Pemungutan suara sedang tidak dibuka.']),
        };
    }

    public function done(Request $request): View|RedirectResponse
    {
        $voter = $request->user();
        $settings = ElectionSetting::current();
        $votedAt = $voter->votedAtIn($settings);

        if ($votedAt === null) {
            return redirect()->route('vote.index');
        }

        return view('vote.done', [
            'settings' => $settings,
            'votedAt' => $votedAt,
            'showResults' => $settings->show_live_results,
        ]);
    }
}
