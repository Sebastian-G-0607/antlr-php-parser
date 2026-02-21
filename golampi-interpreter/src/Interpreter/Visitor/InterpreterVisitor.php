<?php

use Context\CalleeContext;
use Context\ArrayAccessContext;
use Context\ExpListContext;
use Context\FuncCallContext;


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

    // ejecutar main
    public function executeMain(): void
    {
        if (!isset($this->functions['main'])) {
            throw new Exception("Error: Function 'main' not found.");
        }
        
        $mainCtx = $this->functions['main'];

        try {
            $this->visit($mainCtx->stmt());
        } catch (Exception $e) {
            $this->output = $e->getMessage();
        }
    }

    public function visitCallee(CalleeContext $context): void
    {
        $callee = $this->visit($context->expr());

        if ($callee instanceof FunctionValue) {
            foreach ($context->call() as $call) {
                if ($call instanceof FuncCallContext) {
                    $args = $call->expList();
                    $callee = $this->invokeFuncCall($callee->invocable, $args);
                    continue;
                }
            }
        }
        // else if ($callee instanceof ArrayValue) {}

    }

    public function invokeFuncCall(Invocable $invocable, ?ExpListContext $context): ValueWrapper
    {
        $arguments = [];

        if ($context !== null)
        {
            foreach ($context->expr() as $expr) {
                array_push($arguments, $this->visit($expr));
            }
        }
        
        if ($invocable->arity() !== -1){    // si la función no es variádica, validar número de argumentos
            if ($context !== null && count($arguments) !== $invocable->arity()) {
                throw new Exception("Error: Expected " . $invocable->arity() . " arguments, got " . count($arguments));
            }
        }
        // TODO: validar tipos de argumentos
            
        return $invocable->invoke($arguments, $this);
    }

    public function visitFuncCall(FuncCallContext $context)
    {
        if ($context->expList() !== null) {
            $arguments = [];
            foreach ($context->expList()->expr() as $expr) {
                array_push($arguments, $this->visit($expr));
            }
            return $arguments;
        }
        return [];
    }

    public function visitArrayAccess(ArrayAccessContext $context)
    {

    }
}