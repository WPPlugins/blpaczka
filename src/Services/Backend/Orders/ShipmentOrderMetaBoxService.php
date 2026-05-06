<?php

namespace BLPaczka\BLPaczkaWoocommerce\Services\Backend\Orders;

use BLPaczka\BLPaczkaWoocommerce\Dtos\ShopOrder\ShopOrderDto;
use BLPaczka\BLPaczkaWoocommerce\Exceptions\BLPaczkaApiException;
use BLPaczka\BLPaczkaWoocommerce\Exceptions\BLPaczkaPluginException;
use BLPaczka\BLPaczkaWoocommerce\Facades\AccountFacade;
use BLPaczka\BLPaczkaWoocommerce\Facades\SettingsFacade;
use BLPaczka\BLPaczkaWoocommerce\Facades\ViewFacade;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\AssetsInterface;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\ShipmentMetaBoxOrderBackendInterface;
use BLPaczka\BLPaczkaWoocommerce\Services\Api\CountriesApiService;
use BLPaczka\BLPaczkaWoocommerce\Services\Api\OrderApiService;
use BLPaczka\BLPaczkaWoocommerce\Services\OrderService;

class ShipmentOrderMetaBoxService
{
	/** @var AssetsInterface */
	protected AssetsInterface $assets;

	/** @var ShipmentMetaBoxOrderBackendInterface */
	protected ShipmentMetaBoxOrderBackendInterface $shipmentMetaBoxOrderBackend;

	/** @var OrderApiService */
	protected OrderApiService $orderApiService;

	/** @var OrderService */
	protected OrderService $orderService;

	/** @var CountriesApiService */
	protected CountriesApiService $countriesApiService;

	/**
	 * @param AssetsInterface $assets
	 * @param ShipmentMetaBoxOrderBackendInterface $shipmentMetaBoxOrderBackend
	 * @param OrderApiService $orderApiService
	 * @param OrderService $orderService
	 * @param CountriesApiService $countriesApiService
	 */
	public function __construct (
		AssetsInterface $assets,
		ShipmentMetaBoxOrderBackendInterface $shipmentMetaBoxOrderBackend,
		OrderApiService $orderApiService,
		OrderService $orderService,
		CountriesApiService $countriesApiService
	)
	{
		$this->assets                       = $assets;
		$this->shipmentMetaBoxOrderBackend  = $shipmentMetaBoxOrderBackend;
		$this->orderApiService              = $orderApiService;
		$this->orderService                 = $orderService;
		$this->countriesApiService          = $countriesApiService;
	}

	/**
	 * @return void
	 */
	public function init (): void
	{
		$this->initAssets();

		$this->shipmentMetaBoxOrderBackend->init();
	}

	/**
	 * @return void
	 */
	protected function initAssets (): void
	{
		$this->assets->addBackendAssets(
			[
				'https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800',
				'backend/order/shipment-order-metabox.css'
			],
			['backend/order/shipment-order-metabox.js'],
		);
	}

	/**
	 * @param ShopOrderDto $shopOrderDto
	 *
	 * @return array
	 * @throws BLPaczkaApiException
	 */
	public function loadContentByShopOrder (ShopOrderDto $shopOrderDto): array
	{
		try {
			AccountFacade::getProfileData();
		} catch (BLPaczkaPluginException $bLPaczkaPluginException) {
			return [
				'metaBoxModeContent'    => 'connectionError',
				'html'                  => $this->showConnectionError()
			];
		}

		$blPaczkaOrderParam = $shopOrderDto->getBlPaczkaOrderParams();

		if (!empty($blPaczkaOrderParam) && !empty($blPaczkaOrderParam['BLPACZKA_blpaczka_order_id'])) {
			return [
				'metaBoxModeContent'    => 'ordered',
				'html'                  => $this->showOrderedSummary($shopOrderDto)
			];
		}

		return [
			'metaBoxModeContent'    => 'form',
			'html'                  => $this->showShipmentForm($shopOrderDto)
		];
	}

	/**
	 * @return string
	 */
	protected function showConnectionError (): string
	{
		return ViewFacade::render('backend.order._partials.shipment-meta-box.connection-error');
	}

	/**
	 * @param ShopOrderDto $shopOrderDto
	 *
	 * @return string
	 */
	protected function showShipmentForm (ShopOrderDto $shopOrderDto): string
	{
		return ViewFacade::render('backend.order._partials.shipment-meta-box.shipment-form', [
			'countriesList'     => $this->countriesApiService->getList(),
			'shopOrderDto'      => $shopOrderDto,
			'packagesTemplates' => array_filter((array) SettingsFacade::get('blpaczka_templates'))
		]);
	}

	/**
	 * @param ShopOrderDto $shopOrderDto
	 *
	 * @return string
	 * @throws BLPaczkaApiException
	 */
	protected function showOrderedSummary (ShopOrderDto $shopOrderDto): string
	{
		$blPaczkaOrderId = $shopOrderDto->getBlPaczkaOrderParams()['BLPACZKA_blpaczka_order_id'];

		return ViewFacade::render('backend.order._partials.shipment-meta-box.ordered-summary', [
			'shopOrderDto'      => $shopOrderDto,
			'blPaczkaOrderId'   => $blPaczkaOrderId,
			'orderDetails'      => $this->orderApiService->getOrderDetails($blPaczkaOrderId)->getOrder(),
			'waybillTracking'   => $this->orderApiService->getWaybillTracking($blPaczkaOrderId)
		]);
	}
}