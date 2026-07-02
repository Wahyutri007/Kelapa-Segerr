@extends('layouts.store', ['title' => 'Kelapa Seger - Es Kelapa Muda Asli'])

@section('content')
<section class="hero">
    <div class="wrap hero-grid">
        <div>
            <span class="eyebrow">100% Kelapa Muda Asli</span>
            <h1>Es Kelapa<br><span class="accent">Muda</span> Segar<br>dari Alam.</h1>
            <p class="lede">From Nature, For You. Simple, Fresh, Real. Diseduh dari kelapa muda pilihan, tanpa pemanis buatan, dingin, dan siap menemani hari panas di sekitar Kampus 3.</p>
            <div class="hero-actions">
                <a href="#rak" class="btn btn-primary">🥥 Pilih Produk</a>
                <a href="{{ route('checkout.show') }}" class="btn btn-outline">🛒 Checkout</a>
            </div>
            <div class="badge-trio">
                <div>🥥 100% Kelapa Muda Asli</div>
                <div>🍃 Tanpa Pemanis Buatan</div>
                <div>❄️ Dingin & Menyegarkan</div>
            </div>
        </div>
        <div class="hero-visual">
            <div class="tape">SEGERNYA NATURAL,<br>BOOST MOOD!</div>
            <div class="hero-frame">
                <img src="{{ asset('assets/flyer-poster.png') }}" alt="Poster Es Kelapa Muda Kelapa Seger">
            </div>
            <div class="sticker">DIJAMIN<br>SEGER!</div>
        </div>
    </div>
</section>

<section id="tentang">
    <div class="wrap">
        <div class="band">
            <div class="section-head">
                <span class="eyebrow">Tap 1 - Website Usaha</span>
                <h2>Cerita di Balik Nama Kelapa Seger</h2>
                <p>Nama usaha, makna, moto, dan identitas bisnis dibuat jelas supaya pembeli langsung mengenal produk yang ditawarkan.</p>
            </div>
            <div class="grid-2">
                <div class="stack">
                    <div class="item-row">
                        <div class="num">01</div>
                        <div>
                            <h3>Makna Nama</h3>
                            <p>"Kelapa" mewakili bahan utama, sedangkan "Seger" menggambarkan rasa alami yang ringan dan menyegarkan.</p>
                        </div>
                    </div>
                    <div class="item-row">
                        <div class="num">02</div>
                        <div>
                            <h3>Identitas Usaha</h3>
                            <p>NIB: 0000000000000. Ganti dengan nomor NIB resmi saat sudah tersedia.</p>
                        </div>
                    </div>
                    <div class="item-row">
                        <div class="num">03</div>
                        <div>
                            <h3>Target Pelanggan</h3>
                            <p>Mahasiswa, pekerja, warga sekitar, dan siapa pun yang butuh minuman segar tanpa rasa yang berlebihan.</p>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="moto-card">
                        <div class="quote">"</div>
                        <p>From Nature, For You.<br>Simple, Fresh, Real.</p>
                        <small>MOTO KELAPA SEGER</small>
                    </div>
                    <div class="grid-3" style="margin-top:18px">
                        <div class="info-card" style="padding:18px;text-align:center"><strong>🥥</strong><p class="mini">Bahan utama kelapa muda asli</p></div>
                        <div class="info-card" style="padding:18px;text-align:center"><strong>🍃</strong><p class="mini">Rasa natural dan bersih</p></div>
                        <div class="info-card" style="padding:18px;text-align:center"><strong>❄️</strong><p class="mini">Disajikan dingin setiap hari</p></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="rak">
    <div class="wrap">
        <div class="section-head center">
            <span class="eyebrow">Tap 5 - Menu</span>
            <h2>Rak Produk & Harga</h2>
            <p>Produk bisa dilihat tanpa login. Login baru diperlukan saat masuk checkout.</p>
        </div>

        <div class="product-list">
            @foreach($products as $product)
                <article class="product-card">
                    <div class="product-media">
                        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
                    </div>
                    <div class="product-body">
                        <div class="product-title">
                            <h3>{{ $product->emoji }} {{ $product->name }}</h3>
                            <span class="price">Rp{{ number_format($product->price, 0, ',', '.') }}</span>
                        </div>
                        <p class="mini">{{ $product->description }}</p>
                        <form method="POST" action="{{ route('cart.add', $product) }}" class="product-actions">
                            @csrf
                            <input class="qty" type="number" name="quantity" min="1" max="30" value="1" aria-label="Jumlah {{ $product->name }}">
                            <button class="btn btn-light" type="submit">＋ Keranjang</button>
                            <button class="btn btn-primary" type="submit" name="checkout" value="1">Checkout</button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="receipt" style="margin-top:44px">
            <div class="receipt-head">
                <div class="rk-name">🥥 Kelapa Seger</div>
                <div class="rk-sub">STRUK RAK PRODUK - SUNGAI BANGEKK, KAMPUS 3</div>
            </div>
            @foreach($products as $product)
                <div class="receipt-row">
                    <div class="receipt-item">
                        <h3>{{ $product->emoji }} {{ $product->name }}</h3>
                        <p class="mini">{{ $product->short_description }}</p>
                    </div>
                    <div class="price">Rp{{ number_format($product->price, 0, ',', '.') }}</div>
                </div>
            @endforeach
            <div class="receipt-total">
                <span>TERSEDIA DI</span>
                <span>Offline · GoFood · GrabFood · WhatsApp</span>
            </div>
        </div>
    </div>
</section>

<section id="linktree">
    <div class="wrap">
        <div class="section-head">
            <span class="eyebrow">Tap 2 - Linktree</span>
            <h2>Gerbang Online Kelapa Seger</h2>
            <p>Semua kanal penting usaha dan pengelola dikumpulkan rapi agar pelanggan cepat menemukan kontak, menu, dan sosial media.</p>
        </div>
        <div class="grid-4">
            <a class="link-item" href="{{ route('home') }}#rak"><span>🥥 Menu</span><span class="tag">Produk</span></a>
            <a class="link-item" href="https://wa.me/6285263000915"><span>💬 WhatsApp</span><span class="tag">Bisnis</span></a>
            <a class="link-item" href="https://instagram.com/kelapaseger.id" target="_blank"><span>📷 Instagram</span><span class="tag">@kelapaseger.id</span></a>
            <a class="link-item" href="https://tiktok.com/@kelapaseger.id" target="_blank"><span>🎵 TikTok</span><span class="tag">Promosi</span></a>
        </div>
    </div>
</section>

<section id="lokasi">
    <div class="wrap">
        <div class="lokasi">
            <div class="section-head">
                <span class="eyebrow" style="background:rgba(246,241,228,.1);border-color:rgba(246,241,228,.25);color:var(--leaf-bright)">Tap 4 & 8 - Komunikasi dan Map</span>
                <h2>Datang Langsung, Segar Menanti</h2>
                <p>Dekat dengan Kampus 3 dan bisa dipesan melalui WhatsApp, GoFood, GrabFood, atau COD sekitar lokasi.</p>
            </div>
            <div class="grid-2">
                <div class="stack">
                    <div class="item-row">
                        <div class="ico">📍</div>
                        <div><h3>Alamat Offline</h3><p>Sungai Bangekk, Kampus 3</p></div>
                    </div>
                    <div class="item-row">
                        <div class="ico">🕘</div>
                        <div><h3>Jam Buka</h3><p>Setiap hari, 09.00 - 21.00 WIB</p></div>
                    </div>
                    <div class="item-row">
                        <div class="ico">📱</div>
                        <div><h3>Kontak</h3><p>WhatsApp Bisnis +62 852-6300-0915 · Instagram @kelapaseger.id</p></div>
                    </div>
                </div>
                <div class="map-frame">
                    <iframe src="https://www.google.com/maps?q=Sungai%20Bangekk%20Kampus%203&output=embed" loading="lazy" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="pembayaran">
    <div class="wrap">
        <div class="section-head center">
            <span class="eyebrow">Tap 7 - Pembayaran</span>
            <h2>Cash, Transfer, dan QRIS</h2>
            <p>Transaksi offline dan online disiapkan untuk pelanggan yang datang langsung atau pesan jarak dekat.</p>
        </div>
        <div class="grid-2">
            <div class="qris-card info-card">
                <img src="{{ asset('assets/qris-payment.png') }}" alt="QRIS Kelapa Seger">
                <p class="mini" style="margin-top:14px">NMID: ID1026541791673</p>
            </div>
            <div class="stack">
                <div class="pay-item"><div><h3>Cash / COD</h3><p class="mini">Bayar langsung di lokasi atau saat pesanan diterima.</p></div><span class="tag">Offline</span></div>
                <div class="pay-item"><div><h3>Transfer Bank Syariah</h3><p class="mini">BSI - 7264670505 a.n Kelapa Seger</p></div><span class="tag">Syariah</span></div>
                <div class="pay-item"><div><h3>Transfer Bank Rakyat Indonesia</h3><p class="mini">BRI - 5431 0103 1895 539 a.n Kelapa Seger</p></div><span class="tag">BRI</span></div>
                <div class="pay-item"><div><h3>QRIS</h3><p class="mini">Scan QRIS menggunakan aplikasi bank atau e-wallet.</p></div><span class="tag">Online</span></div>
            </div>
        </div>
    </div>
</section>

<section id="ebusiness">
    <div class="wrap">
        <div class="section-head">
            <span class="eyebrow">Tap 3 - Tap 20</span>
            <h2>Kelengkapan E-Business</h2>
            <p>Bagian ini merangkum kebutuhan media sosial, dokumentasi, database konsumen, promosi, policy, pengiriman, dan komunitas pelanggan.</p>
        </div>
        @php
            $sections = [
                ['Tap 3', 'Media Sosial', 'Instagram, TikTok, dan WhatsApp menampilkan produk, harga, promosi, serta kontak pengelola.'],
                ['Tap 6', 'Dokumentasi Usaha', 'Video proses pembuatan, denah lokasi, testimoni, dan promosi disiapkan untuk kanal YouTube usaha.'],
                ['Tap 9', 'Database Konsumen', 'Nama, nomor, alamat, produk, dan bukti pemesanan tersimpan lewat checkout dan tampil di admin dashboard.'],
                ['Tap 10', 'Kerja Sama', 'Kerja sama tersedia untuk event kampus, kantin, reseller, dan komunitas sekitar.'],
                ['Tap 11 & 16', 'Promosi dan Iklan', 'Konten iklan pendek untuk TikTok, Instagram, Facebook, dan YouTube memuat nama usaha serta kontak.'],
                ['Tap 12', 'Policy Usaha', 'Pesanan diproses sesuai antrean, komplain diterima maksimal 1x24 jam, return berlaku jika produk rusak saat diterima.'],
                ['Tap 13', 'Pengiriman', 'COD sekitar Kampus 3, pickup offline, GoFood, GrabFood, serta listing e-commerce nasional untuk paket event.'],
                ['Tap 14', 'Pengelola', 'Pemilik mengelola order, admin menerima chat, dan tim packing menyiapkan produk sesuai jam operasional.'],
                ['Tap 15', 'Pengaduan', 'Pengaduan melalui WhatsApp bisnis dengan nomor pesanan dan foto bukti produk.'],
                ['Tap 17', 'Surat Online', 'Kop surat usaha dapat dipakai untuk penawaran kerja sama, reseller, dan event kampus.'],
                ['Tap 18', 'Recruitment', 'Program reseller terbuka dengan aturan harga jual, area pemasaran, dan standar penyajian.'],
                ['Tap 19 & 20', 'Live dan Komunitas', 'Live streaming promosi dilakukan di media sosial, komunitas pelanggan tersedia melalui grup WhatsApp.'],
            ];
        @endphp
        <div class="grid-3">
            @foreach($sections as [$tap, $title, $copy])
                <div class="info-card" style="padding:20px">
                    <span class="tag">{{ $tap }}</span>
                    <h3 style="margin-top:14px">{{ $title }}</h3>
                    <p class="mini">{{ $copy }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section id="kontak">
    <div class="wrap grid-2">
        <div class="owner-photo">
            <img src="{{ asset('assets/owner-profile.png') }}" alt="Pemilik dan pengelola Kelapa Seger">
        </div>
        <div>
            <span class="eyebrow">Tap 14 & 15 - Pengelola</span>
            <h2>Ngobrol Langsung Sama Kami</h2>
            <p class="lede">Hubungi pengelola untuk pemesanan, kerja sama, reseller, komplain, atau komunitas pelanggan.</p>
            <div class="stack" style="margin-top:24px">
                <a class="pay-item" href="https://wa.me/6285263000915"><span>💬 WhatsApp Bisnis<br><small class="mini">+62 852-6300-0915</small></span><span class="tag">Order</span></a>
                <a class="pay-item" href="https://instagram.com/kelapaseger.id" target="_blank"><span>📷 Instagram<br><small class="mini">@kelapaseger.id</small></span><span class="tag">Feed</span></a>
                <a class="pay-item" href="https://tiktok.com/@kelapaseger.id" target="_blank"><span>🎵 TikTok<br><small class="mini">@kelapaseger.id</small></span><span class="tag">Iklan</span></a>
            </div>
        </div>
    </div>
</section>
@endsection
