<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\CartService;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index(CartService $cart)
    {
        if ($cart->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        return view('storefront.checkout', [
            'cartItems' => $cart->getCart(),
            'subtotal' => $cart->subtotal(),
            'tax' => $cart->tax(),
            'total' => $cart->total(),
        ]);
    }

    public function store(Request $request, CartService $cart, PaymentService $payment)
    {
        if ($cart->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $validated = $request->validate([
            'shipping_name' => 'required|string|max:255',
            'shipping_address' => 'required|string|max:255',
            'shipping_city' => 'required|string|max:255',
            'shipping_state' => 'nullable|string|max:255',
            'shipping_zip' => 'required|string|max:20',
            'shipping_country' => 'required|string|max:2',
            'shipping_phone' => 'nullable|string|max:20',
            'notes' => 'nullable|string|max:1000',
        ]);

        $orderNumber = 'ORD-' . strtoupper(bin2hex(random_bytes(4)));

        $order = Order::create([
            'order_number' => $orderNumber,
            'user_id' => auth()->id(),
            'status' => 'pending',
            'payment_status' => 'pending',
            'payment_method' => 'cash_on_delivery',
            'shipping_name' => $validated['shipping_name'],
            'shipping_address' => $validated['shipping_address'],
            'shipping_city' => $validated['shipping_city'],
            'shipping_state' => $validated['shipping_state'] ?? '',
            'shipping_zip' => $validated['shipping_zip'],
            'shipping_country' => $validated['shipping_country'],
            'shipping_phone' => $validated['shipping_phone'] ?? '',
            'subtotal' => $cart->subtotal(),
            'tax' => $cart->tax(),
            'total' => $cart->total(),
            'notes' => $validated['notes'] ?? '',
        ]);

        foreach ($cart->getCart() as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'name' => $item['name'],
                'price' => $item['price'],
                'quantity' => $item['quantity'],
                'subtotal' => $item['price'] * $item['quantity'],
            ]);
        }

        // Decrement stock
        foreach ($cart->getCart() as $item) {
            \App\Models\Product::where('id', $item['product_id'])->decrement('stock', $item['quantity']);
        }

        // Simulate payment
        $payment->process($order);

        $cart->clear();

        return redirect()->route('orders.confirmation', $order)->with('success', 'Order placed successfully!');
    }
}
