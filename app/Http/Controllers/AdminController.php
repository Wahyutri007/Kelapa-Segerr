<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $this->authorizeAdmin($request);

        $orders = Order::with(['items', 'user'])->latest()->get();
        $products = Product::orderBy('price')->get();
        $customers = User::where('is_admin', false)->withCount('orders')->latest()->get();
        $cartCount = array_sum($request->session()->get('cart', []));

        return view('admin.dashboard', [
            'orders' => $orders,
            'products' => $products,
            'customers' => $customers,
            'cartCount' => $cartCount,
            'totalRevenue' => $orders->where('status', '!=', 'batal')->sum('total'),
        ]);
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $this->authorizeAdmin($request);

        $data = $request->validate([
            'status' => ['required', 'in:baru,diproses,siap,dikirim,selesai,batal'],
        ]);

        $order->update($data);

        return back()->with('status', 'Status pesanan diperbarui.');
    }

    private function authorizeAdmin(Request $request): void
    {
        abort_unless($request->user()?->is_admin, 403);
    }
}
