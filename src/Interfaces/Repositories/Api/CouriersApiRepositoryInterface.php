<?php

namespace BLPaczka\BLPaczkaWoocommerce\Interfaces\Repositories\Api;

use BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Couriers\GetAllAvailableCouriersResponseApiDto;
use BLPaczka\BLPaczkaWoocommerce\Exceptions\BLPaczkaApiException;

interface CouriersApiRepositoryInterface
{
	/**
	 * @return GetAllAvailableCouriersResponseApiDto
	 * @throws BLPaczkaApiException
	 */
	public function getAllAvailableCouriers (): GetAllAvailableCouriersResponseApiDto;
}