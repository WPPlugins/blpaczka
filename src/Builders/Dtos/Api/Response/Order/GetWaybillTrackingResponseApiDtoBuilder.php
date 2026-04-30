<?php


namespace BLPaczka\BLPaczkaWoocommerce\Builders\Dtos\Api\Response\Order;

use BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Order\GetWaybillTrackingResponseApiDto;

class GetWaybillTrackingResponseApiDtoBuilder
{
	/**
	 * @param array $trackingResponseParams
	 *
	 * @return GetWaybillTrackingResponseApiDto
	 */
	public function build (array $trackingResponseParams): GetWaybillTrackingResponseApiDto
	{
		$getWaybillTrackingResponseApiDto = new GetWaybillTrackingResponseApiDto();

		if (isset($trackingResponseParams['data']['Tracking'])) {
			$getWaybillTrackingResponseApiDto->setTracking($trackingResponseParams['data']['Tracking']);
		} else {
			$getWaybillTrackingResponseApiDto->setTracking(null);
		}

		return $getWaybillTrackingResponseApiDto;
	}
}