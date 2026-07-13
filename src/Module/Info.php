<?php

namespace Slendium\Framework\Module;

use Slendium\Framework\Module;
use Slendium\Framework\Resource;

/**
 * Utility functions for extracting module metadata.
 *
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final class Info {

	/**
	 * @param class-string<Module> $moduleClass
	 * @param non-empty-list<non-empty-string> $path
	 * @return ?class-string<Resource>
	 */
	public static function findResourceByPath(string $moduleClass, array $path): ?string {
		$fqn = self::getBaseNamespace($moduleClass)
			.\implode('\\', [ 'Resources', ...$path ]);

		return \class_exists($fqn, autoload: true) && \is_a($fqn, Resource::class, allow_string: true)
			? $fqn
			: null;
	}

	/**
	 * Checks if the given module contains the given resource.
	 * @param class-string<Module> $moduleClass
	 * @param class-string<Resource> $resourceClass
	 */
	public static function containsResource(string $moduleClass, string $resourceClass): bool {
		return \str_starts_with($resourceClass, self::getBaseNamespace($moduleClass).'Resources\\');
	}

	/**
	 * Returns the base namespace for a given module class name.
	 * @param class-string<Module> $moduleClass
	 * @return string An empty string if the module was defined in the global namespace, otherwise
	 *  the PHP namespace ending in `\`
	 */
	public static function getBaseNamespace(string $moduleClass): string {
		$indexOfLastDelimiter = \strrpos($moduleClass, '\\');
		return $indexOfLastDelimiter === false
			? '' // Module is defined in the global namespace, awkward but not illegal
			: \substr($moduleClass, 0, $indexOfLastDelimiter + 1);
	}

}
