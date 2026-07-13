<?php

namespace Slendium\FrameworkTests\Common\FakeModule;

use Override;

use Slendium\Framework\Module;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
class FakeModuleWithDefaults implements Module, Module\DefaultResourceProvider {

	#[Override]
	public string $version {
		get => '1.0';
	}

	#[Override]
	public string $defaultResource {
		get => Resources\get_only::class;
	}

}
