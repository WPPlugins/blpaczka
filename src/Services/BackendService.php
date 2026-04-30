<?php

namespace BLPaczka\BLPaczkaWoocommerce\Services;

use BLPaczka\BLPaczkaWoocommerce\Enums\RestApiRoutesEnum;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\AssetsInterface;
use BLPaczka\BLPaczkaWoocommerce\Services\Backend\OrderBackendService;
use BLPaczka\BLPaczkaWoocommerce\Services\Backend\SettingsBackendService;

class BackendService
{
	/** @var AssetsInterface */
	protected AssetsInterface $assets;

	/** @var SettingsBackendService */
	protected SettingsBackendService $settingsBackendService;

	/** @var OrderBackendService */
	protected OrderBackendService $orderBackendService;

	/**
	 * @param AssetsInterface $assets
	 * @param SettingsBackendService $settingsBackendService
	 * @param OrderBackendService $orderBackendService
	 */
	public function __construct (
		AssetsInterface $assets,
		SettingsBackendService $settingsBackendService,
		OrderBackendService $orderBackendService
	)
	{
		$this->assets                   = $assets;
		$this->settingsBackendService   = $settingsBackendService;
		$this->orderBackendService      = $orderBackendService;
	}

	/**
	 * @return void
	 */
	public function init (): void
	{
		$this->initAssets();

		$this->settingsBackendService->init();
		$this->orderBackendService->init();
	}

	/**
	 * @return void
	 */
	protected function initAssets (): void
	{
		$this->assets->addJSConstToHead();
		$this->assets->addBackendAssets(
			['backend.css'],
			['backend.js'],
			[
				'blpaczka/backend' => [
					'blPaczkaRestApiEndpoints' => RestApiRoutesEnum::toArray()
				]
			]
		);
	}
}