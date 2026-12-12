<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Produto — StockManager</title>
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
            <h1 style="font-size: 1.4rem; color: #0f172a; margin-bottom: 6px;">Cadastrar Novo Produto</h1>
            <p style="color: #64748b; font-size: 0.875rem; margin-bottom: 24px;">Preencha os dados abaixo para adicionar ao estoque.</p>

            @if ($errors->any())
                <div class="error-box">
                    <ul>
                        @foreach ($errors->all() as $erro)
                            <li>{{ $erro }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('produtos.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="nome">Nome do Produto</label>
                    <input type="text" id="nome" name="nome" value="{{ old('nome') }}" class="form-control" placeholder="Ex: Teclado Mecânico RGB">
                </div>

                <div class="form-group">
                    <label for="categoria_id">Categoria</label>
                    <select id="categoria_id" name="categoria_id" class="form-control">
                        <option value="">Sem categoria</option>
                        @foreach ($categorias as $categoria)
                            <option value="{{ $categoria->id }}" {{ old('categoria_id') == $categoria->id ? 'selected' : '' }}>
                                {{ $categoria->nome }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="preco">Preço Unitário (R$)</label>
                    <input type="text" id="preco" name="preco" value="{{ old('preco') }}" class="form-control" placeholder="Ex: 1.350,90">
                </div>

                <div class="form-group">
                    <label for="estoque">Quantidade em Estoque</label>
                    <input type="number" id="estoque" name="estoque" value="{{ old('estoque') }}" class="form-control" placeholder="Ex: 15">
                </div>

                <div class="form-actions">
                    <a href="{{ route('produtos.index') }}" class="btn-secondary">Cancelar</a>
                    <button type="submit" class="btn-primary" style="border: none; cursor: pointer;">Salvar Produto</button>
                </div>
            </form>
        </div>
    </main>

</body>
</html>