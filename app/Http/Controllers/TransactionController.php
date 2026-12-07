<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with('user')->latest();

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        $transactions = $query->get();
        $totalFilteredRevenue = $transactions->sum('total_amount');

        return view('transactions.index', compact('transactions', 'totalFilteredRevenue'));
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['items.product', 'user']);

        return view('transactions.show', compact('transaction'));
    }

    public function exportCsv()
    {
        $transactions = Transaction::with('user')->latest()->get();
        $filename = 'laporan-transaksi-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($transactions) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['No Invoice', 'Tanggal', 'Kasir', 'Pelanggan', 'Metode Bayar', 'Total Item', 'Total Belanja', 'Bayar', 'Kembalian']);
            foreach ($transactions as $t) {
                fputcsv($out, [
                    $t->invoice_number,
                    $t->created_at->format('Y-m-d H:i:s'),
                    $t->user->name ?? '-',
                    $t->customer_name,
                    $t->payment_method,
                    $t->total_items,
                    $t->total_amount,
                    $t->paid_amount,
                    $t->change_amount,
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
