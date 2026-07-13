<?php

namespace Slendium\Framework\Application\Configs;

use Closure;
use DateTime;
use DateTimeImmutable;
use Exception;

use Slendium\Framework\Application\ApplicationException;

/**
 * A mode that automatically expires after a specific amount of time has passed.
 *
 * Used for configuration modes that are dangerous to leave enabled by accident, such as the debug
 * mode. The debugging mode reveals a lot more information about the system and it is therefore common
 * to temporarily enable it during maintenance. However, disabling it afterwards is easy to forget,
 * leaving the system in an exposed state indefinitely. To mitigate this, the user is required to
 * configure a `Y-m-d` date-string containing the current day or tomorrow instead of a simple `bool(true)`,
 * allowing the framework to automatically set it back to false.
 *
 * It is still recommended that users explicitly disable the mode when it is no longer needed.
 *
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final readonly class ExpiringMode {

	/** @internal */
	public static function fromYmdString(?string $value): self {
		if ($value === null) {
			return new self(false, null);
		}

		$dateValue = DateTimeImmutable::createFromFormat('Y-m-d', $value);
		if ($dateValue === false) {
			throw ApplicationException::forInvalidExpireModeDateFormat();
		}

		$dateValue = $dateValue->modify('midnight +1 day');
		$futureLimit = (new DateTime)->modify('midnight +2 days');
		$referenceTime = isset($_SERVER['REQUEST_TIME']) && \is_int($_SERVER['REQUEST_TIME'])
			? new DateTimeImmutable("@{$_SERVER['REQUEST_TIME']}")
			: new DateTimeImmutable;

		return $dateValue > $futureLimit
			? throw ApplicationException::forExpireModeTooFarIntoTheFuture()
			: new self($referenceTime < $dateValue, $dateValue);
	}

	private function __construct(

		/** @since 1.0 */
		public bool $isActive,

		/** @since 1.0 */
		public readonly ?DateTimeImmutable $expiresAt,

	) { }

}
