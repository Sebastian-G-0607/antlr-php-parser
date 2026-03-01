<?php

class BreakException extends Exception
{
	public int $line;
	public int $column;

	public function __construct(string $message = "Break statement used outside of loop", int $line = 0, int $column = 0)
	{
		$this->line   = $line;
		$this->column = $column;
		parent::__construct($message);
	}
}

class ContinueException extends Exception
{
	public int $line;
	public int $column;

	public function __construct(string $message = "Continue statement used outside of loop", int $line = 0, int $column = 0)
	{
		$this->line   = $line;
		$this->column = $column;
		parent::__construct($message);
	}
}

class ReturnException extends Exception
{
	public array $values;
	public int $line;
	public int $column;

	public function __construct(array $values, int $line = 0, int $column = 0)
	{
		$this->values = $values;
		$this->line   = $line;
		$this->column = $column;
		parent::__construct("Return statement used outside of function");
	}
	// public array $values;

	// public function __construct(array $values)
	// {
	// 	parent::__construct("Return statement");
	// 	$this->values = $values;
	// }
}
