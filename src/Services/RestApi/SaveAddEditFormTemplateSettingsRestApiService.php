<?php

namespace BLPaczka\BLPaczkaWoocommerce\Services\RestApi;

use BLPaczka\BLPaczkaWoocommerce\Exceptions\BLPaczkaPluginException;
use BLPaczka\BLPaczkaWoocommerce\Factories\RestApiServiceFactory;
use BLPaczka\BLPaczkaWoocommerce\Helpers\AppHelper;
use BLPaczka\BLPaczkaWoocommerce\Services\Backend\Settings\TemplateSettingPageService;
use Exception;

class SaveAddEditFormTemplateSettingsRestApiService extends RestApiServiceFactory
{
	/**
	 * @return void
	 * @throws BLPaczkaPluginException
	 */
	public function handleRequest (): void
	{
		try {
			/** @var TemplateSettingPageService $templateSettingPageService */
			$templateSettingPageService = AppHelper::getInstance()
			                                       ->build(TemplateSettingPageService::class);

			$templateSettingPageService->save(
				$this->request->toArray()
			);

			$this->response->success([]);
		} catch ( Exception $e) {
			throw new BLPaczkaPluginException($e);
		}
	}
}