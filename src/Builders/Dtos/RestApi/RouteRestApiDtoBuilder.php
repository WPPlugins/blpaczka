<?php

namespace BLPaczka\BLPaczkaWoocommerce\Builders\Dtos\RestApi;

use BLPaczka\BLPaczkaWoocommerce\Dtos\RestApi\RouteRestApiDto;

class RouteRestApiDtoBuilder
{
	/**
	 * @param array $restRouteParams
	 *
	 * @return RouteRestApiDto
	 */
	public function build (array $restRouteParams): RouteRestApiDto
	{
		$routeRestApiDto = new RouteRestApiDto();

		if (isset($restRouteParams['endpoint'])) {
			$routeRestApiDto->setEndpoint($restRouteParams['endpoint']);
		} else {
			$routeRestApiDto->setEndpoint(null);
		}

		if (isset($restRouteParams['requestMethod'])) {
			$routeRestApiDto->setRequestMethod($restRouteParams['requestMethod']);
		} else {
			$routeRestApiDto->setRequestMethod(null);
		}

		if (isset($restRouteParams['callback'])) {
			$routeRestApiDto->setCallback($restRouteParams['callback']);
		} else {
			$routeRestApiDto->setCallback(null);
		}

		if (isset($restRouteParams['permissions'])) {
			$routeRestApiDto->setPermissions($restRouteParams['permissions']);
		} else {
			$routeRestApiDto->setPermissions(null);
		}

		return $routeRestApiDto;
	}
}