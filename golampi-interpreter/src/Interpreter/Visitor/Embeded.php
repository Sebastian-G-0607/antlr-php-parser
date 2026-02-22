<?php

class Embeded
{
    public static function Generate(Environment $env)
    {
        $env->declareVariable("fmtPrintln", new FunctionValue(new FmtPrint(), "fmtPrintln"));
    }
}

class FmtPrint implements Invocable
{
    public function arity(): int
    {
        return -1;
    }

    public function invoke(array $args, InterpreterVisitor $visitor): ValueWrapper
    {
        if (sizeof($args) == 0) {
            throw new Exception("fmt.Println requires at least one argument");
        }

        $output = "";

        foreach ($args as $arg) {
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
                throw new \Exception("fmtPrintln: cannot print a void value");
            } elseif ($arg instanceof FunctionValue) {
                throw new \Exception("fmtPrintln: cannot print a function value '{$arg->name}'");
            } else if ($arg instanceof NilValue) {
                $output .= "nil";
            } 
            else {
                throw new \Exception("fmtPrintln: unsupported value type " . get_class($arg));
            }
            $output .= " ";
        }

        $output .= "\n";

        $visitor->output .= $output;

        return new VoidValue;
    }
}