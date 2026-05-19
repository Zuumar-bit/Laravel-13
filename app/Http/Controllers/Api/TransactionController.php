<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('items.product')->latest()->get();
        return response()->json([
            'success' => true,
            'message' => 'Riwayat transaksi',
            'data'    => $transactions
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'payment_method'   => 'required|string',
            'items'            => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'   => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors()
            ], 422);
        // Force error testing: if request has 'force_error' true, return custom error
        if ($request->boolean('force_error')) {
            return response()->json([
                'success' => false,
                'message' => 'Goblok! Terjadi kesalahan sengaja dipicu.',
            ], 400);
        }
        }

        DB::beginTransaction();
        try {
            $totalAmount = 0;
            $itemsData = [];

            // Hitung subtotal dan total amount
            foreach ($request->items as $item) {
                $product = Product::find($item['product_id']);
                
                if ($product->stock < $item['quantity']) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Stok produk ' . $product->title . ' tidak mencukupi',
                    ], 400);
                }

                $subtotal = $product->price * $item['quantity'];
                $totalAmount += $subtotal;

                $itemsData[] = [
                    'product_id' => $product->id,
                    'quantity'   => $item['quantity'],
                    'price'      => $product->price,
                    'subtotal'   => $subtotal,
                ];

                // Kurangi stok produk
                $product->decrement('stock', $item['quantity']);
            }

            // Buat transaksi utama
            $transaction = Transaction::create([
                'total_amount'   => $totalAmount,
                'payment_method' => $request->payment_method,
            ]);

            // Masukkan item transaksi
            foreach ($itemsData as $data) {
                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id'     => $data['product_id'],
                    'quantity'       => $data['quantity'],
                    'price'          => $data['price'],
                    'subtotal'       => $data['subtotal'],
                ]);
            }

            DB::commit();

            // Simulasi Queue Routing
            \App\Jobs\GenerateReceiptJob::dispatch($transaction)->onQueue('receipts');
            \App\Jobs\ProcessLoyaltyPointsJob::dispatch($transaction)->onQueue('loyalty');

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil dibuat',
                'data'    => Transaction::with('items')->find($transaction->id)
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memproses transaksi',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}
