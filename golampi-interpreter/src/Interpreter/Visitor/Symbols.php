<?php

class Symbol
{
    public function __construct(
        public readonly string $name,
        public readonly string $type,
        public readonly string $scope,
        public readonly ValueWrapper $value,
        public readonly int $line,
        public readonly int $column,
    ) {}

    public function __toString(): string
    {
        return sprintf(
            "Symbol(name=%s, type=%s, scope=%s, value=%s, line=%d, column=%d)",
            $this->name,
            $this->type,
            $this->scope,
            (string) $this->value,
            $this->line,
            $this->column
        );
    }
}

class SymbolTable
{
    private array $symbols = [];

    public function add(Symbol $symbol): void
    {
        $this->symbols[$symbol->name] = $symbol;
    }

    public function get(string $name): ?Symbol
    {
        return $this->symbols[$name] ?? null;
    }

    public function has(string $name): bool
    {
        return isset($this->symbols[$name]);
    }

    public function all(): array
    {
        return $this->symbols;
    }
}