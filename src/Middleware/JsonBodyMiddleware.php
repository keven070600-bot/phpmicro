<?php

declare(strict_types=1);

namespace PhpMicro\Middleware;

use PhpMicro\Request;
use PhpMicro\Response;

/**
 * Middleware que valida o corpo JSON de requisições POST/PUT.
 *
 * Rejeita com 400 Bad Request se o Content-Type for JSON
 * mas o corpo for inválido.
 */
class JsonBodyMiddleware implements MiddlewareInterface
{
    public function handle(Request $request, Response $response, callable $next): Response
    {
        $contentType = $request->header('Content-Type') ?? '';

        if (
            str_contains($contentType, 'application/json')
            && in_array($request->method(), ['POST', 'PUT', 'PATCH'])
        ) {
            $body = $request->body();
            if ($body === null) {
                return $response->json(['error' => 'JSON inválido no corpo da requisição'], 400);
            }
        }

        return $next($request, $response);
    }
}
