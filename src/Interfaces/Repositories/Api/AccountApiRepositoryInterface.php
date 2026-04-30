<?php

namespace BLPaczka\BLPaczkaWoocommerce\Interfaces\Repositories\Api;

use BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Account\GetProfileDataResponseApiDto;
use BLPaczka\BLPaczkaWoocommerce\Exceptions\BLPaczkaApiException;

interface AccountApiRepositoryInterface
{
	/**
	 * @return GetProfileDataResponseApiDto
	 * @throws BLPaczkaApiException
	 */
	public function getProfileData (): GetProfileDataResponseApiDto;
}