<?php

namespace BLPaczka\BLPaczkaWoocommerce\Services\RestApi;

use BLPaczka\BLPaczkaWoocommerce\Exceptions\BLPaczkaApiException;
use BLPaczka\BLPaczkaWoocommerce\Factories\RestApiServiceFactory;

class GetWaybillRestApiService extends RestApiServiceFactory
{
	/**
	 * @return void
	 * @throws BLPaczkaApiException
	 */
	public function handleRequest (): void
	{
		$getWaybillResponseApiDto = $this->orderApiService->getWaybill(
			(int) $this->request->getParam('blPaczkaOrderId'),
			!empty($this->request->getParam('printerType')) ?
				$this->request->getParam('printerType') :
				'A4'
		);

		if (false === $getWaybillResponseApiDto->getIsSuccess()) {
			$this->response->error([
				'message' => $getWaybillResponseApiDto->getMessage() ??
				             'Wystąpił błąd podczas pobrania danych listu przewozowego.',
			]);
		}

		$this->response->success([
			'mime'      => $getWaybillResponseApiDto->getMime(),
			'filename'  => $getWaybillResponseApiDto->getFilename(),
			'content'   => $getWaybillResponseApiDto->getContent(),
		]);
	}
}