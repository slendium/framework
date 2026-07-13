<?php

namespace Slendium\FrameworkTests\Common\FakeModule\Resources\params;

use Slendium\Http\Response;

use Slendium\Framework\Resource;
use Slendium\Framework\Resource\Arguments\FromBody;
use Slendium\Framework\Resource\Method\Content;
use Slendium\Framework\Resource\Method\ResponseFactory;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final class optional_body_param implements Resource {

	const DEFAULT_ARG_VALUE = 'b797454b-6cf8-4350-830b-79a5f90090f3';

	#[Content\Text]
	public function post(#[FromBody] string $input = self::DEFAULT_ARG_VALUE): Response {
		return ResponseFactory::reflect(__METHOD__)->setBody($input);
	}

}
