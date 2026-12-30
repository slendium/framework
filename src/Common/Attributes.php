<?php

namespace Slendium\Framework\Common;

/**
 * Grants controlled access to the attributes of some reflector.
 *
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
interface Attributes {

	/**
	 * Returns all attributes that match an `instanceof` check with the given class.
	 * @since 1.0
	 * @template T
	 * @param class-string<T> $class
	 * @return iterable<T>
	 */
	public function getByInstanceOf(string $class): iterable;

	/**
	 * Returns all attributes by class name.
	 * @since 1.0
	 * @template T
	 * @param class-string<T> $class
	 * @return iterable<T>
	 */
	public function getByClassName(string $class): iterable;

}
