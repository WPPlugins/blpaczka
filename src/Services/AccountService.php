<?php

namespace BLPaczka\BLPaczkaWoocommerce\Services;

use BLPaczka\BLPaczkaWoocommerce\Exceptions\BLPaczkaApiException;
use BLPaczka\BLPaczkaWoocommerce\Services\Api\AccountApiService;

class AccountService
{
	/** @var AccountApiService */
	protected AccountApiService $accountApiService;

	public function __construct (AccountApiService $accountApiService)
	{
		$this->accountApiService = $accountApiService;
	}

	/**
	 * @return array
	 * @throws BLPaczkaApiException
	 */
	public function getProfileData (): array {
		$blPaczkaApiProfileData = $this->accountApiService->getProfileData();

		if (false === $blPaczkaApiProfileData->getSuccess()) {
			throw new BLPaczkaApiException($blPaczkaApiProfileData->getMessage());
		}

		return $blPaczkaApiProfileData
			->getProfileData();
	}
}