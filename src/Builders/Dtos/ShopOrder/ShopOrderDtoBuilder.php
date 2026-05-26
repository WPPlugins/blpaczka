<?php

namespace BLPaczka\BLPaczkaWoocommerce\Builders\Dtos\ShopOrder;

use BLPaczka\BLPaczkaWoocommerce\Dtos\ShopOrder\ShopOrderDto;

class ShopOrderDtoBuilder
{
	/**
	 * @param array $shopOrderParams
	 *
	 * @return ShopOrderDto
	 */
	public function build (array $shopOrderParams = []): ShopOrderDto
	{
		$shopOrderDto = new ShopOrderDto();

		if (isset($shopOrderParams['shopOrderId'])) {
			$shopOrderDto->setShopOrderId($shopOrderParams['shopOrderId']);
		} else {
			$shopOrderDto->setShopOrderId(null);
		}

		if (isset($shopOrderParams['blPaczkaOrderParams'])) {
			$shopOrderDto->setBlPaczkaOrderParams($shopOrderParams['blPaczkaOrderParams']);
		} else {
			$shopOrderDto->setBlPaczkaOrderParams(null);
		}

		if (isset($shopOrderParams['shippingAddress'])) {
			$shopOrderDto->setShippingAddress($shopOrderParams['shippingAddress']);
		} else {
			$shopOrderDto->setShippingAddress(null);
		}

		if (isset($shopOrderParams['isCodPayment'])) {
			$shopOrderDto->setIsCodPayment($shopOrderParams['isCodPayment']);
		} else {
			$shopOrderDto->setIsCodPayment(null);
		}

		if (isset($shopOrderParams['orderTotal'])) {
			$shopOrderDto->setOrderTotal($shopOrderParams['orderTotal']);
		} else {
			$shopOrderDto->setOrderTotal(null);
		}

		if (isset($shopOrderParams['shippingTotal'])) {
			$shopOrderDto->setShippingTotal($shopOrderParams['shippingTotal']);
		} else {
			$shopOrderDto->setShippingTotal(null);
		}

		if (!empty($shopOrderParams['shippingSettings'])) {
			$shopOrderDto->setShippingSettings((array) $shopOrderParams['shippingSettings']);
		} else {
			$shopOrderDto->setShippingSettings(null);
		}

		$shopOrderDto->setOrderSum(
			(float) $shopOrderDto->getOrderTotal() - (float) $shopOrderDto->getShippingTotal()
		);

		if (true === $shopOrderDto->getIsCodPayment()) {
			$shopOrderDto->setCodAmount(
				$shopOrderDto->getOrderSum()
			);
		} else {
			$shopOrderDto->setCodAmount(0);
		}

		$shopOrderDto->setInsuranceAmount(
			BLPACZKA_calculate_insurance(
				$shopOrderDto->getOrderSum(),
				$shopOrderDto->getIsCodPayment()
			)
		);

		return $shopOrderDto;
	}
}