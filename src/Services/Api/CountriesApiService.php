<?php

namespace BLPaczka\BLPaczkaWoocommerce\Services\Api;

use BLPaczka\BLPaczkaWoocommerce\Facades\CacheFacade;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Repositories\Api\CountriesApiRepositoryInterface;

class CountriesApiService
{
	/** @var CountriesApiRepositoryInterface */
	protected CountriesApiRepositoryInterface $countriesApiRepository;

	/**
	 * @param CountriesApiRepositoryInterface $countriesApiRepository
	 */
	public function __construct (CountriesApiRepositoryInterface $countriesApiRepository)
	{
		$this->countriesApiRepository = $countriesApiRepository;
	}


	public function getList (): array
	{
		return CacheFacade::remember('available_countries', function () {
			$countriesGetListResponse = $this->countriesApiRepository->getList();

			return true === $countriesGetListResponse->getSuccess() ?
				$this->prepareCountriesList($countriesGetListResponse->getCountries()) :
				[];
		});

	}

	protected function prepareCountriesList (array $countries): array
	{
		if (empty($countries['Europa']['PL'])) {
			$countries['Europa']['PL'] = 'Polska';
			ksort($countries['Europa']);
		}

		return $countries;
	}
}