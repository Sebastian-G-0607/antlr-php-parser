<?php

use Antlr\Antlr4\Runtime\CommonTokenStream;
use Antlr\Antlr4\Runtime\Error\Listeners\DiagnosticErrorListener;
use Antlr\Antlr4\Runtime\InputStream;

class InterpreterService
{
    /**
     * @param string $code Código fuente a interpretar
     * @return array Resultado de la interpretación
     * @throws Exception
     */
    public function interpret(string $code): array
    {
        $consoleOutput = "";
        try {
            // --- 1. Análisis Léxico ---
            $input = InputStream::fromString($code);
            $lexer = new GolampiLexer($input);
            
            // Limpiar y asignar Listener Léxico
            $lexer->removeErrorListeners();
            $lexicalListener = new LexicalErrorListener();
            $lexer->addErrorListener($lexicalListener);

            $tokens = new CommonTokenStream($lexer);

            // --- 2. Análisis Sintáctico ---
            $parser = new GolampiParser($tokens);
            
            // Limpiar y asignar Listener Sintáctico
            $parser->removeErrorListeners();
            $syntaxListener = new SyntaxErrorListener();
            $parser->addErrorListener($syntaxListener);

            // Generar el AST (Árbol de Sintaxis Abstracta)
            $tree = $parser->start();
            $out = $tree->toStringTree();

            // VALIDACIÓN: Detenerse si hay errores léxicos o sintácticos
            // if ($lexicalListener->hasErrors() || $syntaxListener->hasErrors()) {
            //     throw new \Exception("Se encontraron errores de sintaxis. Compilación detenida.");
            // }

            // --- 3. Primera Pasada: Declaraciones (Globales y Funciones) ---
            $declarationsVisitor = new DeclarationVisitor();
            $declarationsVisitor->visit($tree);

            // Extraer el estado recolectado
            $globalEnv = $declarationsVisitor->currentEnvironment;
            $functionsMap = $declarationsVisitor->functions;

            // --- 4. Segunda Pasada: Ejecución ---
            $visitor = new InterpreterVisitor($globalEnv, $functionsMap);
            
            // Arrancar el programa desde el punto de entrada
            $visitor->executeMain();
            
            // Obtener la salida
            $consoleOutput = $visitor->output;

        } catch (\Exception $e) {
            // Capturamos cualquier SemanticError lanzado por los visitors
            $consoleOutput = "Error en tiempo de ejecución: " . $e->getMessage();
        }

        return [
            'output' => $consoleOutput,
            // Puede retornar también el entorno final si le sirve para debugging
            'environment' => isset($globalEnv) ? $globalEnv->variables : [] 
        ];
    }
}
