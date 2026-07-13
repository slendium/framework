<?php

namespace Slendium\Framework\Application;

use Exception;

/**
 * Represents the situation where an action is encountered that a regular user should not be trying
 * to access.
 *
 * For example, when a router detects a URL that can only be reasonably produced by a web scraper or
 * an "exploring" user, such as `/wp-admin`.
 *
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final class IllegalActionException extends Exception { }
