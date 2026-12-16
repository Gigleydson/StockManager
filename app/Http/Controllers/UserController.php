<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request) {
        $busca = $request->input('busca');

        $usuarios = User::when($busca, function ($query, $nameBusca) {
            return $query->where('name', 'LIKE' , "%{$nameBusca}%");
        })
        ->orderBy('id', 'desc')
        ->paginate(5)
        ->withQueryString();
        
        return view('usuarios.index', compact('usuarios'));
    }

    public function create() 
    {
        return view('usuarios.create');
    }

    public function store(Request $request) 
    {
        $dadosValidados = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:150'],
            'email' => ['required', 'email', 'unique:users,email'], // 'unique:users,email' evita 2 usuários com mesmo email
            'password' => ['required', 'string', 'min:8'],
            'is_admin' => ['required', 'boolean']
        ],
        [
            'name.required'    => 'Informe o nome do usuário.',
            'email.required' => 'Informe um e-mail.',
            'email.email'    => 'Digite um endereço de e-mail válido.',
            'email.unique' => 'O endereço de e-mail já se encontra registrado!',
            'password.required' => 'Digite sua senha.',
            'is_admin.required' => 'Escolha o nível de acesso do usuário'
        ]);

        $dadosValidados['password'] = Hash::make($dadosValidados['password']);

        User::create($dadosValidados);

        return redirect()->route('usuarios.index')->with('sucesso', 'Usuário cadastrado com sucesso!');
    }

    public function edit(User $user) 
    {
        return view('usuarios.edit', compact('user'));
    }

    public function update(Request $request, User $user) 
    {
        $dadosValidados = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:150'],
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)], // O Rule faz excessão a regra unique:users,email
            'password' => ['required', 'string', 'min:8'],
            'is_admin' => ['required', 'boolean']
        ],
        [
            'name.required'    => 'Informe o nome do usuário.',
            'email.required' => 'Informe um e-mail.',
            'email.email'    => 'Digite um endereço de e-mail válido.',
            'email.unique' => 'O endereço de e-mail já se encontra registrado!',
            'password.required' => 'Digite sua senha.',
            'is_admin.required' => 'Escolha o nível de acesso do usuário'
        ]);

        // Atualiza a senha apenas se uma nova senha foi digitada
        if ($request->filled('password')) {
            $dadosValidados['password'] = Hash::make($dadosValidados['password']);
        } else {
            unset($dadosValidados['password']);
        }

        $user->update($dadosValidados);

        return redirect()->route('usuarios.index')->with('sucesso', 'Usuário atualizado com sucesso!');
    }

    public function destroy(User $user)
    {
        // Impede que o administrador exclua a propria conta logada
        if (Auth::id() === $user->id) {
            return back()->with('erro', 'Você não pode excluir seu próprio usuário!');
        }

        $user->delete();

        return redirect()->route('usuarios.index')->with('sucesso', 'Usuário excluído com sucesso!');
    }
}
