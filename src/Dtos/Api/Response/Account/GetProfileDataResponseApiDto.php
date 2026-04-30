<?php

namespace BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Account;

class GetProfileDataResponseApiDto
{
	/** @var bool|null */
	protected ?bool $success;

	/** @var mixed|null */
	protected mixed $message;

	/** @var array|null */
	protected ?array $profileData;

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
	 * @return mixed|null
	 */
	public function getMessage() {
		return $this->message;
	}

	/**
	 * @param mixed|null $message
	 */
	public function setMessage( $message ): void {
		$this->message = $message;
	}

	/**
	 * @return array|null
	 */
	public function getProfileData(): ?array {
		return $this->profileData;
	}

	/**
	 * @param array|null $profileData
	 */
	public function setProfileData( ?array $profileData ): void {
		$this->profileData = $profileData;
	}
}