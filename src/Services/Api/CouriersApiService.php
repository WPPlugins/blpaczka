<?php

namespace BLPaczka\BLPaczkaWoocommerce\Services\Api;

use BLPaczka\BLPaczkaWoocommerce\Facades\CacheFacade;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Repositories\Api\CouriersApiRepositoryInterface;

class CouriersApiService
{
	/** @var CouriersApiRepositoryInterface */
	protected CouriersApiRepositoryInterface $couriersApiRepository;

	/**
	 * @param CouriersApiRepositoryInterface $couriersApiRepository
	 */
	public function __construct (CouriersApiRepositoryInterface $couriersApiRepository)
	{
		$this->couriersApiRepository = $couriersApiRepository;
	}

	/**
	 * @return array|null
	 */
	public function getAll (): ?array
	{
		return CacheFacade::remember('available_couriers', function () {
			return $this->couriersApiRepository
				->getAllAvailableCouriers()
				->getAvailableCouriers();
		});
	}
}