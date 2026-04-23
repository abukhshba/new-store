<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlistItems = auth()->user()->wishlists()->with('product.media')->latest()->get();
        return view('storefront.wishlist.index', compact('wishlistItems'));
    }

    public function store(Product $product)
    {
        auth()->user()->wishlists()->firstOrCreate([
            'product_id' => $product->id
        ]);

        return back()->with('success', __('Product added to wishlist.'));
    }

    public function destroy(Product $product)
    {
        auth()->user()->wishlists()->where('product_id', $product->id)->delete();

        return back()->with('success', __('Product removed from wishlist.'));
    }
}
