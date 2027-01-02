<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function create(): View
    {
        $cart = session('cart', []);
        $cartCount = array_sum(array_map(fn ($item) => (int) ($item['qty'] ?? 0), $cart));
        $cartTotal = array_sum(array_map(fn ($item) => (int) ($item['harga'] ?? 0) * (int) ($item['qty'] ?? 0), $cart));
        $orders = Order::with(['product', 'user'])->latest('order_id')->limit(15)->get();

        return view('orders.checkout', compact('cart', 'cartCount', 'cartTotal', 'orders'));
    }

    public function store(Request $request): RedirectResponse
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        $validated = $request->validate([
            'customer_email' => ['nullable', 'email'],
        ]);

        $user = $request->user()
            ?? User::where('email', $validated['customer_email'] ?? 'irfan@example.com')->first()
            ?? User::first();

        if (! $user) {
            return back()->with('error', 'User pesanan tidak ditemukan. Jalankan seeder terlebih dahulu.');
        }

        try {
            DB::transaction(function () use ($cart, $user) {
                foreach ($cart as $item) {
                    $productId = (int) ($item['id'] ?? 0);
                    $qty = max(1, (int) ($item['qty'] ?? 1));

                    $product = Product::lockForUpdate()->findOrFail($productId);
                    if ($product->stok < $qty) {
                        throw new \RuntimeException("Stok {$product->nama_produk} tidak mencukupi (sisa {$product->stok}).");
                    }

                    $product->decrement('stok', $qty);

                    Order::create([
                        'user_id' => $user->id,
                        'product_id' => $product->id,
                        'quantity' => $qty,
                        'total' => $product->harga * $qty,
                    ]);
                }
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        session()->forget('cart');

        return redirect()->route('checkout.create')->with('status', 'Checkout berhasil! Pesanan tersimpan ke tabel orders.');
    }
}