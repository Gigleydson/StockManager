<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — StockManager</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="login-page">

    <div class="login-card">
        <div class="login-header">
            <div class="login-brand">Stock<span>Manager</span></div>
            <p class="login-subtitle">Acesse o painel de gerenciamento de estoque</p>
        </div>

        <!-- ÁREA PARA EXIBIR ERROS DE LOGIN ($errors) -->
        @if ($errors->any())
            <div class="error-box">
                <ul>
                    @foreach ($errors->all() as $erro)
                        <li>{{ $erro }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Aponte o action para route('login.post') -->
        <form action="{{ route('login.post') }}" method="POST">
            @csrf 

            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}">
            </div>

            <div class="form-group">
                <label for="password">Senha</label>
                <input type="password" id="password" name="password" class="form-control">
            </div>

            <button type="submit" class="btn-login">
                Entrar no Sistema
            </button>
        </form>
    </div>

</body>
</html>
