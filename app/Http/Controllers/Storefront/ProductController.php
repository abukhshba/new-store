<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::active()->with('media');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        $products = $query->latest()->paginate(12);
        $categories = \App\Models\Category::all();

        return view('storefront.products.index', compact('products', 'categories'));
    }

    public function category(\App\Models\Category $category)
    {
        $products = Product::active()
            ->where('category_id', $category->id)
            ->with('media')
            ->latest()
            ->paginate(12);

        $categories = \App\Models\Category::all();

        return view('storefront.products.index', compact('products', 'categories', 'category'));
    }

    public function show(string $slug)
    {
        $product = Product::active()
            ->with(['options', 'media'])
            ->where('slug', $slug)
            ->firstOrFail();

        $groupedOptions = $product->options->groupBy('type');

        return view('storefront.products.show', compact('product', 'groupedOptions'));
    }
}
