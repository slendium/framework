<?php

namespace Slendium\Framework\Common;

use Override;
use ReflectionAttribute;
use ReflectionClass;
use ReflectionParameter;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final readonly class ReflectedAttributes implements Attributes {

	public function __construct(private ReflectionParameter $reflector) { }

	#[Override]
	public function getByInstanceOf(string $class): iterable {
		foreach ($this->reflector->getAttributes($class, ReflectionAttribute::IS_INSTANCEOF) as $attr) {
			yield $attr->newInstance();
		}
	}

	#[Override]
	public function getByClassName(string $class): iterable {
		foreach ($this->reflector->getAttributes($class) as $attr) {
			yield $attr->newInstance();
		}
	}

}
