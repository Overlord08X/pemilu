<?php

namespace App\Jobs;

use App\Mail\VoterTokenMail;
use App\Models\ElectionSetting;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendVoterTokenJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $backoff = 10;

    public function __construct(
        public readonly int $voterId,
        public readonly int $electionId,
    ) {}

    public function handle(): void
    {
        $voter = User::query()
            ->where('role', User::ROLE_USER)
            ->find($this->voterId);

        $election = ElectionSetting::query()->find($this->electionId)
            ?? ElectionSetting::currentFresh();

        if (! $voter) {
            return;
        }

        self::deliverNow($voter, $election);
    }

    /**
     * Kirim token pemilihan langsung via mailer aktif dan catat waktu terkirim.
     */
    public static function deliverNow(User $voter, ElectionSetting $election): bool
    {
        if (! $voter->identifier || ! filter_var($voter->identifier, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        Mail::to($voter->identifier)->send(new VoterTokenMail($voter, $election));

        $voter->forceFill(['token_sent_at' => now()])->save();

        return true;
    }
}
