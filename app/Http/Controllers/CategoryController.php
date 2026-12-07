<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('name')->get()->map(function ($cat) {
            $cat->products_count = Product::where('kategori', $cat->name)->count();
            return $cat;
        });

        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:200'],
            'color' => ['nullable', 'string', 'max:20'],
        ]);

        Category::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']) . '-' . substr(uniqid(), -3),
            'description' => $data['description'] ?? null,
            'color' => $data['color'] ?: '#166534',
        ]);

        return redirect()->route('categories.index')
                         ->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:200'],
            'color' => ['nullable', 'string', 'max:20'],
        ]);

        $oldName = $category->name;
        $category->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'color' => $data['color'] ?: '#166534',
        ]);

        if ($oldName !== $data['name']) {
            Product::where('kategori', $oldName)->update(['kategori' => $data['name']]);
        }

        return redirect()->route('categories.index')
                         ->with('success', 'Kategori berhasil diperbarui!');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('categories.index')
                         ->with('success', 'Kategori berhasil dihapus!');
    }
}
