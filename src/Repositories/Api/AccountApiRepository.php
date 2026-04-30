<?php

namespace BLPaczka\BLPaczkaWoocommerce\Repositories\Api;

use BLPaczka\BLPaczkaWoocommerce\Builders\Dtos\Api\Response\Account\GetProfileDataResponseApiDtoBuilder;
use BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Account\GetProfileDataResponseApiDto;
use BLPaczka\BLPaczkaWoocommerce\Exceptions\BLPaczkaApiException;
use BLPaczka\BLPaczkaWoocommerce\Factories\ApiRepositoryFactory;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Repositories\Api\AccountApiRepositoryInterface;
use BLPaczka\BLPaczkaWoocommerce\Requests\Api\Account\GetProfileDataApiRequest;

class AccountApiRepository extends ApiRepositoryFactory implements AccountApiRepositoryInterface
{
	/**
	 * @return GetProfileDataResponseApiDto
	 * @throws BLPaczkaApiException
	 */
	public function getProfileData (): GetProfileDataResponseApiDto {
		return (new GetProfileDataResponseApiDtoBuilder())
			->build(
				$this->httpClient->request(
					new GetProfileDataApiRequest()
				)['responseBody']
			);
	}
}