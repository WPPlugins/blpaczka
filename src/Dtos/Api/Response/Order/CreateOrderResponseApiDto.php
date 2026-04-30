<?php

namespace BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Order;

class CreateOrderResponseApiDto
{
	/** @var bool|null */
	protected ?bool $isSuccess;

	/** @var string|null */
	protected ?string $blPaczkaOrderId;

	/** @var string|null */
	protected ?string $message;

	/** @var array|null */
	protected ?array $cartOrder;

	/** @var array|null */
	protected ?array $order;

	/** @var string|null */
	protected ?string $waybillLink;

	/** @var array|null */
	protected ?array $validationErrors;

	/**
	 * @return string|null
	 */
	public function getBlPaczkaOrderId(): ?string {
		return $this->blPaczkaOrderId;
	}

	/**
	 * @param string|null $blPaczkaOrderId
	 */
	public function setBlPaczkaOrderId( ?string $blPaczkaOrderId ): void {
		$this->blPaczkaOrderId = $blPaczkaOrderId;
	}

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
	public function getCartOrder(): ?array {
		return $this->cartOrder;
	}

	/**
	 * @param array|null $cartOrder
	 */
	public function setCartOrder( ?array $cartOrder ): void {
		$this->cartOrder = $cartOrder;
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

	/**
	 * @return string|null
	 */
	public function getWaybillLink(): ?string {
		return $this->waybillLink;
	}

	/**
	 * @param string|null $waybillLink
	 */
	public function setWaybillLink( ?string $waybillLink ): void {
		$this->waybillLink = $waybillLink;
	}

	/**
	 * @return array|null
	 */
	public function getValidationErrors(): ?array {
		return $this->validationErrors;
	}

	/**
	 * @param array|null $validationErrors
	 */
	public function setValidationErrors( ?array $validationErrors ): void {
		$this->validationErrors = $validationErrors;
	}

}
