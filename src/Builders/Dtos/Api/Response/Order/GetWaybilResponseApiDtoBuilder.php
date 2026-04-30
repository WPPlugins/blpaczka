<?php

namespace BLPaczka\BLPaczkaWoocommerce\Builders\Dtos\Api\Response\Order;

use BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Order\GetWaybillResponseApiDto;

class GetWaybilResponseApiDtoBuilder
{
	/**
	 * @param array $waybillResponseParams
	 *
	 * @return GetWaybillResponseApiDto
	 */
	public function build (array $waybillResponseParams): GetWaybillResponseApiDto
	{
		$getWaybillResponseDto = new GetWaybillResponseApiDto();

		if (isset($waybillResponseParams['success'])) {
			$getWaybillResponseDto->setIsSuccess($waybillResponseParams['success']);
		} else {
			$getWaybillResponseDto->setIsSuccess(null);
		}

		if (isset($waybillResponseParams['message'])) {
			$getWaybillResponseDto->setMessage($waybillResponseParams['message']);
		} else {
			$getWaybillResponseDto->setMessage(null);
		}

		if (isset($waybillResponseParams['data'][0]['filename'])) {
			$getWaybillResponseDto->setFilename($waybillResponseParams['data'][0]['filename']);
		} else {
			$getWaybillResponseDto->setFilename(null);
		}

		if (isset($waybillResponseParams['data'][0]['mime'])) {
			$getWaybillResponseDto->setMime($waybillResponseParams['data'][0]['mime']);
		} else {
			$getWaybillResponseDto->setMime(null);
		}

		if (isset($waybillResponseParams['data'][0]['file'])) {
			$getWaybillResponseDto->setContent(
				$waybillResponseParams['data'][0]['file']
			);
		} else {
			$getWaybillResponseDto->setContent(null);
		}

		return $getWaybillResponseDto;
	}
}