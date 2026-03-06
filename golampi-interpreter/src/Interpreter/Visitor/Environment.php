<?php

use Antlr\Antlr4\Runtime\Token;

class Environment
{
    public array $variables = [];
    private ?Environment $parent;

    public function __construct(?Environment $parent = null)
    {
        $this->parent = $parent;
    }

    public function getVariable(string $id, Token $token): ValueWrapper
    {
        if (array_key_exists($id, $this->variables)) {
            return $this->variables[$id];
        }

        if ($this->parent !== null) {
            return $this->parent->getVariable($id, $token);
        }

        throw new SemanticError("Variable '$id' not found", $token);
    }

    public function declareVariable(string $id, ValueWrapper $value, Token $token = null): void
    {
        if (array_key_exists($id, $this->variables)) {
            if ($token !== null) {
                throw new SemanticError("Variable '$id' already declared", $token);
            }
        } else {
            $this->variables[$id] = $value;
        }
    }

    public function assignVariable(string $id, ValueWrapper $value, Token $token): ValueWrapper
    {
        if (array_key_exists($id, $this->variables)) {
            $this->variables[$id]->value = $value->value;
            return $value;
        }

        if ($this->parent !== null) {
            return $this->parent->assignVariable($id, $value, $token);
        }

        throw new SemanticError("Variable '$id' not found", $token);
    }
}