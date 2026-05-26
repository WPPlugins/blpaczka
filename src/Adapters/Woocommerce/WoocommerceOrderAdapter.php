<?php

namespace BLPaczka\BLPaczkaWoocommerce\Adapters\Woocommerce;

use BLPaczka\BLPaczkaWoocommerce\Builders\Dtos\ShopOrder\ShippingAddressShopOrderDtoBuilder;
use BLPaczka\BLPaczkaWoocommerce\Builders\Dtos\ShopOrder\ShopOrderDtoBuilder;
use BLPaczka\BLPaczkaWoocommerce\Dtos\ShopOrder\ShopOrderDto;
use BLPaczka\BLPaczkaWoocommerce\Facades\SettingsFacade;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\ShopOrderInterface;
use Exception;
use \WC_Order;

class WoocommerceOrderAdapter implements ShopOrderInterface
{
	/** @var WC_Order|null */
	protected ?WC_Order $wcOrder = null;

	/**
	 * @param int $shopOrderId
	 *
	 * @return WC_Order|null
	 */
	public function getOrderById (int $shopOrderId)
	{
		$this->wcOrder = wc_get_order($shopOrderId);

		return $this->wcOrder;
	}

	/**
	 * @return ShopOrderDto
	 */
	public function getOrderDto (): ShopOrderDto
	{
		$wcOrderBilling         = $this->wcOrder->get_address('billing');
		$wcOrderShipping        = $this->wcOrder->get_address('shipping');

		$shippingMethods        = $this->wcOrder->get_shipping_methods();

		if (!empty($shippingMethods)) {
			$shippingInstanceId     = reset($shippingMethods)->get_instance_id();
			$shippingInstanceName   = reset($shippingMethods)->get_method_id();
			$shippingSettings       = SettingsFacade::get(
				BLPACZKA_get_options_by_instance($shippingInstanceName, $shippingInstanceId)
			);
		} else {
			$shippingSettings = [];
		}

		return (new ShopOrderDtoBuilder())
			->build([
				'shopOrderId'               => $this->wcOrder->get_id(),
				'blPaczkaOrderParams'       => $this->getBlPaczkaOrderParams(),
				'shippingSettings'          => $shippingSettings,
				'isCodPayment'              => 'cod' === $this->wcOrder->get_payment_method(),
				'orderTotal'                => $this->wcOrder->get_total(),
				'shippingAddress'           => (new ShippingAddressShopOrderDtoBuilder())
					->build([
						'firstName' => $wcOrderShipping['first_name'],
						'lastName'  => $wcOrderShipping['last_name'],
						'company'   => $wcOrderShipping['company'],
						'address'   => $wcOrderShipping['address_1'],
						'address2'  => $wcOrderShipping['address_2'],
						'city'      => $wcOrderShipping['city'],
						'state'     => $wcOrderShipping['state'],
						'postCode'  => $wcOrderShipping['postcode'],
						'country'   => $wcOrderShipping['country'],
						'phone'     => $wcOrderShipping['phone'],
						'email'     => $wcOrderBilling['email'],
					]),
			]);
	}

	/**
	 * @return bool
	 */
	public function deleteBlPaczkaPackagesInformation (): bool
	{
		try {

			foreach ($this->getBlPaczkaOrderParams() as $blpaczkaOrderParamName => $blpaczkaOrderParamValue) {
				$this->wcOrder->delete_meta_data($blpaczkaOrderParamName);
			}

			$this->wcOrder->save_meta_data();

			return true;
		} catch ( Exception $e) {
			return false;
		}
	}

	/**
	 * @return array
	 */
	public function getBlPaczkaOrderParams (): array
	{
		$blPaczkaOrderParams = [];

		foreach ($this->wcOrder->get_meta_data() as $orderMetaData) {
			$orderMetaDataArr = $orderMetaData->get_data();

			if (false !== strpos($orderMetaDataArr['key'], 'blpaczka_')) {
				$blPaczkaOrderParams[$orderMetaDataArr['key']] = $orderMetaDataArr['value'];
			}
		}

		return $blPaczkaOrderParams;
	}

	/**
	 * @param array $blPaczkaOrderParams
	 *
	 * @return void
	 */
	public function setBlPaczkaPackagesInformation (array $blPaczkaOrderParams): void
	{
		foreach ($blPaczkaOrderParams as $blPaczkaOrderParamName => $blPaczkaOrderParamValue) {
			$this->wcOrder->update_meta_data($blPaczkaOrderParamName, $blPaczkaOrderParamValue);
		}

		$this->wcOrder->save_meta_data();
	}
}