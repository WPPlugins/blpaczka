<?php

namespace BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Countries;

class GetListResponseApiDto
{
	/** @var bool|null */
	protected ?bool $success;

	/** @var mixed|null */
	protected mixed $message;

	/** @var array|null */
	protected ?array $countries;

	/**
	 * @return bool|null
	 */
	public function getSuccess(): ?bool {
		return $this->success;
	}

	/**
	 * @param bool|null $success
	 */
	public function setSuccess( ?bool $success ): void {
		$this->success = $success;
	}

	/**
	 * @return mixed
	 */
	public function getMessage() {
		return $this->message;
	}

	/**
	 * @param mixed $message
	 */
	public function setMessage( $message ): void {
		$this->message = $message;
	}

	/**
	 * @return array|null
	 */
	public function getCountries(): ?array {
		return $this->countries;
	}

	/**
	 * @param array|null $countries
	 */
	public function setCountries( ?array $countries ): void {
		$this->countries = $countries;
	}
}
