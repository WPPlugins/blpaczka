<?php

namespace BLPaczka\BLPaczkaWoocommerce\Facades;

use BLPaczka\BLPaczkaWoocommerce\Factories\FacadeFactory;
use BLPaczka\BLPaczkaWoocommerce\Services\SettingsService;

/**
 * @method static mixed get (string $settingName)
 * @see SettingsService::get()
 * @method static initBackendSettings ()
 * @see SettingsService::initBackendSettings()
 */
class SettingsFacade extends FacadeFactory
{
	/** @var string|null */
	public static ?string $serviceSingletonName = SettingsService::class;
}