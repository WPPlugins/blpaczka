<?php

namespace BLPaczka\BLPaczkaWoocommerce\Dtos\ShopOrder;

class ShippingAddressShopOrderDto
{
	/** @var string|null */
	protected ?string $firstName;

	/** @var string|null */
	protected ?string $lastName;

	/** @var string|null */
	protected ?string $companyName;

	/** @var string|null */
	protected ?string $address;

	/** @var string|null */
	protected ?string $address2;

	/** @var string|null */
	protected ?string $city;

	/** @var string|null */
	protected ?string $state;

	/** @var string|null */
	protected ?string $postCode;

	/** @var string|null */
	protected ?string $country;

	/** @var string|null */
	protected ?string $phone;

	/** @var string|null */
	protected ?string $email;

	/** @var array|null */
	protected ?array $parsedAddress;

	/**
	 * @return string|null
	 */
	public function getFirstName(): ?string {
		return $this->firstName;
	}

	/**
	 * @param string|null $firstName
	 */
	public function setFirstName( ?string $firstName ): void {
		$this->firstName = $firstName;
	}

	/**
	 * @return string|null
	 */
	public function getLastName(): ?string {
		return $this->lastName;
	}

	/**
	 * @param string|null $lastName
	 */
	public function setLastName( ?string $lastName ): void {
		$this->lastName = $lastName;
	}

	/**
	 * @return string|null
	 */
	public function getCompanyName(): ?string {
		return $this->companyName;
	}

	/**
	 * @param string|null $companyName
	 */
	public function setCompanyName( ?string $companyName ): void {
		$this->companyName = $companyName;
	}

	/**
	 * @return string|null
	 */
	public function getAddress(): ?string {
		return $this->address;
	}

	/**
	 * @param string|null $address
	 */
	public function setAddress( ?string $address ): void {
		$this->address = $address;
	}

	/**
	 * @return string|null
	 */
	public function getAddress2(): ?string {
		return $this->address2;
	}

	/**
	 * @param string|null $address2
	 */
	public function setAddress2( ?string $address2 ): void {
		$this->address2 = $address2;
	}

	/**
	 * @return string|null
	 */
	public function getCity(): ?string {
		return $this->city;
	}

	/**
	 * @param string|null $city
	 */
	public function setCity( ?string $city ): void {
		$this->city = $city;
	}

	/**
	 * @return string|null
	 */
	public function getState(): ?string {
		return $this->state;
	}

	/**
	 * @param string|null $state
	 */
	public function setState( ?string $state ): void {
		$this->state = $state;
	}

	/**
	 * @return string|null
	 */
	public function getPostCode(): ?string {
		return $this->postCode;
	}

	/**
	 * @param string|null $postCode
	 */
	public function setPostCode( ?string $postCode ): void {
		$this->postCode = $postCode;
	}

	/**
	 * @return string|null
	 */
	public function getCountry(): ?string {
		return $this->country;
	}

	/**
	 * @param string|null $country
	 */
	public function setCountry( ?string $country ): void {
		$this->country = $country;
	}

	/**
	 * @return string|null
	 */
	public function getPhone(): ?string {
		return $this->phone;
	}

	/**
	 * @param string|null $phone
	 */
	public function setPhone( ?string $phone ): void {
		$this->phone = $phone;
	}

	/**
	 * @return string|null
	 */
	public function getEmail(): ?string {
		return $this->email;
	}

	/**
	 * @param string|null $email
	 */
	public function setEmail( ?string $email ): void {
		$this->email = $email;
	}

	/**
	 * @return array|null
	 */
	public function getParsedAddress(): ?array {
		return $this->parsedAddress;
	}

	/**
	 * @param array|null $parsedAddress
	 */
	public function setParsedAddress( ?array $parsedAddress ): void {
		$this->parsedAddress = $parsedAddress;
	}
}