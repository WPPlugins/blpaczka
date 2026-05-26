<?php

namespace BLPaczka\BLPaczkaWoocommerce\Adapters\Woocommerce\Settings\Plugin;

use BLPaczka\BLPaczkaWoocommerce\Dtos\Settings\OptionKeyDto;
use BLPaczka\BLPaczkaWoocommerce\Enums\SettingTabPluginSectionsEnum;

class PluginWoocommerceSettingsService
{
	/**
	 * @param string $tabName
	 * @param string $sectionId
	 *
	 * @return array
	 */
	public function prepareSettings (string $tabName, string $sectionId = ''): array
	{
		$preparedSettings   = [];

		$settings = SettingTabPluginSectionsEnum::getAll()[$tabName][$sectionId];

		if (!empty($settings)) {
			$sectionSettings    = $settings->getOptionKeys();

			if (SettingTabPluginSectionsEnum::AUTH === $sectionId) {
				$preparedSettings = $this->prepareAuthSectionSettings($sectionSettings);
			} elseif (SettingTabPluginSectionsEnum::GENERAL === $sectionId) {
				$preparedSettings = $this->prepareGeneralSectionSettings($sectionSettings);
			}
		}


		return $preparedSettings;
	}

	protected function prepareGeneralSectionSettings (array $sectionSettings): array
	{
		$settings[] = [
			'title' => 'Domyślny nadawca',
			'type'  => 'title',
			'id'    => 'custom_settings_overview',
		];

		$settings = array_merge($settings, $this->prepareWordpressFieldsFromSectionSettings($sectionSettings));

		$settings[] = [
			'type' => 'sectionend',
			'id'   => 'blpaczka_plugin_settings',
		];

		return $settings;
	}

	/**
	 * @param array $sectionSettings
	 *
	 * @return array
	 */
	protected function prepareAuthSectionSettings (array $sectionSettings): array
	{
		$settings[] = [
			'title' => 'Autoryzacja',
			'type'  => 'title',
			'id'    => 'custom_settings_1',
		];

		$settings = array_merge($settings, $this->prepareWordpressFieldsFromSectionSettings($sectionSettings));

		$settings[] = [
			'type' => 'sectionend',
			'id'   => 'custom_settings_1',
		];

		return $settings;
	}

	/**
	 * @param array $sectionSettings
	 *
	 * @return array
	 */
	protected function prepareWordpressFieldsFromSectionSettings (array $sectionSettings): array
	{
		$settings = [];

		foreach ($sectionSettings as $optionKeyDto) {
			/** @var OptionKeyDto $optionKeyDto */

			$settings[] = [
				'title'             => $optionKeyDto->getLabel(),
				'type'              => $optionKeyDto->getType(),
				'desc'              => $optionKeyDto->getDescription(),
				'id'                => $optionKeyDto->getName(),
				'css'               => $optionKeyDto->getAdditionalCss(),
				'class'             => $optionKeyDto->getClass(),
				'options'           => $optionKeyDto->getOptions(),
				'default'           => $optionKeyDto->getDefault(),
				'custom_attributes' => $optionKeyDto->getCustomAttributes(),
			];
		}

		return $settings;
	}
}