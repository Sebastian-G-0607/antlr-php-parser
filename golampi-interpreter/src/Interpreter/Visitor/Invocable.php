<?php

interface Invocable
{
    public function arity(): int;
    public function invoke(array $args, InterpreterVisitor $visitor): ValueWrapper;
}