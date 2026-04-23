<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use Illuminate\Http\Request;
use App\Models\CartItem;

class CartController extends Controller
{
    public function __construct(private CartService $cartService) {}

    public function index()
    {
        $cart = $this->cartService->getCart();
        $totals = $this->cartService->getTotals($cart);
        
        // Add prices to each item for easier display
        foreach ($cart->items as $item) {
            $item->unit_price = $this->cartService->getItemPrice($item);
            $item->total_price = $item->unit_price * $item->quantity;
        }
        
        return view('storefront.cart.index', compact('cart', 'totals'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1|max:10',
            'options' => 'nullable|array',
        ]);

        try {
            $this->cartService->addProduct($request->product_id, $request->quantity, $request->options ?? []);
            return redirect()->route('cart.index')->with('success', 'Item added to cart!');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function destroy(CartItem $item)
    {
        $item->delete();
        return back()->with('success', 'Item removed from cart.');
    }
}
