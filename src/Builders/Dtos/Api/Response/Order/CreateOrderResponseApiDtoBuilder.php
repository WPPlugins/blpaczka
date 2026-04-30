<?php

namespace BLPaczka\BLPaczkaWoocommerce\Builders\Dtos\Api\Response\Order;

use BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Order\CreateOrderResponseApiDto;

class CreateOrderResponseApiDtoBuilder
{
	/**
	 * @param array $createOrderResponseParams
	 *
	 * @return CreateOrderResponseApiDto
	 */
	public function build (array $createOrderResponseParams): CreateOrderResponseApiDto
	{
		$createOrderResponseDto = new CreateOrderResponseApiDto();

		if (isset($createOrderResponse['success']) && true === is_bool($createOrderResponse['success'])) {
			$createOrderResponseDto->setIsSuccess($createOrderResponseParams['success']);
		} else {
			$createOrderResponseDto->setIsSuccess(null);
		}

		if (!empty($createOrderResponseParams['data']['blpaczka_order_id'])) {
			$createOrderResponseDto->setBlPaczkaOrderId($createOrderResponseParams['data']['blpaczka_order_id']);
		} else {
			$createOrderResponseDto->setBlPaczkaOrderId(null);
		}

		if (isset($createOrderResponseParams['message'])) {
			$createOrderResponseDto->setMessage($createOrderResponseParams['message']);
		} else {
			$createOrderResponseDto->setMessage(null);
		}

		if (isset($createOrderResponseParams['data']['CartOrder'])) {
			$createOrderResponseDto->setCartOrder($createOrderResponseParams['data']['CartOrder']);
		} else {
			$createOrderResponseDto->setCartOrder(null);
		}

		if (isset($createOrderResponseParams['data']['Order'])) {
			$createOrderResponseDto->setOrder($createOrderResponseParams['data']['Order']);
		} else {
			$createOrderResponseDto->setOrder(null);
		}

		if (isset($createOrderResponseParams['data']['waybill_link'])) {
			$createOrderResponseDto->setWaybillLink($createOrderResponseParams['data']['waybill_link']);
		} else {
			$createOrderResponseDto->setWaybillLink(null);
		}

		if (isset($createOrderResponseParams['data']['validationErrors'])) {
			$createOrderResponseDto->setValidationErrors(
				$this->prepareValidationErrors($createOrderResponseParams['data']['validationErrors'])
			);
		} else {
			$createOrderResponseDto->setValidationErrors(null);
		}

		return $createOrderResponseDto;
	}

	/**
	 * @param array $validationErrors
	 *
	 * @return array
	 */
	protected function prepareValidationErrors (array $validationErrors): array
	{
		$prepareValidationErrors = [];

		foreach ($validationErrors['Cart'] as $validationErrorCartItem) {
			foreach ($validationErrorCartItem as $validationErrorItem) {
				foreach ($validationErrorItem as $validationErrorItemFieldName => $validationErrorItemFieldValue) {
					$prepareValidationErrors[] = [
						'fieldName'     => $validationErrorItemFieldName,
						'fieldValue'    => $validationErrorItemFieldValue,
					];
				}
			}
		}

		return $prepareValidationErrors;
	}
}