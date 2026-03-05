<?php

declare(strict_types=1);

namespace PhpMicro\Middleware;

use PhpMicro\Request;
use PhpMicro\Response;

/**
 * Interface que todos os middlewares devem implementar.
 *
 * Um middleware intercepta a requisição antes do handler da rota.
 * Pode modificar a requisição, bloquear acesso ou adicionar headers.
 *
 * O parâmetro $next é o próximo middleware (ou o handler final).
 */
interface MiddlewareInterface
{
    public function handle(Request $request, Response $response, callable $next): Response;
}
