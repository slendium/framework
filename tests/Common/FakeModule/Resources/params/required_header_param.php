<?php

namespace Slendium\FrameworkTests\Common\FakeModule\Resources\params;

use Slendium\Http\Field;
use Slendium\Http\Response;

use Slendium\Framework\Resource;
use Slendium\Framework\Resource\Arguments\FromHeader;
use Slendium\Framework\Resource\Method\Content;
use Slendium\Framework\Resource\Method\ResponseFactory;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final class required_header_param implements Resource {

	#[Content\Text]
	public function get(#[FromHeader] Field $input): Response {
		return ResponseFactory::reflect(__METHOD__)->setBody($input->value);
	}

}
