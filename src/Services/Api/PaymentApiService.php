<?php

namespace BLPaczka\BLPaczkaWoocommerce\Services\Api;

use BLPaczka\BLPaczkaWoocommerce\Interfaces\Repositories\Api\PaymentApiRepositoryInterface;

class PaymentApiService
{
	/** @var PaymentApiRepositoryInterface */
	protected PaymentApiRepositoryInterface $paymentApiRepository;

	/**
	 * @param PaymentApiRepositoryInterface $paymentApiRepository
	 */
	public function __construct(PaymentApiRepositoryInterface $paymentApiRepository)
	{
		$this->paymentApiRepository = $paymentApiRepository;
	}
}