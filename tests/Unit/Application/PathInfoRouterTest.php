<?php

namespace Slendium\FrameworkTests\Unit\Application;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

use Slendium\Framework\Application\Action;
use Slendium\Framework\Application\IllegalActionException;
use Slendium\Framework\Application\PathInfoRouter;
use Slendium\FrameworkTests\Common\EditableRequest;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final class PathInfoRouterTest extends TestCase {

	public function test_routeRequest_shouldReturnExpectedAction_whenValidPathInfoGiven(): void {
		$_SERVER['PATH_INFO'] = 'valid/action/string';
		$sut = new PathInfoRouter;

		$result = $sut->routeRequest(new EditableRequest);

		$this->assertInstanceOf(Action::class, $result);
		$this->assertSame('valid', $result->module->name);
		$this->assertSame([ 'action', 'string' ], $result->path);
		$this->assertSame([ ], $result->arguments);
	}

	public function test_routeRequest_shouldReturnAction_whenPathInfoHasLeadingSlash(): void {
		$_SERVER['PATH_INFO'] = '/valid/action/string';
		$sut = new PathInfoRouter;

		$result = $sut->routeRequest(new EditableRequest);

		$this->assertInstanceOf(Action::class, $result);
	}

	public function test_routeRequest_shouldReturnAction_whenOnlyModuleGiven(): void {
		$_SERVER['PATH_INFO'] = '/module_only';
		$sut = new PathInfoRouter;

		$result = $sut->routeRequest(new EditableRequest);

		$this->assertInstanceOf(Action::class, $result);
		$this->assertSame('module_only', $result->module->name);
		$this->assertSame([ ], $result->path);
		$this->assertSame([ ], $result->arguments);
	}

	public static function illegalActionCases(): iterable { // @phpstan-ignore missingType.iterableValue
		yield [ '//' ];
		yield [ 'repeating//slash' ];
		yield [ 'trailing/slash/' ];
	}

	#[DataProvider('illegalActionCases')]
	public function test_routeRequest_shouldReturnIllegalActionException_whenIllegalActionGiven(string $pathInfo): void {
		$_SERVER['PATH_INFO'] = $pathInfo;
		$sut = new PathInfoRouter;

		$result = $sut->routeRequest(new EditableRequest);

		$this->assertInstanceOf(IllegalActionException::class, $result);
	}

	public function test_routeRequest_shouldReturnNull_whenPathInfoNotSet(): void {
		unset($_SERVER['PATH_INFO']);
		$sut = new PathInfoRouter;

		$result = $sut->routeRequest(new EditableRequest);

		$this->assertNull($result);
	}

	public function test_routeRequest_shouldReturnNull_whenPathInfoEmpty(): void {
		$_SERVER['PATH_INFO'] = '';
		$sut = new PathInfoRouter;

		$result = $sut->routeRequest(new EditableRequest);

		$this->assertNull($result);
	}

	public function test_routeRequest_shouldReturnNull_whenPathInfoSingleSlash(): void {
		$_SERVER['PATH_INFO'] = '/';
		$sut = new PathInfoRouter;

		$result = $sut->routeRequest(new EditableRequest);

		$this->assertNull($result);
	}

	public static function rewriteActionCasesWithoutBase(): iterable { // @phpstan-ignore missingType.iterableValue
		yield [ new Action('module'), '/module' ];
		yield [ new Action('module', [ 'action' ]), '/module/action' ];
		yield [ new Action('module', [ 'action', 'subaction' ]), '/module/action/subaction' ];
		yield [ new Action('module', [ ], [ 'arg' => 1 ]), '/module?arg=1' ];
		yield [ new Action('module', [ 'action' ], [ 'arg' => 1 ]), '/module/action?arg=1' ];
		yield [ new Action('module', [ 'action', 'subaction' ], [ 'arg' => 1 ]), '/module/action/subaction?arg=1' ];
	}

	#[DataProvider('rewriteActionCasesWithoutBase')]
	public function test_rewriteAction_shouldReturnExpectedResult_whenBaseNotGiven(Action $action, string $expectedResult): void {
		$sut = new PathInfoRouter;

		$result = $sut->rewriteAction($action);

		$this->assertSame($expectedResult, $result->toString());
	}

	public function test_rewriteAction_shouldReturnExpectedResult_whenBaseWithoutSlashDelimitersGiven(): void {
		$sut = new PathInfoRouter('index.php');

		$result = $sut->rewriteAction(new Action('module', [ 'action' ], [ 'arg' => 1 ]));

		$this->assertSame('/index.php/module/action?arg=1', $result->toString());
	}

	public function test_rewriteAction_shouldReturnExpectedResult_whenBaseWithSlashDelimitersGiven(): void {
		$sut = new PathInfoRouter('/path/to/index.php/');

		$result = $sut->rewriteAction(new Action('module', [ 'action', 'subaction' ], [ 'arg' => 1 ]));

		$this->assertSame('/path/to/index.php/module/action/subaction?arg=1', $result->toString());
	}

}
