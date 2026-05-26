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
	 * @return array
	 */
	public function getAll (): array
	{
		return (array) CacheFacade::remember('available_couriers', function () {
			return (array) $this->couriersApiRepository
				->getAllAvailableCouriers()
				->getAvailableCouriers();
		});
	}
}