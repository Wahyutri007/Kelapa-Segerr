@extends('layouts.store', ['title' => 'Keranjang - Kelapa Seger'])

@section('content')
<div class="page-shell">
    <div class="section-head">
        <span class="eyebrow">Keranjang</span>
        <h2>Pesanan Kelapa Seger</h2>
        <p>Produk bisa dipilih tanpa login. Saat lanjut checkout, akun pembeli diperlukan untuk menyimpan database konsumen.</p>
    </div>

    <div class="checkout-panel">
        @if($items->isEmpty())
            <div class="summary-box">
                <h3>Keranjang masih kosong</h3>
                <p style="margin-top:8px;color:rgba(246,241,228,.76)">Pilih varian es kelapa dulu dari rak produk.</p>
                <div class="button-row">
                    <a href="{{ route('home') }}#rak" class="btn btn-light">🥥 Lihat Produk</a>
                </div>
            </div>
        @else
            @foreach($items as $item)
                <div class="cart-line">
                    <div>
                        <h3>{{ $item['product']->emoji }} {{ $item['product']->name }}</h3>
                        <p class="mini">Rp{{ number_format($item['product']->price, 0, ',', '.') }} per gelas</p>
                    </div>
                    <form method="POST" action="{{ route('cart.update', $item['product']) }}" class="cart-actions">
                        @csrf
                        @method('PATCH')
                        <input class="qty" type="number" name="quantity" min="1" max="30" value="{{ $item['quantity'] }}" aria-label="Jumlah {{ $item['product']->name }}">
                        <button class="mini-button" type="submit">Update</button>
                    </form>
                    <div class="cart-actions">
                        <strong class="price">Rp{{ number_format($item['subtotal'], 0, ',', '.') }}</strong>
                        <form method="POST" action="{{ route('cart.remove', $item['product']) }}">
                            @csrf
                            @method('DELETE')
                            <button class="mini-button" type="submit">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach

            <div class="summary-box" style="margin-top:22px">
                <div style="display:flex;justify-content:space-between;gap:16px;align-items:center;flex-wrap:wrap">
                    <div>
                        <h3>Total</h3>
                        <p style="color:rgba(246,241,228,.76)">Belum termasuk ongkir jika memilih COD.</p>
                    </div>
                    <strong class="price" style="font-size:1.4rem">Rp{{ number_format($total, 0, ',', '.') }}</strong>
                </div>
                <div class="button-row">
                    <a class="btn btn-light" href="{{ route('home') }}#rak">＋ Tambah Produk</a>
                    <a class="btn btn-light" href="{{ route('checkout.show') }}">Checkout</a>
                    <form method="POST" action="{{ route('cart.clear') }}">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger" type="submit">Kosongkan</button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
