<?php

namespace BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\WpRest;

interface RestApiResponseInterface
{
	/**
	 * @param mixed $responseMessage
	 *
	 * @return void
	 */
	public function success ($responseMessage): void;

	/**
	 * @param mixed $responseMessage
	 *
	 * @return void
	 */
	public function error ($responseMessage): void;
}