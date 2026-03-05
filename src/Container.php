<?php

declare(strict_types=1);

namespace PhpMicro;

/**
 * Service Container — Contêiner de Injeção de Dependência.
 *
 * Permite registrar e resolver dependências da aplicação.
 * Suporta singletons e bindings simples.
 *
 * Exemplo:
 *   $container->bind('db', fn() => new Database($config));
 *   $container->singleton('mailer', fn() => new Mailer());
 *   $db = $container->make('db');
 */
class Container
{
    /** @var array<string, callable> Factories registradas */
    private array $bindings = [];

    /** @var array<string, mixed> Instâncias singleton já criadas */
    private array $instances = [];

    /**
     * Registra um binding: toda chamada a make() cria uma nova instância.
     */
    public function bind(string $abstract, callable $factory): void
    {
        $this->bindings[$abstract] = $factory;
    }

    /**
     * Registra um singleton: a instância é criada uma só vez e reutilizada.
     */
    public function singleton(string $abstract, callable $factory): void
    {
        // Wraps a factory para armazenar a instância na primeira chamada
        $this->bindings[$abstract] = function () use ($abstract, $factory) {
            if (!isset($this->instances[$abstract])) {
                $this->instances[$abstract] = $factory($this);
            }
            return $this->instances[$abstract];
        };
    }

    /**
     * Resolve e retorna uma dependência pelo nome.
     *
     * @throws \RuntimeException se o binding não estiver registrado
     */
    public function make(string $abstract): mixed
    {
        if (isset($this->bindings[$abstract])) {
            return ($this->bindings[$abstract])($this);
        }

        // Tenta autoinstanciar se for um nome de classe válido
        if (class_exists($abstract)) {
            return $this->build($abstract);
        }

        throw new \RuntimeException("Serviço '$abstract' não registrado no container.");
    }

    /**
     * Instancia automaticamente uma classe resolvendo suas dependências
     * via Reflection (autowiring básico).
     */
    private function build(string $class): object
    {
        $reflection  = new \ReflectionClass($class);
        $constructor = $reflection->getConstructor();

        if ($constructor === null) {
            return new $class();
        }

        $args = [];
        foreach ($constructor->getParameters() as $param) {
            $type = $param->getType();

            if ($type instanceof \ReflectionNamedType && !$type->isBuiltin()) {
                $args[] = $this->make($type->getName());
            } elseif ($param->isDefaultValueAvailable()) {
                $args[] = $param->getDefaultValue();
            } else {
                throw new \RuntimeException(
                    "Não foi possível resolver o parâmetro '{$param->getName()}' de '$class'."
                );
            }
        }

        return $reflection->newInstanceArgs($args);
    }

    /** Verifica se um binding existe */
    public function has(string $abstract): bool
    {
        return isset($this->bindings[$abstract]) || class_exists($abstract);
    }
}
