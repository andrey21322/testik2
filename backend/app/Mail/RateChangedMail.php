<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\Bank;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RateChangedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly User $user,
        public readonly Bank $bank,
        public readonly string $currencyCode,
        public readonly float $oldRate,
        public readonly float $newRate,
        public readonly float $changePct,
    ) {}

    public function envelope(): Envelope
    {
        $direction = $this->newRate > $this->oldRate ? '↑' : '↓';

        return new Envelope(
            subject: "[Exchange Monitor] {$this->currencyCode} rate {$direction}{$this->changePct}% — {$this->bank->name}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.rate-changed',
        );
    }
}
