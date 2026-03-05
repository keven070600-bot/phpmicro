<?php

declare(strict_types=1);

namespace PhpMicro\View;

use PhpMicro\Exceptions\HttpException;

/**
 * Renderizador de templates PHP simples.
 *
 * Usa arquivos .php como templates, com suporte a
 * variáveis e layout (herança simples).
 *
 * Exemplo de uso:
 *   $view = new View(__DIR__ . '/../views');
 *   echo $view->render('home', ['titulo' => 'Olá!']);
 */
class View
{
    public function __construct(
        private readonly string $viewsPath
    ) {}

    /**
     * Renderiza um template com as variáveis fornecidas.
     *
     * @param string $template Nome do arquivo sem .php (ex: 'home', 'users/list')
     * @param array  $data     Variáveis disponíveis no template
     *
     * @throws HttpException 500 se o arquivo não existir
     */
    public function render(string $template, array $data = []): string
    {
        $file = $this->viewsPath . '/' . $template . '.php';

        if (!file_exists($file)) {
            throw new HttpException(500, "View '$template' não encontrada em: $file");
        }

        // Extrai o array como variáveis locais ($titulo, $itens, etc.)
        extract($data, EXTR_SKIP);

        ob_start();
        require $file;
        return ob_get_clean() ?: '';
    }
}
