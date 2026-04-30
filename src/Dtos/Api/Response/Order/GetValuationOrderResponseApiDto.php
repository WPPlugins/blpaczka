<?php

namespace BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Order;

class GetValuationOrderResponseApiDto
{

	/** @var bool|null */
	protected ?bool $isSuccess;

	/** @var string|null */
	protected ?string $message;

	/** @var array|null */
	protected ?array $courierSearch;

	/** @var array|null */
	protected ?array $results;

	/** @var array|null */
	protected ?array $errors;

	/** @var array|null */
	protected ?array $prices;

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
	public function getCourierSearch(): ?array {
		return $this->courierSearch;
	}

	/**
	 * @param array|null $courierSearch
	 */
	public function setCourierSearch( ?array $courierSearch ): void {
		$this->courierSearch = $courierSearch;
	}

	/**
	 * @return array|null
	 */
	public function getResults(): ?array {
		return $this->results;
	}

	/**
	 * @param array|null $results
	 */
	public function setResults( ?array $results ): void {
		$this->results = $results;
	}

	/**
	 * @return array|null
	 */
	public function getErrors(): ?array {
		return $this->errors;
	}

	/**
	 * @param array|null $errors
	 */
	public function setErrors( ?array $errors ): void {
		$this->errors = $errors;
	}

	/**
	 * @return array|null
	 */
	public function getPrices(): ?array {
		return $this->prices;
	}

	/**
	 * @param array|null $prices
	 */
	public function setPrices( ?array $prices ): void {
		$this->prices = $prices;
	}
}