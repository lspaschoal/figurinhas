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
            'login' => ['required', 'string'],
            'password' => ['required'],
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

    // public function register() {}
    // public function store_user() {}
    // public function new_user_confirmation() {}
    // public function forgot_password() {}
    // public function send_reset_password_link() {}
    // public function reset_password() {}
    // public function reset_password_update() {}
    // public function profile() {}
    // public function change_password() {}
    // public function delete_account() {}
}
