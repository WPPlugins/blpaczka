<?php

namespace BLPaczka\BLPaczkaWoocommerce\Adapters\Woocommerce\Settings\Template;

use BLPaczka\BLPaczkaWoocommerce\Facades\SettingsFacade;
use BLPaczka\BLPaczkaWoocommerce\Settings\OptionKeys;

class TemplateWoocommerceSettingPageService
{
	/** @var TemplateWoocommerceSettingPageService|null */
	protected static ?TemplateWoocommerceSettingPageService $instance = null;


	/**
	 * @return self
	 */
	public static function getInstance(): self
	{
		if (null === self::$instance) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * @return void
	 */
	public static function render (): void
	{
		$instance = self::getInstance();

		$instance->initAddButton();
		$instance->showTableList();
	}

	protected function initAddButton (): void
	{

	}

	protected function showTableList (): void
	{
		add_action ('woocommerce_after_settings_blpaczka-template', function () {
			echo '<div class="wrap">';

			dump (SettingsFacade::get(OptionKeys::TEMPLATES));
			echo '</div>';
			}, PHP_INT_MAX);
	}
}