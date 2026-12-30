<?php

namespace Slendium\FrameworkTests\Common;

use Closure;
use Override;

use Slendium\Framework\Application\Assembler;
use Slendium\Framework\Application\Dependency;
use Slendium\Framework\Application\DependencyResolver;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
class MockDependencyResolver implements DependencyResolver {

	public function __construct(

		/** @var non-empty-list<class-string> */
		public readonly array $satisfies,

		/** @var Closure(Assembler, Dependency): object */
		public Closure $resolveHandler,

	) { }

	#[Override]
	public function resolve(Assembler $assembler, Dependency $dependency): object {
		return ($this->resolveHandler)($assembler, $dependency);
	}

}
