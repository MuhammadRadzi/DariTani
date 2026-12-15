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

        $cached = Cache::remember('landing.catalog', 300, function (): array {
            $baseQuery = Product::where('is_available', true)
                ->where('stock_qty', '>', 0);

            $products = (clone $baseQuery)
                ->with(['category', 'farm.farmer.user'])
                ->orderByDesc('id_product')
                ->limit(24)
                ->get()
                ->map(static fn (Product $p): array => [
                    'id_product'    => $p->id_product,
                    'id_category'   => $p->id_category,
                    'product_image' => $p->product_image,
                    'product_name'  => $p->product_name,
                    'price_per_kg'  => $p->price_per_kg,
                    'stock_qty'     => $p->stock_qty,
                    'description'   => $p->description,
                    'category_name' => $p->category?->name_category,
                    'farm_name'     => $p->farm?->name_farm,
                    'farm_location' => $p->farm?->location,
                    'farmer_farm'   => $p->farm?->farmer?->farm_name,
                    'farmer_wa'     => $p->farm?->farmer?->whatsapp_number,
                    'farmer_user'   => $p->farm?->farmer?->user?->name_user,
                ])
                ->all();

            $categories = Category::whereHas('products', function ($query) {
                $query->where('is_available', true)->where('stock_qty', '>', 0);
            })
                ->orderBy('id_category')
                ->get(['id_category', 'name_category'])
                ->toArray();

            $stats = [
                'products'   => (clone $baseQuery)->count(),
                'farms'      => (clone $baseQuery)->distinct('id_farm')->count('id_farm'),
                'categories' => count($categories),
            ];

            return compact('products', 'categories', 'stats');
        });

        $products = collect($cached['products'])->map(static fn (array $row): object => (object) [
            'id_product'    => $row['id_product'],
            'id_category'   => $row['id_category'],
            'product_image' => $row['product_image'],
            'product_name'  => $row['product_name'],
            'price_per_kg'  => $row['price_per_kg'],
            'stock_qty'     => $row['stock_qty'],
            'description'   => $row['description'],
            'category'      => $row['category_name'] !== null ? (object) ['name_category' => $row['category_name']] : null,
            'farm'          => (object) [
                'name_farm' => $row['farm_name'],
                'location'  => $row['farm_location'],
                'farmer'    => (object) [
                    'farm_name'       => $row['farmer_farm'],
                    'whatsapp_number' => $row['farmer_wa'],
                    'user'            => (object) ['name_user' => $row['farmer_user']],
                ],
            ],
        ]);

        $categories = Category::hydrate($cached['categories']);
        $stats = $cached['stats'];

        return view('landing', compact('products', 'categories', 'stats'));
    }
}

