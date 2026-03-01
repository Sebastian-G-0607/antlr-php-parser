<?php

class BreakException extends Exception
{
	public function __construct()
	{
		parent::__construct("Break statement");
	}
}

class ContinueException extends Exception
{
	public function __construct()
	{
		parent::__construct("Continue statement");
	}
}

class ReturnException extends Exception
{
	public array $values;

	public function __construct(array $values)
	{
		parent::__construct("Return statement");
		$this->values = $values;
	}
}
