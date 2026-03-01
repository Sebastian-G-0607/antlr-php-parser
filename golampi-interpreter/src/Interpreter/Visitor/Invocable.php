<?php

use Context\ExpListContext;

interface Invocable
{
    public function arity(): int;
    public function invoke(array $args, InterpreterVisitor $visitor, ?ExpListContext $context = null): ValueWrapper;
}