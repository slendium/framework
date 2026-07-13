<?php

namespace Slendium\FrameworkTests\Common\FakeModule\Resources\params;

use Slendium\Http\Response;

use Slendium\Framework\Resource;
use Slendium\Framework\Resource\Method\Content;
use Slendium\Framework\Resource\Method\ResponseFactory;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final class optional_query_param implements Resource {

	const DEFAULT_ARG_VALUE = '6806104e-66b9-49bf-b31f-641e9dcd9c0e';

	#[Content\Text]
	public function get(string $input = self::DEFAULT_ARG_VALUE): Response {
		return ResponseFactory::reflect(__METHOD__)->setBody($input);
	}

}
