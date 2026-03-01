<?php

use Antlr\Antlr4\Runtime\CommonTokenStream;
use Antlr\Antlr4\Runtime\Error\Listeners\DiagnosticErrorListener;
use Antlr\Antlr4\Runtime\InputStream;
use ErrorsTable;

class InterpreterService
{
    public function interpret(string $code): array
    {
        $consoleOutput = "";
        $errorRepo = new ErrorsTable();

        try {
            // Análisis Léxico
            $input = InputStream::fromString($code);
            $lexer = new GolampiLexer($input);
            
            $lexer->removeErrorListeners();
            $lexer->addErrorListener(new LexicalErrorListener($errorRepo));
            $tokens = new CommonTokenStream($lexer);

            // --- 2. Análisis Sintáctico ---
            $parser = new GolampiParser($tokens);
            $parser->removeErrorListeners();
            $parser->addErrorListener(new SyntaxErrorListener($errorRepo));

            // Generar el AST. ANTLR se recuperará de errores sintácticos automáticamente.
            $tree = $parser->start();

            // Si el árbol tiene muchos errores de sintaxis, no tiene
            // sentido hacer análisis semántico.
            if ($errorRepo->hasErrors()) {
                return [
                    'output' => $errorRepo->formatAllErrors(),
                    'errors' => $errorRepo->toArray(),
                    'environment' => []
                ];
            }

            // Primera Pasada de declaraciones
            $declarationsVisitor = new DeclarationVisitor($errorRepo);
            $declarationsVisitor->visit($tree);

            // Si hay errores de tipos, variables duplicadas, etc., abortamos la ejecución
            if ($errorRepo->hasErrors()) {
                return [
                    'output' => $declarationsVisitor->output,
                    'errors' => $errorRepo->toArray(),
                    'environment' => $declarationsVisitor->currentEnvironment->variables
                ];
            }

            // Extraer el estado recolectado
            $globalEnv = $declarationsVisitor->currentEnvironment;
            $functionsMap = $declarationsVisitor->functions;
            $output = $declarationsVisitor->output;

            // --- 4. Segunda Pasada: Ejecución ---
            $visitor = new InterpreterVisitor($globalEnv, $functionsMap, $errorRepo, $output);
            $visitor->executeMain();
            $consoleOutput = $visitor->output;
        }
        catch (ReturnException $e) {
            $consoleOutput = (isset($visitor) ? $visitor->output : '') . $errorRepo->add(new InterpreterError(ErrorType::Semantic, "Return statement outside of function", 0, 0));
        }
        catch (BreakException $e){
            $consoleOutput = (isset($visitor) ? $visitor->output : '') . $errorRepo->add(new InterpreterError(ErrorType::Semantic, "Break statement outside of loop", 0, 0));
        }
        catch (ContinueException $e){
            $consoleOutput = (isset($visitor) ? $visitor->output : '') . $errorRepo->add(new InterpreterError(ErrorType::Semantic, "Continue statement outside of loop", 0, 0));
        }
        catch (\Exception $e) {
            $consoleOutput = (isset($visitor) ? $visitor->output : '') . $errorRepo->add(new InterpreterError(ErrorType::Fatal, $e->getMessage(), 0, 0));
        }

        return [
            'output'      => $consoleOutput,
            'errors'      => $errorRepo->toArray(),
            'environment' => isset($globalEnv) ? $globalEnv->variables : [],
        ];
    }
}
