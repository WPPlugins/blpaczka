<?php

namespace BLPaczka\BLPaczkaWoocommerce\Requests\Api\Couriers;

use BLPaczka\BLPaczkaWoocommerce\Enums\ApiEndpointsEnum;
use BLPaczka\BLPaczkaWoocommerce\Enums\RequestMethodsEnum;
use BLPaczka\BLPaczkaWoocommerce\Factories\ApiRequestFactory;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Requests\Api\ApiRequestInterface;

final class GetAvailableCouriersApiRequest extends ApiRequestFactory implements ApiRequestInterface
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
		return ApiEndpointsEnum::ENDPOINT_GET_COURIERS;
	}

	/**
	 * @return array
	 */
	public function body(): array {
		return $this->bodyParams;
	}
}