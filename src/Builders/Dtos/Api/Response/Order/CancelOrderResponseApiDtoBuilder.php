<?php

namespace BLPaczka\BLPaczkaWoocommerce\Builders\Dtos\Api\Response\Order;

use BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Order\CancelOrderResponseApiDto;

class CancelOrderResponseApiDtoBuilder
{
	/**
	 * @param array $cancelledApiResponse
	 *
	 * @return CancelOrderResponseApiDto
	 */
	public function build (array $cancelledApiResponse): CancelOrderResponseApiDto
	{
		$cancelOrderResponseApiDto = new CancelOrderResponseApiDto();

		if (isset($cancelledApiResponse['success'])) {
			$cancelOrderResponseApiDto->setIsCancelled(
				(bool) $cancelledApiResponse['success']
			);
		} else {
			$cancelOrderResponseApiDto->setIsCancelled(null);
		}

		if (isset($cancelledApiResponse['message'])) {
			$cancelOrderResponseApiDto->setMessage($cancelledApiResponse['message']);
		} else {
			$cancelOrderResponseApiDto->setMessage(null);
		}

		return $cancelOrderResponseApiDto;
	}
}