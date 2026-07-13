<?php

namespace Slendium\Framework;

/**
 * Provides metadata about a module.
 *
 * The namespace of the module is also used to determine the full class names of framework hooks.
 *
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
interface Module {

	/**
	 * The semantic version of the module.
	 * @since 1.0
	 * @var non-empty-string
	 */
	public string $version { get; }

}
