<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::active()
            ->where('is_featured', true)
            ->with('media')
            ->take(4)
            ->get();

        $latestProducts = Product::active()
            ->with('media')
            ->latest()
            ->take(8)
            ->get();

        $categories = \App\Models\Category::whereNull('parent_id')
            ->with('media')
            ->take(6)
            ->get();

        return view('storefront.home', compact('featuredProducts', 'latestProducts', 'categories'));
    }
}
