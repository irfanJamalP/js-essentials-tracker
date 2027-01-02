<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $selectedCategory = trim((string) $request->query('kategori', 'Semua'));

        $categories = Product::query()
            ->whereNotNull('kategori')
            ->where('kategori', '<>', '')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori')
            ->prepend('Semua')
            ->unique()
            ->values();

        $query = Product::query()->latest('id');
        if ($selectedCategory !== '' && $selectedCategory !== 'Semua') {
            $query->where('kategori', $selectedCategory);
        } else {
            $selectedCategory = 'Semua';
        }

        $products = $query->paginate(8)->withQueryString();
        $cart = session('cart', []);
        $cartCount = array_sum(array_map(fn ($item) => (int) ($item['qty'] ?? 0), $cart));
        $cartTotal = array_sum(array_map(fn ($item) => (int) ($item['harga'] ?? 0) * (int) ($item['qty'] ?? 0), $cart));

        return view('products.index', compact(
            'products',
            'categories',
            'selectedCategory',
            'cart',
            'cartCount',
            'cartTotal'
        ));
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('products.index')->with('status', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        return view('products.edit', compact('product'));
    }

    public function update(StoreProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('gambar')) {
            if ($product->gambar && Storage::disk('public')->exists($product->gambar)) {
                Storage::disk('public')->delete($product->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('products', 'public');
        }

        $product->update($data);

        $cart = session('cart', []);
        if (isset($cart[$product->id])) {
            $cart[$product->id]['nama'] = $product->nama_produk;
            $cart[$product->id]['harga'] = $product->harga;
            session(['cart' => $cart]);
        }

        return redirect()->route('products.index')->with('status', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->gambar && Storage::disk('public')->exists($product->gambar)) {
            Storage::disk('public')->delete($product->gambar);
        }

        $product->delete();

        $cart = session('cart', []);
        unset($cart[$product->id]);
        session(['cart' => $cart]);

        return redirect()->route('products.index')->with('status', 'Produk berhasil dihapus.');
    }
}