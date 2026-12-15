<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\ImageOptimizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminCategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount('products')
            ->orderBy('id_category')
            ->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name_category' => ['required', 'string', 'max:100', 'unique:category,name_category'],
            'description'   => ['nullable', 'string', 'max:500'],
            'icon_category' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp', 'max:1024'],
        ], [
            'name_category.required' => 'Nama kategori wajib diisi.',
            'name_category.unique'   => 'Nama kategori sudah ada.',
            'icon_category.mimes'    => 'Ikon harus berupa PNG, JPG, atau WEBP.',
            'icon_category.max'      => 'Ukuran ikon maksimal 1 MB.',
        ]);

        if ($request->hasFile('icon_category')) {
            $data['icon_category'] = ImageOptimizer::storeOptimized($request->file('icon_category'), 'categories', 256);
        }

        Category::create($data);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate([
            'name_category' => [
                'required',
                'string',
                'max:100',
                Rule::unique('category', 'name_category')->ignore($category->id_category, 'id_category'),
            ],
            'description'   => ['nullable', 'string', 'max:500'],
            'icon_category' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp', 'max:1024'],
        ], [
            'name_category.required' => 'Nama kategori wajib diisi.',
            'name_category.unique'   => 'Nama kategori sudah ada.',
            'icon_category.mimes'    => 'Ikon harus berupa PNG, JPG, atau WEBP.',
            'icon_category.max'      => 'Ukuran ikon maksimal 1 MB.',
        ]);

        if ($request->hasFile('icon_category')) {
            if ($category->icon_category) {
                Storage::disk('public')->delete($category->icon_category);
            }
            $data['icon_category'] = ImageOptimizer::storeOptimized($request->file('icon_category'), 'categories', 256);
        } else {
            unset($data['icon_category']);
        }

        $category->update($data);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return back()->withErrors([
                'kategori' => 'Kategori tidak dapat dihapus karena masih digunakan oleh produk.',
            ]);
        }

        if ($category->icon_category) {
            Storage::disk('public')->delete($category->icon_category);
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
