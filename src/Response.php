<?php

declare(strict_types=1);

namespace PhpMicro;

/**
 * Representa a resposta HTTP a ser enviada ao cliente.
 * Suporta respostas em HTML, JSON e redirecionamentos.
 */
class Response
{
    private int $statusCode = 200;
    private array $headers  = [];
    private string $body    = '';

    /** Define o código de status HTTP */
    public function status(int $code): static
    {
        $this->statusCode = $code;
        return $this;
    }

    /** Adiciona ou sobrescreve um header HTTP */
    public function header(string $name, string $value): static
    {
        $this->headers[$name] = $value;
        return $this;
    }

    /** Define o corpo da resposta como HTML */
    public function html(string $content): static
    {
        $this->header('Content-Type', 'text/html; charset=UTF-8');
        $this->body = $content;
        return $this;
    }

    /** Define o corpo da resposta como JSON */
    public function json(mixed $data, int $status = 200): static
    {
        $this->status($status);
        $this->header('Content-Type', 'application/json; charset=UTF-8');
        $this->body = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        return $this;
    }

    /** Redireciona para outra URL */
    public function redirect(string $url, int $status = 302): static
    {
        $this->status($status);
        $this->header('Location', $url);
        $this->body = '';
        return $this;
    }

    /** Envia a resposta ao cliente (headers + body) */
    public function send(): void
    {
        http_response_code($this->statusCode);

        foreach ($this->headers as $name => $value) {
            header("$name: $value");
        }

        echo $this->body;
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    public function getBody(): string
    {
        return $this->body;
    }
}
