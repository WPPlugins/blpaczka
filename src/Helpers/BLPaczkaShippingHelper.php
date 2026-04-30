<?php

namespace BLPaczka\BLPaczkaWoocommerce\Helpers;

class BLPaczkaShippingHelper
{
	/** @var string */
	public const SETTINGS_MARKUP_API_PRICE_DISABLED = 'disabled';

	/** @var string */
	public const SETTINGS_MARKUP_API_PRICE_AMOUNT = 'amount';

	/** @var string */
	public const SETTINGS_MARKUP_API_PRICE_PERCENT = 'percent';

	/** @var string */
	public const SETTINGS_MARKUP_API_PRICE_AMOUNT_PERCENT = 'amount_percent';

	/**
	 * @var array|string[]
	 */
	public static array $settingsMarkupApiPrice = [
		self::SETTINGS_MARKUP_API_PRICE_DISABLED            => 'wyłączony',
		self::SETTINGS_MARKUP_API_PRICE_AMOUNT              => 'kwotowy',
		self::SETTINGS_MARKUP_API_PRICE_PERCENT             => 'procentowy',
		self::SETTINGS_MARKUP_API_PRICE_AMOUNT_PERCENT      => 'kwotowy + procentowy',
	];

	/** @var string */
	public const SETTINGS_ROUND_API_PRICE_TYPE_DISABLED = 'disabled';

	/** @var string */
	public const SETTINGS_ROUND_API_PRICE_TYPE_TO_99 = 'to_99';

	/** @var string */
	public const SETTINGS_ROUND_API_PRICE_TYPE_TO_UP = 'to_up';

	/**
	 * @var array|string[]
	 */
	public static array $settingsRoundApiPriceTypes = [
		self::SETTINGS_ROUND_API_PRICE_TYPE_DISABLED    => 'wyłączone',
		self::SETTINGS_ROUND_API_PRICE_TYPE_TO_99       => 'do 0.99',
		self::SETTINGS_ROUND_API_PRICE_TYPE_TO_UP       => 'do pełnej kwoty',
	];

	/**
	 * @param float $ratePrice
	 *
	 * @return float
	 */
	public static function prepareRatePrice (float $ratePrice): float
	{
		$settingBlPaczkaPriceRoundType = get_option('blpaczka_markup_api_price_round_type');

		if (
			false !== $settingBlPaczkaPriceRoundType &&
			self::SETTINGS_ROUND_API_PRICE_TYPE_DISABLED !== $settingBlPaczkaPriceRoundType
		) {
			if (self::SETTINGS_ROUND_API_PRICE_TYPE_TO_UP === $settingBlPaczkaPriceRoundType) {
				$ratePrice = floor($ratePrice);
			} elseif (self::SETTINGS_ROUND_API_PRICE_TYPE_TO_99 === $settingBlPaczkaPriceRoundType) {
				$ratePrice = floor($ratePrice) - 0.01;
			}
		}

		return $ratePrice;
	}
}