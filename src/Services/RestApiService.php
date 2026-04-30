<?php

namespace BLPaczka\BLPaczkaWoocommerce\Services;

use BLPaczka\BLPaczkaWoocommerce\Builders\Dtos\RestApi\RouteRestApiDtoBuilder;
use BLPaczka\BLPaczkaWoocommerce\Enums\RestApiRoutesEnum;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\WpRest\RestApiInterface;

class RestApiService
{
	/** @var RestApiInterface */
	protected RestApiInterface $restApi;

	/**
	 * @param RestApiInterface $restApi
	 */
	public function __construct(RestApiInterface $restApi)
	{
		$this->restApi = $restApi;
	}

	/**
	 * @return void
	 */
	public function init (): void
	{
		$this->registerRoutes();
	}

	/**
	 * @return void
	 */
	public function registerRoutes ():void
	{
		foreach (RestApiRoutesEnum::values() as $restApiRouteEnum) {
			$this->restApi->registerRoute(
				(new RouteRestApiDtoBuilder())
					->build([
						'endpoint'      => $restApiRouteEnum->getEndpointName(),
						'requestMethod' => $restApiRouteEnum->getRequestMethod(),
						'callback'      => $restApiRouteEnum->getCallback(),
						'permissions'   => BLPACZKA_MANAGE_PERMISSIONS
					])
			);
		}
	}
}