<?php

namespace Slendium\FrameworkTests\Common\FakeModule\Resources\params;

use Slendium\Http\Response;

use Slendium\Framework\Resource;
use Slendium\Framework\Resource\Arguments\FromQuery;
use Slendium\Framework\Resource\Method\Content;
use Slendium\Framework\Resource\Method\ResponseFactory;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final class query_param_with_alt_names implements Resource {

	#[Content\Text]
	public function get(#[FromQuery(altNames: [ 'alt' ])] string $input): Response {
		return ResponseFactory::reflect(__METHOD__)->setBody($input);
	}

}
