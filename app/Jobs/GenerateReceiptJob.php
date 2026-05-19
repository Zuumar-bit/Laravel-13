<?php

namespace App\Jobs;

use App\Models\Transaction;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class GenerateReceiptJob implements ShouldQueue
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
        // Pastikan folder receipts ada
        if (!Storage::exists('receipts')) {
            Storage::makeDirectory('receipts');
        }
        sleep(5);

        // Buat isi struk sederhana
        $receiptContent = "--- STRUK TRANSAKSI ---\n" .
            "ID Transaksi: {$this->transaction->id}\n" .
            "Total: {$this->transaction->total_amount}\n" .
            "Metode: {$this->transaction->payment_method}\n" .
            "Waktu: " . $this->transaction->created_at . "\n" .
            "-----------------------\n";

        // Simpan ke storage/app/receipts/receipt_{id}.txt
        $filePath = 'receipts/receipt_' . $this->transaction->id . '.txt';
        Storage::put($filePath, $receiptContent);

        Log::info("Selesai membuat struk untuk Transaksi ID: {$this->transaction->id}. File: {$filePath}");
    }
}
