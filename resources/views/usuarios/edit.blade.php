<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuário — StockManager</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <nav class="navbar">
        <div class="navbar-container">
            <div class="brand">Stock<span>Manager</span></div>
            <a href="{{ route('usuarios.index') }}" class="btn-nav">Voltar para Usuários</a>
        </div>
    </nav>

    <main class="container">
        <div class="form-card">
            <h1 class="modal-title">Editar Usuário</h1>
            <p class="modal-text">Atualize as informações do usuário.</p>

            @if ($errors->any())
                <div class="error-box">
                    <ul>
                        @foreach ($errors->all() as $erro)
                            <li>{{ $erro }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('usuarios.update', $user) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label for="name">Nome Completo</label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="Ex: João Silva" 
                        value="{{ old('name', $user->name) }}">
                </div>

                <div class="form-group">
                    <label for="email">E-mail de Acesso</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="joao@stockmanager.com" 
                        value="{{ old('email', $user->email) }}">
                </div>

                <div class="form-group">
                    <label for="password">Senha Inicial</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Mínimo 8 caracteres">
                </div>

                <div class="form-group">
                    <label for="is_admin">Nível de Acesso</label>
                    <select id="is_admin" name="is_admin" class="form-control">
                        <option value="" disabled {{ old('is_admin') === null ? 'selected' : '' }}>Escolha uma opção</option>
                        <option value="0" {{ old('is_admin', (int)$user->is_admin) === 0 ? 'selected' : '' }}>
                            Operador (Apenas Produtos)
                        </option>
                        <option value="1" {{ old('is_admin', (int)$user->is_admin) === 1 ? 'selected' : '' }}>
                            Administrador (Acesso Total)
                        </option>
                    </select>
                </div>

                <div class="form-actions">
                    <a href="{{ route('usuarios.index') }}" class="btn-secondary">Cancelar</a>
                    <button type="submit" class="btn-primary">Atualizar Usuário</button>
                </div>
            </form>
        </div>
    </main>

</body>
</html>
