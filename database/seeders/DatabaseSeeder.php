<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Categoria;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Cria o Administrador inicial
        if (env('ADMIN_EMAIL') && env('ADMIN_PASSWORD')) {
            User::updateOrCreate(
                ['email' => env('ADMIN_EMAIL')],
                [
                'name' => 'Administrador',
                'password' => Hash::make(env('ADMIN_PASSWORD')),
                'is_admin' => true
                ]
            );
        }

        // Cria as Categorias iniciais
        $categoriasIniciais = ['Consoles', 'Periféricos', 'Jogos', 'Assinaturas'];

        foreach ($categoriasIniciais as $nomeCategoria) {
            // firstOrCreate() Verifica se a categoria existe. Se existir, não faz nada.
            Categoria::firstOrCreate(['nome' => $nomeCategoria]); 
        }
    }
}
