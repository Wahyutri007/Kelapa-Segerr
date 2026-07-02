@extends('layouts.store', ['title' => 'Checkout - Kelapa Seger'])

@section('content')
<div class="page-shell">
    <div class="section-head">
        <span class="eyebrow">Checkout</span>
        <h2>Lengkapi Pesanan</h2>
        <p>Setelah dikirim, detail pesanan otomatis terbuka di WhatsApp bisnis Kelapa Seger.</p>
    </div>

    @if ($errors->any())
        <div class="error-list">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="grid-2">
        <form method="POST" action="{{ route('checkout.store') }}" class="checkout-panel">
            @csrf
            <div class="form-grid">
                <div class="field">
                    <label for="customer_name">Nama Pembeli</label>
                    <input id="customer_name" name="customer_name" value="{{ old('customer_name', auth()->user()->name) }}" required>
                </div>
                <div class="field">
                    <label for="customer_phone">Nomor WhatsApp</label>
                    <input id="customer_phone" name="customer_phone" value="{{ old('customer_phone', auth()->user()->phone) }}" required>
                </div>
            </div>
            <div class="field">
                <label for="customer_address">Alamat</label>
                <textarea id="customer_address" name="customer_address" required>{{ old('customer_address', auth()->user()->address) }}</textarea>
            </div>
            <div class="form-grid">
                <div class="field">
                    <label for="fulfillment_method">Pengambilan / Pengiriman</label>
                    <select id="fulfillment_method" name="fulfillment_method" required>
                        <option value="pickup" @selected(old('fulfillment_method') === 'pickup')>Ambil di lokasi</option>
                        <option value="cod" @selected(old('fulfillment_method') === 'cod')>COD sekitar Kampus 3</option>
                        <option value="gofood" @selected(old('fulfillment_method') === 'gofood')>GoFood</option>
                        <option value="grabfood" @selected(old('fulfillment_method') === 'grabfood')>GrabFood</option>
                    </select>
                </div>
                <div class="field">
                    <label for="payment_method">Pembayaran</label>
                    <select id="payment_method" name="payment_method" required>
                        <option value="cash" @selected(old('payment_method') === 'cash')>Cash / COD</option>
                        <option value="bsi" @selected(old('payment_method') === 'bsi')>Transfer BSI</option>
                        <option value="qris" @selected(old('payment_method') === 'qris')>QRIS</option>
                        <option value="ewallet" @selected(old('payment_method') === 'ewallet')>E-Wallet</option>
                    </select>
                </div>
            </div>
            <div class="field">
                <label for="notes">Catatan</label>
                <textarea id="notes" name="notes">{{ old('notes') }}</textarea>
            </div>
            <button class="btn btn-primary" type="submit">💬 Kirim Pesanan ke WhatsApp</button>
        </form>

        <aside class="checkout-panel">
            <h3>Ringkasan</h3>
            @foreach($items as $item)
                <div class="cart-line" style="grid-template-columns:1fr auto">
                    <div>
                        <strong>{{ $item['product']->emoji }} {{ $item['product']->name }}</strong>
                        <p class="mini">{{ $item['quantity'] }} x Rp{{ number_format($item['product']->price, 0, ',', '.') }}</p>
                    </div>
                    <strong class="price">Rp{{ number_format($item['subtotal'], 0, ',', '.') }}</strong>
                </div>
            @endforeach
            <div class="summary-box" style="margin-top:20px">
                <div style="display:flex;justify-content:space-between;align-items:center;gap:14px">
                    <h3>Total</h3>
                    <strong class="price">Rp{{ number_format($total, 0, ',', '.') }}</strong>
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection
