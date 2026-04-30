<?php

namespace BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Couriers;

class GetAllAvailableCouriersResponseApiDto
{
	/** @var array|null */
	protected ?array $availableCouriers;

	/**
	 * @return array|null
	 */
	public function getAvailableCouriers(): ?array {
		return $this->availableCouriers;
	}

	/**
	 * @param array|null $availableCouriers
	 */
	public function setAvailableCouriers( ?array $availableCouriers ): void {
		$this->availableCouriers = $availableCouriers;
	}
}