# 🚀 PhpMicro

Um microframework PHP minimalista, criado do zero com foco em simplicidade, clareza e boas práticas.

## ✨ Funcionalidades

- ⚡ Roteamento HTTP (GET, POST, PUT, DELETE)
- 🧩 Injeção de Dependência (Service Container)
- 🔒 Middleware (autenticação, CORS, etc.)
- 📄 Renderização de Views (templates simples)
- 🌍 Variáveis de Ambiente (.env)
- 🛡️ Tratamento de Erros e Exceções

## 📁 Estrutura

```
microframework/
├── public/
│   └── index.php          # Ponto de entrada
├── src/
│   ├── Application.php    # Núcleo da aplicação
│   ├── Router.php         # Roteador HTTP
│   ├── Request.php        # Requisição HTTP
│   ├── Response.php       # Resposta HTTP
│   ├── Container.php      # Service Container (DI)
│   ├── Middleware/
│   │   ├── MiddlewareInterface.php
│   │   └── CorsMiddleware.php
│   ├── View/
│   │   └── View.php       # Renderizador de templates
│   └── Exceptions/
│       └── HttpException.php
├── routes/
│   └── web.php            # Definição de rotas
├── views/
│   ├── layout.php
│   └── home.php
├── config/
│   └── app.php
├── .env.example
├── composer.json
└── README.md
```

## 🚀 Início Rápido

```bash
# 1. Clone o repositório
git clone https://github.com/seu-usuario/phpmicro.git
cd phpmicro

# 2. Instale dependências
composer install

# 3. Configure o ambiente
cp .env.example .env

# 4. Inicie o servidor
php -S localhost:8000 -t public
```

## 📌 Exemplo de Uso

```php
// routes/web.php
$app->get('/', function() {
    return view('home', ['title' => 'Bem-vindo!']);
});

$app->get('/usuarios/{id}', function(int $id) {
    return json(['id' => $id, 'nome' => 'João']);
});

$app->post('/usuarios', function(Request $request) {
    $data = $request->body();
    return json($data, 201);
});
```

## 📜 Licença

MIT — feito com ❤️ para aprendizado.
