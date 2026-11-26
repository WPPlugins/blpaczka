<?php

namespace BLPaczka\BLPaczkaWoocommerce\Enums;

use BLPaczka\BLPaczkaWoocommerce\Adapters\Woocommerce\Settings\Template\TemplateWoocommerceSettingPageService;
use BLPaczka\BLPaczkaWoocommerce\Dtos\Settings\SettingPluginSectionDto;
use MyCLabs\Enum\Enum;

class SettingsTabsTypesEnum extends Enum
{
	/** @var string */
	public const PLUGIN = 'blpaczka-settings';

	/** @var string */
	public const TEMPLATE = 'blpaczka-template';

	/**
	 * @var array|string[]
	 */
	protected static array $labels = [
		self::PLUGIN    => 'Base Courier',
		self::TEMPLATE  => 'Base Courier szablony',
	];

	/**
	 * @return string
	 */
	public function getLabel (): string
	{
		return self::$labels[$this->getValue()];
	}

	/**
	 * @param string $tabName
	 *
	 * @return array
	 */
	public function getSections (string $tabName): array
	{
		$tabSections = [];
		$allSections = SettingTabPluginSectionsEnum::getAll();

		if (!empty($allSections[$tabName])) {
			$tabSections = array_map(static function (SettingPluginSectionDto $settingPluginSectionDto) {
				return $settingPluginSectionDto->getLabel();
			}, $allSections[$tabName]);
		}

		return $tabSections;
	}
}