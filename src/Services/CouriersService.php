<?php

namespace BLPaczka\BLPaczkaWoocommerce\Services;

use BLPaczka\BLPaczkaWoocommerce\Services\Api\CouriersApiService;

class CouriersService
{
	/** @var CouriersApiService */
	protected CouriersApiService $couriersApiService;

	/**
	 * @param CouriersApiService $couriersApiService
	 */
	public function __construct (CouriersApiService $couriersApiService)
	{
		$this->couriersApiService = $couriersApiService;
	}

	/**
	 * @return array
	 */
	public function getAllAvailableCouriersFromBLPaczka (): array
	{
		return (array) $this->couriersApiService->getAll();
	}
}