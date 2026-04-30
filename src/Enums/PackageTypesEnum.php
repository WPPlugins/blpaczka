<?php

namespace BLPaczka\BLPaczkaWoocommerce\Enums;

use BLPaczka\BLPaczkaWoocommerce\Helpers\BLPaczkaHelper;
use MyCLabs\Enum\Enum;

class PackageTypesEnum extends Enum
{
	/** @var string */
	public const PACKAGE = 'package';

	/** @var string */
	public const ENVELOPE = 'envelope';

	/** @var string */
	public const PALLET = 'pallet';

	/**
	 * @return string
	 */
	public function label (): string
	{
		switch ($this->getValue()) {
			case self::PACKAGE:
				return 'Paczka';
			case self::PALLET:
				return 'Paleta';
			case self::ENVELOPE:
				return 'Koperta';
			default:
				return '';
		}
	}

	/**
	 * @return string
	 */
	public function iconUrl (): string
	{
		switch ($this->getValue()) {
			case self::PACKAGE:
				return BLPaczkaHelper::assetUrl('img/icons/package-types/ic_paczka.png');
			case self::PALLET:
				return BLPaczkaHelper::assetUrl('img/icons/package-types/ic_paleta.png');
			case self::ENVELOPE:
				return BLPaczkaHelper::assetUrl('img/icons/package-types/ic_koperta.png');
			default:
				return BLPaczkaHelper::assetUrl('img/icons/package-types/ic_niestandardowa.png');
		}
	}

	/**
	 * @return array
	 */
	public static function getFormOptions(): array
	{
		$formOptions = [];

		foreach (self::values() as $packageTypesEnum) {
			$formOptions[$packageTypesEnum->getValue()] = $packageTypesEnum->label();
		}

		return $formOptions;
	}
}