<?php

namespace App\Jobs;

use App\Models\Transaction;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessLoyaltyPointsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $transaction;

    /**
     * Create a new job instance.
     */
    public function __construct(Transaction $transaction)
    {
        $this->transaction = $transaction;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info("Menghitung poin loyalty untuk Transaksi ID: {$this->transaction->id} pada queue 'loyalty'...");
        
        // Simulasi kalkulasi yang agak lama
        sleep(3);

        $points = floor($this->transaction->total_amount / 10000); // 1 poin tiap Rp 10.000

        Log::info("Selesai! Pelanggan mendapatkan {$points} poin dari Transaksi ID: {$this->transaction->id}");
    }
}
