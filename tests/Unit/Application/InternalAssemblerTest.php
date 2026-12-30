<?php

namespace Slendium\FrameworkTests\Unit\Application;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use Slendium\Framework\Application\AssemblerException;
use Slendium\Framework\Application\Dependency;
use Slendium\Framework\Application\DependencyResolvers\SingletonResolver;
use Slendium\Framework\Application\InternalAssembler;
use Slendium\FrameworkTests\Common\FakeAttribute;
use Slendium\FrameworkTests\Common\MockDependencyResolver;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final class InternalAssemblerTest extends TestCase {

	public static function genericAssembleCases(): iterable { // @phpstan-ignore missingType.iterableValue
		yield [ new Dependency(self::class, [ InternalAssemblerTest\ConstructorlessClass::class ]) ];
		yield [ new Dependency(self::class, [ InternalAssemblerTest\EmptyConstructorClass::class ]) ];
		yield [ new Dependency(self::class, [ InternalAssemblerTest\DependentClass::class ]) ];
		yield [ new Dependency(self::class, [ InternalAssemblerTest\InterfaceWithImplementedBy::class ]) ];
		// Recursive class works until the recursive dependency is accessed
		yield [ new Dependency(self::class, [ InternalAssemblerTest\RecursiveDependencyClass::class ]) ];
	}

	#[Test, DataProvider('genericAssembleCases')]
	public function assemble_shouldReturnObject_whenInvokedWithGenericDependency(Dependency $dependency): void {
		$sut = new InternalAssembler([ ]);

		$result = $sut->assemble($dependency);

		foreach ($dependency->constraints as $constraint) {
			$this->assertTrue(\is_a($result, $constraint));
		}
	}

	public static function assembleThrowCases(): iterable { // @phpstan-ignore missingType.iterableValue
		yield [ new Dependency(self::class, [ does_not_exist::class ]) ]; // @phpstan-ignore class.notFound (deliberate)
		yield [ new Dependency(self::class, [ InternalAssemblerTest\EmptyInterface::class ]) ];
		yield [ new Dependency(self::class, [ InternalAssemblerTest\EmptyTrait::class ]) ];
		yield [ new Dependency(self::class, [ InternalAssemblerTest\EmptyEnum::class ]) ];
		yield [ new Dependency(self::class, [ InternalAssemblerTest\AbstractClass::class ]) ];
		yield [ new Dependency(self::class, [ InternalAssemblerTest\PrivateConstructorClass::class ]) ];
		yield [ new Dependency(self::class, [ InternalAssemblerTest\ProtectedConstructorClass::class ]) ];
		yield [ new Dependency(self::class, [ InternalAssemblerTest\AbstractClass::class, InternalAssemblerTest\EmptyInterface::class ]) ];
	}

	#[Test, DataProvider('assembleThrowCases')]
	public function assemble_shouldThrow_whenInvokedWithInvalidDependency(Dependency $dependency): void {
		// Arrange
		$sut = new InternalAssembler([ ]);

		// Assert
		$this->expectException(AssemblerException::class);

		// Act
		$result = $sut->assemble($dependency);
	}

	#[Test]
	public function assemble_shouldReturnObject_whenInvokedWithUnionDependencyWhereTheFirstTypeFailsButTheSecondSucceeds(): void {
		$dependency = new Dependency(self::class, [ InternalAssemblerTest\UnionDependencyClass::class ]);
		$sut = new InternalAssembler([ ]);

		$result = $sut->assemble($dependency);

		/** @var InternalAssemblerTest\UnionDependencyClass $result */
		$this->assertInstanceOf(InternalAssemblerTest\ConstructorlessClass::class, $result->parameter);
	}

	#[Test]
	public function assemble_shouldReturnObject_whenInvokedWithIntersectionDependencyThatResolvesToSingleton(): void {
		$intersection = [ InternalAssemblerTest\EmptyInterface::class, InternalAssemblerTest\AbstractClass::class ];
		$dependency = new Dependency(self::class, $intersection);
		$resolver = new SingletonResolver(new InternalAssemblerTest\EmptyInterfaceImpl, $intersection);
		$sut = new InternalAssembler([ $resolver ]);

		$result = $sut->assemble($dependency);

		$this->assertInstanceOf(InternalAssemblerTest\EmptyInterface::class, $result);
		$this->assertInstanceOf(InternalAssemblerTest\AbstractClass::class, $result);
	}

	#[Test]
	public function assemble_shouldReturnObject_whenInvokedWithSingleTypeOfIntersectionSingletonResolver(): void {
		$intersection = [ InternalAssemblerTest\EmptyInterface::class, InternalAssemblerTest\AbstractClass::class ];
		$resolver = new SingletonResolver(new InternalAssemblerTest\EmptyInterfaceImpl, $intersection);
		$dependencies = [
			new Dependency(self::class, [ InternalAssemblerTest\EmptyInterface::class ]),
			new Dependency(self::class, [ InternalAssemblerTest\AbstractClass::class ])
		];
		$sut = new InternalAssembler([ $resolver ]);

		$result = [ $sut->assemble($dependencies[0]), $sut->assemble($dependencies[1]) ];

		$this->assertInstanceOf($intersection[0], $result[0]);
		$this->assertInstanceOf($intersection[1], $result[1]);
	}

	/** Ensure the dependency tree is lazily instantiated, only instantiating the parts actually used. */
	#[Test]
	public function assemble_shouldThrow_whenInvokedWithRecursiveDependencyButOnlyAfterRecursivePropertyIsAccessed(): void {
		// Arrange
		$dependency = new Dependency(self::class, [ InternalAssemblerTest\RecursiveDependencyClass::class ]);
		$sut = new InternalAssembler([ ]);
		$assembledObject = $sut->assemble($dependency);
		$this->assertInstanceOf(InternalAssemblerTest\RecursiveDependencyClass::class, $assembledObject);

		// Assert
		$this->expectException(AssemblerException::class);

		// Act
		$_ = $assembledObject->parent;
	}

	#[Test]
	public function assemble_shouldProvideAttributes_whenDependencyHasAttributes(): void {
		// Arrange
		$dependencyClass = InternalAssemblerTest\DependencyWithAttributes::DEPENDENCY_TYPE;
		$capturedDependency = null;
		$resolve = function($_, Dependency $dependency) use (&$capturedDependency, $dependencyClass) {
			$capturedDependency = $dependency;
			return new $dependencyClass;
		};
		$sut = new InternalAssembler([
			new MockDependencyResolver([ $dependencyClass ], $resolve)
		]);

		// Act
		$result = $sut->assemble(new Dependency(self::class, [ InternalAssemblerTest\DependencyWithAttributes::class ]));
		$this->assertInstanceOf(InternalAssemblerTest\DependencyWithAttributes::class, $result);
		$_ = $result->dependency;

		// Assert
		$this->assertNotNull($capturedDependency);
		$resultByName = $capturedDependency->attributes->getByClassName(FakeAttribute::class)
			|> \iterator_to_array(?, preserve_keys: false)
			|> \array_map(fn($attr) => \get_class($attr), ?);
		$this->assertSame(1, \count($resultByName));
		$this->assertSame(FakeAttribute::class, $resultByName[0]);
		$resultByInstanceOf = $capturedDependency->attributes->getByInstanceOf(FakeAttribute::class)
			|> \iterator_to_array(?, preserve_keys: false);
		$this->assertSame(2, \count($resultByInstanceOf));
		foreach ($resultByInstanceOf as $instance) {
			$this->assertInstanceOf(FakeAttribute::class, $instance);
		}
	}

}
