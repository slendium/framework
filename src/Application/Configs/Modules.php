<?php

namespace Slendium\Framework\Application\Configs;

use ArrayAccess;
use Countable;
use IteratorAggregate;
use LogicException;
use OutOfBoundsException;
use Override;
use Traversable;

use Slendium\Framework\Application\ApplicationException;
use Slendium\Framework\Module;

/**
 * Holds the set of active modules.
 *
 * @since 1.0
 * @implements ArrayAccess<Module\Alias|non-empty-string,Module>
 * @implements IteratorAggregate<Module\Alias,Module>
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final readonly class Modules implements ArrayAccess, Countable, IteratorAggregate {

	/**
	 * @internal
	 * @param iterable<non-empty-string,Module> $source
	 */
	public static function fromIterable(iterable $source): self {
		$aliasMap = [ ];
		$uniqueModules = [ ];
		foreach ($source as $alias => $module) {
			if (isset($aliasMap[$alias])) {
				// Currently its impossible to reach this exception using the public API
				throw new LogicException("Unexpected duplicate module alias `$alias`");
			}
			if (isset($uniqueModules[$module::class])) {
				throw ApplicationException::forDuplicateModule($module::class);
			}
			$aliasMap[$alias] = [ new Module\Alias($alias), $module ];
			$uniqueModules[$module::class] = true;
		}
		return new self($aliasMap);
	}

	private function __construct(

		/** @var array<non-empty-string,array{0:Module\Alias,1:Module}> */
		private array $mapping,

	) { }

	#[Override]
	public function offsetExists(mixed $offset): bool {
		return isset($this->mapping[(string)$offset]);
	}

	#[Override]
	public function offsetGet(mixed $offset): Module {
		return isset($this->mapping[(string)$offset])
			? $this->mapping[(string)$offset][1]
			: throw new OutOfBoundsException("No module is available under alias `$offset`");
	}

	#[Override]
	public function offsetSet(mixed $offset, mixed $value): void {
		throw new LogicException('Unexpected attempt to mutate set of active modules');
	}

	#[Override]
	public function offsetUnset(mixed $offset): void {
		throw new LogicException('Unexpected attempt to mutate set of active modules');
	}

	#[Override]
	public function count(): int {
		return \count($this->mapping);
	}

	#[Override]
	public function getIterator(): Traversable {
		foreach ($this->mapping as $entry) {
			yield $entry[0] => $entry[1];
		}
	}

}
