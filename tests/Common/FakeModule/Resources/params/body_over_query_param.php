<?php

namespace Slendium\FrameworkTests\Common\FakeModule\Resources\params;

use Slendium\Http\Response;

use Slendium\Framework\Resource;
use Slendium\Framework\Resource\Arguments\FromBody;
use Slendium\Framework\Resource\Arguments\FromQuery;
use Slendium\Framework\Resource\Method\Content;
use Slendium\Framework\Resource\Method\ResponseFactory;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final class body_over_query_param implements Resource {

	#[Content\Text]
	public function post(#[FromBody, FromQuery] string $input): Response {
		return ResponseFactory::reflect(__METHOD__)->setBody($input);
	}

}
