<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): RedirectResponse|View
    {
        if (Auth::check()) {
            return redirect()->route(match (Auth::user()->role) {
                'admin'  => 'admin.categories.index',
                'farmer' => 'kebun-saya.index',
                default  => 'user.index',
            });
        }

        $products = Product::with(['category', 'farm.farmer.user'])
            ->where('is_available', true)
            ->where('stock_qty', '>', 0)
            ->orderBy('id_product', 'desc')
            ->get();

        $categories = Category::whereHas('products', function ($query) {
            $query->where('is_available', true)->where('stock_qty', '>', 0);
        })->get();

        $stats = [
            'products'   => $products->count(),
            'farms'      => $products->pluck('id_farm')->unique()->count(),
            'categories' => $categories->count(),
        ];

        return view('landing', compact('products', 'categories', 'stats'));
    }
}

