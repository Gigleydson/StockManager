<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin() 
    {
        return view('auth.login');
    }

    public function login(Request $request) 
    {
        $credenciais = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required']
        ],
        [
            'email.required' => 'Informe um e-mail para acessar o sistema.',
            'email.email'    => 'Digite um endereço de e-mail válido.',
            'password.required' => 'Digite sua senha.'
        ]);

        if (Auth::attempt($credenciais)) {
            $request->session()->regenerate();

            return redirect()->intended(route('produtos.index'));
        }

        return back()->withErrors([
            'email' => 'Email ou senha inválidos.',
        ])->onlyInput('email');
    }

    public function logout(Request $request) 
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
