<?php

declare(strict_types=1);

/**
 * Ponto de entrada único da aplicação (Front Controller).
 *
 * Todas as requisições HTTP passam por aqui.
 * Configure o servidor web para redirecionar tudo a este arquivo.
 *
 * PHP built-in server:
 *   php -S localhost:8000 -t public
 */

// Carrega o autoloader do Composer
require_once __DIR__ . '/../vendor/autoload.php';

use PhpMicro\Application;
use PhpMicro\Middleware\CorsMiddleware;

// Cria a aplicação passando o diretório raiz do projeto
$app = new Application(dirname(__DIR__));

// Registra middlewares globais
$app->use(new CorsMiddleware());

// Carrega as rotas
require_once __DIR__ . '/../routes/web.php';

// Executa!
$app->run();
