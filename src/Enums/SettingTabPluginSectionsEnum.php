<?php

namespace BLPaczka\BLPaczkaWoocommerce\Enums;

use BLPaczka\BLPaczkaWoocommerce\Dtos\Settings\SettingPluginSectionDto;
use BLPaczka\BLPaczkaWoocommerce\Settings\OptionKeys;
use MyCLabs\Enum\Enum;

class SettingTabPluginSectionsEnum extends Enum
{
	/** @var string */
	public const GENERAL = '';

	/** @var string */
	public const AUTH = 'auth';

	/** @var array|null */
	protected static ?array $sections = null;

	/**
	 * @return array
	 */
	public static function getAll (): array
	{
		if (null === self::$sections) {
			self::$sections = [
				SettingsTabsTypesEnum::PLUGIN => [
					self::GENERAL => new SettingPluginSectionDto(
						self::GENERAL,
						'Ogólne',
						OptionKeys::getGeneral()
					),
					self::AUTH => new SettingPluginSectionDto(
						self::AUTH,
						'Autoryzacja',
						OptionKeys::getAuth()
					)
				]
			];
		}
		return self::$sections;
	}
}