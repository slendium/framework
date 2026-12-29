<?php

use Slendium\HttpSuperglobals\{ GlobalRequest, GlobalResponse };
use Slendium\Framework\Application;

require_once 'vendor/autoload.php';

$response = Application::createFcgiApp(require_once 'configs.php') // @phpstan-ignore argument.type (assume script returns Configs)
	->handleRequest(GlobalRequest::createNetworkedInstance());

GlobalResponse::output($response);
