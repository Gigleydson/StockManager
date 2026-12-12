<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Produto — StockManager</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <nav class="navbar">
        <div class="navbar-container">
            <div class="brand">Stock<span>Manager</span></div>
            <a href="{{ route('produtos.index') }}" class="btn-nav">Voltar para Produtos</a>
        </div>
    </nav>

    <main class="container">
        <div class="form-card">
            <h1 style="font-size: 1.4rem; color: #0f172a; margin-bottom: 6px;">Editar Produto</h1>
            <p style="color: #64748b; font-size: 0.875rem; margin-bottom: 24px;">Atualize as informações do item selecionado.</p>

            @if ($errors->any())
                <div class="error-box">
                    <ul>
                        @foreach ($errors->all() as $erro)
                            <li>{{ $erro }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form action="{{ route('produtos.update', $produto) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="nome">Nome do Produto</label>
                    <input type="text" id="nome" name="nome" class="form-control" 
                    value="{{ old('nome', $produto->nome) }}">
                </div>

                <div class="form-group">
                    <label for="categoria_id">Categoria</label>
                    <select id="categoria_id" name="categoria_id" class="form-control">
                        <option value="">Sem categoria</option>
                        @foreach ($categorias as $categoria)
                            <option value="{{ $categoria->id }}" {{ old('categoria_id', $produto->categoria_id) == $categoria->id ? 'selected' : '' }}>
                                {{ $categoria->nome }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="preco">Preço Unitário (R$)</label>
                    <input type="text" id="preco" name="preco" class="form-control" 
                    value="{{ old('preco', number_format($produto->preco, 2, ',', '.')) }}">
                </div>

                <div class="form-group">
                    <label for="estoque">Quantidade em Estoque</label>
                    <input type="number" id="estoque" name="estoque" class="form-control" 
                    value="{{ old('estoque', $produto->estoque) }}">
                </div>

                <div class="form-actions">
                    <a href="{{ route('produtos.index') }}" class="btn-secondary">Cancelar</a>
                    <button type="submit" class="btn-primary" style="border: none; cursor: pointer;">Atualizar Produto</button>
                </div>
            </form>
        </div>
    </main>

</body>
</html>
