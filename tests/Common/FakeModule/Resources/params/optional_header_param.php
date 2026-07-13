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
final class optional_header_param implements Resource {

	const DEFAULT_ARG_VALUE = 'afbc14df-c18f-47ca-b923-0585e6b4f658';

	#[Content\Text]
	public function get(#[FromHeader] ?Field $input = null): Response {
		return ResponseFactory::reflect(__METHOD__)->setBody($input->value ?? self::DEFAULT_ARG_VALUE);
	}

}
