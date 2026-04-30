<?php

namespace BLPaczka\BLPaczkaWoocommerce\Services\RestApi;


use BLPaczka\BLPaczkaWoocommerce\Exceptions\BLPaczkaApiException;
use BLPaczka\BLPaczkaWoocommerce\Factories\RestApiServiceFactory;

class CreateOrderRestApiService extends RestApiServiceFactory
{
	/**
	 * @return void
	 * @throws BLPaczkaApiException
	 */
	public function handleRequest (): void
	{
		$shopOrderId = (int) $this->requestBody['shopOrderId'];
		unset($this->requestBody['shopOrderId']);

		$this->prepareRequest();

		$createdOrderResponseApiDto = $this->orderApiService->createOrder(
			$this->requestBody
		);

		if (!empty($createdOrderResponseApiDto->getMessage()) && null === $createdOrderResponseApiDto->getOrder()) {
			$this->response->error([
				'message' => $createdOrderResponseApiDto->getMessage()
			]);
		}

		if (null !== $createdOrderResponseApiDto->getValidationErrors()) {
			$this->response->error([
				'message'   => 'Wystąpił błąd podczas walidacji pól formularza.',
				'errors'    => $createdOrderResponseApiDto->getValidationErrors()
			]);
		}

		$this->shopOrder->getOrderById($shopOrderId);

		$blPaczkaOrderId = (int) $createdOrderResponseApiDto->getOrder()[0]['id'];

		$this->shopOrder->setBlPaczkaPackagesInformation([
			'BLPACZKA_blpaczka_order_id'        => $blPaczkaOrderId,
			'BLPACZKA_blpaczka_order'           => $createdOrderResponseApiDto->getOrder(),
			'BLPACZKA_blpaczka_waybill_link'    => $createdOrderResponseApiDto->getWaybillLink(),
			'BLPACZKA_blpaczka_create_req'      => $this->requestBody
		]);

		if (!empty($blPaczkaOrderId)) {
			$this->response->success([
				'blpaczka_order_id' => $blPaczkaOrderId,
				'message'           => $createdOrderResponseApiDto->getMessage(),
			]);
		} else {
			$this->response->error([
				'message'   => $createdOrderResponseApiDto->getMessage()
			]);
		}


	}

	/**
	 * @return void
	 */
	protected function prepareRequest (): void
	{
		if (!empty($this->requestBody['pickup_ready_time'])) {
			$readyTime = explode(':', $this->requestBody['pickup_ready_time']);
			if (!empty($readyTime)) {
				$this->requestBody['Cart'][0]['Order']['pickup_ready_time'] = $readyTime[0];
				$this->requestBody['Cart'][0]['Order']['pickup_ready_time_minute'] = $readyTime[1];
			}
			unset($this->requestBody['pickup_ready_time']);
		}
		if (!empty($this->requestBody['pickup_close_time'])) {
			$closeTime = explode(':', $this->requestBody['pickup_close_time']);
			if (!empty($closeTime)) {
				$this->requestBody['Cart'][0]['Order']['pickup_close_time'] = $closeTime[0];
				$this->requestBody['Cart'][0]['Order']['pickup_close_time_minute'] = $closeTime[1];
			}
			unset($this->requestBody['pickup_close_time']);
		}
		if (!empty($this->requestBody['CourierSearch']['sortable'])) {
			$this->requestBody['CourierSearch']['sortable'] = ! ( $this->requestBody['CourierSearch']['sortable'] === 'false' );
		}
		if (!empty($this->requestBody['CourierSearch']['no_pickup'])) {
			$this->requestBody['CourierSearch']['no_pickup'] = ! ( $this->requestBody['CourierSearch']['no_pickup'] === 'false' );
		}

		unset($this->requestBody['post_id']);
		$this->requestBody['CourierSearch']['origin'] = 'woocommerce';
	}
}