<?php

use Context\AddSubContext;
use Context\MulDivModContext;
use Context\NegateContext;
use Context\RelationalContext;
use Context\EqualityContext;
use Context\AndContext;
use Context\OrContext;
use Context\AssignContext;
use Context\ParensContext;
use Context\IntContext;
use Context\FloatContext;
use Context\BoolContext;
use Context\StringContext;
use Context\IdContext;
use Context\CalleeContext;
use Context\ExpListContext;
use Context\FuncCallContext;

trait ExpresionesHandler
{
    // ── Literales ──────────────────────────────────────────────

    public function visitInt(IntContext $context): ValueWrapper
    {
          return new IntValue((int) $context->INT()->getText());
    }

    public function visitFloat(FloatContext $context): ValueWrapper
    {
        return new FloatValue((float) $context->FLOAT()->getText());
    }

    public function visitBool(BoolContext $context): ValueWrapper
    {
        return new BoolValue($context->BOOL()->getText() === 'true');
    }

    public function visitString(StringContext $context): ValueWrapper
    {
        $raw = $context->STRING()->getText();
        // Quitar comillas
        $inner = substr($raw, 1, -1);
        // Procesar secuencias de escape
        $inner = str_replace(
            ['\\n', '\\t', '\\r', '\\"', '\\\\'],
            ["\n",  "\t",  "\r",  '"',   '\\'],
            $inner
        );
        return new StringValue($inner);
    }

    // ── Identificador ──────────────────────────────────────────

    public function visitId(IdContext $context): ValueWrapper
    {
        $name = $context->ID()->getText();
        return $this->currentEnvironment->getVariable($name, $context->getStart());
    }

    public function visitCallee(CalleeContext $context): ValueWrapper
    {
        $callee = $this->visit($context->expr());

        foreach ($context->call() as $call) {
            if ($call instanceof FuncCallContext) {
                if (!($callee instanceof FunctionValue)) {
                    throw new SemanticError(
                        "Cannot call a non-function value: " . get_class($callee),
                        $context->getStart()
                    );
                }
                $callee = $this->invokeFuncCall($callee->invocable, $call->expList());
            }
            // else if ($call instanceof ArrayAccessContext) {}
        }

        return $callee;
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

    // ── Paréntesis ─────────────────────────────────────────────

    public function visitParens(ParensContext $context): ValueWrapper
    {
        return $this->visit($context->expr());
    }

    // ── Negación unaria ────────────────────────────────────────

    public function visitNegate(NegateContext $context): ValueWrapper
    {
        $value = $this->visit($context->expr());

        return match (true) {
            $value instanceof IntValue   => new IntValue(-$value->value),
            $value instanceof FloatValue => new FloatValue(-$value->value),
            default => throw new SemanticError(
                "Cannot negate type " . get_class($value),
                $context->getStart()
            ),
        };
    }

    // ── Suma y resta ───────────────────────────────────────────

    public function visitAddSub(AddSubContext $context): ValueWrapper
    {
        $left  = $this->visit($context->expr(0));
        $right = $this->visit($context->expr(1));
        $op    = $context->op->getText();

        return match (true) {
            // int ± int → int
            $left instanceof IntValue && $right instanceof IntValue && $op === '+'
                => new IntValue($left->value + $right->value),
            $left instanceof IntValue && $right instanceof IntValue && $op === '-'
                => new IntValue($left->value - $right->value),

            // float ± float → float
            $left instanceof FloatValue && $right instanceof FloatValue && $op === '+'
                => new FloatValue($left->value + $right->value),
            $left instanceof FloatValue && $right instanceof FloatValue && $op === '-'
                => new FloatValue($left->value - $right->value),

            // int ± float → float  (promoción)
            $left instanceof IntValue && $right instanceof FloatValue && $op === '+'
                => new FloatValue($left->value + $right->value),
            $left instanceof IntValue && $right instanceof FloatValue && $op === '-'
                => new FloatValue($left->value - $right->value),

            // float ± int → float  (promoción)
            $left instanceof FloatValue && $right instanceof IntValue && $op === '+'
                => new FloatValue($left->value + $right->value),
            $left instanceof FloatValue && $right instanceof IntValue && $op === '-'
                => new FloatValue($left->value - $right->value),

            // string + string → string  (concatenación)
            $left instanceof StringValue && $right instanceof StringValue && $op === '+'
                => new StringValue($left->value . $right->value),

            // int + string | string + int → string  (conversión implícita)
            $left instanceof IntValue && $right instanceof StringValue && $op === '+'
                => new StringValue((string) $left->value . $right->value),
            $left instanceof StringValue && $right instanceof IntValue && $op === '+'
                => new StringValue($left->value . (string) $right->value),

            // float + string | string + float → string
            $left instanceof FloatValue && $right instanceof StringValue && $op === '+'
                => new StringValue((string) $left->value . $right->value),
            $left instanceof StringValue && $right instanceof FloatValue && $op === '+'
                => new StringValue($left->value . (string) $right->value),

            default => throw new SemanticError(
                "Invalid operation: " . get_class($left) . " $op " . get_class($right),
                $context->getStart()
            ),
        };
    }

    // ── Multiplicación, división y módulo ──────────────────────

    public function visitMulDivMod(MulDivModContext $context): ValueWrapper
    {
        $left  = $this->visit($context->expr(0));
        $right = $this->visit($context->expr(1));
        $op    = $context->op->getText();

        // Validar división / módulo entre cero
        if (($op === '/' || $op === '%') &&
            (($right instanceof IntValue && $right->value === 0) ||
             ($right instanceof FloatValue && $right->value === 0.0))) {
            throw new SemanticError("Division by zero", $context->getStart());
        }

        return match (true) {
            // int op int → int
            $left instanceof IntValue && $right instanceof IntValue && $op === '*'
                => new IntValue($left->value * $right->value),
            $left instanceof IntValue && $right instanceof IntValue && $op === '/'
                => new IntValue(intdiv($left->value, $right->value)),
            $left instanceof IntValue && $right instanceof IntValue && $op === '%'
                => new IntValue($left->value % $right->value),

            // float op float → float
            $left instanceof FloatValue && $right instanceof FloatValue && $op === '*'
                => new FloatValue($left->value * $right->value),
            $left instanceof FloatValue && $right instanceof FloatValue && $op === '/'
                => new FloatValue($left->value / $right->value),

            // int op float → float  (promoción)
            $left instanceof IntValue && $right instanceof FloatValue && $op === '*'
                => new FloatValue($left->value * $right->value),
            $left instanceof IntValue && $right instanceof FloatValue && $op === '/'
                => new FloatValue($left->value / $right->value),

            // float op int → float  (promoción)
            $left instanceof FloatValue && $right instanceof IntValue && $op === '*'
                => new FloatValue($left->value * $right->value),
            $left instanceof FloatValue && $right instanceof IntValue && $op === '/'
                => new FloatValue($left->value / $right->value),

            default => throw new SemanticError(
                "Invalid operation: " . get_class($left) . " $op " . get_class($right),
                $context->getStart()
            ),
        };
    }

    // ── Relacionales (<, >, <=, >=) ────────────────────────────

    public function visitRelational(RelationalContext $context): ValueWrapper
    {
        $left  = $this->visit($context->expr(0));
        $right = $this->visit($context->expr(1));
        $op    = $context->op->getText();

        return match (true) {
            // int op int
            $left instanceof IntValue && $right instanceof IntValue
                => new BoolValue($this->compareValues($left->value, $right->value, $op)),

            // float op float
            $left instanceof FloatValue && $right instanceof FloatValue
                => new BoolValue($this->compareValues($left->value, $right->value, $op)),

            // int op float  (promoción)
            $left instanceof IntValue && $right instanceof FloatValue
                => new BoolValue($this->compareValues((float) $left->value, $right->value, $op)),

            // float op int  (promoción)
            $left instanceof FloatValue && $right instanceof IntValue
                => new BoolValue($this->compareValues($left->value, (float) $right->value, $op)),

            // string op string
            $left instanceof StringValue && $right instanceof StringValue
                => new BoolValue($this->compareValues($left->value, $right->value, $op)),

            default => throw new SemanticError(
                "Invalid comparison: " . get_class($left) . " $op " . get_class($right),
                $context->getStart()
            ),
        };
    }

    // ── Igualdad (==, !=) ──────────────────────────────────────

    public function visitEquality(EqualityContext $context): ValueWrapper
    {
        $left  = $this->visit($context->expr(0));
        $right = $this->visit($context->expr(1));
        $op    = $context->op->getText();

        $result = match (true) {
            $left instanceof IntValue && $right instanceof IntValue
                => $left->value === $right->value,
            $left instanceof FloatValue && $right instanceof FloatValue
                => $left->value === $right->value,
            $left instanceof IntValue && $right instanceof FloatValue
                => (float) $left->value === $right->value,
            $left instanceof FloatValue && $right instanceof IntValue
                => $left->value === (float) $right->value,
            $left instanceof StringValue && $right instanceof StringValue
                => $left->value === $right->value,
            $left instanceof BoolValue && $right instanceof BoolValue
                => $left->value === $right->value,
            $left instanceof RuneValue && $right instanceof RuneValue
                => $left->value === $right->value,
            default => throw new SemanticError(
                "Invalid comparison: " . get_class($left) . " $op " . get_class($right),
                $context->getStart()
            ),
        };

        return new BoolValue($op === '==' ? $result : !$result);
    }

    // ── Lógicas ────────────────────────────────────────────────

    public function visitAnd(AndContext $context): ValueWrapper
    {
        $left = $this->visit($context->expr(0));

        if (!($left instanceof BoolValue)) {
            throw new SemanticError("Left operand of '&&' must be bool", $context->getStart());
        }

        // Cortocircuito: si left es false, no evaluar right
        if (!$left->value) {
            return new BoolValue(false);
        }

        $right = $this->visit($context->expr(1));

        if (!($right instanceof BoolValue)) {
            throw new SemanticError("Right operand of '&&' must be bool", $context->getStart());
        }

        return new BoolValue($left->value && $right->value);
    }

    public function visitOr(OrContext $context): ValueWrapper
    {
        $left = $this->visit($context->expr(0));

        if (!($left instanceof BoolValue)) {
            throw new SemanticError("Left operand of '||' must be bool", $context->getStart());
        }

        // Cortocircuito: si left es true, no evaluar right
        if ($left->value) {
            return new BoolValue(true);
        }

        $right = $this->visit($context->expr(1));

        if (!($right instanceof BoolValue)) {
            throw new SemanticError("Right operand of '||' must be bool", $context->getStart());
        }

        return new BoolValue($left->value || $right->value);
    }

    // ── Asignación (=, +=, -=, *=, /=) ────────────────────────

    public function visitAssign(AssignContext $context): ValueWrapper
    {
        $leftExpr = $context->expr(0);
        $op       = $context->asgnOp()->getText();
        $right    = $this->visit($context->expr(1));

        // El lado izquierdo debe ser un identificador
        if (!($leftExpr instanceof IdContext)) {
            throw new SemanticError("Invalid assignment target", $context->getStart());
        }

        $name  = $leftExpr->ID()->getText();
        $token = $leftExpr->getStart();

        if ($op === '=') {
            return $this->currentEnvironment->assignVariable($name, $right, $token);
        }

        // Asignación compuesta: obtener valor actual, operar y reasignar
        $current    = $this->currentEnvironment->getVariable($name, $token);
        $compoundOp = substr($op, 0, 1); // '+=' → '+', '-=' → '-', etc.
        $newValue   = $this->computeArithmetic($current, $right, $compoundOp, $context->getStart());

        return $this->currentEnvironment->assignVariable($name, $newValue, $token);
    }

    // ── Helpers privados ───────────────────────────────────────

    private function compareValues(mixed $left, mixed $right, string $op): bool
    {
        return match ($op) {
            '<'  => $left <  $right,
            '>'  => $left >  $right,
            '<=' => $left <= $right,
            '>=' => $left >= $right,
            default => throw new \RuntimeException("Unknown relational operator: $op"),
        };
    }

    /**
     * Calcula una operación aritmética entre dos ValueWrapper.
     * Usado por asignaciones compuestas (+=, -=, *=, /=).
     */
    private function computeArithmetic(
        ValueWrapper $left,
        ValueWrapper $right,
        string $op,
        \Antlr\Antlr4\Runtime\Token $token
    ): ValueWrapper {
        // Validar división entre cero
        if ($op === '/' &&
            (($right instanceof IntValue && $right->value === 0) ||
             ($right instanceof FloatValue && $right->value === 0.0))) {
            throw new SemanticError("Division by zero", $token);
        }

        return match (true) {
            // int op int → int
            $left instanceof IntValue && $right instanceof IntValue && $op === '+'
                => new IntValue($left->value + $right->value),
            $left instanceof IntValue && $right instanceof IntValue && $op === '-'
                => new IntValue($left->value - $right->value),
            $left instanceof IntValue && $right instanceof IntValue && $op === '*'
                => new IntValue($left->value * $right->value),
            $left instanceof IntValue && $right instanceof IntValue && $op === '/'
                => new IntValue(intdiv($left->value, $right->value)),

            // float op float → float
            $left instanceof FloatValue && $right instanceof FloatValue && $op === '+'
                => new FloatValue($left->value + $right->value),
            $left instanceof FloatValue && $right instanceof FloatValue && $op === '-'
                => new FloatValue($left->value - $right->value),
            $left instanceof FloatValue && $right instanceof FloatValue && $op === '*'
                => new FloatValue($left->value * $right->value),
            $left instanceof FloatValue && $right instanceof FloatValue && $op === '/'
                => new FloatValue($left->value / $right->value),

            // int op float → float
            $left instanceof IntValue && $right instanceof FloatValue && $op === '+'
                => new FloatValue($left->value + $right->value),
            $left instanceof IntValue && $right instanceof FloatValue && $op === '-'
                => new FloatValue($left->value - $right->value),
            $left instanceof IntValue && $right instanceof FloatValue && $op === '*'
                => new FloatValue($left->value * $right->value),
            $left instanceof IntValue && $right instanceof FloatValue && $op === '/'
                => new FloatValue($left->value / $right->value),

            // float op int → float
            $left instanceof FloatValue && $right instanceof IntValue && $op === '+'
                => new FloatValue($left->value + $right->value),
            $left instanceof FloatValue && $right instanceof IntValue && $op === '-'
                => new FloatValue($left->value - $right->value),
            $left instanceof FloatValue && $right instanceof IntValue && $op === '*'
                => new FloatValue($left->value * $right->value),
            $left instanceof FloatValue && $right instanceof IntValue && $op === '/'
                => new FloatValue($left->value / $right->value),

            // string + string → string
            $left instanceof StringValue && $right instanceof StringValue && $op === '+'
                => new StringValue($left->value . $right->value),

            default => throw new SemanticError(
                "Invalid operation: " . get_class($left) . " $op " . get_class($right),
                $token
            ),
        };
    }
}