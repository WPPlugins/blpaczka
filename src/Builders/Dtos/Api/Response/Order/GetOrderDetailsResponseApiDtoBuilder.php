<?php

namespace BLPaczka\BLPaczkaWoocommerce\Builders\Dtos\Api\Response\Order;

use BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Order\GetOrderDetailsResponseApiDto;

class GetOrderDetailsResponseApiDtoBuilder
{
	/**
	 * @param array $orderDetailsParams
	 *
	 * @return GetOrderDetailsResponseApiDto
	 */
	public function build (array $orderDetailsParams): GetOrderDetailsResponseApiDto
	{
		$getOrderDetailsResponseApiDto = new GetOrderDetailsResponseApiDto();

		if (isset($orderDetailsParams['success'])) {
			$getOrderDetailsResponseApiDto->setIsSuccess($orderDetailsParams['success']);
		} else {
			$getOrderDetailsResponseApiDto->setIsSuccess(null);
		}

		if (isset($orderDetailsParams['message'])) {
			$getOrderDetailsResponseApiDto->setMessage($orderDetailsParams['message']);
		} else {
			$getOrderDetailsResponseApiDto->setMessage(null);
		}

		if (isset($orderDetailsParams['data']['Order'])) {
			$getOrderDetailsResponseApiDto->setOrder($orderDetailsParams['data']['Order']);
		} else {
			$getOrderDetailsResponseApiDto->setOrder(null);
		}

		return $getOrderDetailsResponseApiDto;
	}
}