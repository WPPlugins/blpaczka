<?php

namespace BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Order;

class GetOrderDetailsResponseApiDto
{
	/** @var bool|null */
	protected ?bool $isSuccess;

	/** @var string|null */
	protected ?string $message;

	/** @var array|null */
	protected ?array $order;

	/**
	 * @return bool|null
	 */
	public function getIsSuccess(): ?bool {
		return $this->isSuccess;
	}

	/**
	 * @param bool|null $isSuccess
	 */
	public function setIsSuccess( ?bool $isSuccess ): void {
		$this->isSuccess = $isSuccess;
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

	/**
	 * @return array|null
	 */
	public function getOrder(): ?array {
		return $this->order;
	}

	/**
	 * @param array|null $order
	 */
	public function setOrder( ?array $order ): void {
		$this->order = $order;
	}
}