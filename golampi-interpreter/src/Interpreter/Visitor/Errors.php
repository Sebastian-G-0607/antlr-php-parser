<?php

use Antlr\Antlr4\Runtime\Error\Listeners\BaseErrorListener;
use Antlr\Antlr4\Runtime\Recognizer;
use Antlr\Antlr4\Runtime\Token;
use Antlr\Antlr4\Runtime\Error\Exceptions\RecognitionException;
use Antlr\Antlr4\Runtime\Error\Exceptions\ParseCancellationException;

class SemanticError extends Exception
{
    public function __construct(string $message, Token $token)
    {
        $fullMessage = $message . " in line " . $token->getLine() . ", column " . $token->getCharPositionInLine();
        parent::__construct($fullMessage);
    }
}

class RuntimeError extends Exception
{
    public function __construct(string $message, Token $token)
    {
        $fullMessage = "[Runtime Error] " . $message . " in line " . $token->getLine();
        parent::__construct($fullMessage);
    }
}

class LexicalErrorListener extends BaseErrorListener
{
    public function syntaxError(
        Recognizer $recognizer,
        ?object $offendingSymbol,
        int $line,
        int $charPositionInLine,
        string $msg,
        ?RecognitionException $e
    ): void {
        echo "Lexical error in line $line, column $charPositionInLine: $msg\n";
        throw new ParseCancellationException("Lexical error in line $line:$charPositionInLine - $msg");
    }
}

class SyntaxErrorListener extends BaseErrorListener
{
    public function syntaxError(
        Recognizer $recognizer,
        ?object $offendingSymbol,
        int $line,
        int $charPositionInLine,
        string $msg,
        ?RecognitionException $e
    ): void {
        echo "Syntax error in line $line, column $charPositionInLine: $msg\n";
        throw new ParseCancellationException("Syntax error in line $line:$charPositionInLine - $msg");
    }
}