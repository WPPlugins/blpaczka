<?php

namespace BLPaczka\BLPaczkaWoocommerce\Services;

use BLPaczka\BLPaczkaWoocommerce\Services\Api\OrderApiService;

class OrderService
{
	/** @var OrderApiService */
	protected OrderApiService $orderApiService;

	/**
	 * @param OrderApiService $orderApiService
	 */
	public function __construct (OrderApiService $orderApiService)
	{
		$this->orderApiService  = $orderApiService;
	}

}