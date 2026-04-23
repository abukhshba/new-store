<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = $request->user()->orders()->with('status')->latest()->paginate(10);
        
        return view('storefront.orders.index', compact('orders'));
    }

    public function show(Request $request, string $orderNumber): View
    {
        $order = $request->user()->orders()
            ->where('order_number', $orderNumber)
            ->with(['status', 'items.product', 'items.variation'])
            ->firstOrFail();

        return view('storefront.orders.show', compact('order'));
    }
}
