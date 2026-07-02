@extends('layouts.store', ['title' => 'Admin - Kelapa Seger'])

@section('content')
<div class="page-shell" style="max-width:1160px">
    <div class="section-head">
        <span class="eyebrow">Admin</span>
        <h2>Dashboard Kelapa Seger</h2>
        <p>Pesanan, produk, dan database konsumen dari checkout tersimpan di sini.</p>
    </div>

    <div class="admin-grid">
        <div class="admin-card"><span>Pesanan</span><strong>{{ $orders->count() }}</strong></div>
        <div class="admin-card"><span>Konsumen</span><strong>{{ $customers->count() }}</strong></div>
        <div class="admin-card"><span>Produk</span><strong>{{ $products->count() }}</strong></div>
        <div class="admin-card"><span>Omzet</span><strong>Rp{{ number_format($totalRevenue, 0, ',', '.') }}</strong></div>
    </div>

    <section style="padding:34px 0">
        <div class="section-head" style="margin-bottom:14px">
            <h2>Pesanan Masuk</h2>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pembeli</th>
                        <th>Item</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td><strong>{{ $order->order_number }}</strong><br><span class="mini">{{ $order->created_at->format('d M Y H:i') }}</span></td>
                            <td>{{ $order->customer_name }}<br><span class="mini">{{ $order->customer_phone }}</span><br><span class="mini">{{ $order->customer_address }}</span></td>
                            <td>
                                @foreach($order->items as $item)
                                    <div>{{ $item->product_name }} x{{ $item->quantity }}</div>
                                @endforeach
                                <span class="mini">{{ strtoupper($order->fulfillment_method) }} · {{ strtoupper($order->payment_method) }}</span>
                            </td>
                            <td><strong>Rp{{ number_format($order->total, 0, ',', '.') }}</strong></td>
                            <td><span class="status">{{ $order->status }}</span></td>
                            <td>
                                <form method="POST" action="{{ route('admin.orders.status', $order) }}" style="display:flex;gap:8px;align-items:center">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="mini-button">
                                        @foreach(['baru','diproses','siap','dikirim','selesai','batal'] as $status)
                                            <option value="{{ $status }}" @selected($order->status === $status)>{{ $status }}</option>
                                        @endforeach
                                    </select>
                                    <button class="mini-button" type="submit">Simpan</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Belum ada pesanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section style="padding:34px 0">
        <div class="grid-2">
            <div>
                <div class="section-head" style="margin-bottom:14px">
                    <h2>Produk</h2>
                </div>
                <div class="stack">
                    @foreach($products as $product)
                        <div class="pay-item">
                            <div>
                                <h3>{{ $product->emoji }} {{ $product->name }}</h3>
                                <p class="mini">{{ $product->short_description }}</p>
                            </div>
                            <span class="price">Rp{{ number_format($product->price, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
            <div>
                <div class="section-head" style="margin-bottom:14px">
                    <h2>Database Konsumen</h2>
                </div>
                <div class="stack">
                    @forelse($customers as $customer)
                        <div class="pay-item">
                            <div>
                                <h3>{{ $customer->name }}</h3>
                                <p class="mini">{{ $customer->email }} · {{ $customer->phone ?: 'Nomor belum ada' }}</p>
                            </div>
                            <span class="tag">{{ $customer->orders_count }} order</span>
                        </div>
                    @empty
                        <div class="pay-item">Belum ada konsumen.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
