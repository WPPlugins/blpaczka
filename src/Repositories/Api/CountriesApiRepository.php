<?php

namespace BLPaczka\BLPaczkaWoocommerce\Repositories\Api;

use BLPaczka\BLPaczkaWoocommerce\Builders\Dtos\Api\Response\Countries\GetListResponseApiDtoBuilder;
use BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Countries\GetListResponseApiDto;
use BLPaczka\BLPaczkaWoocommerce\Exceptions\BLPaczkaApiException;
use BLPaczka\BLPaczkaWoocommerce\Factories\ApiRepositoryFactory;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Repositories\Api\CountriesApiRepositoryInterface;
use BLPaczka\BLPaczkaWoocommerce\Requests\Api\Countries\GetListApiRequest;

class CountriesApiRepository extends ApiRepositoryFactory implements CountriesApiRepositoryInterface
{

	/**
	 * @throws BLPaczkaApiException
	 */
	public function getList(): GetListResponseApiDto {
		return (new GetListResponseApiDtoBuilder())
			->build(
				$this->httpClient->request(
					new GetListApiRequest()
				)['responseBody']
			);
	}
}