<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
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

        $data = Cache::remember('landing.catalog', 300, function (): array {
            $baseQuery = Product::where('is_available', true)
                ->where('stock_qty', '>', 0);

            $products = (clone $baseQuery)
                ->with(['category', 'farm.farmer.user'])
                ->orderByDesc('id_product')
                ->limit(24)
                ->get();

            $categories = Category::whereHas('products', function ($query) {
                $query->where('is_available', true)->where('stock_qty', '>', 0);
            })->orderBy('id_category')->get();

            $stats = [
                'products'   => (clone $baseQuery)->count(),
                'farms'      => (clone $baseQuery)->distinct('id_farm')->count('id_farm'),
                'categories' => $categories->count(),
            ];

            return compact('products', 'categories', 'stats');
        });

        return view('landing', $data);
    }
}

