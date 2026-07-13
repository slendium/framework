<?php

namespace Slendium\FrameworkTests\Unit\Application;

use Slendium\Framework\Application\ApplicationException;
use Slendium\FrameworkTests\Common\TestCase\ExceptionTestCase;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
class ApplicationExceptionTest extends ExceptionTestCase {

	public function test___construct_shouldSupportDefaultArguments(): void {
		$this->assertDefaultConstructorAccessible(ApplicationException::class);
	}

}
