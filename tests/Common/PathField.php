<?php

namespace Slendium\FrameworkTests\Common;

use ArrayAccess;
use ArrayObject;
use Countable;
use Override;
use Traversable;

use Slendium\Http\Content\Structured;
use Slendium\Http\Field;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
class PathField implements Field, Structured {

	#[Override]
	public string $name {
		get => ':path';
	}

	#[Override]
	public string $value {
		get => $this->get_value();
	}

	#[Override]
	public ArrayAccess&Countable&Traversable $root {
		get => new ArrayObject($this->query);
	}

	public function __construct(

		private readonly string $path = '/',

		/** @var array<mixed> */
		private readonly array $query = [ ],

	) { }

	public function __toString(): string {
		return "{$this->name}: {$this->value}";
	}

	private function get_value(): string {
		return \count($this->query) > 0
			? "{$this->path}?".\http_build_query($this->query)
			: $this->path;
	}

}
