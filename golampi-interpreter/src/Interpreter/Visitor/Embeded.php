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
            $val = $arg->value;
            if (is_bool($val)) {
            $output .= $val ? 'true' : 'false';
            } elseif (is_null($val)) {
            $output .= 'null';
            } elseif (is_array($val)) {
            $output .= json_encode($val);
            } elseif (is_object($val)) {
            $output .= method_exists($val, '__toString') ? (string)$val : json_encode($val);
            } else {
            $output .= (string)$val;
            }
        }

        $output .= "\n";

        $visitor->output .= $output;

        return new VoidValue;
    }
}