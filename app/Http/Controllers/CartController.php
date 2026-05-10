<?php

namespace App\Http\Controllers;

use App\Services\ProductService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function add(
        Request $request,
        ProductService $productService
    )
    {
        $validated = $request->validate([

            'product_id' => 'required',

            'qty' => 'required|integer|min:1',
        ]);

        $product = $productService
            ->findById($validated['product_id']);

        $cart = session()->get('cart', []);

        $cart[] = [

            'product_id' => $product['id'],

            'title' => $product['title'],

            'price' => $product['price'],

            'qty' => $validated['qty'],
        ];

        session()->put('cart', $cart);

        return redirect()->back();
    }

    public function index()
    {
        $cart = session()->get('cart', []);

        return view('cart.index', compact('cart'));
    }
}