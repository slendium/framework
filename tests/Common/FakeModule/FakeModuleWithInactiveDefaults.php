<?php

namespace Slendium\FrameworkTests\Common\FakeModule;

use Override;

use Slendium\Framework\Module;
use Slendium\FrameworkTests\Common\OrphanResource;

/**
 * Provides a default resource that is not in any module.
 *
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
class FakeModuleWithInactiveDefaults implements Module, Module\DefaultResourceProvider {

	#[Override]
	public string $version {
		get => '1.0';
	}

	#[Override]
	public string $defaultResource {
		get => OrphanResource::class;
	}

}
