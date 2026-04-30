<?php

namespace BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Order;

class GetWaybillTrackingResponseApiDto
{
	protected ?array $tracking;

	/**
	 * @return array|null
	 */
	public function getTracking(): ?array {
		return $this->tracking;
	}

	/**
	 * @param array|null $tracking
	 */
	public function setTracking( ?array $tracking ): void {
		$this->tracking = $tracking;
	}
}