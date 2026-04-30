<?php

namespace BLPaczka\BLPaczkaWoocommerce\Interfaces\Repositories\Api;

use BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Countries\GetListResponseApiDto;

interface CountriesApiRepositoryInterface
{
	/**
	 * @return GetListResponseApiDto
	 */
	public function getList (): GetListResponseApiDto;
}