<?php

namespace Slendium\FrameworkTests\Unit\Application\InternalAssemblerTest;

use Slendium\FrameworkTests\Common\FakeAttribute;
use Slendium\FrameworkTests\Common\FakeAttributeDescendant;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final class DependencyWithAttributes {

	const DEPENDENCY_TYPE = EmptyConstructorClass::class;

	public function __construct(

		#[FakeAttribute, FakeAttributeDescendant]
		public EmptyConstructorClass $dependency,

	) { }

}
