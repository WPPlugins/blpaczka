<?php

namespace BLPaczka\BLPaczkaWoocommerce\Adapters\WpRest;

use BLPaczka\BLPaczkaWoocommerce\Dtos\RestApi\RouteRestApiDto;
use BLPaczka\BLPaczkaWoocommerce\Helpers\AppHelper;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\WpRest\RestApiInterface;
use WP_REST_Request;

class WordpressRestApiAdapter implements RestApiInterface
{
	/**
	 * @param RouteRestApiDto $routeRestApiDto
	 * @see RestApiServiceFactory::setRequest()
	 *
	 * @return void
	 */
	public function registerRoute (RouteRestApiDto $routeRestApiDto): void
	{
		add_action('rest_api_init', function () use ($routeRestApiDto) {
			register_rest_route('blpaczka', sprintf('/%s', $routeRestApiDto->getEndpoint()), [
				'methods'               => $routeRestApiDto->getRequestMethod(),
				'callback'              => function (WP_REST_Request $wpRestRequest) use ($routeRestApiDto) {
					$callback = $routeRestApiDto->getCallback();

					return AppHelper::getInstance()
					                ->build($callback[0])
									->setRequest(new WordpressRestApiRequestAdapter($wpRestRequest))
					                ->{$callback[1]}();
				},
				'permission_callback'   => function () use ($routeRestApiDto) {
					return null !== $routeRestApiDto->getPermissions() ?
						current_user_can(
							$routeRestApiDto->getPermissions()[0]
						) :
						false;
				},
			]);
		});
	}
}