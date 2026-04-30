<?php

namespace BLPaczka\BLPaczkaWoocommerce\Factories;

abstract class ApiRequestFactory
{
	/** @var array */
	protected array $bodyParams;

	/**
	 * @param array $bodyParams
	 */
	public function __construct (array $bodyParams = [])
	{
		$this->bodyParams = $bodyParams;
	}
}