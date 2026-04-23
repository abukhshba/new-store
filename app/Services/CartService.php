<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Product;
use App\Models\ProductOption;
use Illuminate\Support\Facades\Session;

class CartService
{
    public function getCart(): Cart
    {
        $sessionId = Session::getId();
        $userId = auth()->id();

        $cart = Cart::with('items.product.media')
            ->where(function ($query) use ($sessionId, $userId) {
                if ($userId) {
                    $query->where('user_id', $userId);
                } else {
                    $query->where('session_id', $sessionId);
                }
            })->first();

        if (! $cart) {
            $cart = Cart::create([
                'user_id' => $userId,
                'session_id' => $userId ? null : $sessionId,
            ]);
        }

        return $cart;
    }

    public function addProduct(int $productId, int $quantity = 1, array $options = []): void
    {
        $cart = $this->getCart();
        $product = Product::findOrFail($productId);

        // Check if item with SAME options exists
        $existingItem = $cart->items()
            ->where('product_id', $productId)
            ->where('options', json_encode($options))
            ->first();

        if ($existingItem) {
            $existingItem->increment('quantity', $quantity);
        } else {
            $cart->items()->create([
                'product_id' => $productId,
                'quantity' => $quantity,
                'options' => $options,
            ]);
        }
    }

    public function getItemPrice($item): int
    {
        $price = $item->product->base_price;
        
        if ($item->options) {
            foreach ($item->options as $type => $name) {
                $option = ProductOption::where('product_id', $item->product_id)
                    ->where('type', $type)
                    ->where('name', $name)
                    ->first();
                if ($option) {
                    $price += $option->price_adjustment;
                }
            }
        }
        
        return $price;
    }

    public function getTotals(Cart $cart): array
    {
        $totalInCents = 0;
        
        foreach ($cart->items as $item) {
            $totalInCents += $this->getItemPrice($item) * $item->quantity;
        }

        return [
            'subtotal' => $totalInCents,
            'total' => $totalInCents, 
        ];
    }
}
