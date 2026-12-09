# 📦 StockManager — Sistema de Gestão de Catálogo e Estoque

Sistema web para gerenciamento de produtos, controle de inventário e valoração patrimonial, desenvolvido com **Laravel**, **MySQL** e **Tailwind CSS**.

---

## 🚀 Funcionalidades Implementadas

- **Autenticação e Segurança:**
  - Sistema de login e logout com gerenciamento de sessão e proteção contra *Session Fixation* (`Auth::attempt`, `session()->regenerate()`).
  - Proteção de rotas via Middlewares (`auth`, `guest` e middleware customizado `IsAdmin` para controle de acesso baseado em perfil).
  - Criptografia de senhas com Bcrypt (`Hash::make`) e inicialização segura do administrador via *Database Seeder* + variáveis de ambiente.
- **Gestão de Produtos (CRUD Completo):**
  - Cadastro, listagem, edição e exclusão de itens com *Route Model Binding*.
  - Validação de dados no Back-end com mensagens traduzidas (`pt_BR`) e sanitização automática de valores monetários (formato brasileiro `R$ 1.499,90` para decimal no banco).
  - Modal de confirmação antes da exclusão definitiva de registros.
- **Dashboard e Consulta:**
  - Indicadores em tempo real (KPIs) calculados diretamente no banco via Eloquent (`count`, `sum` e `selectRaw` para valor patrimonial total).
  - Busca dinâmica por nome ou preço unitário com preservação de parâmetros na URL (`withQueryString`).
  - Paginação customizada e responsiva.
  - Alertas visuais automáticos para produtos com estoque baixo (`< 5` unidades).

---

## 🛠️ Tecnologias Utilizadas

- **Back-end:** PHP 8.x, Laravel 12
- **Banco de Dados:** MySQL (Migrations, Seeders e Eloquent ORM)
- **Front-end:** Blade Templates, Tailwind CSS v4 (`@apply` com arquitetura *Mobile First*), Vite e JavaScript Vanilla

---

## ⚙️ Como Executar o Projeto Localmente

### Pré-requisitos
- PHP 8.2+
- Composer
- Node.js & NPM
- MySQL

### Passo a passo

1. **Clone o repositório:**
   ```bash
   git clone https://github.com/Gigleydson
   cd stock-manager
   ```

2. **Instale as dependências do PHP e do Front-end:**
   ```bash
   composer install
   npm install
   ```

3. **Configure o arquivo de ambiente:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure o banco de dados e o administrador inicial no `.env`:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=stock_manager
   DB_USERNAME=root
   DB_PASSWORD=

   ADMIN_EMAIL=admin@stockmanager.com
   ADMIN_PASSWORD=sua_senha_segura
   ```

5. **Execute as Migrations e o Seeder:**
   ```bash
   php artisan migrate --seed
   ```

6. **Inicie os servidores de desenvolvimento:**
   ```bash
   # Terminal 1 (Vite / Tailwind)
   npm run dev

   # Terminal 2 (Servidor Laravel)
   php artisan serve
   ```

Acesse `http://127.0.0.1:8000` no navegador.


## Comandos Importantes

- **Rodar o servidor:**
   ```bash
   php artisan serve
   ```

- **Criar banco**
   ```bash
   php artisan migrate
   ```

- **Recriar as tabelas do banco**
   ```bash
   php artisan migrate:fresh
   ```

- **Adicionar uma nova coluna a tabela desejada**
   ```bash
   php artisan make:migration add_nome_coluna_to_users_table --table=nome_tabela
   
   # Ex real
   php artisan make:migration add_is_admin_to_users_table --table=users
   ```

- **Limpe o cache de configuração do arquivo config/app.php para aplicar a mudança imediatamente**
   ```bash
   php artisan config:clear
   ```

- **Baixar pacote de tradução para português brasileiro**
   ```bash
   composer require laravel-lang/common --dev
   ```

- **Adicionar o pacote ao projeto**
   ```bash
   php artisan lang:add pt_BR
   ```

- **Para puxar o arquivo da paginação e poder fazer modificações**
   ```bash
   php artisan vendor:publish --tag=laravel-pagination
   ```

- **Comando para registrar os dados de login na tabela users**
   ```bash
   php artisan db:seed
   ```





