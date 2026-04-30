<?php

namespace BLPaczka\BLPaczkaWoocommerce\Requests\Api\Order;

use BLPaczka\BLPaczkaWoocommerce\Enums\ApiEndpointsEnum;
use BLPaczka\BLPaczkaWoocommerce\Enums\RequestMethodsEnum;
use BLPaczka\BLPaczkaWoocommerce\Factories\ApiRequestFactory;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Requests\Api\ApiRequestInterface;

class GetWaybillTrackingApiRequest extends ApiRequestFactory implements ApiRequestInterface
{
	/**
	 * @return string
	 */
	public function method (): string
	{
		return RequestMethodsEnum::POST;
	}

	/**
	 * @return string
	 */
	public function endpoint (): string
	{
		return ApiEndpointsEnum::GET_WAYBILL_TRACKING;
	}

	/**
	 * @return array
	 */
	public function body(): array
	{
		return $this->bodyParams;
	}
}