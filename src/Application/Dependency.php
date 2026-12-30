<?php

namespace Slendium\Framework\Application;

use Override;

use Slendium\Framework\Common\Attributes;

/**
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final readonly class Dependency {

	/** @since 1.0 */
	public Attributes $attributes;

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

		?Attributes $attributes = null,

	) {
		$this->attributes = $attributes ?? self::newEmptyAttributes();
	}

	private static function newEmptyAttributes(): Attributes {
		return new class implements Attributes {

			#[Override]
			public function getByInstanceOf(string $class): iterable {
				return [ ];
			}

			#[Override]
			public function getByClassName(string $class): iterable {
				return [ ];
			}

		};
	}

}
