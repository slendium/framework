<?php

namespace Slendium\FrameworkTests\Integration;

use Exception;

use Slendium\Http\Message\Headers;

use Slendium\Framework\Application\ApplicationException;
use Slendium\FrameworkTests\Common\ApplicationFixtures;
use Slendium\FrameworkTests\Common\EditableRequest;
use Slendium\FrameworkTests\Common\TestCase\ResponseTestCase;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final class ApplicationRequestTest extends ResponseTestCase {

	public function test_application_handleRequest_shouldRespond4xx_whenRequestHasNoMethod(): void {
		$request = (new EditableRequest)
			->setRequestUri('/fake/get_only?arg=1')
			->toNetworked();
		$sut = ApplicationFixtures::Base();

		$result = $sut->handleRequest($request);

		$this->assertResponseStatusRange(400, 499, $result);
	}

	public function test_application_handleRequest_shouldRespond200_whenResourceAndMethodExist(): void {
		$expectedBody = 'a3770b65-c620-4527-be92-22612a2efe93';
		$request = EditableRequest::get()
			->setRequestUri("/fake/get_only?input=$expectedBody")
			->toNetworked();
		$sut = ApplicationFixtures::Base();

		$result = $sut->handleRequest($request);

		$this->assertResponseStatus(200, $result);
		$this->assertHeaderValue('GET', $result, 'x-method');
		$this->assertBody($expectedBody, $result);
	}

	public function test_application_handleRequest_shouldRespond405_whenMethodDoesNotExist(): void {
		$request = EditableRequest::post()
			->setRequestUri('/fake/get_only')
			->toNetworked();
		$sut = ApplicationFixtures::Base();

		$result = $sut->handleRequest($request);

		$this->assertResponseStatus(405, $result);
	}

	public function test_application_handleRequest_shouldRespondWithAllowHeader_whenInvokedWithOptionsMethod(): void {
		$request = EditableRequest::options()
			->setRequestUri('/fake/get_only')
			->toNetworked();
		$sut = ApplicationFixtures::Base();

		$result = (Headers::getFirst($sut->handleRequest($request), 'allow')->value ?? '')
			|> (fn($x) => \explode(',', $x))
			|> (fn($x) => \array_map(fn($v) => \trim($v), $x));
		\natsort($result);

		$this->assertSame([ 'GET', 'HEAD', 'OPTIONS' ], \array_values($result));
	}

	public function test_application_handleRequest_shouldExecuteGet_whenInvokedWithHeadMethod(): void {
		$request = EditableRequest::head()
			->setRequestUri("/fake/get_only?input=7439191b-da89-46ab-99fe-ffbee169acf9")
			->toNetworked();
		$sut = ApplicationFixtures::Base();

		$result = $sut->handleRequest($request);

		$this->assertResponseStatus(200, $result);
		$this->assertHeaderValue('HEAD', $result, 'x-method');
		$this->assertBody('', $result); // responses to a HEAD request should never have a body
	}

	public function test_application_handleRequest_shouldRespond4xx_whenRequestRefersToNonExistantModule(): void {
		$request = EditableRequest::get()
			->setRequestUri('/f45df86b-ded1-4273-a61f-d25eb0045047/get_only')
			->toNetworked();
		$sut = ApplicationFixtures::Base();

		$result = $sut->handleRequest($request);

		$this->assertResponseStatusRange(400, 499, $result);
	}

	public function test_application_handleRequest_shouldRespond4xx_whenRequestRefersToNonExistantResource(): void {
		$request = EditableRequest::get()
			->setRequestUri('/fake/4465fda1-ec04-4eba-98cf-dafa631eb4c8')
			->toNetworked();
		$sut = ApplicationFixtures::Base();

		$result = $sut->handleRequest($request);

		$this->assertResponseStatusRange(400, 499, $result);
	}

	public function test_application_handleRequest_shouldRespond4xx_whenActionIsModuleOnlyAndNoDefaultResourceProviderExists(): void {
		$request = EditableRequest::get()
			->setRequestUri('/fake')
			->toNetworked();
		$sut = ApplicationFixtures::Base();

		$result = $sut->handleRequest($request);

		$this->assertResponseStatusRange(400, 499, $result);
	}

	public function test_application_handleRequest_shouldRespond2xx_whenActionIsModuleOnlyAndDefaultResourceProviderExists(): void {
		$request = EditableRequest::get()
			->setRequestUri('/fake')
			->toNetworked();
		$sut = ApplicationFixtures::FakeModuleWithDefaultProviders();

		$result = $sut->handleRequest($request);

		$this->assertResponseStatusRange(200, 299, $result);
	}

	public function test_application_handleRequest_shouldRespond4xx_whenNoActionAndNoDefaultResourceProviderExists(): void {
		$request = EditableRequest::get()
			->setRequestUri('/')
			->toNetworked();
		$sut = ApplicationFixtures::Base();

		$result = $sut->handleRequest($request);

		$this->assertResponseStatusRange(400, 499, $result);
	}

	public function test_application_handleRequest_shouldRespond2xx_whenActionIsEmptyButDefaultResourceProviderExists(): void {
		$request = EditableRequest::get()
			->setRequestUri('/')
			->toNetworked();
		$sut = ApplicationFixtures::FakeModuleWithDefaultProviders();

		$result = $sut->handleRequest($request);

		$this->assertResponseStatusRange(200, 299, $result);
	}

	public function test_application_handleRequest_shouldRespond4xx_whenIllegalActionGiven(): void {
		$request = EditableRequest::get()
			->setRequestUri('/empty//part')
			->toNetworked();
		$sut = ApplicationFixtures::Base();

		$result = $sut->handleRequest($request);

		$this->assertResponseStatusRange(400, 499, $result);
	}

	public function test_application_handleRequest_shouldThrow_whenDefaultResourceIsNotInAnyActiveModule(): void {
		// Arrange
		$request = EditableRequest::get()
			->setRequestUri('/')
			->toNetworked();
		$sut = ApplicationFixtures::FakeModuleWithIllegalDefaultProviders();

		// Assert
		$this->expectException(ApplicationException::class);

		// Act
		$sut->handleRequest($request);
	}

	public function test_application_handleRequest_shouldThrow_whenDefaultResourceOfGivenModuleIsNotInAnyActiveModule(): void {
		// Arrange
		$request = EditableRequest::get()
			->setRequestUri('/fake')
			->toNetworked();
		$sut = ApplicationFixtures::FakeModuleWithIllegalDefaultProviders();

		// Assert
		$this->expectException(ApplicationException::class);

		// Act
		$sut->handleRequest($request);
	}

}
