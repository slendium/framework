<?php

namespace Slendium\FrameworkTests\Unit\Application;

use Exception;

use PHPUnit\Framework\TestCase;

use Slendium\Framework\Application\IllegalActionException;
use Slendium\FrameworkTests\Common\TestCase\ExceptionTestCase;

/**
 * Sanity check.
 *
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final class IllegalActionExceptionTest extends ExceptionTestCase {

	public function test___construct_shouldSupportDefaultArguments(): void {
		$this->assertDefaultConstructorAccessible(IllegalActionException::class);
	}

}
