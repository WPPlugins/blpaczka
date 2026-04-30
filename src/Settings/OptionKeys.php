<?php

namespace BLPaczka\BLPaczkaWoocommerce\Settings;

use BLPaczka\BLPaczkaWoocommerce\Dtos\Settings\OptionKeyDto;
use BLPaczka\BLPaczkaWoocommerce\Facades\CouriersFacade;
use BLPaczka\BLPaczkaWoocommerce\Helpers\BLPaczkaShippingHelper;

final class OptionKeys
{
	/** @var string */
	public const AUTH_LOGIN = 'blpaczka_auth_login';

	/** @var string */
	public const AUTH_KEY = 'blpaczka_auth_key';

	/** @var string */
	public const SANDBOX_MODE = 'blpaczka_sandbox_mode';

	/** @var string */
	public const SENDER_NAME = 'blpaczka_sender_name';

	/** @var string */
	public const SENDER_COMPANY = 'blpaczka_sender_company';

	/** @var string */
	public const SENDER_EMAIL = 'blpaczka_sender_email';

	/** @var string */
	public const SENDER_STREET = 'blpaczka_sender_street';

	/** @var string */
	public const SENDER_HOUSE_NO = 'blpaczka_sender_house_no';

	/** @var string */
	public const SENDER_LOCUM_NO = 'blpaczka_sender_locum_no';

	/** @var string */
	public const SENDER_POSTAL = 'blpaczka_sender_postal';

	/** @var string */
	public const SENDER_CITY = 'blpaczka_sender_city';

	/** @var string */
	public const SENDER_PHONE = 'blpaczka_sender_phone';

	/** @var string */
	public const SENDER_ACCOUNT = 'blpaczka_sender_account';

	/** @var string */
	public const PACKAGE_WEIGHT = 'blpaczka_package_weight';

	/** @var string */
	public const PACKAGE_LENGTH = 'blpaczka_package_length';

	/** @var string */
	public const PACKAGE_WIDTH = 'blpaczka_package_width';

	/** @var string */
	public const PACKAGE_HEIGHT = 'blpaczka_package_height';

	/** @var string */
	public const PACKAGE_CONTENT = 'blpaczka_package_content';

	/** @var string */
	public const PACKAGE_SORTABLE = 'blpaczka_package_sortable';

	/** @var string */
	public const PACKAGE_NO_PICKUP = 'blpaczka_package_no_pickup';

	/** @var string */
	public const PACKAGE_PICKUP_READY_TIME = 'blpaczka_package_pickup_ready_time';

	/** @var string */
	public const PACKAGE_PICKUP_CLOSE_TIME = 'blpaczka_package_pickup_close_time';

	/** @var string */
	public const PACKAGE_TYPE = 'blpaczka_package_type';

	/** @var string */
	public const PACKAGE_COURIER = 'blpaczka_package_courier';

	/** @var string */
	public const PACKAGE_PAYMENT = 'blpaczka_package_payment';

	/** @var string */
	public const PRINT_FORMAT = 'blpaczka_print_format';

	/** @var string */
	public const MARKUP_API_PRICE_TYPE = 'blpaczka_markup_api_price_type';

	/** @var string */
	public const MARKUP_API_PRICE_AMOUNT = 'blpaczka_markup_api_price_type_' .
	                                       BLPaczkaShippingHelper::SETTINGS_MARKUP_API_PRICE_AMOUNT;

	/** @var string */
	public const MARKUP_API_PRICE_PERCENT = 'blpaczka_markup_api_price_type_' .
	                                       BLPaczkaShippingHelper::SETTINGS_MARKUP_API_PRICE_PERCENT;

	/** @var string */
	public const MARKUP_API_PRICE_ROUND_TYPE   = 'blpaczka_markup_api_price_round_type';

	/** @var string */
	public const AUTO_PREPAID_INSURANCE = 'blpaczka_auto_paid_insurance';

	/** @var string */
	public const FIXED_PREPAID_INSURANCE = 'blpaczka_fixed_paid_insurance';

	/** @var string */
	public const AUTO_COD_INSURANCE = 'blpaczka_auto_cod_insurance';

	/** @var string */
	public const FIXED_COD_INSURANCE = 'blpaczka_fixed_cod_insurance';

	/** @var string */
	public const PLUGIN_LOGGER = 'blpaczka_plugin_logger';

	/** @var string */
	public const TEMPLATES = 'blpaczka_templates';

	/** @var array|null */
	protected static ?array $settings = null;

	/**
	 * @return OptionKeyDto[]
	 */
	public static function getAll (): array
	{
		if (null === self::$settings) {
			self::$settings = [
				self::AUTH_LOGIN => new OptionKeyDto(
					self::AUTH_LOGIN,
					'text',
					'E-mail',
					'Wpisz tutaj swój login, na który założyłeś konto w BLPaczka',
					'min-width:300px;'
				),

				self::AUTH_KEY => new OptionKeyDto(
					self::AUTH_KEY,
					'text',
					'Klucz API',
					'Wpisz klucz API z zakładki edycja konta',
					'min-width:300px;'
				),

				self::SANDBOX_MODE => new OptionKeyDto(
					self::SANDBOX_MODE,
					'checkbox',
					'Tryb sandbox (testowy)',
					'Tryb testowy kierujący na stronę: sandbox.blpaczka.com',
					'min-width:300px;'
				),

				self::SENDER_NAME => new OptionKeyDto(
					self::SENDER_NAME,
					'text',
					'Imię i nazwisko',
					null,
					'min-width:300px;'
				),

				self::SENDER_COMPANY => new OptionKeyDto(
					self::SENDER_COMPANY,
					'text',
					'Nazwa firmy',
					null,
					'min-width:300px;'
				),

				self::SENDER_EMAIL => new OptionKeyDto(
					self::SENDER_EMAIL,
					'text',
					'Adres e-mail',
					null,
					'min-width:300px;'
				),

				self::SENDER_STREET => new OptionKeyDto(
					self::SENDER_STREET,
					'text',
					'Ulica',
					null,
					'min-width:300px;'
				),

				self::SENDER_HOUSE_NO => new OptionKeyDto(
					self::SENDER_HOUSE_NO,
					'text',
					'Nr domu',
					null,
					'min-width:300px;'
				),

				self::SENDER_LOCUM_NO => new OptionKeyDto(
					self::SENDER_LOCUM_NO,
					'text',
					'Nr lokalu',
					null,
					'min-width:300px;'
				),

				self::SENDER_POSTAL => new OptionKeyDto(
					self::SENDER_POSTAL,
					'text',
					'Kod pocztowy',
					null,
					'min-width:300px;'
				),

				self::SENDER_CITY => new OptionKeyDto(
					self::SENDER_CITY,
					'text',
					'Miasto',
					null,
					'min-width:300px;'
				),

				self::SENDER_PHONE => new OptionKeyDto(
					self::SENDER_PHONE,
					'text',
					'Nr telefonu',
					null,
					'min-width:300px;'
				),

				self::SENDER_ACCOUNT => new OptionKeyDto(
					self::SENDER_ACCOUNT,
					'text',
					'Nr konta do zwrotów pobrań',
					null,
					'min-width:300px;'
				),

				self::PACKAGE_WEIGHT => new OptionKeyDto(
					self::PACKAGE_WEIGHT,
					'text',
					'Waga paczki',
					null,
					'min-width:300px;'
				),

				self::PACKAGE_LENGTH => new OptionKeyDto(
					self::PACKAGE_LENGTH,
					'text',
					'Długość paczki',
					null,
					'min-width:300px;'
				),

				self::PACKAGE_WIDTH => new OptionKeyDto(
					self::PACKAGE_WIDTH,
					'text',
					'Szerokość paczki',
					null,
					'min-width:300px;'
				),

				self::PACKAGE_HEIGHT => new OptionKeyDto(
					self::PACKAGE_HEIGHT,
					'text',
					'Wysokość paczki',
					null,
					'min-width:300px;'
				),

				self::PACKAGE_CONTENT => new OptionKeyDto(
					self::PACKAGE_CONTENT,
					'text',
					'Zawartość',
					null,
					'min-width:300px;'
				),

				self::PACKAGE_SORTABLE => new OptionKeyDto(
					self::PACKAGE_SORTABLE,
					'checkbox',
					'Paczka sortowalna',
					null,
					'min-width:300px;'
				),

				self::PACKAGE_NO_PICKUP => new OptionKeyDto(
					self::PACKAGE_NO_PICKUP,
					'checkbox',
					'Nie zamawiaj podjazdu',
					null,
					'min-width:300px;'
				),

				self::PACKAGE_PICKUP_READY_TIME => new OptionKeyDto(
					self::PACKAGE_PICKUP_READY_TIME,
					'time',
					'Godzina od której kurier może przyjechać',
					null,
					'min-width:300px;'
				),

				self::PACKAGE_PICKUP_CLOSE_TIME => new OptionKeyDto(
					self::PACKAGE_PICKUP_READY_TIME,
					'time',
					'Godzina do której kurier może przyjechać',
					null,
					'min-width:300px;'
				),

				self::PACKAGE_TYPE => new OptionKeyDto(
					self::PACKAGE_TYPE,
					'select',
					'Typ paczki',
					null,
					'min-width:300px;',
					'wc-enhanced-select',
					[
						'package'  => 'Paczka',
						'pallet'   => 'Paleta',
						'envelope' => 'Koperta',
					],
					'package'
				),

				self::PACKAGE_COURIER => new OptionKeyDto(
					self::PACKAGE_COURIER,
					'select',
					'Domyślny przewoźnik',
					null,
					'min-width:300px;',
					'wc-enhanced-select',
					CouriersFacade::getAllAvailableCouriersFromBLPaczka(),
					'poczts'
				),

				self::PACKAGE_PAYMENT => new OptionKeyDto(
					self::PACKAGE_PAYMENT,
					'select',
					'Forma płatności',
					null,
					'min-width:300px;',
					'wc-enhanced-select',
					[
						'bank'      => 'Skarbonka',
						'pay_later' => 'Płatność odroczona',
					],
					'bank'
				),

				self::PRINT_FORMAT => new OptionKeyDto(
					self::PRINT_FORMAT,
					'select',
					'Format etykiety',
					null,
					'min-width:300px;',
					'wc-enhanced-select',
					[
						'LBL' => 'A6(LBL)',
						'A4'  => 'A4',
					],
					'A4'
				),

				self::MARKUP_API_PRICE_TYPE => new OptionKeyDto(
					self::MARKUP_API_PRICE_TYPE,
					'select',
					'Narzut do ceny API',
					null,
					'min-width:300px;',
					'wc-enhanced-select',
					BLPaczkaShippingHelper::$settingsMarkupApiPrice,
					BLPaczkaShippingHelper::SETTINGS_MARKUP_API_PRICE_DISABLED
				),

				self::MARKUP_API_PRICE_AMOUNT => new OptionKeyDto(
					self::MARKUP_API_PRICE_AMOUNT,
					'text',
					'',
					'Narzut do ceny API (kwotowy)',
					'min-width:300px;',
					sprintf(
						'blpaczka_markup_api_price_type_value
                                        show-if-blpaczka_markup_api_price_type_%s 
                                        show-if-blpaczka_markup_api_price_type_%s',
						BLPaczkaShippingHelper::SETTINGS_MARKUP_API_PRICE_AMOUNT,
						BLPaczkaShippingHelper::SETTINGS_MARKUP_API_PRICE_AMOUNT_PERCENT
					)
				),

				self::MARKUP_API_PRICE_PERCENT => new OptionKeyDto(
					self::MARKUP_API_PRICE_PERCENT,
					'text',
					'',
					'Narzut do ceny API (procentowy)',
					'min-width:300px;',
					sprintf(
						'blpaczka_markup_api_price_type_value
                                        show-if-blpaczka_markup_api_price_type_%s 
                                        show-if-blpaczka_markup_api_price_type_%s',
						BLPaczkaShippingHelper::SETTINGS_MARKUP_API_PRICE_PERCENT,
						BLPaczkaShippingHelper::SETTINGS_MARKUP_API_PRICE_AMOUNT_PERCENT
					)
				),

				self::MARKUP_API_PRICE_ROUND_TYPE => new OptionKeyDto(
					self::MARKUP_API_PRICE_ROUND_TYPE,
					'select',
					'Zaokrąglenie ceny',
					null,
					'min-width:300px;',
					'wc-enhanced-select',
					BLPaczkaShippingHelper::$settingsRoundApiPriceTypes,
					BLPaczkaShippingHelper::SETTINGS_ROUND_API_PRICE_TYPE_DISABLED,
				),

				self::AUTO_PREPAID_INSURANCE => new OptionKeyDto(
					self::AUTO_PREPAID_INSURANCE,
					'checkbox',
					'Ubezpieczenie przesyłki przedpłaconej',
					'Zaznacz, aby automatycznie ustawić ubezpieczenie przesyłki przedpłaconej na sumę produktów zamówienia',
					'min-width:300px;',
					null,
					null,
					'no'
				),

				self::FIXED_PREPAID_INSURANCE => new OptionKeyDto(
					self::FIXED_PREPAID_INSURANCE,
					'number',
					'Stała wartość ubezpieczenia przesyłki przedpłaconej (zł)',
					'Wprowadź stałą wartość ubezpieczenia dla przesyłki przedpłaconej, jeśli opcja automatyczna jest wyłączona',
					'min-width:300px;',
					null,
					null,
					'0',
					[ 'step' => '0.01', 'min' => '0' ]
				),

				self::AUTO_COD_INSURANCE => new OptionKeyDto(
					self::AUTO_COD_INSURANCE,
					'checkbox',
					'Ubezpieczenie przesyłki pobraniowej',
					'Zaznacz, aby automatycznie ustawić ubezpieczenie przesyłki pobraniowej na sumę produktów zamówienia',
					'min-width:300px;',
					null,
					null,
					'no'
				),

				self::FIXED_COD_INSURANCE => new OptionKeyDto(
					self::FIXED_COD_INSURANCE,
					'number',
					'Stała wartość ubezpieczenia przesyłki pobraniowej (zł)',
					'Wprowadź stałą wartość ubezpieczenia dla przesyłki pobraniowej, jeśli opcja automatyczna jest wyłączona',
					'min-width:300px;',
					null,
					null,
					'0',
					[ 'step' => '0.01', 'min' => '0' ]
				),

				self::PLUGIN_LOGGER => new OptionKeyDto(
					self::PLUGIN_LOGGER,
					'checkbox',
					'Logi API',
					'Zaznacz, aby logować zapytania do API.',
					'min-width:300px;',
					null,
					null,
					'no'
				),
			];
		}

		return self::$settings;
	}

	/**
	 * @return array
	 */
	public static function getGeneral (): array
	{
		$settings = self::getAll();

		return [
			$settings[self::SENDER_NAME],
			$settings[self::SENDER_COMPANY],
			$settings[self::SENDER_STREET],
			$settings[self::SENDER_LOCUM_NO],
			$settings[self::SENDER_POSTAL],
			$settings[self::SENDER_CITY],
			$settings[self::SENDER_PHONE],
			$settings[self::SENDER_ACCOUNT],
			new OptionKeyDto(
				'custom_settings_overview',
				'sectionend'
			),
			new OptionKeyDto(
				'custom_settings_overview',
				'title',
				'Domyślna paczka'
			),
			$settings[self::PACKAGE_WEIGHT],
			$settings[self::PACKAGE_LENGTH],
			$settings[self::PACKAGE_WIDTH],
			$settings[self::PACKAGE_HEIGHT],
			$settings[self::PACKAGE_CONTENT],
			$settings[self::PACKAGE_SORTABLE],
			$settings[self::PACKAGE_NO_PICKUP],
			$settings[self::PACKAGE_PICKUP_READY_TIME],
			$settings[self::PACKAGE_TYPE],
			$settings[self::PACKAGE_COURIER],
			$settings[self::PACKAGE_PAYMENT],
			$settings[self::PRINT_FORMAT],
			$settings[self::MARKUP_API_PRICE_TYPE],
			$settings[self::MARKUP_API_PRICE_AMOUNT],
			$settings[self::MARKUP_API_PRICE_PERCENT],
			$settings[self::MARKUP_API_PRICE_ROUND_TYPE],
			new OptionKeyDto(
				'custom_settings_overview',
				'sectionend'
			),
			new OptionKeyDto(
				'blpaczka_insurance_settings',
				'title',
				'Ustawienia ubezpieczeń'
			),
			$settings[self::AUTO_PREPAID_INSURANCE],
			$settings[self::FIXED_PREPAID_INSURANCE],
			$settings[self::AUTO_COD_INSURANCE],
			$settings[self::FIXED_COD_INSURANCE],
			new OptionKeyDto(
				'custom_settings_overview',
				'sectionend'
			),
			new OptionKeyDto(
				'blpaczka_insurance_settings',
				'title',
				'Ustawienia wtyczki'
			),
			$settings[self::PLUGIN_LOGGER],
			new OptionKeyDto(
				'custom_settings_overview',
				'sectionend'
			),
		];
	}

	/**
	 * @return OptionKeyDto[]
	 */
	public static function getAuth (): array
	{
		$settings = self::getAll();

		return [
			$settings[self::AUTH_LOGIN],
			$settings[self::AUTH_KEY],
			$settings[self::SANDBOX_MODE],
		];
	}
}