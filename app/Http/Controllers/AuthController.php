<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login()
    {
        return view('pages.login');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required'],
            'password' => ['required'],
        ],
        [
            'login.required' => 'O nome de usuário é obrigatório.',
            'password.required' => 'A senha é obrigatória.',
        ]);

        if (!Auth::attempt($credentials)) {
            return back()
                ->withInput($request->only('login'))
                ->with([
                    'invalid_login' => 'Nome de usuário e/ou senha inválidos.'
                ]);
        }

        $request->session()->regenerate();

        return redirect()->route('home');
    }

    public function logout(): RedirectResponse
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
