<?php

namespace BLPaczka\BLPaczkaWoocommerce\Services\RestApi;

use BLPaczka\BLPaczkaWoocommerce\Exceptions\BLPaczkaApiException;
use BLPaczka\BLPaczkaWoocommerce\Factories\RestApiServiceFactory;

class CreateReturnOrderRestApiService extends RestApiServiceFactory
{
	/**
	 * @return void
	 * @throws BLPaczkaApiException
	 */
	public function handleRequest (): void
	{
		$this->shopOrder->getOrderById($this->requestBody['shop_order_id']);
		$blPaczkaOrderParams = $this->shopOrder->getOrderDto()->getBlPaczkaOrderParams();

		if (empty($blPaczkaOrderParams['BLPACZKA_blpaczka_create_req'])) {
			$this->response->error([
				'message' => 'Nie można wygenerować etykiety zwrotnej, ponieważ nie zostało utworzone zamówienie.'
			]);
		}

		$createdOrderResponseApiDto = $this->orderApiService->createOrder(
			$this->prepareCreateReturnRequest(
				$blPaczkaOrderParams['BLPACZKA_blpaczka_create_req']
			)
		);

		$blPaczkaOrderId = (int) $createdOrderResponseApiDto->getOrder()[0]['id'];

		$this->shopOrder->setBlPaczkaPackagesInformation([
			'BLPACZKA_blpaczka_return_order_id'        => $blPaczkaOrderId,
			'BLPACZKA_blpaczka_return_order'           => $createdOrderResponseApiDto->getOrder(),
			'BLPACZKA_blpaczka_return_waybill_link'    => $createdOrderResponseApiDto->getWaybillLink(),
		]);

		if (!empty($blPaczkaOrderId)) {
			$this->response->success([
				'blpaczka_order_id' => $blPaczkaOrderId,
				'message'           => $createdOrderResponseApiDto->getMessage(),
			]);
		} else {
			$this->response->error([
				'message' => $createdOrderResponseApiDto->getMessage()
			]);
		}

	}

	/**
	 * @param array $createRequestParams
	 *
	 * @return array
	 */
	protected function prepareCreateReturnRequest (array $createRequestParams): array {
		$preparedRequest                                = $createRequestParams;
		$preparedRequest['CourierSearch']['is_return']  = true;

		foreach ($createRequestParams['Cart'] as $blpaczkaCreatedOrderCartIndex => $blpaczkaCreatedOrderCartItem) {
			$orderName          = $blpaczkaCreatedOrderCartItem['Order']['name'];
			$orderVatCompany    = $blpaczkaCreatedOrderCartItem['Order']['vat_company'];
			$orderEmail         = $blpaczkaCreatedOrderCartItem['Order']['email'];
			$orderStreet        = $blpaczkaCreatedOrderCartItem['Order']['street'];
			$orderHouseNo       = $blpaczkaCreatedOrderCartItem['Order']['house_no'];
			$orderLocumNo       = $blpaczkaCreatedOrderCartItem['Order']['locum_no'];
			$orderPostalCode    = $blpaczkaCreatedOrderCartItem['Order']['postal'];
			$orderCity          = $blpaczkaCreatedOrderCartItem['Order']['city'];
			$orderPhone         = $blpaczkaCreatedOrderCartItem['Order']['phone'];

			$orderTakerName          = $blpaczkaCreatedOrderCartItem['Order']['taker_name'];
			$orderTakerVatCompany    = $blpaczkaCreatedOrderCartItem['Order']['taker_vat_company'];
			$orderTakerEmail         = $blpaczkaCreatedOrderCartItem['Order']['taker_email'];
			$orderTakerStreet        = $blpaczkaCreatedOrderCartItem['Order']['taker_street'];
			$orderTakerHouseNo       = $blpaczkaCreatedOrderCartItem['Order']['taker_house_no'];
			$orderTakerLocumNo       = $blpaczkaCreatedOrderCartItem['Order']['taker_locum_no'];
			$orderTakerPostalCode    = $blpaczkaCreatedOrderCartItem['Order']['taker_postal'];
			$orderTakerCity          = $blpaczkaCreatedOrderCartItem['Order']['taker_city'];
			$orderTakerPhone         = $blpaczkaCreatedOrderCartItem['Order']['taker_phone'];

			$preparedRequest['Cart'][$blpaczkaCreatedOrderCartIndex]['Order']['name']         = $orderTakerName;
			$preparedRequest['Cart'][$blpaczkaCreatedOrderCartIndex]['Order']['vat_company']  = $orderTakerVatCompany;
			$preparedRequest['Cart'][$blpaczkaCreatedOrderCartIndex]['Order']['email']        = $orderTakerEmail;
			$preparedRequest['Cart'][$blpaczkaCreatedOrderCartIndex]['Order']['street']       = $orderTakerStreet;
			$preparedRequest['Cart'][$blpaczkaCreatedOrderCartIndex]['Order']['house_no']     = $orderTakerHouseNo;
			$preparedRequest['Cart'][$blpaczkaCreatedOrderCartIndex]['Order']['locum_no']     = $orderTakerLocumNo;
			$preparedRequest['Cart'][$blpaczkaCreatedOrderCartIndex]['Order']['postal']       = $orderTakerPostalCode;
			$preparedRequest['Cart'][$blpaczkaCreatedOrderCartIndex]['Order']['city']         = $orderTakerCity;
			$preparedRequest['Cart'][$blpaczkaCreatedOrderCartIndex]['Order']['phone']        = $orderTakerPhone;

			$preparedRequest['Cart'][$blpaczkaCreatedOrderCartIndex]['Order']['taker_name']         = $orderName;
			$preparedRequest['Cart'][$blpaczkaCreatedOrderCartIndex]['Order']['taker_vat_company']  = $orderVatCompany;
			$preparedRequest['Cart'][$blpaczkaCreatedOrderCartIndex]['Order']['taker_email']        = $orderEmail;
			$preparedRequest['Cart'][$blpaczkaCreatedOrderCartIndex]['Order']['taker_street']       = $orderStreet;
			$preparedRequest['Cart'][$blpaczkaCreatedOrderCartIndex]['Order']['taker_house_no']     = $orderHouseNo;
			$preparedRequest['Cart'][$blpaczkaCreatedOrderCartIndex]['Order']['taker_locum_no']     = $orderLocumNo;
			$preparedRequest['Cart'][$blpaczkaCreatedOrderCartIndex]['Order']['taker_postal']       = $orderPostalCode;
			$preparedRequest['Cart'][$blpaczkaCreatedOrderCartIndex]['Order']['taker_city']         = $orderCity;
			$preparedRequest['Cart'][$blpaczkaCreatedOrderCartIndex]['Order']['taker_phone']        = $orderPhone;
		}

		return $preparedRequest;
	}
}