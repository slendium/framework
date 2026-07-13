<?php

namespace Slendium\Framework\Application;

use Override;
use Uri\Rfc3986\Uri;

use Slendium\Http\Request;

/**
 * Routes requests to framework resources using the `$_SERVER['PATH_INFO]` information and simply
 * rewrites actions by concatenation with a given base URI (defaults to `/`).
 *
 * Assumes any malformed action identifier is malicious. This is best used when the framework is behind
 * a URL-rewriting webserver, which should always produce valid action identifiers.
 *
 * This class could be overridden to ignore any {@see IllegalActionException}'s and make the router
 * less strict. However, best practice is for each project to assess their own needs and be strict or
 * lenient depending on their use cases.
 *
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
class PathInfoRouter implements RequestRouter, ActionRewriter {

	/** @var non-empty-string */
	private readonly string $base;

	/**
	 * Create a new "path info" router.
	 *
	 * @since 1.0
	 * @param non-empty-string $base The content to put before rewritten URI's, a slash is automatically
	 *  added before and after the value if not given
	 */
	public function __construct(string $base = '/') {
		if (!\str_ends_with($base, '/')) {
			$base = "$base/";
		}

		if (!\str_starts_with($base, '/')) {
			$base = "/$base";
		}

		$this->base = $base;
	}

	#[Override]
	public function routeRequest(Request $request): Action|IllegalActionException|null {
		return isset($_SERVER['PATH_INFO']) && \is_string($_SERVER['PATH_INFO'])
			? self::extractActionFromPathInfo($_SERVER['PATH_INFO'])
			: null;
	}

	#[Override]
	public function rewriteAction(Action $action): Uri {
		$uri = "{$this->base}{$action->module}";
		if (\count($action->path) > 0) {
			$uri .= '/'.\implode('/', $action->path);
		}

		return \count($action->arguments) > 0
			? new Uri("$uri?".\http_build_query($action->arguments))
			: new Uri($uri);
	}

	private static function extractActionFromPathInfo(string $pathInfo): Action|IllegalActionException|null {
		if ($pathInfo === '' || $pathInfo === '/') {
			return null;
		}

		$identifier = $pathInfo[0] === '/'
			? \substr($pathInfo, 1)
			: $pathInfo;

		$parts = \mb_split('\/', $identifier);
		/** @var list<string> $parts */

		$validParts = [ ];
		foreach ($parts as $part) {
			if ($part === '') {
				return new IllegalActionException("Action identifier `$pathInfo` contained an empty part");
			}
			$validParts[] = $part;
		}

		return new Action($validParts[0], \array_slice($validParts, 1));
	}

}
