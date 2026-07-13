<?php

namespace Slendium\Framework\Application;

use LogicException;

use Slendium\Framework\Module;
use Slendium\Framework\Resource;

/**
 * Thrown when a developer error or misconfiguration leads to an illogical application state.
 *
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final class ApplicationException extends LogicException {

	/**
	 * @internal
	 * @param class-string<Module> $providingModule
	 * @param class-string<Resource> $defaultResource
	 */
	public static function forUnreachableDefaultResource(string $providingModule, string $defaultResource): self {
		return new self(
			"Default resource `$defaultResource` (provided by module `$providingModule`) is not part of any configured module"
		);
	}

	/** @internal */
	public static function forInvalidExpireModeDateFormat(): self {
		return new self('Expiring modes must be configured using the date format Y-m-d');
	}

	/** @internal */
	public static function forExpireModeTooFarIntoTheFuture(): self {
		return new self('Expiring modes may not be configured beyond one day into the future');
	}

	/**
	 * @internal
	 * @param class-string<Module> $module
	 */
	public static function forDuplicateModule(string $module): self {
		return new self("Unexpected duplicate module `$module`");
	}

}
