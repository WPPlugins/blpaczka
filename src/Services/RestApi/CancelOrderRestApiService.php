<?php

namespace BLPaczka\BLPaczkaWoocommerce\Services\RestApi;

use BLPaczka\BLPaczkaWoocommerce\Exceptions\BLPaczkaApiException;
use BLPaczka\BLPaczkaWoocommerce\Factories\RestApiServiceFactory;

/**
 * @see self::rules()
 */
class CancelOrderRestApiService extends RestApiServiceFactory
{
	/**
	 * @return string[]
	 */
	public function rules (): array
	{
		return [
			'blpaczka_order_id' => 'required|numeric',
			'shop_order_id'     => 'required|numeric',
		];
	}

	/**
	 * @return void
	 * @throws BLPaczkaApiException
	 */
	public function handleRequest (): void
	{
		$blPaczkaOrderId    = (int) $this->request->getParam('blpaczka_order_id');
		$shopOrderId        = (int) $this->request->getParam('shop_order_id');

		$this->shopOrder->getOrderById($shopOrderId);

		$blPaczkaOrderIds = [$blPaczkaOrderId];
		if (!empty($this->shopOrder->getBlPaczkaOrderParams()['BLPACZKA_blpaczka_return_order_id'])) {
			$blPaczkaOrderIds[] = $this->shopOrder->getBlPaczkaOrderParams()['BLPACZKA_blpaczka_return_order_id'];
		}

		foreach ($blPaczkaOrderIds as $blPaczkaOrderIdItem) {
			$cancelOrderResponse = $this->cancelPackageByBLPaczkaOrderId($blPaczkaOrderIdItem);

			if (false === $cancelOrderResponse['status']) {
				$this->response->error([
					'status'    => $cancelOrderResponse['status'],
					'message'   => $cancelOrderResponse['message'],
				]);
			}
		}

		$this->shopOrder->deleteBlPaczkaPackagesInformation();

		$this->response->success([
			'status'    => true,
			'message'   => 'Zamówienie zostało anulowane.'
		]);
	}

	/**
	 * @param int $blPaczkaOrderId
	 *
	 * @return void
	 * @throws BLPaczkaApiException
	 */
	protected function cancelPackageByBLPaczkaOrderId (int $blPaczkaOrderId): array
	{
		$canceledOrderResponseApiDto = $this->orderApiService->cancelOrderByBLPaczkaOrderId($blPaczkaOrderId);

		if (
			null === $canceledOrderResponseApiDto->getIsCancelled() ||
			false === $canceledOrderResponseApiDto->getIsCancelled()
		) {
			return [
				'status'    => false,
				'message'   => sprintf(
					'Wystąpił błąd podczas anulowania paczki: %s',
					$canceledOrderResponseApiDto->getMessage()
				),
			];
		}

		return [
			'status'    => true,
			'message'   => sprintf('Paczka #%d została anulowana.', $blPaczkaOrderId),
		];
	}
}