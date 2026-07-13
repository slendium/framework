<?php

namespace Slendium\FrameworkTests\Unit\Application;

use DateTime;
use DateTimeImmutable;
use Exception;

use PHPUnit\Framework\TestCase;

use Slendium\Framework\Application\ApplicationException;
use Slendium\Framework\Application\Configs;
use Slendium\Framework\Module;
use Slendium\FrameworkTests\Common\FakeModule\FakeModule;
use Slendium\FrameworkTests\Common\PathRouter;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final class ConfigsTest extends TestCase {

	/** @return non-empty-array<non-empty-string,Module> */
	private static function ModulesArrayFixture(): array {
		return [ 'fake' => new FakeModule ];
	}

	public function test_debugMode_isActive_shouldBeTrue_whenDebugUntilMatchesReferenceTime(): void {
		$timestamp = \time();
		$_SERVER['REQUEST_TIME'] = $timestamp;
		$debugUntil = \date('Y-m-d', $timestamp);

		$result = new Configs(self::ModulesArrayFixture(), debugUntil: $debugUntil)->debugMode->isActive; // @phpstan-ignore argument.type (debugUntil isnt literal for testing)

		$this->assertTrue($result);
	}

	public function test_debugMode_isActive_shouldBeTrue_whenDebugUntilIsOneDayIntoTheFuture(): void {
		$now = new DateTimeImmutable;
		$tomorrow = $now->modify('+1 day');
		$_SERVER['REQUEST_TIME'] = $now->getTimestamp();
		$debugUntil = $tomorrow->format('Y-m-d');

		$result = new Configs(self::ModulesArrayFixture(), debugUntil: $debugUntil)->debugMode->isActive; // @phpstan-ignore argument.type (debugUntil isnt literal for testing)

		$this->assertTrue($result);
	}

	public function test_debugMode_isActive_shouldBeFalse_whenDebugUntilIsInThePast(): void {
		$now = new DateTimeImmutable;
		$yesterday = $now->modify('-1 day');
		$_SERVER['REQUEST_TIME'] = $now->getTimestamp();
		$debugUntil = $yesterday->format('Y-m-d');

		$result = new Configs(self::ModulesArrayFixture(), debugUntil: $debugUntil)->debugMode->isActive; // @phpstan-ignore argument.type (debugUntil isnt literal for testing)

		$this->assertFalse($result);
	}

	public function test___construct_shouldThrow_whenDebugUntilIsTwoDaysInTheFuture(): void {
		// Arrange
		$debugUntil = (new DateTime)->modify('+2 days')->format('Y-m-d');

		// Assert
		$this->expectException(ApplicationException::class);

		// Act
		new Configs(self::ModulesArrayFixture(), debugUntil: $debugUntil); // @phpstan-ignore argument.type (debugUntil isnt literal for testing)
	}

	public function test___construct_shouldThrow_whenDebugUntilIsInWrongFormat(): void {
		// Arrange
		$debugUntil = \date('Y-m-d\TH:i:s');

		// Assert
		$this->expectException(ApplicationException::class);

		// Act
		new Configs(self::ModulesArrayFixture(), debugUntil: $debugUntil); // @phpstan-ignore argument.type (debugUntil isnt literal for testing)
	}

	public function test_modules_getIterator_shouldNotThrow(): void {
		// Arrange
		$expectedAlias = 'fake';
		$expectedModule = new FakeModule;
		$sut = new Configs([ $expectedAlias => $expectedModule ]);

		// Act
		foreach ($sut->modules as $alias => $module) {
			// Assert
			$this->assertSame($expectedAlias, $alias->name);
			$this->assertSame($expectedAlias, (string)$alias);
			$this->assertSame($expectedModule, $module);
		}
	}

	public function test_modules_offsetExists_shouldReturnExpectedResult(): void {
		$alias = 'fake';
		$sut = new Configs([ $alias => new FakeModule ]);

		$resultTrue = isset($sut->modules[$alias]);
		$resultFalse = isset($sut->modules["1_$alias"]);

		$this->assertTrue($resultTrue);
		$this->assertFalse($resultFalse);
	}

	public function test_modules_offsetExists_shouldReturnExpectedResult_whenAliasObjectGiven(): void {
		$sut = new Configs([ 'fake' => new FakeModule ]);

		$resultTrue = isset($sut->modules[new Module\Alias('fake')]);
		$resultFalse = isset($sut->modules[new Module\Alias('1_fake')]);

		$this->assertTrue($resultTrue);
		$this->assertFalse($resultFalse);
	}

	public function test_modules_offsetGet_shouldReturnExpectedResult_whenAliasExists(): void {
		$alias = 'fake';
		$expectedResult = new FakeModule;
		$sut = new Configs([ $alias => $expectedResult ]);

		$result = $sut->modules[$alias];

		$this->assertSame($expectedResult, $result);
	}

	public function test_modules_offsetGet_shouldReturnExpectedResult_whenAliasExistsAndIsObject(): void {
		$expectedResult = new FakeModule;
		$sut = new Configs([ 'fake' => $expectedResult ]);

		$result = $sut->modules[new Module\Alias('fake')];

		$this->assertSame($expectedResult, $result);
	}

	public function test_modules_offsetGet_shouldThrow_whenAliasDoesNotExist(): void {
		// Arrange
		$sut = new Configs([ 'fake' => new FakeModule ]);

		// Assert
		$this->expectException(Exception::class);

		// Act
		$result = $sut->modules['fake2'];
	}

	public function test_modules_offsetSet_shouldThrow(): void {
		// Arrange
		$sut = new Configs([ 'fake' => new FakeModule ]);

		// Assert
		$this->expectException(Exception::class);

		// Act
		$sut->modules['fake2'] = new FakeModule; // @phpstan-ignore assign.propertyProtectedSet (bug https://github.com/phpstan/phpstan/issues/13326)
	}

	public function test_modules_offsetUnset_shouldThrow(): void {
		// Arrange
		$sut = new Configs([ 'fake' => new FakeModule ]);

		// Assert
		$this->expectException(Exception::class);

		// Act
		unset($sut->modules['fake']); // // @phpstan-ignore assign.propertyProtectedSet (bug https://github.com/phpstan/phpstan/issues/13326)
	}

	public function test_modules_count_shouldBeExpectedValue(): void {
		$expectedResult = 1;
		$sut = new Configs([ 'fake' => new FakeModule ]);

		$result = \count($sut->modules);

		$this->assertSame($expectedResult, $result);
	}

	public function test___construct_shouldThrow_whenPassingSameModuleTypeTwice(): void {
		// Assert
		$this->expectException(ApplicationException::class);

		// Act
		new Configs([ 'fake1' => new FakeModule, 'fake2' => new FakeModule ]);
	}

	public function test_router_shouldBeExpectedValue_whenExplicitlyGiven(): void {
		$expectedResult = new PathRouter;
		$sut = new Configs(self::ModulesArrayFixture(), router: $expectedResult);

		$result = $sut->router;

		$this->assertSame($expectedResult, $result);
	}

}
