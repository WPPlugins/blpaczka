<?php

namespace BLPaczka\BLPaczkaWoocommerce\Services;

use BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\SettingsInterface;

class SettingsService
{
	/** @var SettingsInterface */
	protected SettingsInterface $settings;

	/**
	 * @param SettingsInterface $settings
	 */
	public function __construct (SettingsInterface $settings)
	{
		$this->settings = $settings;
	}

	/**
	 * @param string $settingName
	 *
	 * @return mixed
	 */
	public function get (string $settingName): mixed
	{
		return $this->settings->get($settingName);
	}

	public function initBackendSettings (): void
	{
		$this->settings->initBackendSettings();
	}
}