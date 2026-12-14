<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel de Estoque — StockManager</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
</head>
<body>

    <nav class="navbar">
        <div class="navbar-container">
            <div class="brand"><a href="{{ route('produtos.index') }}">Stock<span>Manager</span></a></div>
            
            <!-- Área Autenticada: só aparece porque a rota está protegida por middleware('auth') -->
            <div class="navbar-user">
                <span class="user-greeting">
                    Olá, <strong>{{ Auth::user()->name }}</strong>
                </span>

                @if (Auth::user()->is_admin)
                    <a href="{{ route('usuarios.index') }}" class="btn-user">Usuários</a>
                @endif

                <!-- Logout no Laravel é sempre via POST com csrf por segurança -->
                <form action="{{ route('logout') }}" method="POST" class="form-logout">
                    @csrf
                    <button type="submit" class="btn-logout">Sair</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="container">
        <div class="page-header">
            <div>
                <h1>Catálogo de Produtos</h1>
                <p>Visão geral dos itens cadastrados, preços unitários e valoração de estoque.</p>
            </div>

            <div class="header-actions">
                <a href="{{ route('produtos.exportar.csv', ['busca' => request('busca')]) }}" class="btn-export">
                    Exportar CSV
                </a>
                <a href="{{ route('produtos.exportar.pdf', ['busca' => request('busca')]) }}" target="_blank" class="btn-pdf">
                    Exportar PDF
                </a>
                <a href="{{ route('produtos.create') }}" class="btn-primary">+ Novo Produto</a>
            </div>
        </div>

        @if (session('sucesso'))
            <div class="session-sucsess">
                {{session('sucesso')}}
            </div>
        @endif

        <div class="kpi-grid">
            <div class="kpi-card">
                <div class="kpi-title">Total de Produtos</div>
                <div class="kpi-value">{{ $totalProdutos }} itens</div>
            </div>
            <div class="kpi-card">
                <div class="kpi-title">Unidades em Estoque</div>
                <div class="kpi-value">{{ $totalUnidades }} un.</div>
            </div>
            <div class="kpi-card">
                <div class="kpi-title">Valor Patrimonial</div>
                <div class="kpi-value money">R$ {{ number_format($valorPatrimonial, 2, ',', '.') }}</div>
            </div>
        </div>

        <!-- Barra de Busca -->
        <form action="{{ route('produtos.index') }}" method="GET" class="search-bar">
            <input type="text" name="busca" class="search-input" placeholder="Buscar produto pelo nome" 
                value="{{ request('busca') }}">

            <button type="submit" class="btn-search">Buscar</button>
            
            @if (request('busca'))
                <a href="{{ route('produtos.index') }}" class="btn-clear">Limpar</a>
            @endif
        </form>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Produto</th>
                        <th>Categoria</th>
                        <th>Preço Unitário</th>
                        <th>Estoque</th>
                        <th class="text-right">Subtotal</th>
                        <th class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($produtos as $produto)
                        <tr>
                            <td class="text-muted">{{ $produto->id }}</td>
                            <td class="font-bold">{{ $produto->nome }}</td>
                            <td class="{{ $produto->categoria ? '' : 'text-muted' }}">
                                {{ $produto->categoria?->nome ?? 'Sem categoria' }}
                            </td>
                            <td class="text-green">R$ {{ number_format($produto->preco, 2, ',', '.') }}</td>
                            <td>
                                <span class="badge-stock {{ $produto->estoque < 5 ? 'low' : '' }}">
                                    {{ $produto->estoque }} un.
                                </span>
                            </td>
                            <td class="text-right font-bold">
                                R$ {{ number_format(($produto->preco * $produto->estoque), 2, ',', '.') }}
                            </td>
                            <td class="actions text-center">
                                <a href="{{ route('produtos.edit', $produto) }}"  class="btn-action btn-edit">Editar</a>
                                <button type="button" class="btn-action btn-delete" 
                                    onclick="abrirModal('{{ route('produtos.destroy', $produto) }}', '{{ $produto->nome }}')">
                                    Excluir
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="table-empty">
                                Nenhum produto encontrado.
                            </td>
                        </tr>
                    @endforelse

                    <!-- Modal de Exclusão -->
                    <div id="deleteModal" class="modal-overlay">
                        <div class="modal-box">
                            <h3 class="modal-title">Confirmar Exclusão</h3>
                            <p class="modal-text">
                                Tem certeza que deseja excluir <strong id="modalItemName" class="modal-item-name"></strong>? 
                                <br>Essa ação não poderá ser desfeita.
                            </p>
                            <div class="modal-actions">
                                <button type="button" onclick="fecharModal()" class="btn-modal-cancel">
                                    Cancelar
                                </button>
                                <form id="deleteForm" action="" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger">Sim, Excluir</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </tbody>
            </table>
        </div>

        <!-- Paginação -->
        <div class="pagination-wrapper">
           {{ $produtos->onEachSide(0)->links() }}
        </div>
    </main>

</body>
</html>
