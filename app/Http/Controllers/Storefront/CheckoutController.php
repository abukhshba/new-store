<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use App\Models\Order;
use App\Models\ProductVariation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function __construct(private CartService $cartService) {}

    public function index()
    {
        $cart = $this->cartService->getCart();
        
        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        // Add prices to each item for easier display
        foreach ($cart->items as $item) {
            $item->unit_price = $this->cartService->getItemPrice($item);
            $item->total_price = $item->unit_price * $item->quantity;
        }

        $addresses = auth()->check() ? auth()->user()->addresses : collect();
        $defaultAddress = $addresses->where('is_default', true)->first() ?: $addresses->first();

        return view('storefront.checkout.index', [
            'cart' => $cart,
            'totals' => $this->cartService->getTotals($cart),
            'addresses' => $addresses,
            'defaultAddress' => $defaultAddress,
        ]);
    }

    public function store(Request $request)
    {
        $rules = [
            'use_saved_address' => 'nullable|exists:addresses,id',
            'shipping_name' => 'required_without:use_saved_address|nullable|string|max:255',
            'shipping_phone' => 'required_without:use_saved_address|nullable|string|max:20',
            'governorate' => 'required_without:use_saved_address|nullable|string|max:255',
            'city' => 'required_without:use_saved_address|nullable|string|max:255',
            'town' => 'required_without:use_saved_address|nullable|string|max:255',
            'street' => 'required_without:use_saved_address|nullable|string|max:255',
            'building' => 'required_without:use_saved_address|nullable|string|max:255',
            'apartment' => 'required_without:use_saved_address|nullable|string|max:255',
            'address_details' => 'nullable|string',
            'shipping_notes' => 'nullable|string',
            'save_address' => 'nullable|boolean',
            'set_default' => 'nullable|boolean',
        ];

        $validated = $request->validate($rules);

        $cart = $this->cartService->getCart();
        if ($cart->items->isEmpty()) {
            return redirect()->back()->with('error', 'Cart is empty');
        }

        try {
            $order = DB::transaction(function () use ($cart, $validated, $request) {
                $totals = $this->cartService->getTotals($cart);
                
                if ($request->filled('use_saved_address')) {
                    $address = \App\Models\Address::findOrFail($request->use_saved_address);
                    $addressSnapshot = [
                        'shipping_name' => $address->shipping_name,
                        'shipping_phone' => $address->shipping_phone,
                        'governorate' => $address->governorate,
                        'city' => $address->city,
                        'town' => $address->town,
                        'street' => $address->street,
                        'building' => $address->building,
                        'apartment' => $address->apartment,
                        'address_details' => $address->address_details,
                        'shipping_notes' => $request->shipping_notes ?? $address->shipping_notes,
                    ];
                } else {
                    $addressSnapshot = [
                        'shipping_name' => $validated['shipping_name'],
                        'shipping_phone' => $validated['shipping_phone'],
                        'governorate' => $validated['governorate'],
                        'city' => $validated['city'],
                        'town' => $validated['town'] ?? null,
                        'street' => $validated['street'],
                        'building' => $validated['building'] ?? null,
                        'apartment' => $validated['apartment'] ?? null,
                        'address_details' => $validated['address_details'] ?? null,
                        'shipping_notes' => $validated['shipping_notes'] ?? null,
                    ];

                    if (auth()->check() && $request->boolean('save_address')) {
                        if ($request->boolean('set_default')) {
                            auth()->user()->addresses()->update(['is_default' => false]);
                        }

                        auth()->user()->addresses()->create(array_merge($addressSnapshot, [
                            'is_default' => $request->boolean('set_default') || auth()->user()->addresses()->count() === 0
                        ]));
                    }
                }

                $pendingStatus = \App\Models\OrderStatus::where('slug', 'pending')->first();

                $order = Order::create([
                    'user_id' => auth()->id(),
                    'status_id' => $pendingStatus?->id,
                    'total_amount' => $totals['total'],
                    'billing_address' => $addressSnapshot,
                    'shipping_address' => $addressSnapshot, 
                    'placed_at' => now(),
                ]);

                foreach ($cart->items as $item) {
                    $unitPrice = $this->cartService->getItemPrice($item);

                    $order->items()->create([
                        'product_id' => $item->product_id,
                        'options' => $item->options,
                        'name' => $item->product->name,
                        'price' => $unitPrice,
                        'quantity' => $item->quantity,
                        'total' => $unitPrice * $item->quantity,
                    ]);
                }

                $cart->items()->delete();
                
                return $order;
            }, 5);

            return redirect()->route('orders.index')->with('success', 'Your order has been placed successfully. Explore your atelier archive below.');

        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }
}
