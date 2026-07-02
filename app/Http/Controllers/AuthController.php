<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login', ['adminMode' => false, 'cartCount' => array_sum(session('cart', []))]);
    }

    public function showAdminLogin()
    {
        return view('auth.login', ['adminMode' => true, 'cartCount' => array_sum(session('cart', []))]);
    }

    public function login(Request $request)
    {
        return $this->attemptLogin($request, false);
    }

    public function adminLogin(Request $request)
    {
        return $this->attemptLogin($request, true);
    }

    public function showRegister()
    {
        return view('auth.register', ['cartCount' => array_sum(session('cart', []))]);
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:500'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'address' => $data['address'],
            'password' => Hash::make($data['password']),
            'is_admin' => false,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('checkout.show'));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    private function attemptLogin(Request $request, bool $adminMode)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau password tidak cocok.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        if ($adminMode && ! $request->user()->is_admin) {
            Auth::logout();

            return back()
                ->withErrors(['email' => 'Akun ini bukan admin.'])
                ->onlyInput('email');
        }

        if ($request->user()->is_admin && $adminMode) {
            return redirect()->intended(route('admin.dashboard'));
        }

        return redirect()->intended(route('checkout.show'));
    }
}
