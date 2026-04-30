<?php

namespace BLPaczka\BLPaczkaWoocommerce\Requests\Api\Account;

use BLPaczka\BLPaczkaWoocommerce\Enums\ApiEndpointsEnum;
use BLPaczka\BLPaczkaWoocommerce\Enums\RequestMethodsEnum;
use BLPaczka\BLPaczkaWoocommerce\Factories\ApiRequestFactory;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Requests\Api\ApiRequestInterface;

final class GetProfileDataApiRequest extends ApiRequestFactory implements ApiRequestInterface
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
		return ApiEndpointsEnum::ENDPOINT_GET_ACCOUNT_PROFILE_DATA;
	}

	/**
	 * @return array
	 */
	public function body(): array
	{
		return $this->bodyParams;
	}
}