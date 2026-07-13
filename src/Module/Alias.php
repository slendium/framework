<?php

namespace Slendium\Framework\Module;

/**
 * A configured alias of an application module.
 *
 * Aliases can be any non-empty string, but keep in mind that they are used in URL's and database
 * table names. It is recommended to stick to (lowercase) alphanumeric characters and underscores.
 *
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final readonly class Alias {

	/** @since 1.0 */
	public function __construct(

		/**
		 * @since 1.0
		 * @var non-empty-string
		 */
		public string $name,

	) { }

	/** @return non-empty-string */
	public function __toString(): string {
		return $this->name;
	}

}
