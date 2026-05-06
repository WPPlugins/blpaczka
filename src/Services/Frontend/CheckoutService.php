<?php

namespace BLPaczka\BLPaczkaWoocommerce\Services\Frontend;

use BLPaczka\BLPaczkaWoocommerce\Exceptions\BLPaczkaApiException;
use BLPaczka\BLPaczkaWoocommerce\Helpers\BLPaczkaHelper;
use BLPaczka\BLPaczkaWoocommerce\Helpers\BLPaczkaShippingHelper;
use BLPaczka\BLPaczkaWoocommerce\Services\Api\OrderApiService;
use JsonException;

class CheckoutService
{
	/** @var OrderApiService */
	protected OrderApiService $orderApiService;

	/**
	 * @param OrderApiService $orderApiService
	 */
	public function __construct (OrderApiService $orderApiService)
	{
		$this->orderApiService = $orderApiService;
	}

	/**
	 * @return void
	 * @throws BLPaczkaApiException|JsonException
	 */
	public function init (): void
	{
		$this->disablePackageRateCache();
		$this->recalculatePackageRateCost();
	}

	/**
	 * @return void
	 */
	protected function disablePackageRateCache (): void
	{
		add_filter( 'woocommerce_cart_shipping_packages', function ( $packages ) {
			foreach ( $packages as &$package ) {
				$package['rate_cache'] = wp_rand();
			}

			return $packages;
		}, PHP_INT_MAX );
	}


	/**
	 * @return void
	 * @throws BLPaczkaApiException
	 * @throws JsonException
	 */
	protected function recalculatePackageRateCost (): void
	{
		add_filter( 'woocommerce_package_rates', function ( $rates, $package ) {
			$settingMarkupApiPrice = esc_attr(get_option( 'blpaczka_markup_api_price_type' ));
			$paymentMethod         = WC()->session->get( 'chosen_payment_method' );
			$customerCountry       = $package['destination']['country'];
			$priceHasTax           = 'yes' === esc_attr(get_option('woocommerce_prices_include_tax'));

			if (
                !empty($settingMarkupApiPrice) &&
				BLPaczkaShippingHelper::SETTINGS_MARKUP_API_PRICE_DISABLED !== $settingMarkupApiPrice
			) {

				$settingMarkupApiPriceAmountValue  = (float) get_option( sprintf(
					'blpaczka_markup_api_price_type_%s',
					BLPaczkaShippingHelper::SETTINGS_MARKUP_API_PRICE_AMOUNT
				) );
				$settingMarkupApiPricePercentValue = (float) get_option( sprintf(
					'blpaczka_markup_api_price_type_%s',
					BLPaczkaShippingHelper::SETTINGS_MARKUP_API_PRICE_PERCENT
				) );
				$paymentType                       = ! empty( $paymentMethod ) ? $paymentMethod : null;

				if ( 'cod' === $paymentType ) {
					$packageTotalValue = 0.00;
					foreach ( $package['contents'] as $packageContentItem ) {
						$packageTotalValue += $packageContentItem['line_total'];
					}
				}

				foreach ( $rates as $rateItemIndex => $rate ) {
					$settingsRateInstance = get_option(
						BLPACZKA_get_options_by_instance(
							$rate->get_method_id(),
							$rate->get_instance_id()
						)
					);

					if (
						! empty( $settingsRateInstance ) &&
						! empty( $settingsRateInstance['blpaczka_settings_courier'] ) &&
						'dowolny' !== $settingsRateInstance['blpaczka_settings_courier']
					) {
						$blPaczkaValuationParams = [
							'CourierSearch' => [
								"foreign"      => "0",
								"courier_code" => $settingsRateInstance['blpaczka_settings_courier'],
								"country_code" => ! empty( $customerCountry ) ? $customerCountry : 'PL',
								"type"         => esc_attr( get_option( 'blpaczka_package_type' ) ),
								"weight"       => esc_attr( get_option( 'blpaczka_package_weight' ) ),
								"side_x"       => esc_attr( get_option( 'blpaczka_package_length' ) ),
								"side_y"       => esc_attr( get_option( 'blpaczka_package_width' ) ),
								"side_z"       => esc_attr( get_option( 'blpaczka_package_height' ) ),
								"cover"        => "0",
								"sortable"     => 'yes' === esc_attr( get_option( 'blpaczka_package_sortable' ) ),
								"no_pickup"    => "false",
							],
						];

						if ( 'cod' === $paymentType ) {
							$blPaczkaValuationParams['CourierSearch']['uptake'] = $packageTotalValue;
						}

						$cacheKey = sprintf(
							'rate_price_%s',
							md5( sprintf(
								'%s%s%s',
								json_encode( $blPaczkaValuationParams, JSON_THROW_ON_ERROR ),
								$rate->get_method_id(),
								$rate->get_instance_id()
							) )
						);

						$blPaczkaRateCost = BLPaczkaHelper::cache(
							$cacheKey, function () use (
							$blPaczkaValuationParams,
							$settingMarkupApiPriceAmountValue,
							$settingMarkupApiPricePercentValue,
							$settingMarkupApiPrice,
							$settingsRateInstance,
							$priceHasTax
						) {
							$rateCost = '';

							try {
								$blPaczkaValuation = $this->orderApiService->getValuation($blPaczkaValuationParams);

								if (null !== $blPaczkaValuation->getResults()) {
									foreach ( $blPaczkaValuation->getResults() as $blPaczkaValuationResult ) {
										if (
											( 'yes' === $settingsRateInstance['blpaczka_require_pickup_point'] &&
											  true === $blPaczkaValuationResult['Courier']['taker_point_required'] ) ||
											( 'no' === $settingsRateInstance['blpaczka_require_pickup_point'] &&
											  false === $blPaczkaValuationResult['Courier']['taker_point_required'] )
										) {
											$blPaczkaCost = true === $priceHasTax ?
												$blPaczkaValuationResult['Price']['netto'] :
												$blPaczkaValuationResult['Price']['value'];

											if (
												! empty( $settingMarkupApiPriceAmountValue ) &&
												! empty( $settingMarkupApiPricePercentValue ) &&
												BLPaczkaShippingHelper::SETTINGS_MARKUP_API_PRICE_AMOUNT_PERCENT ===
												$settingMarkupApiPrice
											) {
												$blPaczkaCost =
													( $blPaczkaCost + $settingMarkupApiPriceAmountValue ) +
													( $blPaczkaCost * ( $settingMarkupApiPricePercentValue / 100 ) );
											} elseif (
												! empty( $settingMarkupApiPriceAmountValue ) &&
												BLPaczkaShippingHelper::SETTINGS_MARKUP_API_PRICE_AMOUNT ===
												$settingMarkupApiPrice
											) {
												$blPaczkaCost += $settingMarkupApiPriceAmountValue;
											} elseif (
												! empty( $settingMarkupApiPricePercentValue ) &&
												BLPaczkaShippingHelper::SETTINGS_MARKUP_API_PRICE_PERCENT ===
												$settingMarkupApiPrice
											) {
												$blPaczkaCost += ( $settingMarkupApiPriceAmountValue / 100 );
											}

											$rateCost = BLPaczkaShippingHelper::prepareRatePrice( $blPaczkaCost );
										}
									}
								}

							} catch ( \Exception $e ) {
								throw new BLPaczkaApiException($e);
							}

							return $rateCost;
						}, 60 * 60 * 2 );

						if ( '' !== $blPaczkaRateCost ) {
							$rate->set_cost( $blPaczkaRateCost );
						} else {
							unset( $rates[ $rateItemIndex ] );
						}
					}
				}
			}

			return $rates;
		}, PHP_INT_MAX, 2 );
	}
}