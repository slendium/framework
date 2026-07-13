<?php

namespace Slendium\FrameworkTests\Common;

use Override;
use Uri\Rfc3986\Uri;

use Slendium\Http\Message;
use Slendium\Http\Request;

use Slendium\Framework\Application\Action;
use Slendium\Framework\Application\ActionRewriter;
use Slendium\Framework\Application\IllegalActionException;
use Slendium\Framework\Application\RequestRouter;

/**
 * Routes requests based on the `:path` pseudo-header.
 *
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
class PathRouter implements RequestRouter, ActionRewriter {

	#[Override]
	public function routeRequest(Request $request): Action|IllegalActionException|null {
		$path = Message\Headers::getFirst($request, ':path');
		if ($path === null || $path->value === '/') {
			return null;
		}

		$uri = \parse_url($path->value);
		if (!\is_array($uri) || !isset($uri['path']) || $uri['path'] === '') {
			return null;
		}

		$path = $uri['path'][0] === '/'
			? \substr($uri['path'], 1)
			: $uri['path'];

		$parts = \mb_split('/', $path); /** @var list<string> $parts */
		$validParts = [ ];
		foreach ($parts as $part) {
			if ($part === '') {
				return new IllegalActionException('Path contained repeating or trailing slash');
			}
			$validParts[] = $part;
		}

		return \count($validParts) > 0
			? new Action($validParts[0], \array_slice($validParts, 1))
			: null;
	}


	#[Override]
	public function rewriteAction(Action $action): Uri {
		$uri = new Uri("/{$action->module}".\implode($action->path));

		return \count($action->arguments) > 0
			? $uri->withQuery(\http_build_query($action->arguments))
			: $uri;
	}

}
