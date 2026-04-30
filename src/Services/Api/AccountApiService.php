<?php

namespace BLPaczka\BLPaczkaWoocommerce\Services\Api;

use BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Account\GetProfileDataResponseApiDto;
use BLPaczka\BLPaczkaWoocommerce\Exceptions\BLPaczkaApiException;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Repositories\Api\AccountApiRepositoryInterface;

class AccountApiService
{
	/** @var AccountApiRepositoryInterface */
	protected AccountApiRepositoryInterface $accountApiRepository;

	/**
	 * @param AccountApiRepositoryInterface $accountApiRepository
	 */
	public function __construct (AccountApiRepositoryInterface $accountApiRepository)
	{
		$this->accountApiRepository = $accountApiRepository;
	}

	/**
	 * @return GetProfileDataResponseApiDto
	 * @throws BLPaczkaApiException
	 */
	public function getProfileData (): GetProfileDataResponseApiDto
	{
		return $this->accountApiRepository->getProfileData();
	}
}