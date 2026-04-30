<?php

namespace BLPaczka\BLPaczkaWoocommerce\Services\RestApi;

use BLPaczka\BLPaczkaWoocommerce\Exceptions\BLPaczkaPluginException;
use BLPaczka\BLPaczkaWoocommerce\Factories\RestApiServiceFactory;
use BLPaczka\BLPaczkaWoocommerce\Helpers\AppHelper;
use BLPaczka\BLPaczkaWoocommerce\Services\Backend\Settings\TemplateSettingPageService;
use Exception;

class GetAddEditTemplateSettingsRestApiService extends RestApiServiceFactory
{
	/**
	 * @return void
	 * @throws BLPaczkaPluginException
	 *
	 * @see TemplateSettingPageService::getAddEditForm()
	 */
	public function handleRequest (): void
	{
		try {
			$this->response->success([
				'html' => AppHelper::getInstance()
				                   ->build(TemplateSettingPageService::class)
				                   ->getAddEditForm(
					                   $this->request->getParam('item')
				                   ),
			]);
		} catch ( Exception $e) {
			throw new BLPaczkaPluginException($e);
		}
	}
}