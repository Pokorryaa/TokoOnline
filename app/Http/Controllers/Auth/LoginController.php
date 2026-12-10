<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function show(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau password salah. Silakan coba lagi.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();
        $user = Auth::user();
        $firstName = explode(' ', trim($user->name))[0];

        return redirect()
            ->intended($user->isAdmin() ? route('admin.dashboard') : route('home'))
            ->with('success', 'Selamat datang kembali, ' . $firstName . '!');
    }
}
