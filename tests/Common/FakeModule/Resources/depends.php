<?php

namespace Slendium\FrameworkTests\Common\FakeModule\Resources;

use Slendium\Http\Response;

use Slendium\Framework\Resource;
use Slendium\Framework\Resource\Method\Content;
use Slendium\Framework\Resource\Method\ResponseFactory;
use Slendium\FrameworkTests\Common\FakeModule\Services\ValueStore;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final class depends implements Resource {

	public function __construct(

		private ValueStore $valueStore,

	) { }

	#[Content\Text]
	public function get(): Response {
		return ResponseFactory::reflect(__METHOD__)
			->setBody($this->valueStore->getValue());
	}

}
