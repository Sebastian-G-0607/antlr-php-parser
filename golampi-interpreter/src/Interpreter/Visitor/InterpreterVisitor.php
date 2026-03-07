<?php

use Context\ArrayAccessContext;
use Context\ArrayTypeAltContext;
use Context\AssignContext;
use Context\DeclContext;
use Context\ExprContext;
use Context\VarDclContext;
use Context\ShortVarDclContext;
use Context\BlockStmtContext;
use Context\ConstDclContext;
use Context\IfStmtContext;
use Context\SwitchStmtContext;
use Context\ForStmtContext;
use Context\ContinueStmtContext;
use Context\ReturnStmtContext;
use Context\BreakStmtContext;
use Context\ArrayLiteralExprContext;
use Slim\Psr7\Message;

class InterpreterVisitor extends GolampiBaseVisitor
{
    use ExpresionesHandler;
    use TypeHelpers;
    public string $output;
    public array $functions = [];
    public Environment $currentEnvironment;

    public function __construct(Environment $globalEnvironment, array $functions, public ErrorsTable $errorRepo, string $output = ""){
        $this->currentEnvironment = $globalEnvironment;
        $this->functions = $functions;
        $this->output = $output;
        Embeded::Generate($this->currentEnvironment);
    }

    // ejecutar main
    public function executeMain(): void
    {
        if (!isset($this->functions['main'])) {
            $this->output .= $this->errorRepo->addSemantic("Function 'main' not found", 0, 0);
            return;
        }
        
        $mainCtx = $this->functions['main'];

        try {
            foreach ($mainCtx->inst() as $inst) {
                $this->visit($inst);
            }
        }
        catch (ReturnException $e) {
            $this->output .= $this->errorRepo->addSemantic($e->getMessage(), $e->line, $e->column);
        }
        catch (BreakException $e) {
            $this->output .= $this->errorRepo->addSemantic($e->getMessage(), $e->line, $e->column);
        }
        catch (ContinueException $e) {
            $this->output .= $this->errorRepo->addSemantic($e->getMessage(), $e->line, $e->column);
        }
        catch (\Exception $e) {
            $this->output .= $this->errorRepo->addSemantic($e->getMessage(), 0, 0);
        }
    }

    public function visitArrayAccess(ArrayAccessContext $context)
    {

    }

    public function visitBlockStmt(BlockStmtContext $context): ValueWrapper
    {
        $newEnvironment = new Environment($this->currentEnvironment);
        $previousEnvironment = $this->currentEnvironment;
        $this->currentEnvironment = $newEnvironment;

        foreach ($context->inst() as $inst) {
            $this->visit($inst);
        }

        $this->currentEnvironment = $previousEnvironment;
        return new VoidValue();
    }

    public function visitVarDcl(VarDclContext $ctx): mixed
    {
        if (count($ctx->ID()) === 1){
            $name = $ctx->ID(0)->getText();
            $token = $ctx->ID(0)->getSymbol();
    
            if ($ctx->expr() !== null) {
                // comprobar que solo viene una expresión
                if (count($ctx->expr()) !== 1) {
                    $this->output .= $this->errorRepo->addSemantic(
                        "Only one expression allowed in variable declaration",
                        $ctx->getStart()->getLine(), $ctx->getStart()->getCharPositionInLine() + 1
                    );
                    return null;
                }
                // se comprueba si el tipo es arreglo
                if ($ctx->type() instanceof ArrayTypeAltContext) {
                    // se comprueba que vengan las misma dimensiones en el tipo declarado y el literal de arreglo
                    $arrayTypeCtx = $ctx->type();
                    $indexes = [];
                    foreach ($arrayTypeCtx->expr() as $indexExpr) {
                        $indexValue = $this->visit($indexExpr);
                        if (!($indexValue instanceof IntValue)) {
                            $this->output .= $this->errorRepo->addSemantic(
                                "Array size must be an integer",
                                $indexExpr->getStart()->getLine(), $indexExpr->getStart()->getCharPositionInLine() + 1
                            );
                            return null;
                        }
                        array_push($indexes, $indexValue->value);
                    }

                    if (!($ctx->expr(0) instanceof ArrayLiteralExprContext)) {
                        $this->output .= $this->errorRepo->addSemantic(
                            "Expected array literal",
                            $ctx->getStart()->getLine(), $ctx->getStart()->getCharPositionInLine() + 1
                        );
                        return null;
                    }

                    /** @var ArrayLiteralExprContext $arrayLiteralCtx */
                    $arrayIndexes = [];
                    $arrayLiteralCtx = $ctx->expr(0);
                    if ($arrayLiteralCtx->type() !== null) {
                        foreach ($arrayLiteralCtx->type()->expr() as $expr) {
                            $value = $this->visit($expr);
                            if (!($value instanceof IntValue)) {
                                $this->output .= $this->errorRepo->addSemantic(
                                    "Array size must be an integer",
                                    $expr->getStart()->getLine(), $expr->getStart()->getCharPositionInLine() + 1
                                );
                                return null;
                            }
                            array_push($arrayIndexes, $value->value);
                        }
                    }
                    if (count($indexes) !== count($arrayIndexes)) {
                        $this->output .= $this->errorRepo->addSemantic(
                            "Array size in type declaration does not match array literal",
                            $ctx->getStart()->getLine(), $ctx->getStart()->getCharPositionInLine() + 1
                        );
                        return null;
                    }

                    for ($i = 0; $i < count($indexes); $i++) {
                        if ($indexes[$i] !== $arrayIndexes[$i]) {
                            $this->output .= $this->errorRepo->addSemantic(
                                "Array size in type declaration does not match array literal",
                                $ctx->getStart()->getLine(), $ctx->getStart()->getCharPositionInLine() + 1
                            );
                            return null;
                        }
                    }

                    $value = $this->visit($ctx->expr(0));
                }
                else
                {
                    // se obtiene el tipo declarado
                    $type = $ctx->type()->getText();
                    $languageType = $this->getType($type);
    
                    // se obtiene el valor de la expresión
                    $value = $this->visit($ctx->expr(0));
    
                    // se verifica que el tipo del valor coincida con el tipo declarado
                    if (!($value instanceof $languageType)) {
                        $this->output .= $this->errorRepo->addSemantic(
                            "Type mismatch: expected $type",
                            $token->getLine(), $token->getCharPositionInLine() + 1
                        );
                        return null;
                    }
                }
            } else {
                $type = $ctx->type()->getText();
                $value = $this->defaultValue($type);
            }
    
            try {
                $this->currentEnvironment->declareVariable($name, $value, $token);
            } catch (SemanticError $e) {
                $this->output .= $this->errorRepo->addSemantic(
                    "Variable '$name' already declared",
                    $token->getLine(), $token->getCharPositionInLine() + 1
                );
            }
    
            return null;
        }

        if ($ctx->type() instanceof ArrayTypeAltContext) {
            $this->output .= $this->errorRepo->addSemantic(
                "Multiple variable declaration with array types is not supported",
                $ctx->getStart()->getLine(), $ctx->getStart()->getCharPositionInLine() + 1
            );
            return null;
        }

        $ids   = $ctx->ID();
        $exprs = $ctx->expr();
        $type  = $ctx->type()->getText();
        $languageType = $this->getType($type);

        if (count($exprs) > 0 && count($ids) !== count($exprs)) {
            $this->output .= $this->errorRepo->addSemantic(
                "Number of variables and expressions do not match",
                $ids[0]->getSymbol()->getLine(), $ids[0]->getSymbol()->getCharPositionInLine() + 1
            );
            return null;
        }

        for ($i = 0; $i < count($ids); $i++) {
            $name  = $ids[$i]->getText();
            $token = $ids[$i]->getSymbol();

            if (count($exprs) > 0) {
                $value = $this->visit($exprs[$i]);

                if (!($value instanceof $languageType)) {
                    $this->output .= $this->errorRepo->addSemantic(
                        "Type mismatch: expected $type",
                        $token->getLine(), $token->getCharPositionInLine() + 1
                    );
                    continue;
                }
            } else {
                $value = $this->defaultValue($type);
            }

            try {
                $this->currentEnvironment->declareVariable($name, $value, $token);
            } catch (SemanticError $e) {
                $this->output .= $this->errorRepo->addSemantic(
                    "Variable '$name' already declared",
                    $token->getLine(), $token->getCharPositionInLine() + 1
                );
            }
        }
        return null;
    }

    public function visitConstDcl(ConstDclContext $context){
        $name = $context->ID()->getText();
        $token = $context->ID()->getSymbol();

        if ($context->expr() === null) {
            $this->output .= $this->errorRepo->addSemantic(
                "Constant '$name' must be initialized",
                $token->getLine(), $token->getCharPositionInLine() + 1
            );
            return null;
        }

        if (array_key_exists($name, $this->currentEnvironment->variables)) {
            $this->output .= $this->errorRepo->addSemantic(
                "Name '$name' is already used by a variable",
                $token->getLine(), $token->getCharPositionInLine() + 1
            );
            return null;
        }

        if (isset($this->functions[$name])) {
            $this->output .= $this->errorRepo->addSemantic(
                "Name '$name' is already used by a function",
                $token->getLine(), $token->getCharPositionInLine() + 1
            );
            return null;
        }

        // se obtiene el valor de la expresión
        $expression = $this->visit($context->expr());

        try {
            $this->currentEnvironment->declareVariable($name, $this->constValue($context->type()->getText(), $expression->value), $token);
        } catch (SemanticError $e) {
            $this->output .= $this->errorRepo->addSemantic(
                "Constant '$name' already declared",
                $token->getLine(), $token->getCharPositionInLine() + 1
            );
        }

        return null;
    }

    public function visitShortVarDcl(ShortVarDclContext $ctx): ValueWrapper {
        if (count($ctx->ID()) === 1){
            $name = $ctx->ID(0)->getText();
            $token = $ctx->ID(0)->getSymbol();
    
            if ($ctx->expr() !== null) {
                $exp = $this->visit($ctx->expr(0));

                if ($exp instanceof MultipleReturnValue) {
                    if (count($exp->value) > 1) {
                        $this->output .= $this->errorRepo->addSemantic(
                            "Number of variables and expressions do not match",
                            $token->getLine(), $token->getCharPositionInLine() + 1
                        );
                        return new VoidValue();
                    }
                    $exp = $exp->value[0];
                }

                try {
                    $this->currentEnvironment->declareVariable($name, $exp, $token);
                } catch (SemanticError $e) {
                    $this->output .= $this->errorRepo->addSemantic(
                        "Variable '$name' already declared",
                        $token->getLine(), $token->getCharPositionInLine() + 1
                    );
                }
            } else {
                $this->output .= $this->errorRepo->addSemantic(
                    "Short variable declaration requires an initializer",
                    $token->getLine(), $token->getCharPositionInLine() + 1
                );
            }
    
            return new VoidValue();
        }
        // else if ()
        else {
            $ids  = $ctx->ID();
            $exprs = [];

            foreach($ctx->expr() as $expr) {
                $value = $this->visit($expr);
                if ($value instanceof MultipleReturnValue) {
                    foreach ($value->value as $v) {
                        array_push($exprs, $v);
                    }
                    continue;
                }
                array_push($exprs, $value);
            }

            if (count($ids) !== count($exprs)) {
                $this->output .= $this->errorRepo->addSemantic(
                    "Number of variables and expressions do not match",
                    $ids[0]->getSymbol()->getLine(), $ids[0]->getSymbol()->getCharPositionInLine() + 1
                );
                return new VoidValue();
            }

            for ($i = 0; $i < count($ids); $i++) {
                $name  = $ids[$i]->getText();
                $token = $ids[$i]->getSymbol();
                $value = $exprs[$i];

                try {
                    $this->currentEnvironment->declareVariable($name, $value, $token);
                } catch (SemanticError $e) {
                    $this->output .= $this->errorRepo->addSemantic(
                        "Variable '$name' already declared",
                        $token->getLine(), $token->getCharPositionInLine() + 1
                    );
                }
            }
            return new VoidValue();
        }
    }

    public function visitIfStmt(IfStmtContext $context): ValueWrapper {
        $condition = $this->visit($context->expr());

        if (!($condition instanceof BoolValue)) {
            $this->output .= $this->errorRepo->addSemantic(
                "Condition in 'if' statement must be a boolean",
                $context->expr()->getStart()->getLine(), $context->expr()->getStart()->getCharPositionInLine() + 1
            );
            return new VoidValue();
        }

        if ($condition->value) {
            $this->visit($context->stmt(0));
        } elseif (count($context->stmt()) > 1) {
            $this->visit($context->stmt(1));
        }

        return new VoidValue();
    }

    public function visitSwitchStmt(SwitchStmtContext $context): ValueWrapper{
        $expr = $this->visit($context->expr());

        foreach ($context->case() as $case) {
            foreach ($case->expr() as $caseExpr) {
                $caseValue = $this->visit($caseExpr);

                if ($caseValue->value === $expr->value) {
                    foreach ($case->inst() as $inst) {
                        $this->visit($inst);
                    }

                    // quitar si es obligatorio el uso de break
                    return new VoidValue();
                }
            }
        }

        if ($context->inst() !== null) {
            foreach ($context->inst() as $inst) {
                $this->visit($inst);
            }
        }

        return new VoidValue();
    }

    public function visitForStmt(ForStmtContext $context){
        // caso 1: for init; condition; post { ... }
        if ($context->forInit() !== null && $context->expr(0) !== null && $context->expr(1) !== null) {
            if ($context->forInit()->expr() === null && $context->forInit()->decl() === null) {
                $this->output .= $this->errorRepo->addSemantic(
                    "For loop initialization must be either a declaration or an expression",
                    $context->forInit()->getStart()->getLine(), $context->forInit()->getStart()->getCharPositionInLine() + 1
                );
                return new VoidValue();
            }
            $this->visit($context->forInit());
            $previousEnvironment = $this->currentEnvironment;
            $this->currentEnvironment = new Environment($previousEnvironment);
    
            $this->visit($context->forInit());
    
            $this->visitInnerFor($context);
    
            $this->currentEnvironment = $previousEnvironment;
    
            return new VoidValue();
        }

        // caso 2: for condition { ... } (while)
        else if ($context->forInit() !== null && $context->expr(0) === null && $context->expr(1) === null) {
            if (($context->forInit() instanceof DeclContext)){
                $this->output .= $this->errorRepo->addSemantic(
                    "While loop initialization cannot be a declaration",
                    $context->forInit()->getStart()->getLine(), $context->forInit()->getStart()->getCharPositionInLine() + 1
                );
                return new VoidValue();
            }
            $previousEnvironment = $this->currentEnvironment;
            $this->currentEnvironment = new Environment($previousEnvironment);
    
            $this->visitInnerWhile($context);
    
            $this->currentEnvironment = $previousEnvironment;
    
            return new VoidValue();
        }

        // caso 3: for { ... } (infinite loop)
        else if ($context->forInit() === null && $context->expr(0) === null && $context->expr(1) === null) {
            $previousEnvironment = $this->currentEnvironment;
            $this->currentEnvironment = new Environment($previousEnvironment);
    
            $this->visitInnerInfiniteLoop($context);
    
            $this->currentEnvironment = $previousEnvironment;
    
            return new VoidValue();
        }
    }

    private function visitInnerFor(ForStmtContext $context){
        $condition = $this->visit($context->expr(0));
        $initialEnvironment = $this->currentEnvironment;

        if (!($condition instanceof BoolValue)) {
            $this->output .= $this->errorRepo->addSemantic(
                "Condition in 'for' statement must be a boolean",
                $context->expr(0)->getStart()->getLine(), $context->expr(0)->getStart()->getCharPositionInLine() + 1
            );
            return;
        }

        try {
            while ($condition->value) {
                foreach ($context->inst() as $inst) {
                    $this->visit($inst);
                }
                $this->visit($context->expr(1));
                $condition = $this->visit($context->expr(0));
            }
        }
        catch (BreakException $e) {
            $this->currentEnvironment = $initialEnvironment;
        }
        catch (ContinueException $e) {
            $this->currentEnvironment = $initialEnvironment;
            $this->visit($context->expr(1));
            $this->visitInnerFor($context);
        }
    }

    private function visitInnerWhile(ForStmtContext $context){
        $condition = $this->visit($context->forInit());
        $initialEnvironment = $this->currentEnvironment;

        if (!($condition instanceof BoolValue)) {
            $this->output .= $this->errorRepo->addSemantic(
                "Condition in for statement must be a boolean",
                $context->forInit()->getStart()->getLine(), $context->forInit()->getStart()->getCharPositionInLine() + 1
            );
            return;
        }

        try{
            while ($condition->value) {
                foreach ($context->inst() as $inst) {
                    $this->visit($inst);
                }
                $condition = $this->visit($context->forInit());
            }
        }
        catch (BreakException $e) {
            $this->currentEnvironment = $initialEnvironment;
        }
        catch (ContinueException $e) {
            $this->currentEnvironment = $initialEnvironment;
            $this->visitInnerWhile($context);
        }
    }

    private function visitInnerInfiniteLoop(ForStmtContext $context){
        $initialEnvironment = $this->currentEnvironment;
        try {
            while (true) {
                foreach ($context->inst() as $inst) {
                    $this->visit($inst);
                }
            }
        } catch (BreakException $e) {
            $this->currentEnvironment = $initialEnvironment;
        } catch (ContinueException $e) {
            $this->currentEnvironment = $initialEnvironment;
            $this->visitInnerInfiniteLoop($context);
        }
    }

    public function visitReturnStmt(ReturnStmtContext $context) {
        $values = [];

        if ($context->expList() !== null) {
            foreach ($context->expList()->expr() as $expr) {
                array_push($values, $this->visit($expr));
            }
        }

        throw new ReturnException($values);
    }

    public function visitContinueStmt(ContinueStmtContext $context) {
        throw new ContinueException("Continue statement used outside of loop", $context->getStart()->getLine(), ($context->getStart()->getCharPositionInLine() + 1));
    }

    public function visitBreakStmt(BreakStmtContext $context) {
        throw new BreakException("Break statement used outside of loop", $context->getStart()->getLine(), ($context->getStart()->getCharPositionInLine() + 1));
    }
}