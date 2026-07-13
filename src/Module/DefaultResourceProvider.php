<?php

namespace Slendium\Framework\Module;

use Slendium\Framework\Resource;

/**
 * A module that provides a default resource.
 *
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
interface DefaultResourceProvider {

	/**
	 * @since 1.0
	 * @var class-string<Resource>
	 */
	public string $defaultResource { get; }

}
