<?php

namespace BLPaczka\BLPaczkaWoocommerce\Services\RestApi;

use BLPaczka\BLPaczkaWoocommerce\Exceptions\BLPaczkaApiException;
use BLPaczka\BLPaczkaWoocommerce\Exceptions\BLPaczkaPluginException;
use BLPaczka\BLPaczkaWoocommerce\Factories\RestApiServiceFactory;
use BLPaczka\BLPaczkaWoocommerce\Helpers\AppHelper;
use BLPaczka\BLPaczkaWoocommerce\Services\Backend\Orders\ShipmentOrderMetaBoxService;
use ReflectionException;

class GetBackendShipmentOrderMetaBoxRestApiService extends RestApiServiceFactory
{
	/**
	 * @return array[]
	 */
	public function rulesJsonBody (): array
	{
		return [
			'shopOrderId' => ['required', 'numeric']
		];
	}


	/**
	 * @return void
	 * @throws BLPaczkaApiException
	 * @throws BLPaczkaPluginException
	 * @throws ReflectionException
	 */
	public function handleRequest (): void
	{
		$this->shopOrder->getOrderById(
			$this->requestBody['shopOrderId']
		);

		/** @var ShipmentOrderMetaBoxService $shipmentOrderMetaBoxService */
		$shipmentOrderMetaBoxService = AppHelper::getInstance()
			->build(ShipmentOrderMetaBoxService::class);

		$this->response->success([
			'orderMetaBoxContent' => $shipmentOrderMetaBoxService->loadContentByShopOrder(
				$this->shopOrder->getOrderDto()
			)
		]);
	}
}