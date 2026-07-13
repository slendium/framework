<?php

namespace Slendium\FrameworkTests\Integration\Resource;

use Slendium\FrameworkTests\Common\ApplicationFixtures;
use Slendium\FrameworkTests\Common\EditableRequest;
use Slendium\FrameworkTests\Common\FakeModule;
use Slendium\FrameworkTests\Common\TestCase\ResponseTestCase;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
class BaseArgumentTest extends ResponseTestCase {

	public function test_application_handleRequest_shouldRespond2xx_whenRequiredQueryArgumentGiven(): void {
		$sut = ApplicationFixtures::Base();
		$expectedResult = 'c88ad02b-5723-412d-8212-7a2b592adc5e';
		$request = EditableRequest::get()
			->setRequestUri("/fake/params/required_query_param?input=$expectedResult")
			->toNetworked();

		$result = $sut->handleRequest($request);

		$this->assertResponseStatusRange(200, 299, $result);
		$this->assertBody($expectedResult, $result);
	}

	public function test_application_handleRequest_shouldRespond400_whenRequiredQueryArgumentOmitted(): void {
		$sut = ApplicationFixtures::Base();
		$request = EditableRequest::get()
			->setRequestUri('/fake/params/required_query_param')
			->toNetworked();

		$result = $sut->handleRequest($request);

		$this->assertResponseStatus(400, $result);
	}

	public function test_application_handleRequest_shouldRespond2xx_whenOptionalQueryArgumentOmitted(): void {
		$sut = ApplicationFixtures::Base();
		$expectedBody = FakeModule\Resources\params\optional_query_param::DEFAULT_ARG_VALUE;
		$request = EditableRequest::get()
			->setRequestUri('/fake/params/optional_query_param')
			->toNetworked();

		$result = $sut->handleRequest($request);

		$this->assertResponseStatusRange(200, 299, $result);
		$this->assertBody($expectedBody, $result);
	}

	public function test_application_handleRequest_shouldRespond2xx_whenOptionalQueryArgumentGiven(): void {
		$sut = ApplicationFixtures::Base();
		$expectedBody = 'b60bc742-dba6-4e68-a16f-6f6779a9a1a5';
		$request = EditableRequest::get()
			->setRequestUri("/fake/params/optional_query_param?input=$expectedBody")
			->toNetworked();

		$result = $sut->handleRequest($request);

		$this->assertResponseStatusRange(200, 299, $result);
		$this->assertBody($expectedBody, $result);
	}

	public function test_application_handleRequest_shouldAcceptEitherTypeOfUnionParameter(): void {
		// Arrange
		$sut = ApplicationFixtures::Base();
		$request = EditableRequest::get()->setRequestUri('/fake/params/union_param?input=true');

		// Act
		$result = $sut->handleRequest($request->toNetworked());

		// Assert
		$this->assertBody('bool', $result);

		// Arrange (replay the request with an int)
		$request->setRequestUri('/fake/params/union_param?input=10');

		// Act
		$result = $sut->handleRequest($request->toNetworked());

		// Assert
		$this->assertBody('int', $result);
	}

	public function test_application_handleRequest_shouldNotCheckQueryArgWithSameName_whenBodyArgumentOmitted(): void {
		$sut = ApplicationFixtures::Base();
		$expectedResult = FakeModule\Resources\params\optional_body_param::DEFAULT_ARG_VALUE;
		$request = EditableRequest::post()
			->setRequestUri('/fake/params/optional_body_param?input=wrong')
			->toNetworked();

		$result = $sut->handleRequest($request);

		$this->assertResponseStatusRange(200, 299, $result);
		$this->assertBody($expectedResult, $result);
	}

	public function test_application_handleRequest_shouldRespond2xx_whenRequiredBodyArgumentGiven(): void {
		$sut = ApplicationFixtures::Base();
		$expectedResult = 'dd1213d2-0ce3-407c-a875-dbc459795c56';
		$request = EditableRequest::post()
			->setRequestUri("/fake/params/required_body_param")
			->setFormData([ 'input' => $expectedResult ])
			->toNetworked();

		$result = $sut->handleRequest($request);

		$this->assertResponseStatusRange(200, 299, $result);
		$this->assertBody($expectedResult, $result);
	}

	public function test_application_handleRequest_shouldRespond400_whenRequiredBodyArgumentOmitted(): void {
		$sut = ApplicationFixtures::Base();
		$request = EditableRequest::post()
			->setRequestUri('/fake/params/required_body_param')
			->toNetworked();

		$result = $sut->handleRequest($request);

		$this->assertResponseStatus(400, $result);
	}

	public function test_application_handleRequest_shouldRespond2xx_whenOptionalBodyArgumentMissing(): void {
		$sut = ApplicationFixtures::Base();
		$expectedResult = FakeModule\Resources\params\optional_body_param::DEFAULT_ARG_VALUE;
		$request = EditableRequest::post()
			->setRequestUri('/fake/params/optional_body_param')
			->toNetworked();

		$result = $sut->handleRequest($request);

		$this->assertResponseStatusRange(200, 299, $result);
		$this->assertBody($expectedResult, $result);
	}

	public function test_application_handleRequest_shouldRespond2xx_whenOptionalBodyArgumentGiven(): void {
		$sut = ApplicationFixtures::Base();
		$expectedResult = '6f731def-8c30-48e2-94dc-de435888d6a1';
		$request = EditableRequest::post()
			->setRequestUri('/fake/params/optional_body_param')
			->setFormData([ 'input' => $expectedResult ])
			->toNetworked();

		$result = $sut->handleRequest($request);

		$this->assertResponseStatusRange(200, 299, $result);
		$this->assertBody($expectedResult, $result);
	}

	public function test_application_handleRequest_shouldRespond2xx_whenRequiredCookieArgumentGiven(): void {
		$sut = ApplicationFixtures::Base();
		$expectedResult = '28f3b8bc-fb0b-40c8-b56d-5bf665dd874c';
		$request = EditableRequest::get()
			->setRequestUri("/fake/params/required_cookie_param")
			->setCookies([ 'input' => $expectedResult ])
			->toNetworked();

		$result = $sut->handleRequest($request);

		$this->assertResponseStatusRange(200, 299, $result);
		$this->assertBody($expectedResult, $result);
	}

	public function test_application_handleRequest_shouldRespond400_whenRequiredCookieArgumentOmitted(): void {
		$sut = ApplicationFixtures::Base();
		$request = EditableRequest::get()
			->setRequestUri('/fake/params/required_cookie_param')
			->toNetworked();

		$result = $sut->handleRequest($request);

		$this->assertResponseStatus(400, $result);
	}

	public function test_application_handleRequest_shouldRespond2xx_whenOptionalCookieArgumentMissing(): void {
		$sut = ApplicationFixtures::Base();
		$expectedResult = FakeModule\Resources\params\optional_cookie_param::DEFAULT_ARG_VALUE;
		$request = EditableRequest::get()
			->setRequestUri('/fake/params/optional_cookie_param')
			->toNetworked();

		$result = $sut->handleRequest($request);

		$this->assertResponseStatusRange(200, 299, $result);
		$this->assertBody($expectedResult, $result);
	}

	public function test_application_handleRequest_shouldRespond2xx_whenOptionalCookieArgumentGiven(): void {
		$sut = ApplicationFixtures::Base();
		$expectedResult = '64d10eb5-d352-4184-844b-1e995c7acd1d';
		$request = EditableRequest::get()
			->setRequestUri('/fake/params/optional_cookie_param')
			->setCookies([ 'input' => $expectedResult ])
			->toNetworked();

		$result = $sut->handleRequest($request);

		$this->assertResponseStatusRange(200, 299, $result);
		$this->assertBody($expectedResult, $result);
	}

	public function test_application_handleRequest_shouldRespond2xx_whenRequiredHeaderArgumentGiven(): void {
		$sut = ApplicationFixtures::Base();
		$expectedResult = '35c14d0f-8626-4b2d-989a-07e27d914988';
		$request = EditableRequest::get()
			->setRequestUri("/fake/params/required_header_param")
			->setHeader('input', $expectedResult)
			->toNetworked();

		$result = $sut->handleRequest($request);

		$this->assertResponseStatusRange(200, 299, $result);
		$this->assertBody($expectedResult, $result);
	}

	public function test_application_handleRequest_shouldRespond400_whenRequiredHeaderArgumentOmitted(): void {
		$sut = ApplicationFixtures::Base();
		$request = EditableRequest::get()
			->setRequestUri('/fake/params/required_header_param')
			->toNetworked();

		$result = $sut->handleRequest($request);

		$this->assertResponseStatus(400, $result);
	}

	public function test_application_handleRequest_shouldRespond2xx_whenOptionalHeaderArgumentMissing(): void {
		$sut = ApplicationFixtures::Base();
		$expectedResult = FakeModule\Resources\params\optional_header_param::DEFAULT_ARG_VALUE;
		$request = EditableRequest::get()
			->setRequestUri('/fake/params/optional_header_param')
			->toNetworked();

		$result = $sut->handleRequest($request);

		$this->assertResponseStatusRange(200, 299, $result);
		$this->assertBody($expectedResult, $result);
	}

	public function test_application_handleRequest_shouldRespond2xx_whenOptionalHeaderArgumentGiven(): void {
		$sut = ApplicationFixtures::Base();
		$expectedResult = 'd135cca0-19c3-45d0-a084-2f282e27934b';
		$request = EditableRequest::get()
			->setRequestUri('/fake/params/optional_header_param')
			->setHeader('input', $expectedResult)
			->toNetworked();

		$result = $sut->handleRequest($request);

		$this->assertResponseStatusRange(200, 299, $result);
		$this->assertBody($expectedResult, $result);
	}

	public function test_application_handleRequest_shouldRespond2xx_whenEitherAltOrMainArgumentNameGiven(): void {
		// Arrange
		$sut = ApplicationFixtures::Base();
		$expectedResult = '3ff28640-733c-40ae-baac-e021c7712d9b';
		$request = EditableRequest::get()
			->setRequestUri("/fake/params/query_param_with_alt_names?input=$expectedResult&alt=ignore");

		// Act
		$result = $sut->handleRequest($request->toNetworked());

		// Assert
		$this->assertResponseStatusRange(200, 299, $result);
		$this->assertBody($expectedResult, $result);

		// Arrange (replay request with alt name)
		$expectedResult = '55442dbc-8ac8-42a9-ba26-01489a10d9c8';
		$request->setRequestUri("/fake/params/query_param_with_alt_names?alt=$expectedResult");

		// Act
		$result = $sut->handleRequest($request->toNetworked());

		// Assert
		$this->assertResponseStatusRange(200, 299, $result);
		$this->assertBody($expectedResult, $result);
	}

	public function test_application_handleRequest_shouldPrioritizeBodyOverQuery_whenDeclaredAsSuch(): void {
		// Arrange
		$sut = ApplicationFixtures::Base();
		$expectedResult = '2154f2df-6546-4eb8-925d-8d5cd4f64249';
		$request = EditableRequest::post()
			->setRequestUri('/fake/params/body_over_query_param?input=wrong')
			->setFormData([ 'input' => $expectedResult ]);

		// Act
		$result = $sut->handleRequest($request->toNetworked());

		// Assert
		$this->assertResponseStatusRange(200, 299, $result);
		$this->assertBody($expectedResult, $result);

		// Arrange (replay request without body argument)
		$expectedResult = 'cfc5f0dc-2061-4413-a4cc-43ad4ebad7d1';
		$request = EditableRequest::post()
			->setRequestUri("/fake/params/body_over_query_param?input=$expectedResult");

		// Act
		$result = $sut->handleRequest($request->toNetworked());

		// Assert
		$this->assertResponseStatusRange(200, 299, $result);
		$this->assertBody($expectedResult, $result);

		// Arrange (replay request without query argument)
		$expectedResult = '3c9caf64-75d6-47b6-aba8-69d8c206874d';
		$request = EditableRequest::post()
			->setRequestUri('/fake/params/body_over_query_param')
			->setFormData([ 'input' => $expectedResult ]);

		// Act
		$result = $sut->handleRequest($request->toNetworked());

		// Assert
		$this->assertResponseStatusRange(200, 299, $result);
		$this->assertBody($expectedResult, $result);

		// Arrange (replay request without any arguments)
		$request = EditableRequest::post()->setRequestUri('/fake/params/body_over_query_param');

		// Act
		$result = $sut->handleRequest($request->toNetworked());

		// Assert
		$this->assertResponseStatusRange(400, 499, $result);
	}

	public function test_application_handleRequest_shouldRespond400_whenArgumentDoesNotValidate(): void {
		$sut = ApplicationFixtures::Base();
		$request = EditableRequest::get()->setRequestUri('/fake/params/non_empty_string_param?input=');

		$result = $sut->handleRequest($request->toNetworked());

		$this->assertResponseStatus(400, $result);
	}

	public function test_application_handleRequest_shouldRespond2xx_whenArgumentDoesValidate(): void {
		$sut = ApplicationFixtures::Base();
		$expectedResult = '3b6761b5-d660-4be3-98ad-535cb96eea78';
		$request = EditableRequest::get()->setRequestUri("/fake/params/non_empty_string_param?input=$expectedResult");

		$result = $sut->handleRequest($request->toNetworked());

		$this->assertResponseStatusRange(200, 299, $result);
		$this->assertBody($expectedResult, $result);
	}

}
