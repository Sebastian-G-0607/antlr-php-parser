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
use Context\RuneContext;
use Context\IdContext;
use Context\CalleeContext;
use Context\ExpListContext;
use Context\FuncCallContext;
use Context\ArrayLiteralExprContext;
use Context\ArrayTypeAltContext;
use Context\ArrayAccessContext;
use LanguageArray;

trait ExpresionesHandler
{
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

    public function visitRune(RuneContext $context): ValueWrapper
    {
        // quitar las comillas simples
        $raw = $context->Rune()->getText();
        $inner = substr($raw, 1, -1);
        return new RuneValue($inner);
    }
    public function visitId(IdContext $context): ValueWrapper
    {
        $name = $context->ID()->getText();
        try {
            return $this->currentEnvironment->getVariable($name, $context->getStart());
        } catch (SemanticError $e) {
            $token = $context->getStart();
            $this->output .= $this->errorRepo->addSemantic("Variable '$name' not found", $token->getLine(), $token->getCharPositionInLine() + 1);
            return new NilValue();
        }
    }

    public function visitCallee(CalleeContext $context): ValueWrapper
    {
        $callee = $this->visit($context->expr());

        foreach ($context->call() as $call) {
            if ($call instanceof FuncCallContext) {
                if (!($callee instanceof FunctionValue)) {
                    $token = $context->getStart();
                    $this->output .= $this->errorRepo->addSemantic(
                        "Cannot call a non-function value: " . get_class($callee),
                        $token->getLine(), $token->getCharPositionInLine() + 1
                    );
                    return new NilValue();
                }
                $callee = $this->invokeFuncCall($callee->invocable, $call->expList());
            }
            else if ($call instanceof ArrayAccessContext) {
                if ($callee instanceof InstanceValue){
                    $instance = $callee->instance;
                    $index = $this->visit($call->expr());

                    if ($index instanceof IntValue)
                    {
                        $callee = $instance->Get((string)$index->value);
                    }
                    else
                    {
                        $this->output .= $this->errorRepo->addSemantic(
                            "Array index must be an integer",
                            $call->getStart()->getLine(), $call->getStart()->getCharPositionInLine() + 1
                        );
                    }

                }
                else {
                    $token = $context->getStart();
                    $this->output .= $this->errorRepo->addSemantic(
                        "Cannot index a non-array value: " . get_class($callee),
                        $token->getLine(), $token->getCharPositionInLine() + 1
                    );
                    return new NilValue();
                }
            }
        }

        return $callee;
    }

    public function invokeFuncCall(Invocable $invocable, ?ExpListContext $context): ValueWrapper
    {
        $arguments = [];

        if ($context !== null)
        {
            foreach ($context->expr() as $index => $expr) {
                array_push($arguments, $this->visit($expr));
            }
        }
        
        if ($invocable->arity() !== -1){    // si la función no es variádica, validar número de argumentos
            if ($context !== null && count($arguments) !== $invocable->arity()) {
                $token = $context->getStart();
                $this->output .= $this->errorRepo->addSemantic(
                    "Expected " . $invocable->arity() . " arguments, got " . count($arguments),
                    $token->getLine(), $token->getCharPositionInLine() + 1
                );
                return new NilValue();
            }
        }
            
        $returnValue = $invocable->invoke($arguments, $this, $context);
        if ($returnValue === null) {
            return new VoidValue();
        }
        if ($returnValue instanceof MultipleReturnValue and count($returnValue->value) == 1) {
            return $returnValue->value[0];
        }
        return $returnValue;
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

    public function visitArrayLiteralExpr(ArrayLiteralExprContext $context): ValueWrapper{
        $indexes = [];
        if ($context->type() !== null && $context->type() instanceof ArrayTypeAltContext) {
            $arrayTypeCtx = $context->type();

            foreach($arrayTypeCtx->expr() as $expr) {
                $index = $this->visit($expr);
                if (!($index instanceof IntValue)) {
                    $token = $arrayTypeCtx->getStart();
                    $this->output .= $this->errorRepo->addSemantic(
                        "Array size must be an integer",
                        $token->getLine(), $token->getCharPositionInLine() + 1
                    );
                    return new NilValue();
                }
                array_push($indexes, $index->value);
            }
            return $this->getArray($context, $indexes, $arrayTypeCtx->primitive()->getText());
        }
        $this->output .= $this->errorRepo->addSemantic(
            "Array type is required for array literals",
             $context->getStart()->getLine(), $context->getStart()->getCharPositionInLine() + 1
        );
        return new NilValue();
    }

    public function getArray(ArrayLiteralExprContext $context, array $indexes, string $type): ValueWrapper
    {
        // obtener la clase del arreglo
        $arrayType = $this->getType($type);

        // caso base: solo hay un índice
        if (count($indexes) === 1)
        {
            if ($indexes[0] === count($context->expList()->expr()))
            {
                $args = [];
                for ($i = 0; $i < $indexes[0]; $i++) {
                    $value = $this->visit($context->expList()->expr($i));
                    if (!($value instanceof $arrayType)) {
                        $token = $context->expList()->expr($i)->getStart();
                        $this->output .= $this->errorRepo->addSemantic(
                            "Expected type $type, got " . $this->resolveType(get_class($value)),
                            $token->getLine(), $token->getCharPositionInLine() + 1
                        );
                        return new NilValue;
                    }
                    array_push($args, $value);
                }
                $arrayClass = new LanguageArray();
                $arrayClass->SetType($context->type()->getText());
                $instanceValue = $arrayClass->invoke($args, $this);
                return $instanceValue;
            }
            else
            {
                $token = $context->getStart();
                $this->output .= $this->errorRepo->addSemantic(
                    "Expected " . $indexes[0] . " elements, got " . count($context->expList()->expr()),
                    $token->getLine(), $token->getCharPositionInLine() + 1
                );
                return new NilValue();
            }
        }

        // caso recursivo: hay más de un índice, se debe construir el arreglo multidimensional
        else
        {
            // contar que los hijos sea igual al valor del primer índice
            if ($indexes[0] !== count($context->expList()->expr())) {
                $token = $context->getStart();
                $this->output .= $this->errorRepo->addSemantic(
                    "Expected " . $indexes[0] . " elements, got " . count($context->expList()->expr()),
                    $token->getLine(), $token->getCharPositionInLine() + 1
                );
                return new NilValue();
            }
            $args = [];
            for ($i = 0; $i < $indexes[0]; $i++) {
                $value = $this->getArray($context->expList()->expr($i), array_slice($indexes, 1), $type);
                array_push($args, $value); 
            }
            $arrayClass = new LanguageArray();
            $instanceValue = $arrayClass->invoke($args, $this);
            return $instanceValue;
        }
    }

    public function visitParens(ParensContext $context): ValueWrapper
    {
        return $this->visit($context->expr());
    }

    // ── Negación unaria ────────────────────────────────────────

    public function visitNegate(NegateContext $context): ValueWrapper
    {
        $value = $this->visit($context->expr());

        if ($value instanceof IntValue)   return new IntValue(-$value->value);
        if ($value instanceof FloatValue) return new FloatValue(-$value->value);

        $token = $context->getStart();
        $this->output .= $this->errorRepo->addSemantic(
            "Cannot negate type " . get_class($value),
            $token->getLine(), $token->getCharPositionInLine() + 1
        );
        return new NilValue();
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

            // int ± rune → int
            $left instanceof IntValue && $right instanceof RuneValue && $op === '+'
                => new IntValue($left->value + ord($right->value)),
            $left instanceof IntValue && $right instanceof RuneValue && $op === '-'
                => new IntValue($left->value - ord($right->value)),

            // rune ± int → int
            $left instanceof RuneValue && $right instanceof IntValue && $op === '+'
                => new IntValue(ord($left->value) + $right->value),
            $left instanceof RuneValue && $right instanceof IntValue && $op === '-'
                => new IntValue(ord($left->value) - $right->value),

            // float ± rune → float
            $left instanceof FloatValue && $right instanceof RuneValue && $op === '+'
                => new FloatValue($left->value + ord($right->value)),
            $left instanceof FloatValue && $right instanceof RuneValue && $op === '-'
                => new FloatValue($left->value - ord($right->value)),
            
            // rune ± float → float
            $left instanceof RuneValue && $right instanceof FloatValue && $op === '+'
                => new FloatValue(ord($left->value) + $right->value),
            $left instanceof RuneValue && $right instanceof FloatValue && $op === '-'
                => new FloatValue(ord($left->value) - $right->value),

            // rune ± rune → int
            $left instanceof RuneValue && $right instanceof RuneValue && $op === '+'
                => new IntValue(ord($left->value) + ord($right->value)),
            $left instanceof RuneValue && $right instanceof RuneValue && $op === '-'
                => new IntValue(ord($left->value) - ord($right->value)),

            default => new NilValue(),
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
            $token = $context->getStart();
            $this->output .= $this->errorRepo->addSemantic("Division by zero", $token->getLine(), $token->getCharPositionInLine() + 1);
            return new NilValue();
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

            // int op rune → int
            $left instanceof IntValue && $right instanceof RuneValue && $op === '*'
                => new IntValue($left->value * ord($right->value)),
            $left instanceof IntValue && $right instanceof RuneValue && $op === '/'
                => new IntValue(intdiv($left->value, ord($right->value))),
            $left instanceof IntValue && $right instanceof RuneValue && $op === '%'
                => new IntValue($left->value % ord($right->value)),
            
            // float op rune → float
            $left instanceof FloatValue && $right instanceof RuneValue && $op === '*'
                => new FloatValue($left->value * ord($right->value)),
            $left instanceof FloatValue && $right instanceof RuneValue && $op === '/'
                => new FloatValue($left->value / ord($right->value)),
            
            // rune op int → int
            $left instanceof RuneValue && $right instanceof IntValue && $op === '*'
                => new IntValue(ord($left->value) * $right->value),
            $left instanceof RuneValue && $right instanceof IntValue && $op === '/'
                => new IntValue(intdiv(ord($left->value), $right->value)),
            $left instanceof RuneValue && $right instanceof IntValue && $op === '%'
                => new IntValue(ord($left->value) % $right->value),

            // rune op float → float
            $left instanceof RuneValue && $right instanceof FloatValue && $op === '*'
                => new FloatValue(ord($left->value) * $right->value),
            $left instanceof RuneValue && $right instanceof FloatValue && $op === '/'
                => new FloatValue(ord($left->value) / $right->value),

            // rune op rune → int
            $left instanceof RuneValue && $right instanceof RuneValue && $op === '*'
                => new IntValue(ord($left->value) * ord($right->value)),
            $left instanceof RuneValue && $right instanceof RuneValue && $op === '/'
                => new IntValue(intdiv(ord($left->value), ord($right->value)) * $right->value),
            $left instanceof RuneValue && $right instanceof RuneValue && $op === '%'
                => new IntValue((ord($left->value) % ord($right->value))),

            // string * int → string (repetición)
            $left instanceof StringValue && $right instanceof IntValue && $op === '*'
                => new StringValue(str_repeat($left->value, $right->value)),

            default => new NilValue(),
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

            // int op rune
            $left instanceof IntValue && $right instanceof RuneValue
                => new BoolValue($this->compareValues($left->value, ord($right->value), $op)),
            
            // float op rune
            $left instanceof FloatValue && $right instanceof RuneValue
                => new BoolValue($this->compareValues($left->value, ord($right->value), $op)),
            
            // rune op int
            $left instanceof RuneValue && $right instanceof IntValue
                => new BoolValue($this->compareValues(ord($left->value), $right->value, $op)),

            // rune op float
            $left instanceof RuneValue && $right instanceof FloatValue
                => new BoolValue($this->compareValues(ord($left->value), $right->value, $op)),
            
            // rune op rune
            $left instanceof RuneValue && $right instanceof RuneValue
                => new BoolValue($this->compareValues(ord($left->value), ord($right->value), $op)),

            default => null,
        };

        if ($result === null) {
            $token = $context->getStart();
            $this->output .= $this->errorRepo->addSemantic(
                "Invalid comparison: " . get_class($left) . " $op " . get_class($right),
                $token->getLine(), $token->getCharPositionInLine() + 1
            );
            return new NilValue();
        }

        return $result;
    }

    // ── Igualdad (==, != ──────────────────────────────────────

    public function visitEquality(EqualityContext $context): ValueWrapper
    {
        $left  = $this->visit($context->expr(0));
        $right = $this->visit($context->expr(1));
        $op    = $context->op->getText();

        $result = match (true) {
            // int == int
            $left instanceof IntValue && $right instanceof IntValue
                => $left->value === $right->value,

            // int == float -> bool
            $left instanceof IntValue && $right instanceof FloatValue
                => $left->value == $right->value,

            // int == rune -> bool
            $left instanceof IntValue && $right instanceof RuneValue
                => $left->value == ord($right->value),

            // float == float
            $left instanceof FloatValue && $right instanceof FloatValue
                => $left->value === $right->value,

            // float == int -> bool
            $left instanceof FloatValue && $right instanceof IntValue
                => $left->value == $right->value,

            // float == rune -> bool
            $left instanceof FloatValue && $right instanceof RuneValue
                => $left->value == ord($right->value),

            // bool == bool
            $left instanceof BoolValue && $right instanceof BoolValue
                => $left->value === $right->value,
            
            // rune == int
            $left instanceof BoolValue && $right instanceof BoolValue
                => $left->value === $right->value,

            // rune == float
            $left instanceof RuneValue && $right instanceof FloatValue
                => ord($left->value) == $right->value,
            
            // rune == rune
            $left instanceof RuneValue && $right instanceof RuneValue
                => $left->value === $right->value,
            
            // string == string
            $left instanceof StringValue && $right instanceof StringValue
                => $left->value === $right->value,

            default => new NilValue(),
        };

        return new BoolValue($op === '==' ? $result : !$result);
    }

    // ── Lógicas ────────────────────────────────────────────────

    public function visitAnd(AndContext $context): ValueWrapper
    {
        $left = $this->visit($context->expr(0));

        if (!($left instanceof BoolValue)) {
            $token = $context->getStart();
            $this->output .= $this->errorRepo->addSemantic("Left operand of '&&' must be bool", $token->getLine(), $token->getCharPositionInLine() + 1);
            return new BoolValue(false);
        }

        // Cortocircuito: si left es false, no evaluar right
        if (!$left->value) {
            return new BoolValue(false);
        }

        $right = $this->visit($context->expr(1));

        if (!($right instanceof BoolValue)) {
            $token = $context->getStart();
            $this->output .= $this->errorRepo->addSemantic("Right operand of '&&' must be bool", $token->getLine(), $token->getCharPositionInLine() + 1);
            return new BoolValue(false);
        }

        return new BoolValue($left->value && $right->value);
    }

    public function visitOr(OrContext $context): ValueWrapper
    {
        $left = $this->visit($context->expr(0));

        if (!($left instanceof BoolValue)) {
            $token = $context->getStart();
            $this->output .= $this->errorRepo->addSemantic("Left operand of '||' must be bool", $token->getLine(), $token->getCharPositionInLine() + 1);
            return new BoolValue(false);
        }

        // Cortocircuito: si left es true, no evaluar right
        if ($left->value) {
            return new BoolValue(true);
        }

        $right = $this->visit($context->expr(1));

        if (!($right instanceof BoolValue)) {
            $token = $context->getStart();
            $this->output .= $this->errorRepo->addSemantic("Right operand of '||' must be bool", $token->getLine(), $token->getCharPositionInLine() + 1);
            return new BoolValue(false);
        }

        return new BoolValue($left->value || $right->value);
    }

    public function visitAssign(AssignContext $context): ValueWrapper
    {
        $leftExpr = $this->visit($context->expr(0));

        if ($leftExpr instanceof ConstWrapper) {
            $this->output .= $this->errorRepo->addSemantic("Cannot assign a constant value", $context->getStart()->getLine(), $context->getStart()->getCharPositionInLine() + 1);
            return new NilValue();
        }
        $op       = $context->asgnOp()->getText();
        $right    = $this->visit($context->expr(1));

        // El lado izquierdo debe ser un identificador
        if (!($context->expr(0) instanceof IdContext)) {
            $token = $context->getStart();
            $this->output .= $this->errorRepo->addSemantic("Invalid assignment target", $token->getLine(), $token->getCharPositionInLine() + 1);
            return new NilValue();
        }

        $name  = $context->expr(0)->getText();
        $token = $context->expr(1)->getStart();

        // comprobar que sean del mismo tipo el valor nuevo con el valor actual
        try {
            $currentValue = $this->currentEnvironment->getVariable($name, $token);
        } catch (SemanticError $e) {
            $this->output .= $this->errorRepo->addSemantic("Variable '$name' not found", $token->getLine(), $token->getCharPositionInLine() + 1);
            return new NilValue();
        }

        if (get_class($currentValue) !== get_class($right)) {
            $this->output .= $this->errorRepo->addSemantic(
                "Type mismatch in assignment: cannot assign " . get_class($right) . " to " . get_class($currentValue),
                $token->getLine(), $token->getCharPositionInLine() + 1
            );
            return new NilValue();
        }

        if ($op === '=') {
            try {
                return $this->currentEnvironment->assignVariable($name, $right, $token);
            } catch (SemanticError $e) {
                $this->output .= $this->errorRepo->addSemantic("Variable '$name' not found", $token->getLine(), $token->getCharPositionInLine() + 1);
                return new NilValue();
            }
        }

        try {
            $current = $this->currentEnvironment->getVariable($name, $token);
        } catch (SemanticError $e) {
            $this->output .= $this->errorRepo->addSemantic("Variable '$name' not found", $token->getLine(), $token->getCharPositionInLine() + 1);
            return new NilValue();
        }

        $compoundOp = substr($op, 0, 1);
        $newValue   = $this->computeArithmetic($current, $right, $compoundOp, $context->getStart());

        if ($newValue instanceof NilValue) {
            return new NilValue();
        }

        try {
            return $this->currentEnvironment->assignVariable($name, $newValue, $token);
        } catch (SemanticError $e) {
            $this->output .= $this->errorRepo->addSemantic("Variable '$name' not found", $token->getLine(), $token->getCharPositionInLine() + 1);
            return new NilValue();
        }
    }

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
            $this->output .= $this->errorRepo->addSemantic("Division by zero", $token->getLine(), $token->getCharPositionInLine() + 1);
            return new NilValue();
        }

        $result = match (true) {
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

            default => null,
        };

        if ($result === null) {
            $this->output .= $this->errorRepo->addSemantic(
                "Invalid operation: " . get_class($left) . " $op " . get_class($right),
                $token->getLine(), $token->getCharPositionInLine() + 1
            );
            return new NilValue();
        }

        return $result;
    }
}