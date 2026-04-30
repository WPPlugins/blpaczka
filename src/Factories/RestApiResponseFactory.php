<?php

namespace BLPaczka\BLPaczkaWoocommerce\Factories;

use BLPaczka\BLPaczkaWoocommerce\Facades\ViewFacade;

abstract class RestApiResponseFactory
{
	/**
	 * @param array $responseMessage
	 *
	 * @return array
	 */
	protected function prepareErrorMessage (array $responseMessage): array
	{
		if (!empty($responseMessage['message'])) {
			$responseMessage['message'] = ViewFacade::render('components.alerts.error', [
				'message'       => $responseMessage['message'],
				'details'       => !empty($responseMessage['errors']) ? $responseMessage['errors'] : []
			]);
		}

		return $responseMessage;
	}
}