<?php

namespace BLPaczka\BLPaczkaWoocommerce\Builders\Dtos\Api\Response\Account;

use BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Account\GetProfileDataResponseApiDto;

class GetProfileDataResponseApiDtoBuilder
{
	/**
	 * @param array $profileDataApiResponse
	 *
	 * @return GetProfileDataResponseApiDto
	 */
	public function build (array $profileDataApiResponse): GetProfileDataResponseApiDto {
		$getProfileDataResponseDto = new GetProfileDataResponseApiDto();

		if (isset($profileDataApiResponse['success'])) {
			$getProfileDataResponseDto->setSuccess($profileDataApiResponse['success']);
		} else {
			$getProfileDataResponseDto->setSuccess(null);
		}

		if (isset($profileDataApiResponse['message'])) {
			$getProfileDataResponseDto->setMessage($profileDataApiResponse['message']);
		} else {
			$getProfileDataResponseDto->setMessage(null);
		}

		if (isset($profileDataApiResponse['data']['Broker'])) {
			$getProfileDataResponseDto->setProfileData($profileDataApiResponse['data']['Broker']);
		} else {
			$getProfileDataResponseDto->setProfileData(null);
		}

		return $getProfileDataResponseDto;
	}
}