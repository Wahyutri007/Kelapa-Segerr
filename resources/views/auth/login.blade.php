@extends('layouts.store', ['title' => ($adminMode ? 'Login Admin' : 'Login Pembeli').' - Kelapa Seger'])

@section('content')
<div class="auth-shell">
    <div class="auth-panel">
        <div class="section-head" style="margin-bottom:24px">
            <span class="eyebrow">{{ $adminMode ? 'Admin' : 'Pembeli' }}</span>
            <h2>{{ $adminMode ? 'Login Admin Kelapa Seger' : 'Login Sebelum Checkout' }}</h2>
            <p>{{ $adminMode ? 'Masuk untuk melihat pesanan, produk, dan database konsumen.' : 'Akun pembeli dipakai saat checkout agar pesanan tersimpan rapi.' }}</p>
        </div>

        @if ($errors->any())
            <div class="error-list">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ $adminMode ? route('admin.login.store') : route('login.store') }}">
            @csrf
            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required>
            </div>
            <label class="check-row">
                <input type="checkbox" name="remember" value="1">
                <span>Ingat sesi login</span>
            </label>
            <div class="button-row">
                <button class="btn btn-primary" type="submit">Masuk</button>
                @if($adminMode)
                    <a class="btn btn-outline" href="{{ route('login') }}">Login Pembeli</a>
                @else
                    <a class="btn btn-outline" href="{{ route('register') }}">Daftar Akun</a>
                @endif
            </div>
        </form>
    </div>
</div>
@endsection
