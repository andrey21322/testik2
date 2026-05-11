<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\Bank;
use App\Models\Branch;
use App\Services\Integrations\FinanceUaService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RefreshBranches implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 3;
    public int $timeout = 300;
    public int $backoff = 120;

    public function handle(FinanceUaService $service): void
    {
        $banks = Bank::active()->get();

        foreach ($banks as $bank) {
            try {
                $branches = $service->getBranches($bank->slug);

                if (empty($branches)) {
                    continue;
                }

                DB::transaction(function () use ($bank, $branches) {
                    Branch::where('bank_id', $bank->id)->delete();

                    $now  = now();
                    $rows = array_map(fn ($b) => array_merge($b, [
                        'bank_id'    => $bank->id,
                        'is_active'  => true,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]), $branches);

                    Branch::insert($rows);
                });

                Log::info("Branches refreshed for bank: {$bank->name}", ['count' => count($branches)]);
            } catch (\Throwable $e) {
                Log::error("Failed to refresh branches for bank: {$bank->name}", [
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('RefreshBranches job failed', ['error' => $exception->getMessage()]);
    }
}
