<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Usuários — StockManager</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <nav class="navbar">
        <div class="navbar-container">
            <div class="brand">Stock<span>Manager</span></div>

            <div class="navbar-user">
                <span class="user-greeting">
                    Olá, <strong>{{ Auth::user()->name }}</strong>
                </span>

                <a href="{{ route('produtos.index') }}" class="btn-user">Produtos</a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="btn-logout">Sair</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="container">
        <div class="page-header">
            <div>
                <h1>Equipe e Acessos</h1>
                <p>Gerencie os administradores e operadores com acesso ao sistema.</p>
            </div>
            
            <a href="{{ route('usuarios.create') }}" class="btn-primary">+ Novo Usuário</a>
        </div>

        @if (session('sucesso'))
            <div class="session-sucsess">
                {{ session('sucesso') }}
            </div>
        @endif

        <!-- Barra de Busca -->
        <form action="{{ route('usuarios.index') }}" method="GET" class="search-bar">
            <input type="text" name="busca" class="search-input" placeholder="Buscar usuário pelo nome" 
                value="{{ request('busca') }}">

            <button type="submit" class="btn-search">Buscar</button>
            
            @if (request('busca'))
                <a href="{{ route('usuarios.index') }}" class="btn-clear">Limpar</a>
            @endif
        </form>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Perfil</th>
                        <th class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($usuarios as $user)
                        <tr>
                            <td class="text-muted">{{ $user->id }}</td>
                            <td class="font-bold">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if ($user->is_admin)
                                    <span class="badge-stock">Administrador</span>
                                @else
                                    <span class="badge-stock low">Operador</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="actions">
                                    <a href="{{ route('usuarios.edit', $user) }}"  class="btn-action btn-edit">Editar</a>
                        
                                    @if (Auth::id() !== $user->id)
                                        <button type="button" class="btn-action btn-delete" 
                                            onclick="abrirModal('{{ route('usuarios.destroy', $user) }}', '{{ $user->name }}')">
                                            Excluir
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach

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
           {{ $usuarios->onEachSide(0)->links() }}
        </div>

    </main>

</body>
</html>
