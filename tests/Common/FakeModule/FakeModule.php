<?php

namespace Slendium\FrameworkTests\Common\FakeModule;

use Override;

use Slendium\Framework\Module;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
class FakeModule implements Module {

	#[Override]
	public string $version {
		get => '1.0';
	}

}
