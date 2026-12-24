<?php

namespace Slendium\Framework\Application;

use ReflectionAttribute;

/**
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final readonly class Dependency {

	/** @since 1.0 */
	public function __construct(

		/**
		 * The client that requires the dependency to be resolved.
		 * @since 1.0
		 * @var class-string
		 */
		public string $client,

		/**
		 * Type constraints that all must apply to the created service.
		 * @since 1.0
		 * @var non-empty-list<class-string>
		 */
		public array $constraints,

		/**
		 * @since 1.0
		 * @var list<ReflectionAttribute<object>>
		 */
		public array $attributes = [ ],

	) { }

}
