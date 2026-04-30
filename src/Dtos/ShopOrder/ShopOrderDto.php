<?php

namespace BLPaczka\BLPaczkaWoocommerce\Dtos\ShopOrder;

class ShopOrderDto
{
	/** @var int|null */
	protected ?int $shopOrderId;

	/** @var array|null */
	protected ?array $blPaczkaOrderParams;

	/** @var ShippingAddressShopOrderDto|null */
	protected ?ShippingAddressShopOrderDto $shippingAddress;

	/** @var bool|null */
	protected ?bool $isCodPayment;

	/** @var float|null */
	protected ?float $orderTotal;

	/** @var float|null  */
	protected ?float $shippingTotal;

	/** @var float|null */
	protected ?float $orderSum;

	/** @var float|null */
	protected ?float $codAmount;

	/** @var float|null */
	protected ?float $insuranceAmount;

	/** @var array|null */
	protected ?array $shippingSettings;

	/**
	 * @return int|null
	 */
	public function getShopOrderId(): ?int {
		return $this->shopOrderId;
	}

	/**
	 * @param int|null $shopOrderId
	 */
	public function setShopOrderId( ?int $shopOrderId ): void {
		$this->shopOrderId = $shopOrderId;
	}

	/**
	 * @return array|null
	 */
	public function getBlPaczkaOrderParams(): ?array {
		return $this->blPaczkaOrderParams;
	}

	/**
	 * @param array|null $blPaczkaOrderParams
	 */
	public function setBlPaczkaOrderParams( ?array $blPaczkaOrderParams ): void {
		$this->blPaczkaOrderParams = $blPaczkaOrderParams;
	}

	/**
	 * @return ShippingAddressShopOrderDto|null
	 */
	public function getShippingAddress(): ?ShippingAddressShopOrderDto {
		return $this->shippingAddress;
	}

	/**
	 * @param ShippingAddressShopOrderDto|null $shippingAddress
	 */
	public function setShippingAddress( ?ShippingAddressShopOrderDto $shippingAddress ): void {
		$this->shippingAddress = $shippingAddress;
	}

	/**
	 * @return bool|null
	 */
	public function getIsCodPayment(): ?bool {
		return $this->isCodPayment;
	}

	/**
	 * @param bool|null $isCodPayment
	 */
	public function setIsCodPayment( ?bool $isCodPayment ): void {
		$this->isCodPayment = $isCodPayment;
	}

	/**
	 * @return float|null
	 */
	public function getOrderTotal(): ?float {
		return $this->orderTotal;
	}

	/**
	 * @param float|null $orderTotal
	 */
	public function setOrderTotal( ?float $orderTotal ): void {
		$this->orderTotal = $orderTotal;
	}

	/**
	 * @return float|null
	 */
	public function getShippingTotal(): ?float {
		return $this->shippingTotal;
	}

	/**
	 * @param float|null $shippingTotal
	 */
	public function setShippingTotal( ?float $shippingTotal ): void {
		$this->shippingTotal = $shippingTotal;
	}

	/**
	 * @return float|null
	 */
	public function getOrderSum(): ?float {
		return $this->orderSum;
	}

	/**
	 * @param float|null $orderSum
	 */
	public function setOrderSum( ?float $orderSum ): void {
		$this->orderSum = $orderSum;
	}

	/**
	 * @return float|null
	 */
	public function getCodAmount(): ?float {
		return $this->codAmount;
	}

	/**
	 * @param float|null $codAmount
	 */
	public function setCodAmount( ?float $codAmount ): void {
		$this->codAmount = $codAmount;
	}

	/**
	 * @return float|null
	 */
	public function getInsuranceAmount(): ?float {
		return $this->insuranceAmount;
	}

	/**
	 * @param float|null $insuranceAmount
	 */
	public function setInsuranceAmount( ?float $insuranceAmount ): void {
		$this->insuranceAmount = $insuranceAmount;
	}

	/**
	 * @return array|null
	 */
	public function getShippingSettings(): ?array {
		return $this->shippingSettings;
	}

	/**
	 * @param array|null $shippingSettings
	 */
	public function setShippingSettings( ?array $shippingSettings ): void {
		$this->shippingSettings = $shippingSettings;
	}
}