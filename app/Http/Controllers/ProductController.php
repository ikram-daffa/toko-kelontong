<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('supplier')->latest();

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%")
                  ->orWhere('kode_produk', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->stock_status === 'low') {
            $query->where('stok', '>', 0)->whereColumn('stok', '<=', 'stok_minimal');
        } elseif ($request->stock_status === 'out') {
            $query->where('stok', '<=', 0);
        }

        $products = $query->get();
        $categories = Category::orderBy('name')->pluck('name');
        if ($categories->isEmpty()) {
            $categories = collect(['Makanan', 'Minuman', 'Alat Tulis', 'Elektronik', 'Lainnya']);
        }

        return view('products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->pluck('name');
        if ($categories->isEmpty()) {
            $categories = collect(['Makanan', 'Minuman', 'Alat Tulis', 'Elektronik', 'Lainnya']);
        }
        $suppliers = Supplier::orderBy('name')->get();

        return view('products.create', compact('categories', 'suppliers'));
    }

    public function store(Request $request)
    {
        $product = Product::create([
            'kode_produk' => $request->kode_produk,
            'nama_produk' => $request->nama_produk,
            'kategori' => $request->kategori,
            'harga' => (int) ($request->harga ?? 0),
            'harga_beli' => (int) ($request->harga_beli ?? 0),
            'stok' => (int) ($request->stok ?? 0),
            'stok_minimal' => (int) ($request->stok_minimal ?? 5),
            'satuan' => $request->satuan ?: 'pcs',
            'supplier_id' => $request->supplier_id ?: null,
            'deskripsi' => $request->deskripsi,
        ]);

        if ($product->stok > 0) {
            StockMovement::create([
                'product_id' => $product->id,
                'user_id' => Auth::id(),
                'type' => 'in',
                'quantity' => $product->stok,
                'stock_before' => 0,
                'stock_after' => $product->stok,
                'reference' => 'INIT-' . $product->kode_produk,
                'notes' => 'Stok awal produk baru',
            ]);
        }

        return redirect()->route('products.index')
                         ->with('success', 'Data produk berhasil ditambahkan!');
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->pluck('name');
        if ($categories->isEmpty()) {
            $categories = collect(['Makanan', 'Minuman', 'Alat Tulis', 'Elektronik', 'Lainnya']);
        }
        $suppliers = Supplier::orderBy('name')->get();

        return view('products.edit', compact('product', 'categories', 'suppliers'));
    }

    public function update(Request $request, Product $product)
    {
        $oldStock = $product->stok;
        $newStock = (int) ($request->stok ?? $oldStock);

        $product->update([
            'kode_produk' => $request->kode_produk,
            'nama_produk' => $request->nama_produk,
            'kategori' => $request->kategori,
            'harga' => (int) ($request->harga ?? 0),
            'harga_beli' => (int) ($request->harga_beli ?? 0),
            'stok' => $newStock,
            'stok_minimal' => (int) ($request->stok_minimal ?? 5),
            'satuan' => $request->satuan ?: 'pcs',
            'supplier_id' => $request->supplier_id ?: null,
            'deskripsi' => $request->deskripsi,
        ]);

        if ($oldStock !== $newStock) {
            StockMovement::create([
                'product_id' => $product->id,
                'user_id' => Auth::id(),
                'type' => 'adjustment',
                'quantity' => $newStock - $oldStock,
                'stock_before' => $oldStock,
                'stock_after' => $newStock,
                'reference' => 'EDIT-' . $product->kode_produk,
                'notes' => 'Perubahan stok dari halaman edit produk',
            ]);
        }

        return redirect()->route('products.index')
                         ->with('success', 'Data produk berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')
                         ->with('success', 'Data produk berhasil dihapus!');
    }

    public function adjustStock(Request $request, Product $product)
    {
        $data = $request->validate([
            'type' => ['required', 'in:in,out,adjustment'],
            'quantity' => ['required', 'integer', 'min:1'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $before = $product->stok;
        if ($data['type'] === 'in') {
            $after = $before + $data['quantity'];
            $delta = $data['quantity'];
        } elseif ($data['type'] === 'out') {
            $after = max(0, $before - $data['quantity']);
            $delta = -($before - $after);
        } else {
            $after = $data['quantity'];
            $delta = $after - $before;
        }

        $product->update(['stok' => $after]);

        StockMovement::create([
            'product_id' => $product->id,
            'user_id' => Auth::id(),
            'type' => $data['type'],
            'quantity' => $delta,
            'stock_before' => $before,
            'stock_after' => $after,
            'reference' => 'ADJ-' . now()->format('YmdHis'),
            'notes' => $data['notes'] ?: 'Penyesuaian stok manual',
        ]);

        return back()->with('success', "Stok {$product->nama_produk} diperbarui dari {$before} menjadi {$after}.");
    }
}
