<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(CartService $cart)
    {
        return view('storefront.cart', [
            'cartItems' => $cart->getCart(),
            'subtotal' => $cart->subtotal(),
            'tax' => $cart->tax(),
            'total' => $cart->total(),
        ]);
    }

    public function add(Request $request, CartService $cart)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'nullable|integer|min:1|max:99',
        ]);

        $cart->add($request->product_id, $request->quantity ?? 1);

        return redirect()->route('cart.index')->with('success', 'Item added to cart.');
    }

    public function update(Request $request, CartService $cart)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:0|max:99',
        ]);

        $cart->update($request->product_id, $request->quantity);

        return redirect()->route('cart.index')->with('success', 'Cart updated.');
    }

    public function remove(Request $request, CartService $cart)
    {
        $request->validate(['product_id' => 'required|integer']);

        $cart->remove($request->product_id);

        return redirect()->route('cart.index')->with('success', 'Item removed from cart.');
    }
}
