<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    // tampilkan form transaksi pada index
    public function index()
    {
        $products = Product::where('stok', '>', 0)->get();

        return view('transactions.index', compact('products'));
    }

    // tampilkan riwayat transaksi
    public function history()
    {
        $history = Transaction::with('details.product')->latest()->get();

        return view('transactions.history', compact('history'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($validated) {
            $product = Product::whereKey($validated['product_id'])->lockForUpdate()->firstOrFail();

            if ($validated['qty'] > $product->stok) {
                throw ValidationException::withMessages([
                    'qty_error' => 'Stok tidak cukup. Sisa stok: '.$product->stok,
                ]);
            }

            // create data transaksi (tabel transactions)
            $subtotal = $product->harga * $validated['qty'];
            $no_nota = 'TRX-'.strtoupper(uniqid());

            $transaction = Transaction::create([
                'no_nota' => $no_nota,
                'total_harga' => $subtotal,
            ]);

            // create detail transaksi (tabel transaction_details)
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'product_id' => $product->id,
                'qty' => $validated['qty'],
                'harga_satuan' => $product->harga,
                'subtotal' => $subtotal,
            ]);

            // kurangi stok
            $product->decrement('stok', $validated['qty']);
        });

        return redirect()->route('transaction.index')
            ->with('success', 'Transaksi berhasil disimpan.');
    }
}
