<?php

use Context\ArrayAccessContext;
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

class InterpreterVisitor extends GolampiBaseVisitor
{
    use ExpresionesHandler;
    use TypeHelpers;
    public string $output;
    public array $functions = [];
    public Environment $currentEnvironment;

    public function __construct(Environment $globalEnvironment, array $functions, public ErrorsTable $errorRepo){
        $this->currentEnvironment = $globalEnvironment;
        $this->functions = $functions;
        $this->output = "";
        Embeded::Generate($this->currentEnvironment);
    }

    // ejecutar main
    public function executeMain(): void
    {
        if (!isset($this->functions['main'])) {
            $this->errorRepo->addSemantic("Function 'main' not found", 0, 0);
            return;
        }
        
        $mainCtx = $this->functions['main'];

        try {
            foreach ($mainCtx->inst() as $inst) {
                $this->visit($inst);
            }
        } catch (\Exception $e) {
            $this->errorRepo->addSemantic($e->getMessage(), 0, 0);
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
                // se obtiene el tipo declarado
                $type = $ctx->type()->getText();
                $languageType = $this->getType($type);

                // se obtiene el valor de la expresión
                $value = $this->visit($ctx->expr(0));

                // se verifica que el tipo del valor coincida con el tipo declarado
                if (!($value instanceof $languageType)) {
                    $this->errorRepo->addSemantic(
                        "Type mismatch: expected $type",
                        $token->getLine(), $token->getCharPositionInLine() + 1
                    );
                    return null;
                }
            } else {
                $type = $ctx->type()->getText();
                $value = $this->defaultValue($type);
            }
    
            try {
                $this->currentEnvironment->declareVariable($name, $value, $token);
            } catch (SemanticError $e) {
                $this->errorRepo->addSemantic(
                    "Variable '$name' already declared",
                    $token->getLine(), $token->getCharPositionInLine() + 1
                );
            }
    
            return null;
        }

        $ids   = $ctx->ID();
        $exprs = $ctx->expr();
        $type  = $ctx->type()->getText();
        $languageType = $this->getType($type);

        if (count($exprs) > 0 && count($ids) !== count($exprs)) {
            $this->errorRepo->addSemantic(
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
                    $this->errorRepo->addSemantic(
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
                $this->errorRepo->addSemantic(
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
            $this->errorRepo->addSemantic(
                "Constant '$name' must be initialized",
                $token->getLine(), $token->getCharPositionInLine() + 1
            );
            return null;
        }

        if (array_key_exists($name, $this->currentEnvironment->variables)) {
            $this->errorRepo->addSemantic(
                "Name '$name' is already used by a variable",
                $token->getLine(), $token->getCharPositionInLine() + 1
            );
            return null;
        }

        if (isset($this->functions[$name])) {
            $this->errorRepo->addSemantic(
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
            $this->errorRepo->addSemantic(
                "Constant '$name' already declared",
                $token->getLine(), $token->getCharPositionInLine() + 1
            );
        }

        return null;
    }

    public function visitShortVarDcl(ShortVarDclContext $ctx) {
        if (count($ctx->ID()) === 1){
            $name = $ctx->ID(0)->getText();
            $token = $ctx->ID(0)->getSymbol();
    
            if ($ctx->expr() !== null) {
                $value = $this->visit($ctx->expr(0));

                try {
                    $this->currentEnvironment->declareVariable($name, $value, $token);
                } catch (SemanticError $e) {
                    $this->errorRepo->addSemantic(
                        "Variable '$name' already declared",
                        $token->getLine(), $token->getCharPositionInLine() + 1
                    );
                }
            } else {
                $this->errorRepo->addSemantic(
                    "Short variable declaration requires an initializer",
                    $token->getLine(), $token->getCharPositionInLine() + 1
                );
            }
    
            return null;
        }
        else {
            $ids  = $ctx->ID();
            $exprs = $ctx->expr();

            if (count($ids) !== count($exprs)) {
                $this->errorRepo->addSemantic(
                    "Number of variables and expressions do not match",
                    $ids[0]->getSymbol()->getLine(), $ids[0]->getSymbol()->getCharPositionInLine() + 1
                );
                return null;
            }

            for ($i = 0; $i < count($ids); $i++) {
                $name  = $ids[$i]->getText();
                $token = $ids[$i]->getSymbol();
                $value = $this->visit($exprs[$i]);

                try {
                    $this->currentEnvironment->declareVariable($name, $value, $token);
                } catch (SemanticError $e) {
                    $this->errorRepo->addSemantic(
                        "Variable '$name' already declared",
                        $token->getLine(), $token->getCharPositionInLine() + 1
                    );
                }
            }
        }
    }

    public function visitIfStmt(IfStmtContext $context): ValueWrapper {
        $condition = $this->visit($context->expr());

        if (!($condition instanceof BoolValue)) {
            $this->errorRepo->addSemantic(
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

    }

    public function visitReturnStmt(ReturnStmtContext $context) {
        $value = new VoidValue();
        $values = [];

        if ($context->expList() !== null) {
            foreach ($context->expList()->expr() as $expr) {
                array_push($values, $this->visit($expr));
            }
        }

        return new ReturnException($values);
    }

    public function visitContinueStmt(ContinueStmtContext $context) {
        return new ContinueException();
    }

    public function visitBreakStmt(BreakStmtContext $context) {
        return new BreakException();
    }
}