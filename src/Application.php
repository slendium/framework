<?php

namespace Slendium\Framework;

use ErrorException;

use Slendium\Http\Networked;
use Slendium\Http\Request;
use Slendium\Http\Response;

use Slendium\Framework\Base\Application\InternalAssembler;
use Slendium\Framework\Base\Application\ReadOnlyDependency;
use Slendium\Framework\Base\Application\SingletonResolver;

/**
 * The main entry-point of an application.
 *
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final class Application {

	private readonly Application\Assembler $assembler;

	/** @since 1.0 */
	public static function createFcgiApp(Application\Configs $configs): self {
		self::initializeEnvironment();
		self::setExceptionErrorHandler();
		\header_remove('X-Powered-By');
		\header('X-Content-Type-Options: nosniff');
		\header('Server:');
		return new self($configs);
	}

	/** @since 1.0 */
	public static function createTestApp(Application\Configs $configs): self {
		self::initializeEnvironment();
		return new self($configs);
	}

	private function __construct(private readonly Application\Configs $configs) {
		$this->assembler = $this->createAssembler();
	}

	/**
	 * @since 1.0
	 * @param Networked<Request> $netRequest
	 */
	public function handleRequest(Networked $netRequest): Response {
		return new Application\RequestHandler($this->configs, $this->assembler)->handle($netRequest);
	}

	private function createAssembler(): Application\Assembler {
		return new InternalAssembler([
			new SingletonResolver($this->configs, [ Application\Configs::class ]),
			new SingletonResolver($this->configs->router, [ Application\RequestRouter::class, Application\ActionRewriter::class ])
		]);
	}

	private static function initializeEnvironment(): void {
		\mb_internal_encoding('UTF-8');
		\mb_regex_encoding('UTF-8');
		\mb_http_output('UTF-8');
	}

	private static function setExceptionErrorHandler(): void {
		\set_error_handler(static function ($no, $str, $file, $line) {
			if (!(\error_reporting() & $no) || $no === \E_DEPRECATED || $no === \E_USER_DEPRECATED) {
				return false;
			}
			throw new ErrorException($str, 0, $no, $file, $line);
		});
	}

}
