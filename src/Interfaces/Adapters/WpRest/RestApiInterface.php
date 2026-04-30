<?php

namespace BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\WpRest;

use BLPaczka\BLPaczkaWoocommerce\Dtos\RestApi\RouteRestApiDto;

interface RestApiInterface
{
	/**
	 * @param RouteRestApiDto $routeRestApiDto
	 * @see RestApiServiceFactory::setRequest()
	 *
	 * @return void
	 */
	public function registerRoute (RouteRestApiDto $routeRestApiDto): void;
}