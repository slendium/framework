<?php

namespace Slendium\Framework\Application;

use Slendium\Framework\Module;

/**
 * Identifies an application action, such as a CLI command or HTTP resource.
 *
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final readonly class Action {

	/** @since 1.0 */
	public Module\Alias $module;

	/**
	 * @since 1.0
	 * @param Module\Alias|non-empty-string $module
	 */
	public function __construct(

		Module\Alias|string $module,

		/**
		 * @since 1.0
		 * @var list<non-empty-string>
		 */
		public array $path = [ ],

		/**
		 * @since 1.0
		 * @var array<non-empty-string,mixed>
		 */
		public array $arguments = [ ],

	) {
		$this->module = \is_string($module)
			? new Module\Alias($module)
			: $module;
	}

}
