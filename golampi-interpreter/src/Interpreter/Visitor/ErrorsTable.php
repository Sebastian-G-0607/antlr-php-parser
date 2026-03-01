<?php

enum ErrorType: string
{
    case Lexical    = 'Lexical';
    case Syntactic  = 'Syntactic';
    case Semantic   = 'Semantic';
    case Fatal      = 'Fatal';
}

class InterpreterError
{
    public function __construct(
        public readonly ErrorType $type,
        public readonly string    $description,
        public readonly int       $line,
        public readonly int       $column,
    ) {}

    public function toArray(): array
    {
        return [
            'type'        => $this->type->value,
            'description' => $this->description,
            'line'        => $this->line,
            'column'      => $this->column,
        ];
    }

    public function __toString(): string
    {
        return "[{$this->type->value}] {$this->description} (line {$this->line}, column {$this->column})";
    }
}

class ErrorsTable
{
    private array $errors = [];

    public function add(InterpreterError $error): string
    {
        $this->errors[] = $error;
        return $this->formatError($error);
    }

    public function addLexical(string $description, int $line, int $column): string
    {
        return $this->add(new InterpreterError(ErrorType::Lexical, $description, $line, $column));
    }

    public function addSyntactic(string $description, int $line, int $column): string
    {
        return $this->add(new InterpreterError(ErrorType::Syntactic, $description, $line, $column));
    }

    public function addSemantic(string $description, int $line, int $column): string
    {
        return $this->add(new InterpreterError(ErrorType::Semantic, $description, $line, $column));
    }

    public function hasErrors(): bool
    {
        return count($this->errors) > 0;
    }

    public function count(): int
    {
        return count($this->errors);
    }

    public function getAll(): array
    {
        return $this->errors;
    }

    public function getByType(ErrorType $type): array
    {
        return array_values(
            array_filter($this->errors, fn(InterpreterError $e) => $e->type === $type)
        );
    }

    public function toArray(): array
    {
        return array_map(fn(InterpreterError $e) => $e->toArray(), $this->errors);
    }

    public function clear(): void
    {
        $this->errors = [];
    }

    private function formatError(InterpreterError $error): string
    {
        return "Error: [{$error->type->value}] {$error->description} (line {$error->line}, column {$error->column})\n";
    }

    public function formatAllErrors(): string
    {
        $output = '';
        foreach ($this->errors as $error) {
            $output .= $this->formatError($error);
        }
        return $output;
    }
}
