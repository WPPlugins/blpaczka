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
				$this->combineAvailableCouriers(
					$couriersApiResponse['availableCouriers'],
					(array) ($couriersApiResponse['courierNames'] ?? [])
				)
			);
		} else {
			$getAllAvailableCouriersResponseApiDto->setAvailableCouriers(null);
		}

		return $getAllAvailableCouriersResponseApiDto;
	}

	/**
	 * Courier code => display name, sorted by name. The name comes from the API's courierNames;
	 * a courier without a name (or an API version that does not send courierNames) is shown by its code.
	 *
	 * @param array $availableCouriers
	 * @param array $courierNames
	 *
	 * @return array
	 */
	protected function combineAvailableCouriers (array $availableCouriers, array $courierNames): array
	{
		$combinedAvailableCouriers = [];

		foreach ($availableCouriers as $courierCode) {
			$courierName = $courierNames[$courierCode] ?? '';

			$combinedAvailableCouriers[$courierCode] = is_string($courierName) && '' !== trim($courierName)
				? $courierName
				: $courierCode;
		}

		uasort($combinedAvailableCouriers, 'strnatcasecmp');

		return $combinedAvailableCouriers;
	}
}