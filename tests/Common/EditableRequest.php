<?php

namespace Slendium\FrameworkTests\Common;

use Override;
use Stringable;
use Uri\Rfc3986\Uri;

use Slendium\Http\Base\FieldSet;
use Slendium\Http\Field;
use Slendium\Http\Networked;
use Slendium\Http\Network\IpAddress;
use Slendium\Http\Network\SocketAddress;
use Slendium\Http\ReadOnlyField;
use Slendium\Http\ReadOnlyNetworked;
use Slendium\Http\Request;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
class EditableRequest implements Request {

	#[Override]
	public FieldSet $headers;

	/** @var iterable<Stringable|string> */
	#[Override]
	public iterable $body;

	#[Override]
	public FieldSet $trailers;

	/**
	 * @param iterable<Field> $headers
	 * @param iterable<Stringable|string> $body
	 */
	public static function head(iterable $headers = [ ], iterable $body = [ ]): self {
		return new self(new FieldSet([ new ReadOnlyField(':method', 'HEAD'), ...$headers ]), $body);
	}

	/**
	 * @param iterable<Field> $headers
	 * @param iterable<Stringable|string> $body
	 */
	public static function options(iterable $headers = [ ], iterable $body = [ ]): self {
		return new self(new FieldSet([ new ReadOnlyField(':method', 'OPTIONS'), ...$headers ]), $body);
	}

	/**
	 * @param iterable<Field> $headers
	 * @param iterable<Stringable|string> $body
	 */
	public static function get(iterable $headers = [ ], iterable $body = [ ]): self {
		return new self(new FieldSet([ new ReadOnlyField(':method', 'GET'), ...$headers ]), $body);
	}

	/**
	 * @param iterable<Field> $headers
	 * @param iterable<Stringable|string> $body
	 */
	public static function post(iterable $headers = [ ], iterable $body = [ ]): self {
		return new self(new FieldSet([ new ReadOnlyField(':method', 'POST'), ...$headers ]), $body);
	}

	/** @param ?iterable<Stringable|string> $body */
	public function __construct(?FieldSet $headers = null, ?iterable $body = null, ?FieldSet $trailers = null) {
		$this->headers = $headers ?? new FieldSet;
		$this->body = $body ?? [ ];
		$this->trailers = $trailers ?? new FieldSet;
	}

	/**
	 * @param lowercase-string&non-empty-string $name
	 * @return $this
	 */
	public function setHeader(string $name, string $value): self {
		$this->headers->replace(new ReadOnlyField($name, $value));
		return $this;
	}

	/** @return $this */
	public function setRequestUri(Uri|string $uri): self {
		if (\is_string($uri)) {
			$uri = new Uri($uri);
		}

		$scheme = $uri->getScheme();
		if ($scheme !== null) {
			$this->setScheme($scheme);
		}

		$host = $uri->getHost();
		if ($host !== null) {
			$this->setAuthority($host, $uri->getPort());
		}

		$this->setPath($uri->getPath(), $uri->getQuery());
		return $this;
	}

	/** @return $this */
	public function setScheme(string $scheme): self {
		return $this->setHeader(':scheme', $scheme);
	}

	/** @return $this */
	public function setAuthority(string $host, ?int $port = null): self {
		$authority = $port !== null
			? "$host:$port"
			: $host;
		return $this->setHeader(':authority', $authority);
	}

	/** @return $this */
	public function setPath(string $path, ?string $query): self {
		$queryArgs = [ ];
		if ($query !== null) {
			\parse_str($query, $queryArgs);
		}

		$this->headers->replace(new PathField($path, $queryArgs));
		return $this;
	}

	public function asRequest(): Request {
		return $this;
	}

	/** @return Networked<Request> */
	public function toNetworked(?SocketAddress $address = null): Networked {
		return new ReadOnlyNetworked(
			address: $address ?? new SocketAddress(IpAddress::V4([ 127, 0, 0, 1 ]), 80),
			payload: $this->asRequest(),
		);
	}

	/**
	 * @param array<non-empty-string,mixed> $formData
	 * @return $this
	 */
	public function setFormData(array $formData): self {
		$this->setHeader('content-type', 'application/x-www-form-urlencoded');
		$this->body = new UrlEncodedFormDataBody($formData);
		return $this;
	}

	/**
	 * @param array<string,string> $cookies
	 * @return $this
	 */
	public function setCookies(array $cookies): self {
		$this->headers->replace(new StructuredCookieField($cookies));
		return $this;
	}

}
