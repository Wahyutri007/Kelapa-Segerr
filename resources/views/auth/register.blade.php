@extends('layouts.store', ['title' => 'Daftar Pembeli - Kelapa Seger'])

@section('content')
<div class="auth-shell">
    <div class="auth-panel">
        <div class="section-head" style="margin-bottom:24px">
            <span class="eyebrow">Pembeli</span>
            <h2>Buat Akun Checkout</h2>
            <p>Data ini akan dipakai untuk pesanan WhatsApp dan database konsumen Kelapa Seger.</p>
        </div>

        @if ($errors->any())
            <div class="error-list">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            <div class="form-grid">
                <div class="field">
                    <label for="name">Nama</label>
                    <input id="name" name="name" value="{{ old('name') }}" required>
                </div>
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required>
                </div>
            </div>
            <div class="field">
                <label for="phone">Nomor WhatsApp</label>
                <input id="phone" name="phone" value="{{ old('phone') }}" required>
            </div>
            <div class="field">
                <label for="address">Alamat</label>
                <textarea id="address" name="address" required>{{ old('address') }}</textarea>
            </div>
            <div class="form-grid">
                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" required>
                </div>
                <div class="field">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required>
                </div>
            </div>
            <div class="button-row">
                <button class="btn btn-primary" type="submit">Daftar dan Checkout</button>
                <a class="btn btn-outline" href="{{ route('login') }}">Sudah Punya Akun</a>
            </div>
        </form>
    </div>
</div>
@endsection
