<?php

abstract readonly class ValueWrapper {}
interface ConstWrapper {}

readonly class IntValue extends ValueWrapper {
    public function __construct(public int $value) {}
}

readonly class IntConstValue extends IntValue implements ConstWrapper {
    public function __construct(int $value) {
        parent::__construct($value);
    }
}

readonly class FloatValue extends ValueWrapper {
    public function __construct(public float $value) {}
}

readonly class FloatConstValue extends FloatValue implements ConstWrapper {
    public function __construct(float $value) {
        parent::__construct($value);
    }
}

readonly class StringValue extends ValueWrapper {
    public function __construct(public string $value) {}
}

readonly class StringConstValue extends StringValue implements ConstWrapper {
    public function __construct(string $value) {
        parent::__construct($value);
    }
}

readonly class BoolValue extends ValueWrapper {
    public function __construct(public bool $value) {}
}

readonly class BoolConstValue extends BoolValue implements ConstWrapper {
    public function __construct(bool $value) {
        parent::__construct($value);
    }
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

readonly class RuneConstValue extends RuneValue implements ConstWrapper {
    public function __construct(string $value) {
        parent::__construct($value);
    }
}

readonly class MultipleReturnValue extends ValueWrapper {
    public function __construct(public array $value) {}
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