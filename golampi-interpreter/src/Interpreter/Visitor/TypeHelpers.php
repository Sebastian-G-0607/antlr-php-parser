<?php

trait TypeHelpers
{
    public function getType(string $type): string
    {
        return match ($type) {
            "int" => IntValue::class,
            "float" => FloatValue::class,
            "string" => StringValue::class,
            "bool" => BoolValue::class,
            "rune" => RuneValue::class,
            default => throw new \InvalidArgumentException("Unknown type: $type"),
        };
    }

    public function defaultValue(string $type): ValueWrapper
    {
        return match ($type) {
            "int" => new IntValue(0),
            "float" => new FloatValue(0.0),
            "string" => new StringValue(""),
            "bool" => new BoolValue(false),
            "rune" => new RuneValue("\0"),
            default => throw new \InvalidArgumentException("Unknown type: $type"),
        };
    }

    public function constValue(string $type, $value): ValueWrapper
    {
        return match ($type) {
            "int" => new IntConstValue($value),
            "float" => new FloatConstValue($value),
            "string" => new StringConstValue($value),
            "bool" => new BoolConstValue($value),
            "rune" => new RuneConstValue($value),
            default => throw new \InvalidArgumentException("Unknown type: $type"),
        };
    }

    private function resolveType(string $type): string
    {
        return match ($type) {
            "IntValue" => "int",
            "FloatValue" => "float",
            "StringValue" => "string",
            "BoolValue" => "bool",
            "RuneValue" => "rune",
            default => throw new \InvalidArgumentException("Unknown type: $type"),
        };
    }
}