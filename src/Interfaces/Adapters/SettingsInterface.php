<?php

namespace BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters;

interface SettingsInterface
{
	/**
	 * @param string $settingName
	 *
	 * @return mixed
	 */
	public function get (string $settingName): mixed;
}