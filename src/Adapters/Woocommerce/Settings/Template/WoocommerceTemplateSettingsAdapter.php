<?php

namespace BLPaczka\BLPaczkaWoocommerce\Adapters\Woocommerce\Settings\Template;

use BLPaczka\BLPaczkaWoocommerce\Enums\SettingsTabsTypesEnum;
use BLPaczka\BLPaczkaWoocommerce\Enums\TemplateSettingsEnum;
use BLPaczka\BLPaczkaWoocommerce\Facades\SettingsFacade;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\TemplateSettingBackendInterface;
use BLPaczka\BLPaczkaWoocommerce\Settings\OptionKeys;
use BLPaczka\BLPaczkaWoocommerce\Settings\TemplatesKeys;

class WoocommerceTemplateSettingsAdapter implements TemplateSettingBackendInterface
{
	/**
	 * @param string $templateSettingsPageContent
	 *
	 * @return void
	 */
	public function initPageContent (string $templateSettingsPageContent): void
	{
		add_filter(
			'blpaczka_woocommere_settings_page',
			function (string $output, SettingsTabsTypesEnum $settingsTabsTypesEnum) use ($templateSettingsPageContent) {
				if (SettingsTabsTypesEnum::TEMPLATE === $settingsTabsTypesEnum->getValue()) {
					global $hide_save_button;

					$hide_save_button = true;

					$output = $templateSettingsPageContent;
				}

				return $output;
			},
			PHP_INT_MAX,
			2
		);
	}

	/**
	 * @return array
	 */
	protected function getCurrentTemplates (): array
	{
		return (array) SettingsFacade::get(OptionKeys::TEMPLATES);
	}

	/**
	 * @param array $templateData
	 *
	 * @return bool
	 */
	public function save (array $templateData): bool
	{
		$currentSettings = $this->getCurrentTemplates();
		$currentSettings[sanitize_title($templateData[TemplatesKeys::getFields()[TemplatesKeys::NAME]])]
			= $templateData;

		return update_option(OptionKeys::TEMPLATES, $currentSettings);
	}

	/**
	 * @param string $templateName
	 *
	 * @return bool
	 */
	public function delete (string $templateName):bool
	{
		$currentSettings = $this->getCurrentTemplates();

		if (!empty($currentSettings[$templateName])) {
			unset($currentSettings[$templateName]);
		}

		return update_option(OptionKeys::TEMPLATES, $currentSettings);
	}
}