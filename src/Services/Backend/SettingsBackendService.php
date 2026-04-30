<?php

namespace BLPaczka\BLPaczkaWoocommerce\Services\Backend;

use BLPaczka\BLPaczkaWoocommerce\Facades\SettingsFacade;
use BLPaczka\BLPaczkaWoocommerce\Services\Backend\Settings\TemplateSettingPageService;

class SettingsBackendService
{
	/** @var TemplateSettingPageService */
	protected TemplateSettingPageService $templateSettingPageService;

	public function __construct (TemplateSettingPageService $templateSettingPageService)
	{
		$this->templateSettingPageService = $templateSettingPageService;
	}

	public function init (): void
	{
		SettingsFacade::initBackendSettings();

		$this->templateSettingPageService->init();
	}
}