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
class StructuredCookieField implements Field, Structured {

	#[Override]
	public string $name {
		get => 'cookie';
	}

	#[Override]
	public string $value {
		get => $this->get_value();
	}

	#[Override]
	public readonly ArrayAccess&Countable&Traversable $root;

	/** @param array<string,string> $cookies */
	public function __construct(array $cookies = [ ]) {
		$this->root = new ArrayObject($cookies); // @phpstan-ignore assign.propertyType (not covariant but doesnt matter)
	}

	public function __toString(): string {
		return "{$this->name}: {$this->value}";
	}

	private function get_value(): string {
		$out = [ ];
		foreach ($this->root as $name => $value) {
			$out[] = \urlencode($name).'='.\urlencode($value);
		}
		return \implode('; ', $out);
	}

}
