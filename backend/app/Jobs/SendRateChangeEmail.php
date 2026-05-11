<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Mail\RateChangedMail;
use App\Models\Bank;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendRateChangeEmail implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 3;
    public int $timeout = 30;
    public int $backoff = 30;

    public function __construct(
        private readonly User $user,
        private readonly int $bankId,
        private readonly string $currencyCode,
        private readonly float $oldRate,
        private readonly float $newRate,
        private readonly float $changePct,
    ) {}

    public function handle(): void
    {
        $bank = Bank::find($this->bankId);

        if (!$bank) {
            return;
        }

        Mail::to($this->user->email)->send(new RateChangedMail(
            user:         $this->user,
            bank:         $bank,
            currencyCode: $this->currencyCode,
            oldRate:      $this->oldRate,
            newRate:      $this->newRate,
            changePct:    $this->changePct,
        ));

        $direction = $this->newRate > $this->oldRate ? 'increased' : 'decreased';
        $title     = "{$this->currencyCode} rate {$direction} by {$this->changePct}%";

        Notification::create([
            'user_id' => $this->user->id,
            'type'    => 'rate_change',
            'title'   => $title,
            'body'    => "The {$this->currencyCode} sell rate at {$bank->name} changed from {$this->oldRate} to {$this->newRate} UAH ({$this->changePct}%).",
            'data'    => [
                'bank_id'       => $this->bankId,
                'currency_code' => $this->currencyCode,
                'old_rate'      => $this->oldRate,
                'new_rate'      => $this->newRate,
                'change_pct'    => $this->changePct,
            ],
            'sent_at' => now(),
        ]);

        Log::info("Rate change email sent", [
            'user_id'  => $this->user->id,
            'currency' => $this->currencyCode,
            'bank'     => $bank->name,
        ]);
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('SendRateChangeEmail failed', [
            'user_id' => $this->user->id,
            'error'   => $exception->getMessage(),
        ]);
    }
}
