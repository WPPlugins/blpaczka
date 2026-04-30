<?php

namespace BLPaczka\BLPaczkaWoocommerce\Services\RestApi;

use BLPaczka\BLPaczkaWoocommerce\Exceptions\BLPaczkaPluginException;
use BLPaczka\BLPaczkaWoocommerce\Factories\RestApiServiceFactory;
use BLPaczka\BLPaczkaWoocommerce\Helpers\AppHelper;
use BLPaczka\BLPaczkaWoocommerce\Services\Backend\Settings\TemplateSettingPageService;
use Exception;

class DeleteTemplateSettingsRestApiService extends RestApiServiceFactory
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

			$templateSettingPageService->delete(
				$this->request->getParam('templateName')
			);

			$this->response->success([]);
		} catch ( Exception $e) {
			throw new BLPaczkaPluginException($e);
		}
	}
}