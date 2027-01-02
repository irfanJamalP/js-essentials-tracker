<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function add(Product $product): RedirectResponse
    {
        if ($product->stok <= 0) {
            return back()->with('error', 'Stok produk sedang habis.');
        }

        $cart = session('cart', []);
        $currentQty = (int) ($cart[$product->id]['qty'] ?? 0);

        $cart[$product->id] = [
            'id' => $product->id,
            'nama' => $product->nama_produk,
            'harga' => $product->harga,
            'qty' => min($currentQty + 1, $product->stok),
        ];

        session(['cart' => $cart]);

        return back()->with('status', 'Produk "' . $product->nama_produk . '" masuk ke keranjang.');
    }

    public function update(Request $request, int $productId): RedirectResponse
    {
        $qty = (int) $request->input('qty', 1);
        $cart = session('cart', []);

        if (isset($cart[$productId])) {
            if ($qty <= 0) {
                unset($cart[$productId]);
            } else {
                $cart[$productId]['qty'] = $qty;
            }
            session(['cart' => $cart]);
        }

        return back()->with('status', 'Keranjang diperbarui.');
    }

    public function remove(int $productId): RedirectResponse
    {
        $cart = session('cart', []);
        unset($cart[$productId]);
        session(['cart' => $cart]);

        return back()->with('status', 'Item dihapus dari keranjang.');
    }

    public function clear(): RedirectResponse
    {
        session()->forget('cart');

        return back()->with('status', 'Keranjang dikosongkan.');
    }
}