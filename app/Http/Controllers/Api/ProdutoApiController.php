<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProdutoResource;
use App\Models\Produto;
use Illuminate\Http\Request;

class ProdutoApiController extends Controller
{
    public function index(Request $request)
    {
        $busca = $request->input('busca');

        $produtos = Produto::with('categoria')
            ->when($busca, fn ($q) => $q->where('nome', 'LIKE', "%{$busca}%"))
            ->orderBy('id', 'desc')
            ->paginate(10);

        return ProdutoResource::collection($produtos);
    }

    public function show(Produto $produto)
    {
        $produto->load('categoria');
        return new ProdutoResource($produto);
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'categoria_id' => ['nullable', 'exists:categorias,id'],
            'nome' => ['required', 'string', 'min:3', 'max:150'],
            'preco' => ['required', 'numeric', 'min:0.01'],
            'estoque' => ['required', 'integer', 'min:0']
        ]);

        $produto = Produto::create($dados);
        $produto->load('categoria');

        return (new ProdutoResource($produto))
            ->response()
            ->setStatusCode(201);
    }

    public function update(Request $request, Produto $produto)
    {
        $dados = $request->validate([
            'categoria_id' => ['nullable', 'exists:categorias,id'],
            'nome' => ['required', 'string', 'min:3', 'max:150'],
            'preco' => ['required', 'numeric', 'min:0.01'],
            'estoque' => ['required', 'integer', 'min:0']
        ]);

        $produto->update($dados);
        $produto->load('categoria');

        return new ProdutoResource($produto);
    }

    public function destroy(Produto $produto)
    {
        $produto->delete();

        return response()->json(
            ['mensagem' => 'Produto removido com sucesso.'], 200);
    }
}
