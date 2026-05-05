<?php

namespace BLPaczka\BLPaczkaWoocommerce\Adapters\Woocommerce\Order;

use BLPaczka\BLPaczkaWoocommerce\Facades\SettingsFacade;
use BLPaczka\BLPaczkaWoocommerce\Facades\ViewFacade;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\ShipmentMetaBoxOrderBackendInterface;
use \WC_Order;

class WoocommerceShipmentMetaBoxOrderBackendAdapter implements ShipmentMetaBoxOrderBackendInterface
{
	/**
	 * @return void
	 */
	public function init (): void
	{
		add_action('current_screen', function () {
			add_action ('add_meta_boxes', function () {
				add_meta_box(
					'blpaczka-shipment',
					ViewFacade::render('backend.order._partials.shipment-meta-box.logo-title'),
					function ($post) {
                        $order = $post instanceof WC_Order
                            ? $post
                            : wc_get_order($post->ID);

						$this->show($order);
					},
					BLPACZKA_is_HPOS() ? 'woocommerce_page_wc-orders' : 'shop_order',
					'normal',
					'default'
				);
			});
		});
	}

	/**
	 * @param WC_Order $wcOrder
	 *
	 * @return void
	 */
	protected function show (WC_Order $wcOrder): void
	{
		echo ViewFacade::render('backend.order.shipment-meta-box', [
			'shopOrderId'       => $wcOrder->get_id(),
			'packagesTemplates' => SettingsFacade::get('blpaczka_templates')
		]);
	}
}