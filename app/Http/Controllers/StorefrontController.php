<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class StorefrontController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::where('is_available', true)->orderBy('price')->get();
        $cartCount = array_sum($request->session()->get('cart', []));

        return view('storefront', compact('products', 'cartCount'));
    }
}
