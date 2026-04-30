<?php

namespace BLPaczka\BLPaczkaWoocommerce\Builders\Dtos\Api\Response\Couriers;

use BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Couriers\GetAllAvailableCouriersResponseApiDto;

class GetAllAvailableCouriersResponseApiDtoBuilder
{
	/**
	 * @param array $couriersApiResponse
	 *
	 * @return GetAllAvailableCouriersResponseApiDto
	 */
	public function build (array $couriersApiResponse): GetAllAvailableCouriersResponseApiDto
	{
		$getAllAvailableCouriersResponseApiDto = new GetAllAvailableCouriersResponseApiDto();

		if (isset($couriersApiResponse['availableCouriers'])) {
			$getAllAvailableCouriersResponseApiDto->setAvailableCouriers(
				$this->combineAvailableCouriers($couriersApiResponse['availableCouriers'])
			);
		} else {
			$getAllAvailableCouriersResponseApiDto->setAvailableCouriers(null);
		}

		return $getAllAvailableCouriersResponseApiDto;
	}

	/**
	 * @param array $availableCouriers
	 *
	 * @return array
	 */
	protected function combineAvailableCouriers (array $availableCouriers): array
	{
		$combinedAvailableCouriers = array_combine($availableCouriers, $availableCouriers);
		ksort($combinedAvailableCouriers);

		return $combinedAvailableCouriers;
	}
}