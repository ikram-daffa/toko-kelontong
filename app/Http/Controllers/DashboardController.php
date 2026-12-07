<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $todayRevenue = Transaction::whereDate('created_at', $today)->sum('total_amount');
        $todayTransactions = Transaction::whereDate('created_at', $today)->count();
        $totalRevenue = Transaction::sum('total_amount');
        $totalTransactions = Transaction::count();

        $totalProducts = Product::count();
        $totalSuppliers = Supplier::count();
        $lowStockProducts = Product::whereColumn('stok', '<=', 'stok_minimal')
            ->orderBy('stok')
            ->take(6)
            ->get();
        $lowStockCount = Product::whereColumn('stok', '<=', 'stok_minimal')->count();
        $inventoryValue = Product::selectRaw('COALESCE(SUM(harga * stok), 0) as total')->value('total');

        $recentTransactions = Transaction::with('user')
            ->latest()
            ->take(6)
            ->get();

        $recentMovements = StockMovement::with(['product', 'user'])
            ->latest()
            ->take(6)
            ->get();

        // 7-day sales chart data
        $salesChart = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $amount = Transaction::whereDate('created_at', $date)->sum('total_amount');
            $salesChart->push([
                'label' => $date->translatedFormat('d M'),
                'amount' => (int) $amount,
            ]);
        }

        $topProducts = TransactionItem::select('product_name', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(subtotal) as total_sales'))
            ->groupBy('product_name')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'todayRevenue',
            'todayTransactions',
            'totalRevenue',
            'totalTransactions',
            'totalProducts',
            'totalSuppliers',
            'lowStockProducts',
            'lowStockCount',
            'inventoryValue',
            'recentTransactions',
            'recentMovements',
            'salesChart',
            'topProducts'
        ));
    }
}
