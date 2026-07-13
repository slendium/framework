<?php

namespace Slendium\FrameworkTests\Unit\Application;

use PHPUnit\Framework\TestCase;

use Slendium\Framework\Application\Action;
use Slendium\Framework\Module\Alias;

/**
 * Sanity check.
 *
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final class ActionTest extends TestCase {

	public function test___construct_shouldAcceptStringModuleAlias(): void {
		$expectedResult = '6ff317fd-2038-4398-bb3b-56162cd26930';

		$result = new Action($expectedResult, [ 'test' ])->module->name;

		$this->assertSame($expectedResult, $result);
	}

	public function test___construct_shouldAcceptModuleAliasObject(): void {
		$expectedResult = new Alias('61bbe7b7-162d-493f-b845-37999d025575');

		$result = new Action($expectedResult, [ 'test' ])->module;

		$this->assertSame($expectedResult, $result);
	}

	public function test___construct_shouldTransferArguments(): void {
		$expectedResult = [ 'arg1' => 1, 'arg2' => 2 ];

		$result = new Action('test', [ 'test' ], $expectedResult)->arguments;

		$this->assertSame($expectedResult, $result);
	}

}
