<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function show(Request $request)
    {
        [$items, $total] = $this->cartSummary($request);
        $cartCount = array_sum($request->session()->get('cart', []));

        if ($items->isEmpty()) {
            return redirect()->route('home')->with('status', 'Pilih produk dulu sebelum checkout.');
        }

        return view('checkout.show', compact('items', 'total', 'cartCount'));
    }

    public function store(Request $request)
    {
        [$items, $total] = $this->cartSummary($request);

        if ($items->isEmpty()) {
            return redirect()->route('home')->with('status', 'Keranjang masih kosong.');
        }

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'customer_address' => ['required', 'string', 'max:500'],
            'fulfillment_method' => ['required', 'in:pickup,cod,gofood,grabfood'],
            'payment_method' => ['required', 'in:cash,bsi,qris,ewallet'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $order = DB::transaction(function () use ($request, $items, $total, $data) {
            $user = $request->user();
            $user->fill([
                'name' => $data['customer_name'],
                'phone' => $data['customer_phone'],
                'address' => $data['customer_address'],
            ])->save();

            $order = Order::create([
                'order_number' => $this->nextOrderNumber(),
                'user_id' => $user->id,
                'customer_name' => $data['customer_name'],
                'customer_email' => $user->email,
                'customer_phone' => $data['customer_phone'],
                'customer_address' => $data['customer_address'],
                'fulfillment_method' => $data['fulfillment_method'],
                'payment_method' => $data['payment_method'],
                'notes' => $data['notes'] ?? null,
                'total' => $total,
            ]);

            foreach ($items as $item) {
                $product = $item['product'];
                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                    'subtotal' => $item['subtotal'],
                ]);
            }

            return $order->load('items');
        });

        $request->session()->forget('cart');

        return redirect()->away($order->whatsappUrl());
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

    private function nextOrderNumber(): string
    {
        $count = Order::whereDate('created_at', now()->toDateString())->count() + 1;

        return 'KS-'.now()->format('Ymd').'-'.str_pad((string) $count, 3, '0', STR_PAD_LEFT);
    }
}
