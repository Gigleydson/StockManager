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
- **Gestão de Categorias e Usuários (Controle de Acesso):**
  - Relacionamento 1:N (`Categoria` e `Produto`) com chaves estrangeiras, *Eager Loading* (`with()`) para prevenção de consultas 
  N+1 e contagem dinâmica (`withCount()`).
  - Busca relacional unificada (`orWhereHas` e `orWhereNull`) permitindo filtrar por nome, preço, categoria ou itens sem categoria.
  - CRUD completo de Categorias e Usuários restrito a administradores via middleware customizado (`IsAdmin`).
- **Relatórios e Exportação:**
  - Exportação de inventário em **CSV** (compatível com Excel via `StreamedResponse` e BOM UTF-8).
  - Geração de relatórios formatados em **PDF** com totalizadores patrimoniais (`barryvdh/laravel-dompdf`).
- **API RESTful (JSON):**
  - Autenticação *stateless* via **Bearer Token** com **Laravel Sanctum** (`POST /api/login` e `POST /api/logout`).
  - Padronização de respostas JSON com **API Resources** (`ProdutoResource`) e rotas semânticas (`Route::apiResource`).

---

## 🛠️ Tecnologias Utilizadas

- **Back-end:** PHP 8.2+, Laravel 12, Laravel Sanctum (API Tokens), DomPDF
- **Banco de Dados:** MySQL (Migrations, Seeders e Eloquent ORM)
- **Front-end:** Blade Templates, Tailwind CSS v4 (`@apply` com arquitetura *Mobile First*), Vite e JavaScript Vanilla

---

## 🔌 Endpoints da API RESTful

Todas as rotas possuem o prefixo `/api` e exigem o cabeçalho `Accept: application/json`. Rotas protegidas exigem `Authorization: Bearer {seu_token}`.

| Método | Endpoint | Autenticação | Descrição |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/login` | Pública | Autentica o usuário e retorna o Bearer Token |
| `POST` | `/api/logout` | Token | Revoga o token da sessão atual |
| `GET` | `/api/produtos` | Token | Lista produtos paginados (`ProdutoResource`) |
| `POST` | `/api/produtos` | Token | Cadastra um novo produto (`201 Created`) |
| `GET` | `/api/produtos/{id}` | Token | Exibe os detalhes de um produto específico |
| `PUT` | `/api/produtos/{id}` | Token | Atualiza os dados de um produto |
| `DELETE` | `/api/produtos/{id}` | Token | Remove um produto do estoque |
| `GET` | `/api/categorias` | Token | Lista as categorias disponíveis |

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