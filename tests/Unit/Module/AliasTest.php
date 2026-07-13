<?php

namespace Slendium\FrameworkTests\Unit\Module;

use PHPUnit\Framework\TestCase;

use Slendium\Framework\Module\Alias;

/**
 * Sanity check.
 *
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final class AliasTest extends TestCase {

	public function test___construct_shouldNotThrow(): void {
		$expectedResult = '1f3ae5e6-7f50-4381-9a63-2b5d392ff13d';
		$result = new Alias($expectedResult)->name;

		$this->assertSame($expectedResult, $result);
	}

	public function test___toString_shouldReflectName(): void {
		$expectedResult = 'a633b2ed-ecdd-4e7f-b327-2d823b5e09f0';
		$result = (string)(new Alias($expectedResult));

		$this->assertSame($expectedResult, $result);
	}

}
