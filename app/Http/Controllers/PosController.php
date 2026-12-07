<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('nama_produk')->get();
        $categories = Category::orderBy('name')->pluck('name');
        if ($categories->isEmpty()) {
            $categories = collect(['Makanan', 'Minuman', 'Alat Tulis', 'Elektronik', 'Lainnya']);
        }

        return view('pos.index', compact('products', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => ['nullable', 'string', 'max:100'],
            'payment_method' => ['required', 'in:Tunai,QRIS,Transfer'],
            'paid_amount' => ['required', 'integer', 'min:0'],
            'notes' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        try {
            $transaction = DB::transaction(function () use ($data) {
                $totalAmount = 0;
                $totalItems = 0;
                $preparedItems = [];

                foreach ($data['items'] as $row) {
                    $product = Product::lockForUpdate()->findOrFail($row['product_id']);
                    $qty = (int) $row['quantity'];

                    if ($product->stok < $qty) {
                        throw new \RuntimeException("Stok {$product->nama_produk} tidak mencukupi (tersisa {$product->stok}).");
                    }

                    $subtotal = $product->harga * $qty;
                    $totalAmount += $subtotal;
                    $totalItems += $qty;

                    $preparedItems[] = [
                        'product' => $product,
                        'quantity' => $qty,
                        'subtotal' => $subtotal,
                    ];
                }

                if ((int) $data['paid_amount'] < $totalAmount) {
                    throw new \RuntimeException('Jumlah pembayaran kurang dari total belanja.');
                }

                $invoice = 'INV-' . now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

                $transaction = Transaction::create([
                    'invoice_number' => $invoice,
                    'user_id' => Auth::id(),
                    'customer_name' => $data['customer_name'] ?: 'Pelanggan Umum',
                    'payment_method' => $data['payment_method'],
                    'total_items' => $totalItems,
                    'total_amount' => $totalAmount,
                    'paid_amount' => (int) $data['paid_amount'],
                    'change_amount' => (int) $data['paid_amount'] - $totalAmount,
                    'notes' => $data['notes'] ?? null,
                ]);

                foreach ($preparedItems as $item) {
                    /** @var Product $product */
                    $product = $item['product'];
                    $before = $product->stok;
                    $after = $before - $item['quantity'];

                    TransactionItem::create([
                        'transaction_id' => $transaction->id,
                        'product_id' => $product->id,
                        'product_name' => $product->nama_produk,
                        'price' => $product->harga,
                        'quantity' => $item['quantity'],
                        'subtotal' => $item['subtotal'],
                    ]);

                    $product->update(['stok' => $after]);

                    StockMovement::create([
                        'product_id' => $product->id,
                        'user_id' => Auth::id(),
                        'type' => 'out',
                        'quantity' => -$item['quantity'],
                        'stock_before' => $before,
                        'stock_after' => $after,
                        'reference' => $invoice,
                        'notes' => 'Penjualan kasir',
                    ]);
                }

                return $transaction;
            });

            return redirect()->route('transactions.show', $transaction)
                             ->with('success', "Transaksi {$transaction->invoice_number} berhasil disimpan!");
        } catch (\RuntimeException $e) {
            return back()->withErrors(['pos' => $e->getMessage()])->withInput();
        }
    }
}
