<?php

namespace App\Service;

use Antlr\Antlr4\Runtime\CommonTokenStream;
use Antlr\Antlr4\Runtime\Error\Listeners\DiagnosticErrorListener;
use Antlr\Antlr4\Runtime\InputStream;
use GolampiLexer;
use GolampiParser;
use InterpreterVisitor;
use LexicalErrorListener;
use SyntaxErrorListener;
use DeclarationVisitor;
use Exception;

class InterpreterService
{
    /**
     * @param string $code Código fuente a interpretar
     * @return array Resultado de la interpretación
     * @throws Exception
     */
    public function interpret(string $code): array
    {
        try {
            $input = InputStream::fromString($code);
            $lexer = new GolampiLexer($input);

            $lexer->removeErrorListeners();
            $lexer->addErrorListener(new LexicalErrorListener());

            $tokens = new CommonTokenStream($lexer);
            $parser = new GolampiParser($tokens);
            $parser->addErrorListener(new DiagnosticErrorListener());

            $parser->removeErrorListeners();
            $lexer->addErrorListener(new SyntaxErrorListener());

            $tree = $parser->start();

            $declarationsVisitor = new DeclarationVisitor();
            $declarationsVisitor->visit($tree);

            $visitor = new InterpreterVisitor();
            $result = $visitor->visit($tree);
            $console = $visitor->output;
            
            return [
                'output' => $console,
                'parsed' => true
            ];
            
        } catch (Exception $e) {
            throw new Exception("Error durante el parseo: " . $e->getMessage());
        }
    }
}
