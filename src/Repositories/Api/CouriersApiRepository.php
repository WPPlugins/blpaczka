<?php

namespace BLPaczka\BLPaczkaWoocommerce\Repositories\Api;

use BLPaczka\BLPaczkaWoocommerce\Builders\Dtos\Api\Response\Couriers\GetAllAvailableCouriersResponseApiDtoBuilder;
use BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Couriers\GetAllAvailableCouriersResponseApiDto;
use BLPaczka\BLPaczkaWoocommerce\Exceptions\BLPaczkaApiException;
use BLPaczka\BLPaczkaWoocommerce\Factories\ApiRepositoryFactory;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Repositories\Api\CouriersApiRepositoryInterface;
use BLPaczka\BLPaczkaWoocommerce\Requests\Api\Couriers\GetAvailableCouriersApiRequest;

class CouriersApiRepository extends ApiRepositoryFactory implements CouriersApiRepositoryInterface
{
	/**
	 * @return GetAllAvailableCouriersResponseApiDto
	 * @throws BLPaczkaApiException
	 */
	public function getAllAvailableCouriers (): GetAllAvailableCouriersResponseApiDto
	{
		return (new GetAllAvailableCouriersResponseApiDtoBuilder())
			->build(
				$this->httpClient->request(
					new GetAvailableCouriersApiRequest()
				)['responseData']
			);
	}
}