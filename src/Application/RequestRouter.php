<?php

namespace Slendium\Framework\Application;

use Slendium\Http\Request;

/**
 * Converts a request into an application action.
 *
 * The router may also incorporate additional information into the request. For example, a path like
 * `/api/shop/products/{id}` could be turned into an `Action` that points to the resource `api/products`
 * for the `shop` module with an additional argument `id`.
 *
 * The strictness of the router depends on the project. An internal API could simply reject any request
 * it does not recognize as illegal, while a public website could just let most actions result in a
 * normal "Not Found" response.
 *
 * It is also possible to let the webserver handle routing. In this case the {@see PathInfoRouter} could
 * be used in combination with URL rewriting.
 *
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
interface RequestRouter {

	/**
	 * @since 1.0
	 * @return Action|IllegalActionException|null Three types of values can be returned:
	 *  * `Action` - if the request contained a valid action
	 *  * `IllegalActionException` - if the request was assumed to be malicious
	 *  * `null` - if the request did not contain enough information to create an action
	 */
	public function routeRequest(Request $request): Action|IllegalActionException|null;

}
