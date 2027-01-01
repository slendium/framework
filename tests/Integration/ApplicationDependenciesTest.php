<?php

namespace Slendium\FrameworkTests\Integration;

use Override;

use PHPUnit\Framework\Attributes\Test;

use Slendium\Framework\Application\DependencyResolvers\SingletonResolver;
use Slendium\Framework\Configs;
use Slendium\FrameworkTests\Common\ApplicationFixtures;
use Slendium\FrameworkTests\Common\EditableRequest;
use Slendium\FrameworkTests\Common\FakeModule\Services\ValueStore;
use Slendium\FrameworkTests\Common\TestCase\ResponseTestCase;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final class ApplicationDependenciesTest extends ResponseTestCase {

	#[Test]
	public function handleRequest_shouldOutputExpectedValue_whenRequestingResourceThatDependsOnConfiguredService(): void {
		$expectedResult = '580cbe35-6114-474a-bfcd-919848c07dd9';
		$valueStoreStub = $this->createStub(ValueStore::class);
		$valueStoreStub->method('getValue')
			->willReturn($expectedResult);
		$sut = ApplicationFixtures::Base(services: [
			new SingletonResolver($valueStoreStub, [ ValueStore::class ])
		]);
		$request = EditableRequest::get()
			->setRequestUri('/fake/depends')
			->toNetworked();

		$result = $sut->handleRequest($request);

		$this->assertBody($expectedResult, $result);
	}

}
