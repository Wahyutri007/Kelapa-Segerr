<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Kelapa Seger' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root{
            --cream:#F6F1E4;
            --paper:#FFFDF8;
            --forest:#163526;
            --forest-soft:#1F4A35;
            --leaf:#5AA648;
            --leaf-bright:#8DC63F;
            --sky:#2E6FED;
            --honey:#E4A233;
            --lime:#B6D94C;
            --rose:#C6554F;
            --ink:#20291F;
            --line:rgba(22,53,38,0.14);
            --shadow:0 18px 40px rgba(22,53,38,0.12);
            --radius-lg:28px;
            --radius-md:18px;
        }

        *{box-sizing:border-box;margin:0;padding:0}
        html{scroll-behavior:smooth}
        body{
            font-family:'Plus Jakarta Sans',system-ui,sans-serif;
            background:var(--cream);
            color:var(--ink);
            line-height:1.6;
            overflow-x:hidden;
        }
        img{max-width:100%;display:block}
        a{color:inherit;text-decoration:none}
        button,input,select,textarea{font:inherit}
        button{cursor:pointer}
        h1,h2,h3,.display{
            font-family:'Baloo 2',system-ui,sans-serif;
            color:var(--forest);
            line-height:1.05;
            letter-spacing:0;
        }
        .mono{font-family:'Space Mono',monospace}
        .wrap{max-width:1160px;margin:0 auto;padding:0 28px}

        header{
            position:sticky;
            top:0;
            z-index:50;
            background:rgba(246,241,228,0.9);
            backdrop-filter:blur(10px);
            border-bottom:1px solid var(--line);
        }
        .nav{
            max-width:1160px;
            margin:0 auto;
            padding:14px 28px;
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:20px;
        }
        .logo{
            display:flex;
            align-items:center;
            gap:10px;
            font-family:'Baloo 2',system-ui,sans-serif;
            font-weight:800;
            color:var(--forest);
            font-size:1.16rem;
            white-space:nowrap;
        }
        .logo-mark{
            width:38px;
            height:38px;
            border-radius:50%;
            background:var(--forest);
            color:var(--cream);
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:1.12rem;
        }
        .nav-links{
            display:flex;
            align-items:center;
            gap:22px;
            color:var(--forest-soft);
            font-size:.9rem;
            font-weight:700;
        }
        .nav-links a:hover{color:var(--leaf)}
        .nav-actions{display:flex;align-items:center;gap:10px}
        .nav-pill,.nav-cta,.icon-button{
            min-height:40px;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:8px;
            border-radius:999px;
            border:1px solid var(--line);
            background:var(--paper);
            color:var(--forest);
            font-weight:800;
            padding:9px 15px;
            font-size:.86rem;
            white-space:nowrap;
        }
        .nav-cta{background:var(--forest);color:var(--cream);border-color:var(--forest)}
        .nav-pill .count{
            min-width:22px;
            height:22px;
            border-radius:50%;
            background:var(--honey);
            color:var(--forest);
            display:inline-flex;
            align-items:center;
            justify-content:center;
            font-family:'Space Mono',monospace;
            font-size:.72rem;
        }
        .nav-toggle{
            display:none;
            width:42px;
            height:42px;
            border-radius:50%;
            border:1px solid var(--line);
            background:var(--paper);
            color:var(--forest);
            font-size:1.2rem;
        }
        .logout-form{display:inline}
        .logout-form button{border:0}

        main{min-height:calc(100vh - 210px)}
        section{padding:84px 0;position:relative}
        .eyebrow{
            display:inline-flex;
            align-items:center;
            gap:8px;
            font-family:'Space Mono',monospace;
            font-size:.72rem;
            letter-spacing:.14em;
            text-transform:uppercase;
            color:var(--leaf);
            background:rgba(90,166,72,.1);
            border:1px solid rgba(90,166,72,.3);
            padding:6px 14px;
            border-radius:999px;
            margin-bottom:18px;
        }
        .eyebrow::before{content:"🥥";font-size:.9rem}
        .section-head{max-width:680px;margin-bottom:42px}
        .section-head.center{text-align:center;margin-left:auto;margin-right:auto}
        .section-head h2{font-size:clamp(1.9rem,3.4vw,2.6rem);font-weight:800}
        .section-head p{margin-top:12px;color:var(--forest-soft);font-size:1.02rem}

        .alert{
            max-width:1160px;
            margin:22px auto 0;
            padding:12px 18px;
            border-radius:12px;
            border:1px solid rgba(90,166,72,.3);
            background:rgba(90,166,72,.12);
            color:var(--forest);
            font-weight:700;
        }
        .error-list{
            border:1px solid rgba(198,85,79,.25);
            background:rgba(198,85,79,.1);
            color:#7b2622;
            border-radius:12px;
            padding:12px 16px;
            margin-bottom:18px;
            font-size:.9rem;
        }

        .hero{padding:64px 0 90px}
        .hero-grid{
            display:grid;
            grid-template-columns:1.05fr .95fr;
            gap:48px;
            align-items:center;
        }
        .hero h1{font-size:clamp(2.6rem,5.4vw,4.2rem);font-weight:800}
        .hero h1 .accent{color:var(--leaf)}
        .lede{margin-top:20px;font-size:1.1rem;color:var(--forest-soft);max-width:520px}
        .hero-actions,.button-row{display:flex;gap:14px;margin-top:30px;flex-wrap:wrap}
        .btn{
            min-height:48px;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:8px;
            padding:13px 22px;
            border-radius:999px;
            font-weight:800;
            font-size:.94rem;
            border:2px solid transparent;
            transition:transform .15s ease,background .15s ease,border-color .15s ease;
        }
        .btn:hover{transform:translateY(-2px)}
        .btn-primary{background:var(--forest);color:var(--cream)}
        .btn-outline{border-color:var(--forest);color:var(--forest);background:transparent}
        .btn-light{background:var(--paper);color:var(--forest);border-color:var(--line)}
        .btn-danger{background:var(--rose);color:#fff}
        .badge-trio{
            display:flex;
            gap:14px;
            margin-top:38px;
            flex-wrap:wrap;
        }
        .badge-trio div{
            background:var(--paper);
            border:1px solid var(--line);
            border-radius:16px;
            padding:11px 15px;
            font-size:.82rem;
            font-weight:700;
            color:var(--forest-soft);
            display:flex;
            align-items:center;
            gap:8px;
            box-shadow:var(--shadow);
        }
        .hero-visual{position:relative}
        .hero-frame{
            position:relative;
            border-radius:var(--radius-lg);
            overflow:hidden;
            box-shadow:var(--shadow);
            transform:rotate(2deg);
            border:6px solid var(--paper);
            background:var(--paper);
        }
        .sticker{
            position:absolute;
            background:var(--sky);
            color:#fff;
            font-family:'Baloo 2',system-ui,sans-serif;
            font-weight:800;
            padding:14px 18px;
            border-radius:50%;
            width:110px;
            height:110px;
            display:flex;
            align-items:center;
            justify-content:center;
            text-align:center;
            font-size:.78rem;
            line-height:1.15;
            transform:rotate(-8deg);
            box-shadow:0 14px 24px rgba(46,111,237,.35);
            top:-18px;
            right:-14px;
        }
        .tape{
            position:absolute;
            top:14px;
            left:-18px;
            z-index:2;
            background:var(--honey);
            color:var(--forest);
            font-family:'Space Mono',monospace;
            font-size:.72rem;
            font-weight:800;
            padding:8px 16px;
            transform:rotate(-6deg);
            border-radius:6px;
            box-shadow:0 8px 14px rgba(0,0,0,.15);
        }

        .band{background:var(--paper);border-radius:var(--radius-lg);padding:54px}
        .grid-2{display:grid;grid-template-columns:1fr 1fr;gap:46px}
        .grid-3{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
        .grid-4{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}
        .stack{display:flex;flex-direction:column;gap:18px}
        .item-row{display:flex;gap:16px}
        .num,.ico{
            width:38px;
            height:38px;
            border-radius:50%;
            flex-shrink:0;
            display:flex;
            align-items:center;
            justify-content:center;
            font-family:'Space Mono',monospace;
            font-weight:800;
            color:var(--leaf);
            background:rgba(90,166,72,.12);
            border:1px solid var(--line);
        }
        .item-row h3{font-size:1.05rem;font-weight:800}
        .item-row p,.mini{font-size:.92rem;color:var(--forest-soft);margin-top:4px}
        .moto-card{
            background:var(--forest);
            color:var(--cream);
            border-radius:var(--radius-md);
            padding:32px;
        }
        .moto-card h3,.moto-card p{color:var(--cream)}
        .moto-card .quote{font-family:'Baloo 2';font-size:3rem;color:var(--leaf-bright);line-height:.6}
        .moto-card p{font-family:'Baloo 2';font-size:1.4rem;font-weight:700;margin-top:10px}
        .moto-card small{display:block;margin-top:16px;color:rgba(246,241,228,.65);font-family:'Space Mono',monospace}

        .product-list{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
        .product-card,.info-card,.admin-card{
            background:var(--paper);
            border:1px solid var(--line);
            border-radius:16px;
            box-shadow:0 10px 24px rgba(22,53,38,.08);
            overflow:hidden;
        }
        .product-card{display:flex;flex-direction:column}
        .product-media{aspect-ratio:4/3;background:var(--cream);overflow:hidden}
        .product-media img{width:100%;height:100%;object-fit:cover}
        .product-body{padding:20px;display:flex;flex-direction:column;gap:12px;flex:1}
        .product-title{display:flex;justify-content:space-between;gap:12px;align-items:flex-start}
        .product-title h3{font-size:1.08rem;font-weight:800}
        .price{font-family:'Space Mono',monospace;font-weight:800;color:var(--forest);white-space:nowrap}
        .product-actions{display:flex;gap:10px;margin-top:auto;flex-wrap:wrap}
        .qty{
            width:74px;
            min-height:44px;
            border:1px solid var(--line);
            background:var(--cream);
            border-radius:999px;
            text-align:center;
            font-weight:800;
            color:var(--forest);
        }

        .receipt{
            background:var(--paper);
            border-radius:14px;
            max-width:600px;
            margin:0 auto;
            box-shadow:var(--shadow);
            position:relative;
            padding:38px 34px 30px;
        }
        .receipt::before,.receipt::after{
            content:"";
            position:absolute;
            left:0;
            right:0;
            height:14px;
            background-image:radial-gradient(circle at 10px 7px,var(--cream) 7px,transparent 7.5px);
            background-size:20px 14px;
            background-repeat:repeat-x;
        }
        .receipt::before{top:-7px}
        .receipt::after{bottom:-7px;transform:rotate(180deg)}
        .receipt-head{text-align:center;border-bottom:1.5px dashed var(--line);padding-bottom:16px;margin-bottom:16px}
        .rk-name{font-family:'Baloo 2';font-weight:800;font-size:1.5rem;color:var(--forest)}
        .rk-sub{font-family:'Space Mono';font-size:.72rem;color:var(--forest-soft);margin-top:6px;letter-spacing:.08em}
        .receipt-row{display:flex;justify-content:space-between;gap:14px;padding:15px 0;border-bottom:1px dashed var(--line)}
        .receipt-row:last-of-type{border-bottom:0}
        .receipt-item{flex:1}
        .receipt-item h3{font-size:1rem;font-weight:800}
        .receipt-total{display:flex;justify-content:space-between;margin-top:18px;padding-top:16px;border-top:1.5px dashed var(--line);font-family:'Space Mono';font-size:.82rem;color:var(--forest-soft);gap:12px}

        .lokasi{
            background:var(--forest);
            color:var(--cream);
            border-radius:var(--radius-lg);
            padding:54px;
        }
        .lokasi h2,.lokasi h3{color:var(--cream)}
        .lokasi p{color:rgba(246,241,228,.76)}
        .map-frame{border-radius:20px;overflow:hidden;border:5px solid rgba(246,241,228,.14);box-shadow:0 20px 40px rgba(0,0,0,.3)}
        .map-frame iframe{width:100%;height:340px;border:0;display:block}

        .qris-card{text-align:center;padding:22px}
        .qris-card img{border-radius:12px;margin:auto}
        .pay-item,.link-item{
            background:var(--paper);
            border:1px solid var(--line);
            border-radius:16px;
            padding:18px 20px;
            display:flex;
            gap:14px;
            align-items:center;
            justify-content:space-between;
        }
        .tag{
            font-family:'Space Mono',monospace;
            font-size:.68rem;
            background:var(--cream);
            padding:5px 10px;
            border-radius:999px;
            color:var(--forest-soft);
            white-space:nowrap;
        }
        .owner-photo{border-radius:var(--radius-lg);overflow:hidden;box-shadow:var(--shadow);position:relative}

        .auth-shell,.page-shell{
            max-width:960px;
            margin:54px auto;
            padding:0 28px;
        }
        .auth-panel,.checkout-panel{
            background:var(--paper);
            border:1px solid var(--line);
            border-radius:var(--radius-md);
            box-shadow:var(--shadow);
            padding:32px;
        }
        .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
        .field{display:flex;flex-direction:column;gap:8px;margin-bottom:16px}
        .field label{font-weight:800;color:var(--forest);font-size:.9rem}
        .field input,.field textarea,.field select{
            width:100%;
            border:1px solid var(--line);
            background:var(--cream);
            color:var(--forest);
            border-radius:12px;
            padding:12px 14px;
            outline:none;
        }
        .field textarea{min-height:108px;resize:vertical}
        .field input:focus,.field textarea:focus,.field select:focus{border-color:var(--leaf);box-shadow:0 0 0 3px rgba(90,166,72,.14)}
        .check-row{display:flex;align-items:center;gap:10px;color:var(--forest-soft);font-size:.9rem;margin-bottom:18px}
        .check-row input{width:18px;height:18px}

        .cart-line{
            display:grid;
            grid-template-columns:1fr auto auto;
            gap:18px;
            align-items:center;
            padding:16px 0;
            border-bottom:1px dashed var(--line);
        }
        .cart-line:last-child{border-bottom:0}
        .cart-actions{display:flex;gap:8px;align-items:center;justify-content:flex-end;flex-wrap:wrap}
        .mini-button{
            min-height:38px;
            border:1px solid var(--line);
            background:var(--paper);
            color:var(--forest);
            border-radius:999px;
            padding:8px 12px;
            font-weight:800;
        }
        .summary-box{
            background:var(--forest);
            color:var(--cream);
            border-radius:16px;
            padding:20px;
        }
        .summary-box h3,.summary-box .price{color:var(--cream)}

        .admin-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin:24px 0}
        .admin-card{padding:18px}
        .admin-card span{display:block;color:var(--forest-soft);font-size:.82rem;font-weight:700}
        .admin-card strong{display:block;font-family:'Baloo 2';font-size:1.7rem;color:var(--forest);line-height:1.1;margin-top:6px}
        .table-wrap{overflow:auto;background:var(--paper);border:1px solid var(--line);border-radius:16px;box-shadow:0 10px 24px rgba(22,53,38,.08);margin-top:18px}
        table{width:100%;border-collapse:collapse;min-width:820px}
        th,td{text-align:left;padding:14px 16px;border-bottom:1px solid var(--line);vertical-align:top;font-size:.9rem}
        th{font-family:'Space Mono',monospace;font-size:.72rem;text-transform:uppercase;letter-spacing:.08em;color:var(--forest-soft);background:rgba(90,166,72,.08)}
        tr:last-child td{border-bottom:0}
        .status{
            display:inline-flex;
            border-radius:999px;
            padding:5px 10px;
            background:rgba(46,111,237,.12);
            color:var(--sky);
            font-family:'Space Mono',monospace;
            font-size:.72rem;
            font-weight:800;
        }

        footer{
            background:var(--forest);
            color:rgba(246,241,228,.7);
            padding:44px 0 28px;
            margin-top:40px;
        }
        .footer-grid{display:flex;justify-content:space-between;align-items:center;gap:20px;flex-wrap:wrap;padding-bottom:22px;border-bottom:1px solid rgba(246,241,228,.14)}
        .footer-logo{font-family:'Baloo 2';font-weight:800;font-size:1.22rem;color:var(--cream)}
        .footer-bottom{display:flex;justify-content:space-between;margin-top:22px;font-size:.78rem;flex-wrap:wrap;gap:10px}

        @media (max-width:980px){
            .nav-links,.nav-actions{
                position:fixed;
                left:0;
                right:0;
                background:var(--cream);
                display:none;
                padding:18px 28px;
                border-bottom:1px solid var(--line);
            }
            .nav-links{top:67px;flex-direction:column;align-items:flex-start}
            .nav-actions{top:282px;align-items:flex-start;flex-direction:column}
            .nav-links.open,.nav-actions.open{display:flex}
            .nav-toggle{display:inline-flex;align-items:center;justify-content:center}
            .hero-grid,.grid-2{grid-template-columns:1fr}
            .hero-visual{order:-1}
            .grid-3,.grid-4,.product-list,.admin-grid{grid-template-columns:1fr 1fr}
            .form-grid{grid-template-columns:1fr}
            section{padding:64px 0}
        }
        @media (max-width:640px){
            .wrap{padding:0 18px}
            .nav{padding:12px 18px}
            .band,.lokasi,.auth-panel,.checkout-panel{padding:24px}
            .grid-3,.grid-4,.product-list,.admin-grid{grid-template-columns:1fr}
            .cart-line{grid-template-columns:1fr}
            .receipt{padding:30px 22px}
            .receipt-row,.receipt-total{flex-direction:column}
            .sticker{width:92px;height:92px;font-size:.68rem}
            .tape{left:-8px}
        }
    </style>
</head>
<body>
@php($cartCount = $cartCount ?? array_sum(session('cart', [])))
<header>
    <div class="nav">
        <a href="{{ route('home') }}" class="logo"><span class="logo-mark">🥥</span> Kelapa Seger</a>
        <nav class="nav-links" id="navLinks">
            <a href="{{ route('home') }}#tentang">Tentang</a>
            <a href="{{ route('home') }}#rak">Rak</a>
            <a href="{{ route('home') }}#pembayaran">Pembayaran</a>
            <a href="{{ route('home') }}#kontak">Kontak</a>
            <a href="{{ route('home') }}#ebusiness">E-Business</a>
        </nav>
        <div class="nav-actions" id="navActions">
            <a class="nav-pill" href="{{ route('cart.index') }}">🛒 Keranjang <span class="count">{{ $cartCount }}</span></a>
            @auth
                @if(auth()->user()->is_admin)
                    <a class="nav-pill" href="{{ route('admin.dashboard') }}">Admin</a>
                @endif
                <form class="logout-form" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="nav-pill" type="submit">Keluar</button>
                </form>
            @else
                <a class="nav-pill" href="{{ route('login') }}">Login</a>
                <a class="nav-cta" href="{{ route('checkout.show') }}">Checkout</a>
            @endauth
        </div>
        <button class="nav-toggle" id="navToggle" aria-label="Buka menu">☰</button>
    </div>
</header>

@if (session('status'))
    <div class="alert">{{ session('status') }}</div>
@endif

<main>
    @yield('content')
</main>

<footer>
    <div class="wrap">
        <div class="footer-grid">
            <div class="footer-logo">🥥 Kelapa Seger</div>
            <div class="nav-links" style="position:static;display:flex;background:transparent;border:0;padding:0;flex-direction:row">
                <a href="{{ route('home') }}#tentang" style="color:rgba(246,241,228,.72)">Tentang</a>
                <a href="{{ route('home') }}#rak" style="color:rgba(246,241,228,.72)">Rak</a>
                <a href="{{ route('home') }}#kontak" style="color:rgba(246,241,228,.72)">Kontak</a>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© 2026 Kelapa Seger. From Nature, For You.</span>
            <span>#KelapaSegerEveryday</span>
        </div>
    </div>
</footer>

<script>
    const navToggle = document.getElementById('navToggle');
    const navLinks = document.getElementById('navLinks');
    const navActions = document.getElementById('navActions');

    if (navToggle) {
        navToggle.addEventListener('click', () => {
            navLinks.classList.toggle('open');
            navActions.classList.toggle('open');
        });
    }

    document.querySelectorAll('.nav-links a').forEach((link) => {
        link.addEventListener('click', () => {
            navLinks.classList.remove('open');
            navActions.classList.remove('open');
        });
    });
</script>
@stack('scripts')
</body>
</html>
