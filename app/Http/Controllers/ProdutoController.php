<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Http\Request;
use Symfony\Contracts\Service\Attribute\Required;

class ProdutoController extends Controller
{
    public function index(Request $request)
    {
        $busca = $request->input('busca');

        $produtos = Produto::when($busca, function ($query, $busca) {
            return $query->where('nome' , 'LIKE', "%{$busca}%");
        })
        ->orderBy('id', 'desc') // Mostra os mais recentes primeiro
        ->paginate(5)
        ->withQueryString(); // Mantém o ?busca=... na URL ao clicar na página 2!

        $totalProdutos = Produto::count();
        $totalUnidades = Produto::sum('estoque');
        $valorPatrimonial = Produto::selectRaw('SUM(preco * estoque) as total')->value('total') ?? 0;

        return view('produtos.index', compact('produtos','totalProdutos', 'totalUnidades', 'valorPatrimonial'));
    }

    public function create()
    {
        return view('produtos.create');
    }

    public function store(Request $request)
    {
        if ($request->filled('preco')) {
            $precoFormatado = str_replace(['.', ','], ['', '.'], $request->input('preco'));

            $request->merge(['preco' => $precoFormatado]);
        }

        $dadosValidados = $request->validate([
            'nome'    => ['required', 'string', 'min:3', 'max:150'],
            'preco'   => ['required', 'numeric', 'min:0.01'],
            'estoque' => ['required', 'integer', 'min:0']
        ],
        [
            'nome.required'    => 'Informe o nome do produto.',
            'preco.required'   => 'Adicione um valor ao preço.',
            'preco.min'        => 'O preço unitário deve conter um valor maior que zero.',
            'preco.numeric'    => 'O preço unitário deve conter um valor numérico',
            'estoque.required' => 'Adicione uma quantidade ao estoque.',
            'estoque.min'      => 'A quantidade em estoque não pode ser negativa.'
        ]);

        Produto::create($dadosValidados);

        return redirect()->route('produtos.index')->with('sucesso', "Produto cadastrado com sucesso!");
    }

    public function edit(Produto $produto)
    {
        return view('produtos.edit', compact('produto'));
    }

    public function update(Request $request, Produto $produto)
    {
        if ($request->filled('preco')) {
            $precoFormatado = str_replace(['.', ','], ['', '.'], $request->input('preco'));

            $request->merge(['preco' => $precoFormatado]);
        }

        $dadosValidados = $request->validate([
            'nome' => ['required', 'string', 'min:3', 'max:150'],
            'preco' => ['required', 'numeric', 'min:0.01'],
            'estoque' => ['required', 'integer', 'min:0'],
        ],
        [
            'nome.required' => 'Informe o nome do produto.',
            'preco.required' => 'Adicione um valor ao preço unitário',
            'preco.min' => 'O preço unitário precisa ser maior que zero',
            'estoque.required' => 'Adicione uma quantidade em estoque',
            'estoque.min' => 'A quantidade em estoque não pode ser negativa.'
        ]);

        $produto->update($dadosValidados);

        return redirect()->route('produtos.index')->with('sucesso', "Produto atualizado com sucesso!");
    }

    public function destroy(Produto $produto)
    {
        $produto->delete();

        return redirect()->route('produtos.index')->with('sucesso', 'Produto excluído com sucesso!');
    }
}
