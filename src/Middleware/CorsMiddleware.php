<?php

declare(strict_types=1);

namespace PhpMicro\Middleware;

use PhpMicro\Request;
use PhpMicro\Response;

/**
 * Middleware CORS — Cross-Origin Resource Sharing.
 *
 * Adiciona os headers necessários para permitir requisições
 * de origens diferentes (ex: frontend em outro domínio).
 *
 * Responde automaticamente a requisições preflight (OPTIONS).
 */
class CorsMiddleware implements MiddlewareInterface
{
    public function __construct(
        private readonly string $allowedOrigins = '*',
        private readonly string $allowedMethods = 'GET, POST, PUT, DELETE, OPTIONS',
        private readonly string $allowedHeaders = 'Content-Type, Authorization, X-Requested-With'
    ) {}

    public function handle(Request $request, Response $response, callable $next): Response
    {
        $response
            ->header('Access-Control-Allow-Origin', $this->allowedOrigins)
            ->header('Access-Control-Allow-Methods', $this->allowedMethods)
            ->header('Access-Control-Allow-Headers', $this->allowedHeaders);

        // Requisição preflight do browser — responde imediatamente com 204
        if ($request->method() === 'OPTIONS') {
            return $response->status(204);
        }

        return $next($request, $response);
    }
}
