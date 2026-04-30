<?php

namespace BLPaczka\BLPaczkaWoocommerce\Dtos\RestApi;

class RouteRestApiDto
{
	/** @var string|null */
	protected ?string $endpoint;

	/** @var string|null */
	protected ?string $requestMethod;

	/** @var array|null */
	protected ?array $callback;

	/** @var array|null */
	protected ?array $permissions;

	/**
	 * @return string|null
	 */
	public function getEndpoint(): ?string {
		return $this->endpoint;
	}

	/**
	 * @param string|null $endpoint
	 */
	public function setEndpoint( ?string $endpoint ): void {
		$this->endpoint = $endpoint;
	}

	/**
	 * @return string|null
	 */
	public function getRequestMethod(): ?string {
		return $this->requestMethod;
	}

	/**
	 * @param string|null $requestMethod
	 */
	public function setRequestMethod( ?string $requestMethod ): void {
		$this->requestMethod = $requestMethod;
	}

	/**
	 * @return array|null
	 */
	public function getCallback(): ?array {
		return $this->callback;
	}

	/**
	 * @param array|null $callback
	 */
	public function setCallback( ?array $callback ): void {
		$this->callback = $callback;
	}

	/**
	 * @return array|null
	 */
	public function getPermissions(): ?array {
		return $this->permissions;
	}

	/**
	 * @param array|null $permissions
	 */
	public function setPermissions( ?array $permissions ): void {
		$this->permissions = $permissions;
	}
}