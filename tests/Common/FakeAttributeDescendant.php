<?php

namespace Slendium\FrameworkTests\Common;

use Attribute;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[Attribute(Attribute::TARGET_ALL | Attribute::IS_REPEATABLE)]
class FakeAttributeDescendant extends FakeAttribute { }
