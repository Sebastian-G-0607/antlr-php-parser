<?php

use Context\ArrayAccessContext;
use Context\VarDclContext;
use Context\ShortVarDclContext;
use Context\BlockStmtContext;

class InterpreterVisitor extends GolampiBaseVisitor
{
    use ExpresionesHandler;
    public string $output;
    public array $functions = [];
    public Environment $currentEnvironment;

    public function __construct(Environment $globalEnvironment, array $functions){
        $this->currentEnvironment = $globalEnvironment;
        $this->functions = $functions;
        $this->output = "";
        Embeded::Generate($this->currentEnvironment);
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

    // ejecutar main
    public function executeMain(): void
    {
        if (!isset($this->functions['main'])) {
            throw new Exception("Error: Function 'main' not found.");
        }
        
        $mainCtx = $this->functions['main'];

        try {
            foreach ($mainCtx->inst() as $inst) {
                $this->visit($inst);
            }
        } catch (Exception $e) {
            $this->output = $e->getMessage();
        }
    }



    public function visitArrayAccess(ArrayAccessContext $context)
    {

    }

    public function visitBlockStmt(BlockStmtContext $context)
    {
        $newEnvironment = new Environment($this->currentEnvironment);
        $previousEnvironment = $this->currentEnvironment;
        $this->currentEnvironment = $newEnvironment;

        foreach ($context->inst() as $inst) {
            $this->visit($inst);
        }

        $this->currentEnvironment = $previousEnvironment;
    }

    public function visitVarDcl(VarDclContext $ctx): mixed
    {
        if (count($ctx->ID()) === 1){
            $name = $ctx->ID(0)->getText();
            $token = $ctx->ID(0)->getSymbol();
    
            if ($ctx->expr() !== null) {
                // se obtiene el tipo declarado
                $type = $ctx->type()->getText();
                $languageType = $this->getType($type);

                // se obtiene el valor de la expresión
                $value = $this->visit($ctx->expr(0));

                // se verifica que el tipo del valor coincida con el tipo declarado
                if (!($value instanceof $languageType)) {
                    throw new SemanticError("Type mismatch: expected $type", $token);
                }
            } else {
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

        $ids   = $ctx->ID();
        $exprs = $ctx->expr();
        $type  = $ctx->type()->getText();
        $languageType = $this->getType($type);

        if (count($exprs) > 0 && count($ids) !== count($exprs)) {
            throw new SemanticError("Number of variables and expressions do not match", $ids[0]->getSymbol());
        }

        for ($i = 0; $i < count($ids); $i++) {
            $name  = $ids[$i]->getText();
            $token = $ids[$i]->getSymbol();

            if (count($exprs) > 0) {
                $value = $this->visit($exprs[$i]);

                if (!($value instanceof $languageType)) {
                    throw new SemanticError("Type mismatch: expected $type", $token);
                }
            } else {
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

    public function visitShortVarDcl(ShortVarDclContext $ctx) {
        if (count($ctx->ID()) === 1){
            $name = $ctx->ID(0)->getText();
            $token = $ctx->ID(0)->getSymbol();
    
            if ($ctx->expr() !== null) {
                $value = $this->visit($ctx->expr(0));
                $this->currentEnvironment->declareVariable($name, $value, $token);               
            } else {
                throw new SemanticError("Short variable declaration requires an initializer", $token);
            }
    
            try {
                $this->currentEnvironment->declareVariable($name, $value, $token);
            } catch (SemanticError $e) {
                throw $e;
            }
    
            return null;
        }
        else {
            $ids  = $ctx->ID();
            $exprs = $ctx->expr();

            if (count($ids) !== count($exprs)) {
                throw new SemanticError(
                    "Number of variables and expressions do not match",
                    $ids[0]->getSymbol()
                );
            }

            for ($i = 0; $i < count($ids); $i++) {
                $name  = $ids[$i]->getText();
                $token = $ids[$i]->getSymbol();
                $value = $this->visit($exprs[$i]);

                try {
                    $this->currentEnvironment->declareVariable($name, $value, $token);
                } catch (SemanticError $e) {
                    throw $e;
                }
            }
        }
    }
}