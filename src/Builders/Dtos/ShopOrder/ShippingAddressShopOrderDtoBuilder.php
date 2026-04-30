<?php

namespace BLPaczka\BLPaczkaWoocommerce\Builders\Dtos\ShopOrder;

use BLPaczka\BLPaczkaWoocommerce\Dtos\ShopOrder\ShippingAddressShopOrderDto;

class ShippingAddressShopOrderDtoBuilder
{
	/**
	 * @param array $shippingAddressShopOrderParams
	 *
	 * @return ShippingAddressShopOrderDto
	 */
	public function build (array $shippingAddressShopOrderParams): ShippingAddressShopOrderDto
	{
		$shippingAddressShopOrderDto = new ShippingAddressShopOrderDto();

		if (isset($shippingAddressShopOrderParams['firstName'])) {
			$shippingAddressShopOrderDto->setFirstName($shippingAddressShopOrderParams['firstName']);
		} else {
			$shippingAddressShopOrderDto->setFirstName(null);
		}

		if (isset($shippingAddressShopOrderParams['lastName'])) {
			$shippingAddressShopOrderDto->setLastName($shippingAddressShopOrderParams['lastName']);
		} else {
			$shippingAddressShopOrderDto->setLastName(null);
		}

		if (isset($shippingAddressShopOrderParams['companyName'])) {
			$shippingAddressShopOrderDto->setCompanyName($shippingAddressShopOrderParams['companyName']);
		} else {
			$shippingAddressShopOrderDto->setCompanyName(null);
		}

		if (isset($shippingAddressShopOrderParams['address'])) {
			$shippingAddressShopOrderDto->setAddress($shippingAddressShopOrderParams['address']);
		} else {
			$shippingAddressShopOrderDto->setAddress(null);
		}

		if (isset($shippingAddressShopOrderParams['address2'])) {
			$shippingAddressShopOrderDto->setAddress2($shippingAddressShopOrderParams['address2']);
		} else {
			$shippingAddressShopOrderDto->setAddress2(null);
		}

		if (isset($shippingAddressShopOrderParams['city'])) {
			$shippingAddressShopOrderDto->setCity($shippingAddressShopOrderParams['city']);
		} else {
			$shippingAddressShopOrderDto->setCity(null);
		}

		if (isset($shippingAddressShopOrderParams['state'])) {
			$shippingAddressShopOrderDto->setState($shippingAddressShopOrderParams['state']);
		} else {
			$shippingAddressShopOrderDto->setState(null);
		}

		if (isset($shippingAddressShopOrderParams['postCode'])) {
			$shippingAddressShopOrderDto->setPostCode($shippingAddressShopOrderParams['postCode']);
		} else {
			$shippingAddressShopOrderDto->setPostCode(null);
		}

		if (isset($shippingAddressShopOrderParams['country'])) {
			$shippingAddressShopOrderDto->setCountry($shippingAddressShopOrderParams['country']);
		} else {
			$shippingAddressShopOrderDto->setCountry(null);
		}

		if (isset($shippingAddressShopOrderParams['phone'])) {
			$shippingAddressShopOrderDto->setPhone($shippingAddressShopOrderParams['phone']);
		} else {
			$shippingAddressShopOrderDto->setPhone(null);
		}

		if (isset($shippingAddressShopOrderParams['email'])) {
			$shippingAddressShopOrderDto->setEmail($shippingAddressShopOrderParams['email']);
		} else {
			$shippingAddressShopOrderDto->setEmail(null);
		}

		$shippingAddressShopOrderDto->setParsedAddress(
			parseAddress(
				sprintf(
					'%s %s',
					$shippingAddressShopOrderDto->getAddress(),
					$shippingAddressShopOrderDto->getAddress2()
				)
			)
		);

		return $shippingAddressShopOrderDto;
	}
}