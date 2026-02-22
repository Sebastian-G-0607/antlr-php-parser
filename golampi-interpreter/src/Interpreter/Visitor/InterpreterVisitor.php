<?php

use Context\CalleeContext;
use Context\ArrayAccessContext;
use Context\ExpListContext;
use Context\FuncCallContext;
use Context\VarDclContext;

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
}