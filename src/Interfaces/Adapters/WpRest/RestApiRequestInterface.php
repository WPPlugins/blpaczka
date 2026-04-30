<?php

namespace BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\WpRest;

interface RestApiRequestInterface
{
	/**
	 * @param string $paramName
	 *
	 * @return mixed
	 */
	public function getParam (string $paramName): mixed;

	/**
	 * @return mixed
	 */
	public function getBody (): mixed;

	/**
	 * @return array
	 */
	public function toArray (): array;
}