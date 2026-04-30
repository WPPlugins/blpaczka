<?php

namespace BLPaczka\BLPaczkaWoocommerce\Services;

use BLPaczka\BLPaczkaWoocommerce\Exceptions\BLPaczkaApiException;
use BLPaczka\BLPaczkaWoocommerce\Exceptions\BLPaczkaPluginException;
use BLPaczka\BLPaczkaWoocommerce\Helpers\AppHelper;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Repositories\Api\AccountApiRepositoryInterface;
use JsonException;
use ReflectionException;

class PluginService
{
	/** @var RestApiService */
	protected RestApiService $restApiService;

	/** @var ViewService */
	protected ViewService $viewService;

	/** @var FrontendService */
	protected FrontendService $frontendService;

	/** @var BackendService */
	protected BackendService $backendService;

	/**
	 * @param RestApiService $restApiService
	 * @param ViewService $viewService
	 * @param FrontendService $frontendService
	 * @param BackendService $backendService
	 *
	 * @throws BLPaczkaPluginException
	 * @throws ReflectionException
	 */
	public function __construct (
		RestApiService $restApiService,
		ViewService $viewService,
		FrontendService $frontendService,
		BackendService $backendService
	)
	{
		$this->registerSingletons();

		$this->restApiService   = $restApiService;
		$this->viewService      = $viewService;
		$this->frontendService  = $frontendService;
		$this->backendService   = $backendService;
	}

	/**
	 * @return void
	 * @throws BLPaczkaPluginException
	 * @throws ReflectionException
	 */
	protected function registerSingletons (): void
	{
		AppHelper::getInstance()
			->registerSingleton(ViewService::class)
			->registerSingleton(SettingsService::class)
			->registerSingleton(CacheService::class)
			->registerSingleton(CouriersService::class)
			->registerSingleton(AccountService::class);
	}

	/**
	 * @return void
	 * @throws BLPaczkaApiException
	 * @throws JsonException
	 */
	public function init (): void
	{
		$this->restApiService->init();
		$this->frontendService->init();
		$this->backendService->init();
	}
}