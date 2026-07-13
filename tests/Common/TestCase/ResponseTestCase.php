<?php

namespace Slendium\FrameworkTests\Common\TestCase;

use LogicException;

use PHPUnit\Framework\TestCase;
use Slendium\Http\Message\Headers;
use Slendium\Http\Response;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
abstract class ResponseTestCase extends TestCase {

	/** @param int<100,599> $expectedStatus */
	protected function assertResponseStatus(int $expectedStatus, Response $response): void {
		$status = Headers::getFirst($response, ':status')?->value;
		$this->assertIsNumeric($status);
		$this->assertSame($expectedStatus, (int)$status);
	}

	/**
	 * @param int<100,599> $min (inclusive)
	 * @param int<100,599> $max (inclusive)
	 */
	protected function assertResponseStatusRange(int $min, int $max, Response $response): void {
		if ($min >= $max) {
			throw new LogicException("Expected minimum ($min) to be less than the maximum ($max)");
		}

		$status = Headers::getFirst($response, ':status')?->value;
		$this->assertIsNumeric($status);
		$this->assertGreaterThanOrEqual($min, $status);
		$this->assertLessThanOrEqual($max, $status);
	}

	protected function assertBody(string $expectedBody, Response $response): void {
		$body = '';
		foreach ($response->body as $part) {
			$body .= $part;
		}

		$this->assertSame($expectedBody, $body);
	}

	/** @param lowercase-string&non-empty-string $headerName */
	protected function assertHeaderValue(string $expectedValue, Response $response, string $headerName): void {
		$value = Headers::getFirst($response, $headerName)?->value;

		$this->assertSame($expectedValue, $value);
	}

}
