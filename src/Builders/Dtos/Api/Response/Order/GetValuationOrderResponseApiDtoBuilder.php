<?php

namespace BLPaczka\BLPaczkaWoocommerce\Builders\Dtos\Api\Response\Order;

use BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Order\GetValuationOrderResponseApiDto;

class GetValuationOrderResponseApiDtoBuilder
{
	/**
	 * @param array $valuationApiResponse
	 *
	 * @return GetValuationOrderResponseApiDto
	 */
	public function build (array $valuationApiResponse): GetValuationOrderResponseApiDto
	{
		$getValuationOrderResponseApiDto = new GetValuationOrderResponseApiDto();

		if (isset($valuationApiResponse['success'])) {
			$getValuationOrderResponseApiDto->setIsSuccess($valuationApiResponse['success']);
		} else {
			$getValuationOrderResponseApiDto->setIsSuccess(null);
		}

		if (isset($valuationApiResponse['message'])) {
			$getValuationOrderResponseApiDto->setMessage($valuationApiResponse['message']);
		} else {
			$getValuationOrderResponseApiDto->setMessage(null);
		}

		if (isset($valuationApiResponse['data']['CourierSearch'])) {
			$getValuationOrderResponseApiDto->setCourierSearch($valuationApiResponse['data']['CourierSearch']);
		} else {
			$getValuationOrderResponseApiDto->setCourierSearch(null);
		}

		if (isset($valuationApiResponse['data']['results'])) {
			$getValuationOrderResponseApiDto->setResults($valuationApiResponse['data']['results']);
		} else {
			$getValuationOrderResponseApiDto->setResults(null);
		}

		if (isset($valuationApiResponse['data']['errors'])) {
			$getValuationOrderResponseApiDto->setErrors($valuationApiResponse['data']['errors']);
		} else {
			$getValuationOrderResponseApiDto->setErrors(null);
		}

		if (isset($valuationApiResponse['data']['prices'])) {
			$getValuationOrderResponseApiDto->setPrices($valuationApiResponse['prices']);
		} else {
			$getValuationOrderResponseApiDto->setPrices(null);
		}

		return $getValuationOrderResponseApiDto;
	}
}