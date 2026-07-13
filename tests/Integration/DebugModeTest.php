<?php

namespace Slendium\FrameworkTests\Integration;

use PHPUnit\Framework\Attributes\DataProvider;

use Slendium\FrameworkTests\Common\ApplicationFixtures;
use Slendium\FrameworkTests\Common\EditableRequest;
use Slendium\FrameworkTests\Common\TestCase\ResponseTestCase;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final class DebugModeTest extends ResponseTestCase {

	public static function debugModeCases400vs404(): iterable { // @phpstan-ignore missingType.iterableValue
		yield 'no method' => [ new EditableRequest ];
		yield 'no action' => [ EditableRequest::get() ];
		yield 'illegal action' => [ EditableRequest::get()->setRequestUri('/fake//action') ];
		yield 'existing module without default' => [ EditableRequest::get()->setRequestUri('/fake') ];
		yield 'module not found without action' => [ EditableRequest::get()->setRequestUri('/238b8911-95fb-49a6-b291-13e74ff6adeb') ];
		yield 'module not found with action' => [ EditableRequest::get()->setRequestUri('/238b8911-95fb-49a6-b291-13e74ff6adeb/action') ];
		yield 'resource not found' => [ EditableRequest::get()->setRequestUri('/fake/does_not_exist_177bf212') ];
	}

	#[DataProvider('debugModeCases400vs404')]
	public function test_application_handleRequest_shouldRespond404_whenNotDebugging(EditableRequest $request): void {
		$sut = ApplicationFixtures::Base();

		$result = $sut->handleRequest($request->toNetworked());

		$this->assertResponseStatus(404, $result);
	}

	#[DataProvider('debugModeCases400vs404')]
	public function test_application_handleRequest_shouldRespond400_whenDebugging(EditableRequest $request): void {
		$sut = ApplicationFixtures::DebugBase();

		$result = $sut->handleRequest($request->toNetworked());

		$this->assertResponseStatus(400, $result);
	}

}
