<?php

namespace BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\WpRest;

interface RestApiRequestInterface
{
	/**
	 * @param string $paramName
	 *
	 * @return mixed
	 */
	public function getParam (string $paramName);

	/**
	 * @return mixed
	 */
	public function getBody ();

	/**
	 * @return array
	 */
	public function toArray (): array;
}