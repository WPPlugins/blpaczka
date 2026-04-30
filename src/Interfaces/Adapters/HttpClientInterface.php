<?php

namespace BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters;

use BLPaczka\BLPaczkaWoocommerce\Exceptions\BLPaczkaApiException;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Requests\Api\ApiRequestInterface;

interface HttpClientInterface
{
	/**
	 * @param ApiRequestInterface $apiRequest
	 *
	 * @return array
	 * @throws BLPaczkaApiException
	 */
	public function request ( ApiRequestInterface $apiRequest ): array;
}