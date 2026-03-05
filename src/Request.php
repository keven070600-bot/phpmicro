<?php

declare(strict_types=1);

namespace PhpMicro;

/**
 * Representa a requisição HTTP recebida.
 * Encapsula dados de $_GET, $_POST, $_SERVER e php://input.
 */
class Request
{
    private array $queryParams;
    private array $postData;
    private array $headers;
    private string $rawBody;

    public function __construct()
    {
        $this->queryParams = $_GET ?? [];
        $this->postData    = $_POST ?? [];
        $this->rawBody     = file_get_contents('php://input') ?: '';
        $this->headers     = $this->parseHeaders();
    }

    /** Retorna o método HTTP (GET, POST, PUT, DELETE...) */
    public function method(): string
    {
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    }

    /** Retorna o caminho da URI (sem query string) */
    public function path(): string
    {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        return strtok($uri, '?') ?: '/';
    }

    /** Retorna um parâmetro da query string (?chave=valor) */
    public function query(string $key, mixed $default = null): mixed
    {
        return $this->queryParams[$key] ?? $default;
    }

    /** Retorna um campo do corpo de formulário POST */
    public function input(string $key, mixed $default = null): mixed
    {
        return $this->postData[$key] ?? $default;
    }

    /**
     * Retorna o corpo da requisição como array (JSON ou form-data).
     * Ideal para APIs REST que recebem JSON.
     */
    public function body(): array
    {
        $contentType = $this->header('Content-Type') ?? '';

        if (str_contains($contentType, 'application/json')) {
            return json_decode($this->rawBody, true) ?? [];
        }

        return $this->postData;
    }

    /** Retorna um header HTTP pelo nome (case-insensitive) */
    public function header(string $name): ?string
    {
        $key = strtolower(str_replace('_', '-', $name));
        return $this->headers[$key] ?? null;
    }

    /** Verifica se a requisição espera JSON (header Accept) */
    public function expectsJson(): bool
    {
        return str_contains($this->header('Accept') ?? '', 'application/json');
    }

    private function parseHeaders(): array
    {
        $headers = [];
        foreach ($_SERVER as $key => $value) {
            if (str_starts_with($key, 'HTTP_')) {
                $name           = strtolower(str_replace('_', '-', substr($key, 5)));
                $headers[$name] = $value;
            }
        }
        if (isset($_SERVER['CONTENT_TYPE'])) {
            $headers['content-type'] = $_SERVER['CONTENT_TYPE'];
        }
        return $headers;
    }
}
