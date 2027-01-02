<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        $cart = session('cart', []);
        $cartCount = array_sum(array_map(fn ($item) => (int) ($item['qty'] ?? 0), $cart));
        $cartTotal = array_sum(array_map(fn ($item) => (int) ($item['harga'] ?? 0) * (int) ($item['qty'] ?? 0), $cart));

        return view('pages.home', [
            'productCount' => Product::count(),
            'orderCount' => Order::count(),
            'featuredProducts' => Product::latest('id')->limit(4)->get(),
            'cartCount' => $cartCount,
            'cartTotal' => $cartTotal,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }
}