<?php

abstract readonly class ValueWrapper {}

readonly class IntValue extends ValueWrapper {
    public function __construct(public int $value) {}
}

readonly class FloatValue extends ValueWrapper {
    public function __construct(public float $value) {}
}

readonly class StringValue extends ValueWrapper {
    public function __construct(public string $value) {}
}

readonly class BoolValue extends ValueWrapper {
    public function __construct(public bool $value) {}
}

readonly class RuneValue extends ValueWrapper {
    public string $value;

    public function __construct(string $value) {
        if (mb_strlen($value) !== 1) {
            throw new \InvalidArgumentException("A Rune must be exactly one character.");
        }
        $this->value = $value;
    }
}

readonly class NilValue extends ValueWrapper {
    public function __construct() {}
}

readonly class VoidValue extends ValueWrapper {
    public function __construct() {}
}

readonly class FunctionValue extends ValueWrapper {
    public function __construct(public Invocable $invocable, public string $name) {}
}