<?php

namespace BLPaczka\BLPaczkaWoocommerce\Adapters\WpRest;

use BLPaczka\BLPaczkaWoocommerce\Factories\RestApiResponseFactory;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\WpRest\RestApiResponseInterface;

class WordpressRestApiResponseAdapter extends RestApiResponseFactory implements RestApiResponseInterface
{
	/**
	 * @param mixed $responseMessage
	 *
	 * @return void
	 */
	public function success (mixed $responseMessage): void
	{
		wp_send_json_success($responseMessage, 200);
		exit;
	}

	/**
	 * @param mixed $responseMessage
	 *
	 * @return void
	 */
	public function error (mixed $responseMessage): void
	{
		$responseMessage = $this->prepareErrorMessage($responseMessage);

		wp_send_json_error($responseMessage, 500);
		exit;
	}
}