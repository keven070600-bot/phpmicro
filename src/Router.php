<?php

declare(strict_types=1);

namespace PhpMicro;

use PhpMicro\Exceptions\HttpException;

/**
 * Roteador HTTP do microframework.
 *
 * Suporta rotas estáticas e dinâmicas (com parâmetros {id}).
 * Exemplo:
 *   $router->get('/usuarios/{id}', fn(int $id) => ...);
 *   $router->post('/usuarios', fn(Request $req) => ...);
 */
class Router
{
    /** @var array<string, array<array{pattern: string, callback: callable}>> */
    private array $routes = [];

    /** Registra uma rota GET */
    public function get(string $path, callable $callback): void
    {
        $this->addRoute('GET', $path, $callback);
    }

    /** Registra uma rota POST */
    public function post(string $path, callable $callback): void
    {
        $this->addRoute('POST', $path, $callback);
    }

    /** Registra uma rota PUT */
    public function put(string $path, callable $callback): void
    {
        $this->addRoute('PUT', $path, $callback);
    }

    /** Registra uma rota DELETE */
    public function delete(string $path, callable $callback): void
    {
        $this->addRoute('DELETE', $path, $callback);
    }

    /**
     * Resolve a requisição e executa o callback da rota correspondente.
     *
     * @throws HttpException 404 se nenhuma rota corresponder
     * @throws HttpException 405 se o método não for permitido para o path
     */
    public function resolve(Request $request): mixed
    {
        $method = $request->method();
        $path   = $request->path();

        // Verifica se o path existe em algum método (para 405)
        $pathFound = false;

        foreach ($this->routes as $routeMethod => $routes) {
            foreach ($routes as ['pattern' => $pattern, 'callback' => $callback, 'params' => $paramNames]) {
                if (!preg_match($pattern, $path, $matches)) {
                    continue;
                }

                $pathFound = true;

                if ($routeMethod !== $method) {
                    continue;
                }

                // Extrai valores dos parâmetros dinâmicos {id}, {slug}...
                $params = [];
                foreach ($paramNames as $name) {
                    $params[$name] = $matches[$name] ?? null;
                }

                return $this->callRoute($callback, $request, $params);
            }
        }

        if ($pathFound) {
            throw new HttpException(405, "Método '$method' não permitido para '$path'");
        }

        throw new HttpException(404, "Rota '$path' não encontrada");
    }

    /** Chama o callback da rota injetando Request e parâmetros dinamicamente */
    private function callRoute(callable $callback, Request $request, array $params): mixed
    {
        $reflection = new \ReflectionFunction($callback);
        $args       = [];

        foreach ($reflection->getParameters() as $param) {
            $type = $param->getType()?->getName();
            $name = $param->getName();

            if ($type === Request::class || $type === 'PhpMicro\\Request') {
                $args[] = $request;
            } elseif (isset($params[$name])) {
                // Converte para o tipo correto (int, string...)
                $args[] = match ($type) {
                    'int'   => (int) $params[$name],
                    'float' => (float) $params[$name],
                    default => $params[$name],
                };
            } elseif ($param->isDefaultValueAvailable()) {
                $args[] = $param->getDefaultValue();
            } else {
                $args[] = null;
            }
        }

        return $callback(...$args);
    }

    private function addRoute(string $method, string $path, callable $callback): void
    {
        // Converte {param} em grupo nomeado de regex: (?P<param>[^/]+)
        $paramNames = [];
        $pattern    = preg_replace_callback('/\{(\w+)\}/', function ($m) use (&$paramNames) {
            $paramNames[] = $m[1];
            return '(?P<' . $m[1] . '>[^/]+)';
        }, $path);

        $pattern = '#^' . $pattern . '$#';

        $this->routes[$method][] = [
            'pattern'  => $pattern,
            'callback' => $callback,
            'params'   => $paramNames,
        ];
    }
}
