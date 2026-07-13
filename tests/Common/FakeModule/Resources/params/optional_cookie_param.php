<?php

namespace Slendium\FrameworkTests\Common\FakeModule\Resources\params;

use Slendium\Http\Response;

use Slendium\Framework\Resource;
use Slendium\Framework\Resource\Arguments\FromCookie;
use Slendium\Framework\Resource\Method\Content;
use Slendium\Framework\Resource\Method\ResponseFactory;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final class optional_cookie_param implements Resource {

	const DEFAULT_ARG_VALUE = '1508cd59-b203-4925-9761-a1d78c304a6e';

	#[Content\Text]
	public function get(#[FromCookie] string $input = self::DEFAULT_ARG_VALUE): Response {
		return ResponseFactory::reflect(__METHOD__)->setBody($input);
	}

}
