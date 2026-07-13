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
final class union_param implements Resource {

	#[Content\Text]
	public function get(bool|int $input): Response {
		return ResponseFactory::reflect(__METHOD__)->setBody(\get_debug_type($input));
	}

}
