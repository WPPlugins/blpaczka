<?php

namespace BLPaczka\BLPaczkaWoocommerce\Services;

use BLPaczka\BLPaczkaWoocommerce\Exceptions\BLPaczkaApiException;
use BLPaczka\BLPaczkaWoocommerce\Services\Frontend\CheckoutService;
use JsonException;

class FrontendService
{
	/** @var CheckoutService */
	protected CheckoutService  $checkoutService;

	/**
	 * @param CheckoutService $checkoutService
	 */
	public function __construct(CheckoutService $checkoutService)
	{
		$this->checkoutService = $checkoutService;
	}

	/**
	 * @return void
	 * @throws BLPaczkaApiException
	 * @throws JsonException
	 */
	public function init (): void
	{
		$this->checkoutService->init();
	}
}