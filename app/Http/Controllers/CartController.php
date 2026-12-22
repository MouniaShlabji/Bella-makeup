<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $cartItems = $request->user()->cards()->with('product')->get();

        return view('cart.index', [
            'cartItems' => $cartItems,
            'total' => $cartItems->sum(fn ($item) => $item->product->price * $item->quantity),
        ]);
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        $cartItem = $request->user()->cards()->firstOrNew([
            'product_id' => $product->id,
        ]);
        $cartItem->quantity = ($cartItem->quantity ?? 0) + 1;
        $cartItem->save();

        return back()->with('success', 'Product added to cart.');
    }
}
