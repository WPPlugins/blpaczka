<?php

namespace BLPaczka\BLPaczkaWoocommerce\Settings;

use BLPaczka\BLPaczkaWoocommerce\Dtos\Settings\OptionKeyDto;
use BLPaczka\BLPaczkaWoocommerce\Enums\PackageTypesEnum;

final class TemplatesKeys
{
	/** @var string */
	public const NAME = 'blpaczka_template_name';

	/** @var string */
	public const PACKAGE_TYPE = 'blpaczka_package_type';

	/** @var string */
	public const WEIGHT = 'blpaczka_package_weight';

	/** @var string */
	public const LENGTH = 'blpaczka_package_length';

	/** @var string */
	public const WIDTH = 'blpaczka_package_width';

	/** @var string */
	public const HEIGHT = 'blpaczka_package_height';

	public const SORTABLE = 'blpaczka_package_sortable';

	/** @var string */
	public const NO_PICKUP = 'blpaczka_package_no_pickup';

	/**
	 * @return string[]
	 */
	public static function getFields (): array
	{
		return [
			self::NAME         => 'Nazwa szablonu',
			self::PACKAGE_TYPE => 'Typ paczki',
			self::WEIGHT       => 'Waga paczki (kg)',
			self::LENGTH       => 'Długość paczki (cm)',
			self::WIDTH        => 'Szerokość paczki (cm)',
			self::HEIGHT       => 'Wysokość paczki (cm)',
			self::SORTABLE     => 'Paczka sortowalna (paczka o&nbsp;kształcie prostopadłościanu)',
			self::NO_PICKUP    => 'Nie zamawiaj podjazdu',
		];
	}

	/**
	 * @param array|null $currentTemplate
	 *
	 * @return array
	 */
	public static function prepareOptions (?array $currentTemplate): array
	{
		$fields = self::getFields();

		return [
			new OptionKeyDto(
				self::NAME,
				'text',
				$fields[self::NAME],
				null,
				null,
				null,
				null,
				!empty($currentTemplate[$fields[self::NAME]]) ?
					$currentTemplate[$fields[self::NAME]] :
					null,
				null,
				true
			),

			new OptionKeyDto(
				self::PACKAGE_TYPE,
				'select',
				$fields[self::PACKAGE_TYPE],
				null,
				null,
				null,
				PackageTypesEnum::getFormOptions(),
				!empty($currentTemplate[self::PACKAGE_TYPE]) ?
					$currentTemplate[self::PACKAGE_TYPE] :
					PackageTypesEnum::PACKAGE
			),

			new OptionKeyDto(
				self::WEIGHT,
				'number',
				$fields[self::WEIGHT],
				null,
				null,
				null,
				null,
				!empty($currentTemplate[$fields[self::WEIGHT]]) ?
					$currentTemplate[$fields[self::WEIGHT]] :
					null,
				null,
				true
			),

			new OptionKeyDto(
				self::LENGTH,
				'number',
				$fields[self::LENGTH],
				null,
				null,
				null,
				null,
				!empty($currentTemplate[$fields[self::LENGTH]]) ?
					$currentTemplate[$fields[self::LENGTH]] :
					null,
				null,
				true
			),

			new OptionKeyDto(
				self::WIDTH,
				'number',
				$fields[self::WIDTH],
				null,
				null,
				null,
				null,
				!empty($currentTemplate[$fields[self::WIDTH]]) ?
					$currentTemplate[$fields[self::WIDTH]] :
					null,
				null,
				true
			),

			new OptionKeyDto(
				self::HEIGHT,
				'number',
				$fields[self::HEIGHT],
				null,
				null,
				null,
				null,
				!empty($currentTemplate[$fields[self::HEIGHT]]) ?
					$currentTemplate[$fields[self::HEIGHT]] :
					null,
				null,
				true

			),

			new OptionKeyDto(
				self::SORTABLE,
				'checkbox',
				$fields[self::SORTABLE],
				null,
				null,
				null,
				null,
				!empty($currentTemplate[$fields[self::SORTABLE]]) ?
					$currentTemplate[$fields[self::SORTABLE]] :
					null
			),

			new OptionKeyDto(
				self::NO_PICKUP,
				'checkbox',
				$fields[self::NO_PICKUP],
				null,
				null,
				null,
				null,
				!empty($currentTemplate[$fields[self::NO_PICKUP]]) ?
					$currentTemplate[$fields[self::NO_PICKUP]] :
					null
			),
		];
	}

}