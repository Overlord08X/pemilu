<?php

namespace App\Mail;

use App\Models\ElectionSetting;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class VoterTokenMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly User $voter,
        public readonly ElectionSetting $election,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Token Voting Anda - {$this->election->election_title}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.voter-token',
            text: 'emails.voter-token-text',
        );
    }
}
