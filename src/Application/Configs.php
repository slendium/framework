<?php

namespace Slendium\Framework\Application;

use DateTimeImmutable;

use Slendium\Framework\Module;

/**
 * Application configuration options.
 *
 * Module-specific configuration options should be introduced through the constructor of the `Module`
 * implementation.
 *
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
class Configs {

	/** @since 1.0 */
	public Configs\Modules $modules;

	/** @since 1.0 */
	public Configs\ExpiringMode $debugMode;

	/** @since 1.0 */
	public RequestRouter&ActionRewriter $router;

	/**
	 * @since 1.0
	 * @var iterable<DependencyResolver>
	 */
	public iterable $services;

	/**
	 * @since 1.0
	 * @param non-empty-array<non-empty-string,Module> $modules A map of module aliases to {@see Module} instances
	 * @param (non-empty-string&literal-string)|null $debugUntil
	 */
	public function __construct(

		array $modules,

		string|null $debugUntil = null,

		(RequestRouter&ActionRewriter)|null $router = null,

		iterable $services = [ ],

	) {
		$this->modules = Configs\Modules::fromIterable($modules);
		$this->debugMode = Configs\ExpiringMode::fromYmdString($debugUntil);
		$this->router = $router ?? new PathInfoRouter;
		$this->services = $services;
	}

}
