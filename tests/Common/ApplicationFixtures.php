<?php

namespace Slendium\FrameworkTests\Common;

use Slendium\Framework\Application;

/**
 * All application fixtures use the {@see FakeModule\FakeModule} (aliased as `"fake"`) and {@see PathRouter}
 * unless stated otherwise.
 *
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final class ApplicationFixtures {

	public static function Base(mixed ...$additionalConfigs): Application {
		$configs = [
			'modules' => [ 'fake' => new FakeModule\FakeModule ],
			'router' => new PathRouter,
			...$additionalConfigs
		];
		return Application::createTestApp(new Application\Configs(...$configs));
	}

	public static function DebugBase(): Application {
		return Application::createTestApp(new Application\Configs(
			debugUntil: \date('Y-m-d'), // @phpstan-ignore argument.type (deliberately not literal for testing purposes)
			modules: [ 'fake' => new FakeModule\FakeModule ],
			router: new PathRouter,
		));
	}

	public static function FakeModuleWithDefaultProviders(): Application {
		return Application::createTestApp(new Application\Configs(
			modules: [ 'fake' => new FakeModule\FakeModuleWithDefaults ],
			router: new PathRouter,
		));
	}

	public static function FakeModuleWithIllegalDefaultProviders(): Application {
		return Application::createTestApp(new Application\Configs(
			modules: [ 'fake' => new FakeModule\FakeModuleWithInactiveDefaults ],
			router: new PathRouter,
		));
	}

	private function __construct() { }

}
