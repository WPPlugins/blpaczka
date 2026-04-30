<?php

namespace BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\WpRest;

interface RestApiResponseInterface
{
	/**
	 * @param mixed $responseMessage
	 *
	 * @return void
	 */
	public function success (mixed $responseMessage): void;

	/**
	 * @param mixed $responseMessage
	 *
	 * @return void
	 */
	public function error (mixed $responseMessage): void;
}