<?php

namespace BLPaczka\BLPaczkaWoocommerce\Maps\Providers;

use BLPaczka\BLPaczkaWoocommerce\Adapters\Woocommerce\Order\WoocommerceShipmentMetaBoxOrderBackendAdapter;
use BLPaczka\BLPaczkaWoocommerce\Adapters\Woocommerce\Settings\Template\WoocommerceTemplateSettingsAdapter;
use BLPaczka\BLPaczkaWoocommerce\Adapters\Woocommerce\WoocommerceOrderAdapter;
use BLPaczka\BLPaczkaWoocommerce\Adapters\WordpressAssetsAdapter;
use BLPaczka\BLPaczkaWoocommerce\Adapters\WordpressHttpClientAdapter;
use BLPaczka\BLPaczkaWoocommerce\Adapters\WordpressSettingsAdapter;
use BLPaczka\BLPaczkaWoocommerce\Adapters\WpRest\WordpressRestApiAdapter;
use BLPaczka\BLPaczkaWoocommerce\Adapters\WoocommerceLoggerAdapter;
use BLPaczka\BLPaczkaWoocommerce\Adapters\WordpressTransientAdapter;
use BLPaczka\BLPaczkaWoocommerce\Adapters\WpRest\WordpressRestApiRequestAdapter;
use BLPaczka\BLPaczkaWoocommerce\Adapters\WpRest\WordpressRestApiResponseAdapter;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\AssetsInterface;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\HttpClientInterface;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\LoggerInterface;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\SettingsInterface;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\ShipmentMetaBoxOrderBackendInterface;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\ShopOrderInterface;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\TemplateSettingBackendInterface;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\TransientInterface;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\WpRest\RestApiInterface;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\WpRest\RestApiRequestInterface;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\WpRest\RestApiResponseInterface;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Repositories\Api\AccountApiRepositoryInterface;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Repositories\Api\CountriesApiRepositoryInterface;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Repositories\Api\CouriersApiRepositoryInterface;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Repositories\Api\OrderApiRepositoryInterface;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Repositories\Api\PaymentApiRepositoryInterface;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Requests\Api\ApiRequestInterface;
use BLPaczka\BLPaczkaWoocommerce\Repositories\Api\AccountApiRepository;
use BLPaczka\BLPaczkaWoocommerce\Repositories\Api\CountriesApiRepository;
use BLPaczka\BLPaczkaWoocommerce\Repositories\Api\CouriersApiRepository;
use BLPaczka\BLPaczkaWoocommerce\Repositories\Api\OrderApiRepository;
use BLPaczka\BLPaczkaWoocommerce\Repositories\Api\PaymentApiRepository;

final class DependenciesProviderMap
{
	/**
	 * @return string[]
	 */
	public static function get(): array
	{
		return [
			HttpClientInterface::class                  => WordpressHttpClientAdapter::class,
			OrderApiRepositoryInterface::class          => OrderApiRepository::class,
			PaymentApiRepositoryInterface::class        => PaymentApiRepository::class,
			ApiRequestInterface::class                  => OrderApiRepository::class,
			LoggerInterface::class                      => WoocommerceLoggerAdapter::class,
			TransientInterface::class                   => WordpressTransientAdapter::class,
			CountriesApiRepositoryInterface::class      => CountriesApiRepository::class,
			CouriersApiRepositoryInterface::class       => CouriersApiRepository::class,
			AccountApiRepositoryInterface::class        => AccountApiRepository::class,
			RestApiInterface::class                     => WordpressRestApiAdapter::class,
			RestApiRequestInterface::class              => WordpressRestApiRequestAdapter::class,
			RestApiResponseInterface::class             => WordpressRestApiResponseAdapter::class,
			ShopOrderInterface::class                   => WoocommerceOrderAdapter::class,
			SettingsInterface::class                    => WordpressSettingsAdapter::class,
			AssetsInterface::class                      => WordpressAssetsAdapter::class,
			ShipmentMetaBoxOrderBackendInterface::class => WoocommerceShipmentMetaBoxOrderBackendAdapter::class,
			TemplateSettingBackendInterface::class      => WoocommerceTemplateSettingsAdapter::class
		];
	}
}