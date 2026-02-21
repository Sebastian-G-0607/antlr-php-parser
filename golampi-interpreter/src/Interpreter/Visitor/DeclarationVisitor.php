<?php

use Context\FuncDclContext;
use Context\StartContext;
use Context\VarDclContext;


class DeclarationVisitor extends GolampiBaseVisitor
{
    // funciones globales
    public array $functions = [];
    public Environment $currentEnvironment;

    public function __construct(
        $currentEnvironment = new Environment(null)
    ) {
        $this->currentEnvironment = $currentEnvironment;
    }

    public function defaultValue(string $type): ValueWrapper
    {
        return match ($type) {
            "int" => new IntValue(0),
            "float" => new FloatValue(0.0),
            "string" => new StringValue(""),
            "bool" => new BoolValue(false),
            "rune" => new RuneValue("\0"),
            default => throw new \InvalidArgumentException("Unknown type: $type"),
        };
    }

    public function getType(string $type): string
    {
        return match ($type) {
            "int" => IntValue::class,
            "float" => FloatValue::class,
            "string" => StringValue::class,
            "bool" => BoolValue::class,
            "rune" => RuneValue::class,
            default => throw new \InvalidArgumentException("Unknown type: $type"),
        };
    }

    public function visitStart(StartContext $ctx)
    {
        foreach ($ctx->decl() as $decl) {
            $this->visit($decl);
        }
    }

    public function visitVarDcl(VarDclContext $ctx): mixed
    {
        if (count($ctx->ID()) === 1){
            $name = $ctx->ID()->getText();
            $token = $ctx->ID()->getSymbol();
    
            if ($ctx->expr() !== null) {
                // se obtiene el tipo declarado
                $type = $ctx->type()->getText();
                $languageType = $this->getType($type);

                // se obtiene el valor de la expresión
                $value = $this->visit($ctx->expr());

                // se verifica que el tipo del valor coincida con el tipo declarado
                if (!($value instanceof $languageType)) {
                    throw new SemanticError("Type mismatch: expected $type", $token);
                }
            } else {    // si no viene una expresión, se asigna el valor por defecto según el tipo declarado
                $type = $ctx->type()->getText();
                $value = $this->defaultValue($type);
            }
    
            try {
                $this->currentEnvironment->declareVariable($name, $value, $token);
            } catch (SemanticError $e) {
                throw $e;
            }
    
            return null;
        }

        if (count($ctx->ID()) !== count($ctx->expr())) {
            throw new SemanticError("Number of variables and expressions do not match", $ctx->ID()[0]->getSymbol());
        }

        $type = $ctx->type()->getText();
        
        foreach ($ctx->ID() as $id) {
            $name = $id->getText();
            $token = $id->getSymbol();
    
            if ($ctx->expr() !== null) {
                // se obtiene el tipo declarado
                $languageType = $this->getType($type);

                // se obtiene el valor de la expresión
                $value = $this->visit($ctx->expr());

                // se verifica que el tipo del valor coincida con el tipo declarado
                if (!($value instanceof $languageType)) {
                    throw new SemanticError("Type mismatch: expected $type", $token);
                }
            } else {    // si no viene una expresión, se asigna el valor por defecto según el tipo declarado
                $type = $ctx->type()->getText();
                $value = $this->defaultValue($type);
            }
    
            try {
                $this->currentEnvironment->declareVariable($name, $value, $token);
            } catch (SemanticError $e) {
                throw $e;
            }
        }
        return null;
    }

    public function visitFuncDcl(FuncDclContext $ctx): mixed
    {
        $name = $ctx->ID()->getText();
        $token = $ctx->ID()->getSymbol();

        if (isset($this->functions[$name])) {
            throw new SemanticError("Function '$name' already declared", $token);
        }

        if (array_key_exists($name, $this->currentEnvironment->variables)) {
           throw new SemanticError("Name '$name' is already used by a variable", $token);
        }

        $this->functions[$name] = $ctx;

        return null;
    }
}