<?php

namespace BLPaczka\BLPaczkaWoocommerce\Enums;

class TemplateSettingsEnum
{
	/** @var string */
	public const TEMPLATE_NAME = 'blpaczka_template_name';

	/** @var string */
	public const PACKAGE_TYPE = 'blpaczka_package_type';

	/** @var string */
	public const PACKAGE_WEIGHT = 'blpaczka_package_weight';

	/** @var string */
	public const PACKAGE_LENGTH = 'blpaczka_package_length';

	/** @var string */
	public const PACKAGE_WIDTH = 'blpaczka_package_width';

	/** @var string */
	public const PACKAGE_HEIGHT = 'blpaczka_package_height';

	/** @var string */
	public const PACKAGE_SORTABLE = 'blpaczka_package_sortable';

	/** @var string */
	public const PACKAGE_NO_PICKUP = 'blpaczka_package_no_pickup';

	/**
	 * @var array|string[]
	 */
	protected static array $labels = [
		self::TEMPLATE_NAME         => 'Nazwa szablonu',
		self::PACKAGE_TYPE          => 'Typ paczki',
		self::PACKAGE_WEIGHT        => 'Waga paczki (kg)',
		self::PACKAGE_LENGTH        => 'Długość paczki (cm)',
		self::PACKAGE_WIDTH         => 'Szerokość paczki (cm)',
		self::PACKAGE_HEIGHT        => 'Wysokość paczki (cm)',
		self::PACKAGE_SORTABLE      => 'Paczka sortowalna (paczka o&nbsp;kształcie prostopadłościanu)',
		self::PACKAGE_NO_PICKUP     => "Nie zamawiaj podjazdu"
	];

	/**
	 * @return array|string[]
	 */
	public static function getAll (): array
	{
		return self::$labels;
	}
}