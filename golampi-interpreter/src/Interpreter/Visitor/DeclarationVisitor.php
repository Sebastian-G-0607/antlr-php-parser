<?php

use Context\FuncDclContext;
use Context\StartContext;
use Context\VarDclContext;
use Context\ConstDclContext;

class DeclarationVisitor extends GolampiBaseVisitor
{
    use ExpresionesHandler;
    public array $functions = [];
    public Environment $currentEnvironment;

    public function __construct(
        public ErrorsTable $errorRepo
    ) {
        $this->currentEnvironment = new Environment();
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

    public function constValue(string $type, $value): ValueWrapper
    {
        return match ($type) {
            "int" => new IntConstValue($value),
            "float" => new FloatConstValue($value),
            "string" => new StringConstValue($value),
            "bool" => new BoolConstValue($value),
            "rune" => new RuneConstValue($value),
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
            $name = $ctx->ID(0)->getText();
            $token = $ctx->ID(0)->getSymbol();
    
            if ($ctx->expr() !== null && count($ctx->expr()) > 0) {
                // se obtiene el tipo declarado
                $type = $ctx->type()->getText();
                $languageType = $this->getType($type);

                // se obtiene el valor de la expresión
                $value = $this->visit($ctx->expr(0));

                // se verifica que el tipo del valor coincida con el tipo declarado
                if (!($value instanceof $languageType)) {
                    $this->errorRepo->addSemantic(
                        "Type mismatch: expected $type",
                        $token->getLine(), $token->getCharPositionInLine() + 1
                    );
                    return null;
                }
            } else {
                $type = $ctx->type()->getText();
                $value = $this->defaultValue($type);
            }
    
            try {
                $this->currentEnvironment->declareVariable($name, $value, $token);
            } catch (SemanticError $e) {
                $this->errorRepo->addSemantic(
                    "Variable '$name' already declared",
                    $token->getLine(), $token->getCharPositionInLine() + 1
                );
            }
    
            return null;
        }

        $ids   = $ctx->ID();
        $exprs = $ctx->expr();
        $type  = $ctx->type()->getText();
        $languageType = $this->getType($type);

        if (count($exprs) > 0 && count($ids) !== count($exprs)) {
            $this->errorRepo->addSemantic(
                "Number of variables and expressions do not match",
                $ids[0]->getSymbol()->getLine(), $ids[0]->getSymbol()->getCharPositionInLine() + 1
            );
            return null;
        }

        for ($i = 0; $i < count($ids); $i++) {
            $name  = $ids[$i]->getText();
            $token = $ids[$i]->getSymbol();

            if (count($exprs) > 0) {
                $value = $this->visit($exprs[$i]);

                if (!($value instanceof $languageType)) {
                    $this->errorRepo->addSemantic(
                        "Type mismatch: expected $type",
                        $token->getLine(), $token->getCharPositionInLine() + 1
                    );
                    continue;
                }
            } else {
                $value = $this->defaultValue($type);
            }

            try {
                $this->currentEnvironment->declareVariable($name, $value, $token);
            } catch (SemanticError $e) {
                $this->errorRepo->addSemantic(
                    "Variable '$name' already declared",
                    $token->getLine(), $token->getCharPositionInLine() + 1
                );
            }
        }
        return null;
    }

    public function visitConstDcl(ConstDclContext $context){
        $name = $context->ID()->getText();
        $token = $context->ID()->getSymbol();

        if ($context->expr() === null) {
            $this->errorRepo->addSemantic(
                "Constant '$name' must be initialized",
                $token->getLine(), $token->getCharPositionInLine() + 1
            );
            return null;
        }

        if (array_key_exists($name, $this->currentEnvironment->variables)) {
            $this->errorRepo->addSemantic(
                "Name '$name' is already used by a variable",
                $token->getLine(), $token->getCharPositionInLine() + 1
            );
            return null;
        }

        if (isset($this->functions[$name])) {
            $this->errorRepo->addSemantic(
                "Name '$name' is already used by a function",
                $token->getLine(), $token->getCharPositionInLine() + 1
            );
            return null;
        }

        // se obtiene el valor de la expresión
        $expression = $this->visit($context->expr());

        try {
            $this->currentEnvironment->declareVariable($name, $this->constValue($context->type()->getText(), $expression->value), $token);
        } catch (SemanticError $e) {
            $this->errorRepo->addSemantic(
                "Constant '$name' already declared",
                $token->getLine(), $token->getCharPositionInLine() + 1
            );
        }

        return null;
    }

    public function visitFuncDcl(FuncDclContext $ctx): mixed
    {
        $name = $ctx->ID()->getText();
        $token = $ctx->ID()->getSymbol();

        if (isset($this->functions[$name])) {
            $this->errorRepo->addSemantic(
                "Function '$name' already declared",
                $token->getLine(), $token->getCharPositionInLine() + 1
            );
            return null;
        }

        if (array_key_exists($name, $this->currentEnvironment->variables)) {
            $this->errorRepo->addSemantic(
                "Name '$name' is already used by a variable",
                $token->getLine(), $token->getCharPositionInLine() + 1
            );
            return null;
        }

        $this->functions[$name] = $ctx;

        return null;
    }
}