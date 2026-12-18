<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Menampilkan semua produk
    public function index()
    {
        $products = Product::latest()->get();

        return view('product.index', compact('products'));
    }

    // Form tambah produk
    public function create()
    {
        return view('product.create');
    }

    // Menyimpan produk beserta foto
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'descriptions' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated['image_path'] = $request->file('image')
            ->store('products', 'public');

        unset($validated['image']);

        Product::create($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk dan foto berhasil ditambahkan!');
    }

    // Detail produk
    public function show(Product $product)
    {
        return view('product.show', compact('product'));
    }

    // Form edit produk
    public function edit(Product $product)
    {
        return view('product.edit', compact('product'));
    }

    // Memperbarui produk dan foto
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'descriptions' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image_path) {
                Storage::disk('public')->delete($product->image_path);
            }

            $validated['image_path'] = $request->file('image')
                ->store('products', 'public');
        }

        unset($validated['image']);

        $product->update($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    // Menghapus produk
    public function destroy(int $id): \Illuminate\Http\RedirectResponse
    {
        $product = Product::findOrFail($id);

        // Periksa riwayat transaksi produk
        $hasTransaction = TransactionItem::where(
            'product_id',
            $product->id
        )->exists();

        if ($hasTransaction) {
            return redirect()
                ->route('products.index')
                ->with(
                    'error',
                    'Produk tidak dapat dihapus karena sudah tercatat dalam riwayat transaksi.'
                );
        }

        // Hapus foto produk
        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }

        // Hapus data produk
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil dihapus!');
    }
}
