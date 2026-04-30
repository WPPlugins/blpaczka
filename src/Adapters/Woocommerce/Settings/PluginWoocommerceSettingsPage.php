<?php

namespace BLPaczka\BLPaczkaWoocommerce\Adapters\Woocommerce\Settings;

use BLPaczka\BLPaczkaWoocommerce\Enums\SettingsTabsTypesEnum;
use BLPaczka\BLPaczkaWoocommerce\Exceptions\BLPaczkaPluginException;
use BLPaczka\BLPaczkaWoocommerce\Helpers\AppHelper;
use Exception;
use \WC_Settings_Page;

/**
 * @see PluginWoocommerceSettingsPage::get_own_sections()
 */
class PluginWoocommerceSettingsPage extends WC_Settings_Page
{
	/** @var SettingsTabsTypesEnum */
	protected SettingsTabsTypesEnum $settingsTabsTypesEnum;

	/**
	 * @param SettingsTabsTypesEnum $settingsTabsTypesEnum
	 */
	public function __construct (SettingsTabsTypesEnum $settingsTabsTypesEnum)
	{
		$this->settingsTabsTypesEnum    = $settingsTabsTypesEnum;
		$this->id                       = $this->settingsTabsTypesEnum->getValue();
		$this->label                    = $this->settingsTabsTypesEnum->getLabel();

		parent::__construct();
	}

	/**
	 * @return array
	 */
	protected function get_own_sections (): array
	{
		return $this->settingsTabsTypesEnum->getSections($this->id);
	}

	/**
	 * @return void
	 */
	public function output (): void
	{
		ob_start();
		parent::output();
		$output = ob_get_clean();

		echo apply_filters('blpaczka_woocommere_settings_page', $output, $this->settingsTabsTypesEnum);
	}
}