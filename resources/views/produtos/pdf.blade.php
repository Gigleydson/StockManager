<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Estoque — StockManager</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #1e293b;
            margin: 0;
            padding: 20px;
        }
        .header {
            border-bottom: 2px solid #4f46e5;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 20px;
            color: #0f172a;
        }
        .header p {
            margin: 4px 0 0;
            color: #64748b;
            font-size: 11px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th {
            background-color: #f1f5f9;
            color: #334155;
            text-align: left;
            padding: 10px 8px;
            font-size: 9px;
            text-transform: uppercase;
            border-bottom: 1px solid #cbd5e1;
        }
        td {
            padding: 9px 6px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 10px;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .summary {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 12px 15px;
            text-align: right;
            font-size: 13px;
        }
        .summary strong {
            color: #059669;
            font-size: 15px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>StockManager — Relatório de Inventário</h1>
        <p>
            Emitido em {{ now()->format('d/m/Y \à\s H:i') }} por {{ Auth::user()->name }}
            @if ($busca)
                | Filtro aplicado: "{{ $busca }}"
            @endif
        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Produto</th>
                <th>Categoria</th>
                <th class="text-right">Preço Unit.</th>
                <th class="text-center">Estoque</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($produtos as $produto)
                <tr>
                    <td>{{ $produto->id }}</td>
                    <td>{{ $produto->nome }}</td>
                    <td>{{ $produto->categoria?->nome ?? 'Sem categoria' }}</td>
                    <td class="text-right">R$ {{ number_format($produto->preco, 2, ',', '.') }}</td>
                    <td class="text-center">{{ $produto->estoque }} un.</td>
                    <td class="text-right">R$ {{ number_format($produto->preco * $produto->estoque, 2, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Nenhum produto encontrado para este relatório.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary">
        Total de Unidades: <strong>{{ $produtos->sum('estoque') }} un.</strong> &nbsp;|&nbsp;
        Valor Patrimonial Filtrado: <strong>R$ {{ number_format($valorTotal, 2, ',', '.') }}</strong>
    </div>

</body>
</html>
