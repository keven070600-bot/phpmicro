<?php

declare(strict_types=1);

/**
 * Funções auxiliares globais do PhpMicro.
 *
 * Estas funções são opcionais mas deixam o código de rotas
 * mais limpo e expressivo.
 */

use PhpMicro\Application;

/**
 * Retorna a instância global da aplicação.
 * Útil em helpers e em templates de view.
 */
function app(): Application
{
    return $GLOBALS['__phpmicro_app'];
}

/**
 * Atalho para renderizar uma view.
 * Equivale a $app->view($template, $data).
 */
function view(string $template, array $data = []): \PhpMicro\Response
{
    return app()->view($template, $data);
}

/**
 * Atalho para retornar uma resposta JSON.
 * Equivale a $app->json($data, $status).
 */
function json(mixed $data, int $status = 200): \PhpMicro\Response
{
    return app()->json($data, $status);
}

/**
 * Lê uma variável de configuração.
 * Equivale a $app->config($key, $default).
 */
function config(string $key, mixed $default = null): mixed
{
    return app()->config($key, $default);
}

/**
 * Escapa HTML para exibição segura em templates.
 * Atalho para htmlspecialchars().
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
