<?php

declare(strict_types=1);

namespace PhpMicro;

use PhpMicro\Exceptions\HttpException;
use PhpMicro\Middleware\MiddlewareInterface;
use PhpMicro\View\View;

/**
 * Núcleo do microframework PhpMicro.
 *
 * Orquestra: roteador, container, middlewares, views e tratamento de erros.
 *
 * Uso básico:
 *   $app = new Application(__DIR__);
 *   $app->get('/', fn() => $app->view('home'));
 *   $app->run();
 */
class Application
{
    private Router    $router;
    private Container $container;
    private View      $view;
    private array     $middlewares = [];
    private array     $config      = [];

    public function __construct(private readonly string $basePath)
    {
        $this->router    = new Router();
        $this->container = new Container();
        $this->view      = new View($basePath . '/views');

        $this->loadEnv();
        $this->loadConfig();
        $this->registerCoreBindings();
    }

    // -------------------------------------------------------------------------
    // Registro de rotas (delegação ao Router)
    // -------------------------------------------------------------------------

    public function get(string $path, callable $callback): void
    {
        $this->router->get($path, $callback);
    }

    public function post(string $path, callable $callback): void
    {
        $this->router->post($path, $callback);
    }

    public function put(string $path, callable $callback): void
    {
        $this->router->put($path, $callback);
    }

    public function delete(string $path, callable $callback): void
    {
        $this->router->delete($path, $callback);
    }

    // -------------------------------------------------------------------------
    // Middlewares
    // -------------------------------------------------------------------------

    /** Registra um middleware global (executado em todas as requisições) */
    public function use(MiddlewareInterface $middleware): void
    {
        $this->middlewares[] = $middleware;
    }

    // -------------------------------------------------------------------------
    // Helpers de resposta
    // -------------------------------------------------------------------------

    /** Retorna uma Response com conteúdo HTML de uma view */
    public function view(string $template, array $data = []): Response
    {
        $html = $this->view->render($template, $data);
        return (new Response())->html($html);
    }

    /** Retorna uma Response JSON */
    public function json(mixed $data, int $status = 200): Response
    {
        return (new Response())->json($data, $status);
    }

    // -------------------------------------------------------------------------
    // Container
    // -------------------------------------------------------------------------

    public function bind(string $abstract, callable $factory): void
    {
        $this->container->bind($abstract, $factory);
    }

    public function singleton(string $abstract, callable $factory): void
    {
        $this->container->singleton($abstract, $factory);
    }

    public function make(string $abstract): mixed
    {
        return $this->container->make($abstract);
    }

    // -------------------------------------------------------------------------
    // Config
    // -------------------------------------------------------------------------

    public function config(string $key, mixed $default = null): mixed
    {
        return $this->config[$key] ?? $default;
    }

    // -------------------------------------------------------------------------
    // Execução
    // -------------------------------------------------------------------------

    /**
     * Executa a aplicação: resolve a rota e envia a resposta.
     * Captura exceções e exibe erros formatados.
     */
    public function run(): void
    {
        $request  = new Request();
        $response = new Response();

        try {
            $response = $this->runMiddlewarePipeline($request, $response);
        } catch (HttpException $e) {
            $response = $this->handleHttpException($e, $request);
        } catch (\Throwable $e) {
            $response = $this->handleServerError($e, $request);
        }

        $response->send();
    }

    // -------------------------------------------------------------------------
    // Internos
    // -------------------------------------------------------------------------

    /**
     * Constrói e executa o pipeline de middlewares + rota.
     * O handler da rota é o último elo da cadeia.
     */
    private function runMiddlewarePipeline(Request $request, Response $response): Response
    {
        $middlewares = $this->middlewares;

        // Handler final: resolve a rota e retorna uma Response
        $handler = function (Request $req, Response $res) {
            $result = $this->router->resolve($req);

            if ($result instanceof Response) {
                return $result;
            }

            if (is_array($result) || is_object($result)) {
                return $res->json($result);
            }

            return $res->html((string) $result);
        };

        // Constrói o pipeline de dentro para fora
        $pipeline = array_reduce(
            array_reverse($middlewares),
            fn(callable $next, MiddlewareInterface $mw) =>
                fn(Request $req, Response $res) => $mw->handle($req, $res, $next),
            $handler
        );

        return $pipeline($request, $response);
    }

    private function handleHttpException(HttpException $e, Request $request): Response
    {
        $code    = $e->getStatusCode();
        $message = $e->getMessage();

        if ($request->expectsJson()) {
            return (new Response())->json(['error' => $message, 'status' => $code], $code);
        }

        $body = "<h2>Erro $code</h2><p>" . htmlspecialchars($message) . '</p>';
        return (new Response())->status($code)->html($this->errorPage($code, $message));
    }

    private function handleServerError(\Throwable $e, Request $request): Response
    {
        $debug = $this->config('debug', false);

        if ($request->expectsJson()) {
            $payload = ['error' => 'Erro interno do servidor', 'status' => 500];
            if ($debug) {
                $payload['exception'] = $e->getMessage();
                $payload['trace']     = explode("\n", $e->getTraceAsString());
            }
            return (new Response())->json($payload, 500);
        }

        $message = $debug
            ? htmlspecialchars($e->getMessage()) . '<pre style="font-size:.8rem;overflow:auto">' . htmlspecialchars($e->getTraceAsString()) . '</pre>'
            : 'Erro interno do servidor.';

        return (new Response())->status(500)->html($this->errorPage(500, $message));
    }

    private function errorPage(int $code, string $message): string
    {
        return <<<HTML
        <!DOCTYPE html>
        <html lang="pt-BR">
        <head><meta charset="UTF-8"><title>Erro $code</title>
        <style>body{font-family:system-ui,sans-serif;display:flex;align-items:center;justify-content:center;
        min-height:100vh;background:#f5f5f5;}
        .box{background:white;padding:2rem 3rem;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,.1);max-width:700px;}
        h1{color:#e11d48;margin-bottom:.5rem;}p{color:#555;}</style>
        </head>
        <body><div class="box"><h1>$code</h1><p>$message</p></div></body>
        </html>
        HTML;
    }

    private function loadEnv(): void
    {
        $envFile = $this->basePath . '/.env';
        if (!file_exists($envFile)) {
            return;
        }

        foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            if (str_starts_with(trim($line), '#') || !str_contains($line, '=')) {
                continue;
            }
            [$key, $value]  = explode('=', $line, 2);
            $_ENV[trim($key)] = trim($value);
        }
    }

    private function loadConfig(): void
    {
        $configFile = $this->basePath . '/config/app.php';
        if (file_exists($configFile)) {
            $this->config = require $configFile;
        }
    }

    private function registerCoreBindings(): void
    {
        $this->container->singleton(Router::class, fn() => $this->router);
        $this->container->singleton(View::class,   fn() => $this->view);
    }
}
