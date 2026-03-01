<?php

use Context\ExpListContext;

class Embeded
{
    public static function Generate(Environment $env)
    {
        $env->declareVariable("fmtPrintln", new FunctionValue(new FmtPrint(), "fmtPrintln"));
        $env->declareVariable("len", new FunctionValue(new Len(), "len"));
        $env->declareVariable("now", new FunctionValue(new Now(), "now"));
        $env->declareVariable("substr", new FunctionValue(new Substr(),"substr"));
        $env->declareVariable("typeOf", new FunctionValue(new TypeOf(), "typeOf"));
    }
}

class FmtPrint implements Invocable
{
    public function arity(): int
    {
        return -1;
    }

    public function invoke(array $args, InterpreterVisitor $visitor, ?ExpListContext $context = null): ValueWrapper
    {
        if (sizeof($args) == 0) {
            throw new Exception("fmt.Println requires at least one argument");
        }

        $output = "";

        for ($i = 0; $i < count($args); $i++) {
            $arg = $args[$i];
            if ($arg instanceof IntValue) {
                $output .= (string)$arg->value;
            } elseif ($arg instanceof FloatValue) {
                $output .= (string)$arg->value;
            } elseif ($arg instanceof StringValue) {
                $output .= $arg->value;
            } elseif ($arg instanceof BoolValue) {
               $output .= $arg->value ? 'true' : 'false';
            } elseif ($arg instanceof RuneValue) {
                $output .= $arg->value;
            } elseif ($arg instanceof VoidValue) {
                $visitor->output .= $visitor->errorRepo->addSemantic("fmtPrintln: cannot print void value",
                    $context->expr($i)->start->getLine(), $context->expr($i)->start->getCharPositionInLine() + 1
                );
            } elseif ($arg instanceof FunctionValue) {
                $output .= $visitor->errorRepo->addSemantic("fmtPrintln: cannot print a function value '{$arg->name}'",
                    $context->expr($i)->start->getLine(), $context->expr($i)->start->getCharPositionInLine() + 1
                );
            } elseif ($arg instanceof NilValue) {
                $output .= "nil";
            } else {
                $visitor->output .= $visitor->errorRepo->addSemantic("fmtPrintln: unsupported value type " . get_class($arg),
                    $context->expr($i)->start->getLine(), $context->expr($i)->start->getCharPositionInLine() + 1
                );
            }
            $output .= " ";
        }

        $output .= "\n";

        $visitor->output .= $output;

        return new VoidValue();
    }
}

class Len implements Invocable
{
    public function arity(): int
    {
        return 1;
    }

    public function invoke(array $args, InterpreterVisitor $visitor, ?ExpListContext $context = null): ValueWrapper
    {
        if (sizeof($args) == 0) {
            throw new Exception("len requires exactly one argument");
        }

        $arg = $args[0];

        if ($arg instanceof StringValue) {
            return new IntValue(mb_strlen($arg->value));
        } //else if ($arg instanceof ArrayValue) {
            //lógica;
        //}
        else {
            throw new \Exception("len: unsupported value type " . get_class($arg));
        }

        return new IntValue(0);
    }
}

class Now implements Invocable
{
    public function arity(): int
    {
        return 0;
    }

    public function invoke(array $args, InterpreterVisitor $visitor, ?ExpListContext $context = null): ValueWrapper
    {
        if (sizeof($args) === 0 || $args === null) {
            return new StringValue(date('Y-m-d H:i:s'));
        }

        throw new Exception("now does not take any arguments");
    }
}

class Substr implements Invocable
{
    public function arity(): int
    {
        return 3;
    }

    public function invoke(array $args, InterpreterVisitor $visitor, ?ExpListContext $context = null): ValueWrapper
    {
        if (sizeof($args) !== 3) {
            throw new Exception("substr requires exactly three arguments");
        }

        $str = $args[0];
        $start = $args[1];
        $length = $args[2];

        if (!($str instanceof StringValue) || !($start instanceof IntValue) || !($length instanceof IntValue)) {
            throw new Exception("substr: invalid argument types");
        }

        return new StringValue(mb_substr($str->value, $start->value, $length->value));
    }
}

class TypeOf implements Invocable
{
    use TypeHelpers;
    public function arity(): int
    {
        return 1;
    }

    public function invoke(array $args, InterpreterVisitor $visitor, ?ExpListContext $context = null): ValueWrapper
    {
        if (sizeof($args) !== 1) {
            throw new Exception("typeOf requires exactly one argument");
        }

        $arg = $args[0];

        if (!($arg instanceof ValueWrapper)) {
            throw new Exception("typeOf: invalid argument type");
        }

        return new StringValue($this->resolveType(get_class($arg)));
    }
}