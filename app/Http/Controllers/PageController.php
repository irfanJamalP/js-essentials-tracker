<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(Request $request): View
    {
        return app(ProductController::class)->index($request);
    }

    public function products(Request $request): View
    {
        return app(ProductController::class)->index($request);
    }

    public function cart(Request $request): View
    {
        return app(ProductController::class)->index($request);
    }
}