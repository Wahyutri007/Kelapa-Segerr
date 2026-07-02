<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        [$items, $total] = $this->cartSummary($request);
        $cartCount = array_sum($request->session()->get('cart', []));

        return view('cart.index', compact('items', 'total', 'cartCount'));
    }

    public function add(Request $request, Product $product)
    {
        $data = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:30'],
            'checkout' => ['nullable', 'boolean'],
        ]);

        $cart = $request->session()->get('cart', []);
        $cart[$product->id] = ($cart[$product->id] ?? 0) + ($data['quantity'] ?? 1);

        $request->session()->put('cart', $cart);

        if ($request->boolean('checkout')) {
            return redirect()->route('checkout.show')->with('status', 'Produk masuk keranjang. Silakan checkout untuk lanjut ke WhatsApp.');
        }

        return back()->with('status', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:30'],
        ]);

        $cart = $request->session()->get('cart', []);
        $cart[$product->id] = $data['quantity'];

        $request->session()->put('cart', $cart);

        return back()->with('status', 'Jumlah pesanan diperbarui.');
    }

    public function remove(Request $request, Product $product)
    {
        $cart = $request->session()->get('cart', []);
        unset($cart[$product->id]);

        $request->session()->put('cart', $cart);

        return back()->with('status', 'Produk dihapus dari keranjang.');
    }

    public function clear(Request $request)
    {
        $request->session()->forget('cart');

        return redirect()->route('home')->with('status', 'Keranjang dikosongkan.');
    }

    private function cartSummary(Request $request): array
    {
        $cart = $request->session()->get('cart', []);

        if ($cart === []) {
            return [collect(), 0];
        }

        $products = Product::whereIn('id', array_keys($cart))->get();
        $items = $products->map(function (Product $product) use ($cart) {
            $quantity = (int) $cart[$product->id];

            return [
                'product' => $product,
                'quantity' => $quantity,
                'subtotal' => $product->price * $quantity,
            ];
        });

        return [$items, $items->sum('subtotal')];
    }
}
