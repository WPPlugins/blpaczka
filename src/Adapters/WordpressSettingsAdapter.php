<?php

namespace BLPaczka\BLPaczkaWoocommerce\Adapters;

use BLPaczka\BLPaczkaWoocommerce\Adapters\Woocommerce\Integrations\BlPaczkaPluginWoocommerceIntegration;
use BLPaczka\BLPaczkaWoocommerce\Adapters\Woocommerce\Settings\Plugin\PluginWoocommerceSettingsService;
use BLPaczka\BLPaczkaWoocommerce\Adapters\Woocommerce\Settings\PluginWoocommerceSettingsPage;
use BLPaczka\BLPaczkaWoocommerce\Enums\SettingsTabsTypesEnum;
use BLPaczka\BLPaczkaWoocommerce\Enums\SettingTabPluginSectionsEnum;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\SettingsInterface;

class WordpressSettingsAdapter implements SettingsInterface
{

	/** @var PluginWoocommerceSettingsService */
	protected PluginWoocommerceSettingsService $pluginWoocommerceSettingsService;

	/**
	 * @param PluginWoocommerceSettingsService $pluginWoocommerceSettingsService
	 */
	public function __construct (PluginWoocommerceSettingsService $pluginWoocommerceSettingsService)
	{
		$this->pluginWoocommerceSettingsService = $pluginWoocommerceSettingsService;
	}

	/**
	 * @param string $settingName
	 *
	 * @return mixed
	 */
	public function get( string $settingName ): mixed
	{
		return get_option(esc_attr($settingName));
	}

	public function initBackendSettings (): void
	{
		$this->initSettingsMenu();

		add_filter(
			sprintf('woocommerce_get_settings_%s', SettingsTabsTypesEnum::PLUGIN),
			function (array $settings, $sectionId) {
				return $this->pluginWoocommerceSettingsService->prepareSettings(
					esc_attr($_GET['tab']),
					$sectionId
				);
			},
			PHP_INT_MAX,
			2
		);

		add_filter ('blpaczka_woocommerce_settings_page_output', function (string $output, SettingsTabsTypesEnum $settingsTabsTypesEnum) {

			global $hide_save_button;
			dump ($hide_save_button);
			dump ($settingsTabsTypesEnum);

			return $output;
		}, PHP_INT_MAX, 2);
	}

	/**
	 * @return void
	 */
	protected function initSettingsMenu (): void
	{
		add_filter( 'woocommerce_get_settings_pages', function (array $pages) {
			foreach(SettingsTabsTypesEnum::values() as $settingsTabsTypesEnum) {
				$pages[] = new PluginWoocommerceSettingsPage($settingsTabsTypesEnum);
			}

			return $pages;
		});
	}
}