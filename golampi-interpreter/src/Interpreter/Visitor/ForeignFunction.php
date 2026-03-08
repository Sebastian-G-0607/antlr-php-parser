<?php

use Context\FuncDclContext;
use Context\RefParamContext;
use Context\ValueParamContext;
use Context\ExpListContext;

class ForeignFunction implements Invocable
{
	use TypeHelpers;
	private Environment $closure;
	private FuncDclContext $node;

	public function __construct(FuncDclContext $node, Environment $closure)
	{
		$this->node = $node;
		$this->closure = $closure;
	}

	public function getNode(): FuncDclContext
	{
		return $this->node;
	}

	public function arity(): int
	{
		$paramList = $this->node->paramList();

		if ($paramList === null) {
			return 0;
		}

		return count($paramList->param());
	}

	public function invoke(array $args, InterpreterVisitor $visitor, ?ExpListContext $context = null): ValueWrapper
	{
		$newEnv = new Environment($this->closure);
		$beforeCallEnv = $this->closure;
		$visitor->currentEnvironment = $newEnv;

		$paramList = $this->node->paramList();
		if ($paramList !== null) {
			$params = $paramList->param();

			for ($i = 0; $i < count($params); $i++) {
				$param = $params[$i];

				if ($param instanceof ValueParamContext) {
					$type = $param->type()->getText();
					$expectedType = $this->getType($type);

					if ($expectedType !== null && $expectedType !== "Unknown type")
					{
						if ($expectedType === "ArrayValue") {
							if (!($args[$i] instanceof ArrayValue)) {
								$visitor->output .= $visitor->errorRepo->addSemantic("Type mismatch for parameter " . ($i + 1) . ": expected $type",
									$context->expr($i)->start->getLine(), $context->expr($i)->start->getCharPositionInLine() + 1
								);
								return new VoidValue();
							}
							if ($args[$i]->type !== $type) {
								$visitor->output .= $visitor->errorRepo->addSemantic("Type mismatch for parameter " . ($i + 1) . ": expected $type",
									$context->expr($i)->start->getLine(), $context->expr($i)->start->getCharPositionInLine() + 1
								);
								return new VoidValue();
							}
						}
	
						if ($args[$i]::class !== $expectedType) {
							$visitor->output .= $visitor->errorRepo->addSemantic("Type mismatch for parameter " . ($i + 1) . ": expected $type",
								$context->expr($i)->start->getLine(), $context->expr($i)->start->getCharPositionInLine() + 1
							);
							return new VoidValue();
						}

						$paramName = $param->ID()->getText();
						$newEnv->declareVariable($paramName, clone $args[$i]);
					}
					else {
						$visitor->output .= $visitor->errorRepo->addSemantic("Unknown type for parameter " . ($i + 1) . ": $type",
							$context->expr($i)->start->getLine(), $context->expr($i)->start->getCharPositionInLine() + 1
						);
						return new VoidValue();
					}
				}

				else if ($param instanceof RefParamContext) {					
					$type = $param->type()->getText();
					$expectedType = $this->getType($type);

					if ($expectedType !== null && $expectedType !== "Unknown type"){
						if ($expectedType === "ArrayValue") {
							if (!($args[$i] instanceof ArrayValue)) {
								$visitor->output .= $visitor->errorRepo->addSemantic("Type mismatch for parameter " . ($i + 1) . ": expected $type",
									$context->expr($i)->start->getLine(), $context->expr($i)->start->getCharPositionInLine() + 1
								);
								return new VoidValue();
							}
							if ($args[$i]->type !== $type) {
								$visitor->output .= $visitor->errorRepo->addSemantic("Type mismatch for parameter " . ($i + 1) . ": expected $type",
									$context->expr($i)->start->getLine(), $context->expr($i)->start->getCharPositionInLine() + 1
								);
								return new VoidValue();
							}
						}
	
						if ($args[$i]::class !== $expectedType) {
							$visitor->output .= $visitor->errorRepo->addSemantic("Type mismatch for parameter " . ($i + 1) . ": expected $type",
								$context->expr($i)->start->getLine(), $context->expr($i)->start->getCharPositionInLine() + 1
							);
							return new VoidValue();
						}
	
						$paramName = $param->ID()->getText();
						$newEnv->declareVariable($paramName, $args[$i]);
					}
					else {
						$visitor->output .= $visitor->errorRepo->addSemantic("Unknown type for parameter " . ($i + 1) . ": $type",
							$context->expr($i)->start->getLine(), $context->expr($i)->start->getCharPositionInLine() + 1
						);
						return new VoidValue();
					}
				}
				
				else {
					$visitor->output .= $visitor->errorRepo->addSemantic("Invalid parameter type",
						$param->start->getLine(), $param->start->getCharPositionInLine() + 1
					);
					return new NilValue();
				}	
			}
		}

		try {
			foreach ($this->node->inst() as $inst) {
				$visitor->visit($inst);
			}
		} catch (ReturnException $e) {
			if (($e->values !== null) && (count($e->values) > 0)) {
				// comprobación de tipos
				foreach($e->values as $index => $value) {
					try{
						$tipo = $this->resolveType($value::class);
					}
					catch (\InvalidArgumentException $ex) {
						throw $ex;
					}
					if ($tipo !== null && $this->node->returnTypeList() !== null) {
						$returnType = $this->node->returnTypeList()->type($index)->getText();
						if ($returnType !== null && $returnType !== $tipo) {
							$visitor->output .= $visitor->errorRepo->addSemantic("Type mismatch in return value: expected " . $returnType,
								$context->start->getLine(), $context->start->getCharPositionInLine() + 1
							);
							return new NilValue();
						}
					}
				}

				return new MultipleReturnValue($e->values);
			}
			return new NilValue();
		} finally {
			$visitor->currentEnvironment = $beforeCallEnv;
		}

		return new VoidValue();
	}
}
