<?php

declare(strict_types=1);

/**
 * Definição de rotas da aplicação.
 *
 * A variável $app está disponível neste arquivo
 * pois é carregado via require no public/index.php.
 *
 * @var \PhpMicro\Application $app
 */

use PhpMicro\Request;
use PhpMicro\Response;

// -----------------------------------------------------------------------
// Rotas Web (HTML)
// -----------------------------------------------------------------------

/** Página inicial */
$app->get('/', function () use ($app): Response {
    return $app->view('home', [
        'title'   => 'PhpMicro',
        'message' => 'Bem-vindo ao PhpMicro!',
    ]);
});

// -----------------------------------------------------------------------
// Rotas de API (JSON)
// -----------------------------------------------------------------------

/** Lista de usuários fictícios */
$app->get('/api/usuarios', function () use ($app): Response {
    $usuarios = [
        ['id' => 1, 'nome' => 'Ana Silva',   'email' => 'ana@exemplo.com'],
        ['id' => 2, 'nome' => 'Bruno Costa', 'email' => 'bruno@exemplo.com'],
        ['id' => 3, 'nome' => 'Carla Lima',  'email' => 'carla@exemplo.com'],
    ];

    return $app->json(['data' => $usuarios, 'total' => count($usuarios)]);
});

/** Busca usuário por ID */
$app->get('/api/usuarios/{id}', function (int $id) use ($app): Response {
    $usuarios = [
        1 => ['id' => 1, 'nome' => 'Ana Silva',   'email' => 'ana@exemplo.com'],
        2 => ['id' => 2, 'nome' => 'Bruno Costa', 'email' => 'bruno@exemplo.com'],
    ];

    if (!isset($usuarios[$id])) {
        return $app->json(['error' => "Usuário $id não encontrado"], 404);
    }

    return $app->json(['data' => $usuarios[$id]]);
});

/** Cria novo usuário (simulado) */
$app->post('/api/usuarios', function (Request $request) use ($app): Response {
    $body = $request->body();

    if (empty($body['nome']) || empty($body['email'])) {
        return $app->json(['error' => 'Campos nome e email são obrigatórios'], 422);
    }

    $novoUsuario = [
        'id'    => rand(100, 999),
        'nome'  => $body['nome'],
        'email' => $body['email'],
    ];

    return $app->json(['data' => $novoUsuario, 'message' => 'Usuário criado com sucesso'], 201);
});

/** Remove usuário por ID (simulado) */
$app->delete('/api/usuarios/{id}', function (int $id) use ($app): Response {
    return $app->json(['message' => "Usuário $id removido com sucesso"]);
});

/** Rota de health check — útil para monitoramento */
$app->get('/api/health', function () use ($app): Response {
    return $app->json([
        'status'  => 'ok',
        'app'     => $app->config('name', 'PhpMicro'),
        'version' => '1.0.0',
        'time'    => date('c'),
    ]);
});
