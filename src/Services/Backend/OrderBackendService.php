<?php

namespace BLPaczka\BLPaczkaWoocommerce\Services\Backend;


use BLPaczka\BLPaczkaWoocommerce\Services\Backend\Orders\ShipmentOrderMetaBoxService;

class OrderBackendService
{
	/** @var ShipmentOrderMetaBoxService */
	protected ShipmentOrderMetaBoxService $shipmentOrderMetaBoxService;

	/**
	 * @param ShipmentOrderMetaBoxService $shipmentOrderMetaBoxService
	 */
	public function __construct (ShipmentOrderMetaBoxService $shipmentOrderMetaBoxService)
	{
		$this->shipmentOrderMetaBoxService = $shipmentOrderMetaBoxService;
	}

	/**
	 * @return void
	 */
	public function init (): void
	{
		$this->shipmentOrderMetaBoxService->init();
	}
}