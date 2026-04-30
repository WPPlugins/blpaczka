<?php

namespace BLPaczka\BLPaczkaWoocommerce\Builders\Dtos\Api\Response\Countries;

use BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Countries\GetListResponseApiDto;

class GetListResponseApiDtoBuilder
{
	/**
	 * @param array $countriesListAiResponse
	 *
	 * @return GetListResponseApiDto
	 */
	public function build (array $countriesListAiResponse): GetListResponseApiDto
	{
		$getListResponseApiDto = new GetListResponseApiDto();

		if (isset($countriesListAiResponse['success'])) {
			$getListResponseApiDto->setSuccess($countriesListAiResponse['success']);
		} else {
			$getListResponseApiDto->setSuccess(null);
		}

		if (isset($countriesListAiResponse['message'])) {
			$getListResponseApiDto->setMessage($countriesListAiResponse['message']);
		} else {
			$getListResponseApiDto->setMessage(null);
		}

		if (isset($countriesListAiResponse['data']['countries'])) {
			$getListResponseApiDto->setCountries($countriesListAiResponse['data']['countries']);
		} else {
			$getListResponseApiDto->setCountries(null);
		}

		return $getListResponseApiDto;
	}
}