<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpParser\Node\Stmt\Foreach_;
use Symfony\Contracts\Service\Attribute\Required;

class ProdutoController extends Controller
{
    public function index(Request $request)
    {
        $busca = $request->input('busca');

        $produtos = Produto::with('categoria')
        -> when($busca, function ($query, $busca) {
            $buscaNumerica = str_replace(['.', ','], ['', '.'], $busca);

            return $query->where(function ($subQuery) use ($busca, $buscaNumerica) {
                $subQuery->where('nome', 'LIKE', "%{$busca}%")
                         ->orWhere('preco', 'LIKE', "%{$buscaNumerica}%")
                         ->orWhereHas('categoria', function ($catQuery) use ($busca) {
                            $catQuery->where('nome', 'LIKE', "%{$busca}%");
                         });

                // Faz a busca dos produtos sem categoria
                if (stripos('sem categoria', trim($busca)) !== false) {
                    $subQuery->orWhereNull('categoria_id');
                }
            });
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
        $categorias = Categoria::orderBy('nome')->get();
        return view('produtos.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        if ($request->filled('preco')) {
            $precoFormatado = str_replace(['.', ','], ['', '.'], $request->input('preco'));

            $request->merge(['preco' => $precoFormatado]);
        }

        $dadosValidados = $request->validate([
            'categoria_id' => ['nullable', 'exists:categorias,id'],
            'nome'      => ['required', 'string', 'min:3', 'max:150'],
            'preco'     => ['required', 'numeric', 'min:0.01'],
            'estoque'   => ['required', 'integer', 'min:0']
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
        $categorias = Categoria::orderBy('nome')->get();
        return view('produtos.edit', compact('produto', 'categorias'));
    }

    public function update(Request $request, Produto $produto)
    {
        if ($request->filled('preco')) {
            $precoFormatado = str_replace(['.', ','], ['', '.'], $request->input('preco'));

            $request->merge(['preco' => $precoFormatado]);
        }

        $dadosValidados = $request->validate([
            'categoria_id' => ['nullable', 'exists:categorias,id'],
            'nome'      => ['required', 'string', 'min:3', 'max:150'],
            'preco'     => ['required', 'numeric', 'min:0.01'],
            'estoque'   => ['required', 'integer', 'min:0'],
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

    public function exportarCsv(Request $request)
    {
        $nomeArquivo = 'relatorio-estoque-' . now()->format('d-m-Y-His') . '.csv';

        // Reaproveita o filtro de busca caso o usuário tenha filtrado a tabela antes de exportar!
        $busca = $request->input('busca');

        $produtos = Produto::with('categoria')
        -> when($busca, function ($query, $busca) {
            $buscaNumerica = str_replace(['.', ','], ['', '.'], $busca);

            return $query->where(function ($subQuery) use ($busca, $buscaNumerica) {
                $subQuery->where('nome', 'LIKE', "%{$busca}%")
                         ->orWhere('preco', 'LIKE', "%{$buscaNumerica}%")
                         ->orWhereHas('categoria', function ($catQuery) use ($busca) {
                            $catQuery->where('nome', 'LIKE', "%{$busca}%");
                         });

                // Faz a busca dos produtos sem categoria
                if (stripos('sem categoria', trim($busca)) !== false) {
                    $subQuery->orWhereNull('categoria_id');
                }
            });
        })
        ->orderBy('nome')
        ->get();

        return response()->streamDownload(function () use ($produtos) {
            $arquivo = fopen('php://output', 'w');

            // Adiciona BOM UTF-8 para o Excel reconhecer acentos (ç, ã, é)
            fprintf($arquivo, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // Cabeçalho das colunas
            fputcsv($arquivo, ['ID', 'Produto', 'Categoria', 'Preço Unitário (R$)', 'Estoque', 'Subtotal (R$)'], ';');

            // Linhas de dados
            foreach ($produtos as $produto) {
                fputcsv($arquivo, [
                    $produto->id,
                    $produto->nome,
                    $produto->categoria?->nome ?? 'Sem categoria',
                    number_format($produto->preco, 2, ',', '.'),
                    $produto->estoque,
                    number_format($produto->preco * $produto->estoque, 2, ',', '.'),
                ], ';');
            }

            fclose($arquivo);
            
        }, $nomeArquivo, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportarPdf(Request $request)
    {
        $busca = $request->input('busca');

        $produtos = Produto::with('categoria')
            ->when($busca, function ($query, $busca) {
                $buscaNumerica = str_replace(['.', ','], ['', '.'], $busca);

                return $query->where(function ($subQuery) use ($busca, $buscaNumerica) {
                    $subQuery->where('nome', 'LIKE', "%{$busca}%")
                            ->orWhere('preco', 'LIKE', "%{$buscaNumerica}%")
                            ->orWhereHas('categoria', function ($catQuery) use ($busca) {
                                $catQuery->where('nome', 'LIKE', "%{$busca}%");
                            });

                    if (stripos('sem categoria', trim($busca)) !== false) {
                        $subQuery->orWhereNull('categoria_id');
                    }
                });
            })
            ->orderBy('nome')
            ->get();

        $valorTotal = $produtos->sum(fn ($produto) => $produto->preco * $produto->estoque);

        $pdf = Pdf::loadView('produtos.pdf', compact('produtos', 'busca', 'valorTotal'));

        return $pdf->stream('relatorio-estoque-' . now()->format('d-m-Y') . '.pdf');
    }
}
