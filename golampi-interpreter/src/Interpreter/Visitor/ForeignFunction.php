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
		$beforeCallEnv = $visitor->currentEnvironment;
		$visitor->currentEnvironment = $newEnv;

		$paramList = $this->node->paramList();
		if ($paramList !== null) {
			$params = $paramList->param();

			for ($i = 0; $i < count($params); $i++) {
				$param = $params[$i];

				if ($param instanceof ValueParamContext) {
					$type = $param->type()->getText();
					$expectedType = $this->getType($type);

					if ($expectedType !== null && $args[$i]::class !== $expectedType) {
						$visitor->output .= $visitor->errorRepo->addSemantic("Type mismatch for parameter " . ($i + 1) . ": expected $type",
							$context->expr($i)->start->getLine(), $context->expr($i)->start->getCharPositionInLine() + 1
						);
						return new VoidValue();

					}

					$paramName = $param->ID()->getText();
					$newEnv->declareVariable($paramName, $args[$i]);
				}
				
				if (!($param instanceof ValueParamContext) && !($param instanceof RefParamContext)) {
					continue;
				}	
			}
		}

		try {
			foreach ($this->node->inst() as $inst) {
				$visitor->visit($inst);
			}
		} catch (ReturnException $e) {
			if (($e->values !== null) && (count($e->values) > 0)) {
				return new MultipleReturnValue($e->values);
			}
			return new VoidValue();
		} finally {
			$visitor->currentEnvironment = $beforeCallEnv;
		}

		return new VoidValue();
	}
}
