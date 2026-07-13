<?php

namespace Slendium\Framework\Application;

use Exception;

use Slendium\Http\Message;
use Slendium\Http\Networked;
use Slendium\Http\Request;
use Slendium\Http\Response;

use Slendium\Framework\Base\Application\ReadOnlyDependency;
use Slendium\Framework\Module;
use Slendium\Framework\Resource;
use Slendium\Framework\Resource\Endpoint;
use Slendium\Framework\Resource\Method\Content;
use Slendium\Framework\Resource\Method\ResponseFactory;
use Slendium\Framework\Resource\Method\Status;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final class RequestHandler {

	public function __construct(

		private readonly Configs $configs,

		private readonly Assembler $assembler,

	) { }

	/** @param Networked<Request> $netRequest */
	public function handle(Networked $netRequest): Response {
		$method = Message\Headers::getFirst($netRequest->payload, ':method');
		if ($method === null) {
			return $this->createSensitiveErrorResponse('Request did not contain a method');
		}

		$action = $this->configs->router->routeRequest($netRequest->payload);
		if ($action instanceof IllegalActionException) {
			return $this->createSensitiveErrorResponse("Request contained an illegal action: {$action->getMessage()}");
		}

		$resourceClass = $action === null
			? $this->findDefaultResourceClass()
			: $this->findResourceClassForAction($action);
		if ($resourceClass instanceof Response) {
			return $resourceClass;
		}

		if ($action !== null && \count($action->arguments) > 0) {
			throw new \Exception('Not implemented');
		}

		$resource = $this->assembler->assemble(new ReadOnlyDependency(self::class, [ $resourceClass ]));
		/** @var Resource $resource */
		$method = Endpoint::fromInstance($resource)->methods[\strtolower($method->value)];
		return $method !== null
			? $method->invokeInternal($resource, $netRequest->payload)
			: self::createMethodNotAllowedResponse();
	}

	/** @return Response|class-string<Resource> */
	private function findDefaultResourceClass(): Response|string {
		$provider = null;
		$defaultResource = null;
		foreach ($this->configs->modules as $module) {
			if ($module instanceof Module\DefaultResourceProvider) {
				$provider = $module::class;
				$defaultResource = $module->defaultResource;
			}
		}

		if ($defaultResource === null) {
			return $this->createSensitiveErrorResponse('No action given and no default resources available');
		} else if ($this->isResourceAccessible($defaultResource)) {
			return $defaultResource;
		}

		/** @var class-string<Module&Module\DefaultResourceProvider>&literal-string $provider */
		throw ApplicationException::forUnreachableDefaultResource($provider, $defaultResource);
	}

	/** @return Response|class-string<Resource> */
	private function findResourceClassForAction(Action $action): Response|string {
		if (!isset($this->configs->modules[$action->module])) {
			return $this->createSensitiveErrorResponse("Module `{$action->module}` not found");
		}

		$module = $this->configs->modules[$action->module];
		$class = \count($action->path) > 0
			? Module\Info::findResourceByPath($module::class, $action->path)
			: null;

		if ($class === null && $module instanceof Module\DefaultResourceProvider) {
			$class = $module->defaultResource;
			if (!$this->isResourceAccessible($class)) {
				throw ApplicationException::forUnreachableDefaultResource($module::class, $class);
			}
		}

		return $class === null
			? $this->createSensitiveErrorResponse("Module `{$action->module}` has no resource at ".\implode('/', $action->path))
			: $class;
	}

	/** @param class-string<Resource> $resourceClass */
	private function isResourceAccessible(string $resourceClass): bool {
		foreach ($this->configs->modules as $module) {
			if (Module\Info::containsResource($module::class, $resourceClass)) {
				return true;
			}
		}
		return false;
	}

	private function createSensitiveErrorResponse(string $errorMessage): Response {
		return $this->configs->debugMode->isActive
			? self::createBadRequestResponse($errorMessage)
			: self::createNotFoundResponse();
	}

	#[Status\BadRequest, Content\Text]
	private static function createBadRequestResponse(string $message): Response {
		return ResponseFactory::reflect(__METHOD__)->setBody($message);
	}

	#[Status\NotFound, Content\Text]
	private static function createNotFoundResponse(): Response {
		return ResponseFactory::reflect(__METHOD__)->setBody('Not Found');
	}

	#[Status\MethodNotAllowed, Content\Text]
	private static function createMethodNotAllowedResponse(): Response {
		return ResponseFactory::reflect(__METHOD__)->setBody('Method Not Allowed');
	}

}
