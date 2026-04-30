<?php

namespace BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Order;

class CancelOrderResponseApiDto
{
	/** @var bool|null */
	protected ?bool $isCancelled;

	/**
	 * @var string|null
	 */
	protected ?string $message;

	/**
	 * @return bool|null
	 */
	public function getIsCancelled(): ?bool {
		return $this->isCancelled;
	}

	/**
	 * @param bool|null $isCancelled
	 */
	public function setIsCancelled( ?bool $isCancelled ): void {
		$this->isCancelled = $isCancelled;
	}

	/**
	 * @return string|null
	 */
	public function getMessage(): ?string {
		return $this->message;
	}

	/**
	 * @param string|null $message
	 */
	public function setMessage( ?string $message ): void {
		$this->message = $message;
	}
}