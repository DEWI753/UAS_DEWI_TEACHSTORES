<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:150',
            'payment_method' => 'required|in:Tunai,Transfer Bank',
            'amount_paid' => 'nullable|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $transaction = DB::transaction(function () use ($data) {

            $rows = [];
            $total = 0;

            // Menghitung total belanja dan memeriksa stok
            foreach ($data['items'] as $row) {

                $product = Product::whereKey($row['product_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $quantity = (int) $row['quantity'];

                if ($product->stock < $quantity) {
                    abort(422, 'Stok ' . $product->name . ' tidak mencukupi.');
                }

                $subtotal = (float) $product->price * $quantity;
                $total += $subtotal;

                $rows[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                ];
            }

            // Menghitung pembayaran
            if ($data['payment_method'] === 'Tunai') {

                $amountPaid = (float) ($data['amount_paid'] ?? 0);

                if ($amountPaid < $total) {
                    abort(422, 'Uang pembayaran tidak mencukupi.');
                }

                $changeAmount = $amountPaid - $total;

            } else {

                // Simulasi pembayaran transfer untuk UAS
                $amountPaid = $total;
                $changeAmount = 0;
            }

            // Kedua metode pembayaran dianggap lunas
            $trx = Transaction::create([
                'invoice_number' => 'INV-' .
                    now()->format('YmdHis') . '-' .
                    Str::upper(Str::random(4)),

                'customer_name' => $data['customer_name'],
                'total' => $total,
                'status' => 'paid',
                'payment_method' => $data['payment_method'],
                'amount_paid' => $amountPaid,
                'change_amount' => $changeAmount,
            ]);

            // Menyimpan detail barang dan mengurangi stok
            foreach ($rows as $row) {

                $product = $row['product'];

                $trx->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $row['quantity'],
                    'subtotal' => $row['subtotal'],
                ]);

                $product->decrement('stock', $row['quantity']);
            }

            return $trx->load('items');
        });

        return response()->json([
            'success' => true,
            'message' => 'Transaksi berhasil disimpan.',
            'data' => $transaction,
        ], 201);
    }
}
