<?php

namespace BLPaczka\BLPaczkaWoocommerce\Requests\Api\Countries;

use BLPaczka\BLPaczkaWoocommerce\Enums\ApiEndpointsEnum;
use BLPaczka\BLPaczkaWoocommerce\Enums\RequestMethodsEnum;
use BLPaczka\BLPaczkaWoocommerce\Factories\ApiRequestFactory;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Requests\Api\ApiRequestInterface;

final class GetListApiRequest extends ApiRequestFactory implements ApiRequestInterface
{

	/**
	 * @return string
	 */
	public function method(): string {
		return RequestMethodsEnum::POST;
	}

	/**
	 * @return string
	 */
	public function endpoint(): string {
		return ApiEndpointsEnum::ENDPOINT_GET_COUNTRIES;
	}

	/**
	 * @return array
	 */
	public function body(): array
	{
		return $this->bodyParams;
	}
}
