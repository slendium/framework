<?php

namespace Slendium\FrameworkTests\Common\FakeModule\Resources;

use Slendium\Http\Field;
use Slendium\Http\Response;

use Slendium\Framework\Resource;
use Slendium\Framework\Resource\Arguments\FromHeader;
use Slendium\Framework\Resource\Arguments\FromQuery;
use Slendium\Framework\Resource\Method\Content;
use Slendium\Framework\Resource\Method\ResponseFactory;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
class get_only implements Resource {

	#[Content\Text]
	public function get(#[FromHeader(':method')] Field $method, #[FromQuery] string $input = ''): Response {
		return ResponseFactory::reflect(__METHOD__)
			->setHeader('x-method', $method->value)
			->setBody($input);
	}

}
