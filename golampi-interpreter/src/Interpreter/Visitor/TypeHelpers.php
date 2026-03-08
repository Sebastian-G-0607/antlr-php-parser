<?php

trait TypeHelpers
{
    public function getType(string $type): string
    {
        // support array types like "[5] int", "[10]string" or multi-dim "[3][2]int" via regex
        if (preg_match('/^(?:\[\d+\]\s*)+(\w+)$/', $type, $m)) {
            return ArrayValue::class;
        }

        return match ($type) {
            "int" => IntValue::class,
            "float" => FloatValue::class,
            "string" => StringValue::class,
            "bool" => BoolValue::class,
            "rune" => RuneValue::class,
            "nil" => NilValue::class,
            default => "Unknown type"
        };
    }

    public function defaultValue(string $type): ValueWrapper
    {
        // handle array default like "[3] int" or multi-dim "[3][2]int"
        // if (preg_match('/^(?:\[\d+\]\s*)+(\w+)$/', $type, $m)) {
        //     $innerType = $m[1];
        //     $languageClass = new LanguageClass("[]", [], null);
        //     $instance = new Instance($languageClass, function(Instance $instance) {
        //         return "[]";
        //     });
        //     return new ArrayValue($instance, $innerType);
        // }

        return match ($type) {
            "int" => new IntValue(0),
            "float" => new FloatValue(0.0),
            "string" => new StringValue(""),
            "bool" => new BoolValue(false),
            "rune" => new RuneValue("\0"),
            "nil" => new NilValue(),
            default => "Unknown type "
        };
    }

    public function constValue(string $type, $value): ValueWrapper
    {
        // handle array constant like "[2] string" or multi-dim like "[2][3]string"
        // if (preg_match('/^(?:\[\d+\]\s*)+(\w+)$/', $type, $m)) {
        //     $innerType = $m[1];
        //     $languageClass = new LanguageClass("[]", [], null);
        //     $instance = new Instance($languageClass, function(Instance $instance) {
        //         return "[]";
        //     });
        //     if (is_array($value)) {
        //         foreach ($value as $i => $v) {
        //             $instance->Set((string)$i, $v);
        //         }
        //     }
        //     return new ArrayValue($instance, $innerType);
        // }

        return match ($type) {
            "int" => new IntConstValue($value),
            "float" => new FloatConstValue($value),
            "string" => new StringConstValue($value),
            "bool" => new BoolConstValue($value),
            "rune" => new RuneConstValue($value),
            "nil" => new NilValue(),
            default => "Unknown type "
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
            "NilValue" => "nil",
            "ArrayValue" => "array",
            default => "Unknown type "
        };
    }
}