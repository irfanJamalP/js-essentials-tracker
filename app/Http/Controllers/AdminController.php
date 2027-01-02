<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\User;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        $stats = [
            'products' => Product::count(),
            'categories' => ProductCategory::count(),
            'orders' => Order::count(),
            'users' => User::count(),
            'revenue' => (int) Order::sum('total'),
        ];

        $products = Product::with('category')->latest()->paginate(10);
        $orders = Order::with(['product', 'user'])->latest('order_id')->limit(15)->get();

        return view('admin.dashboard', compact('stats', 'products', 'orders'));
    }
}