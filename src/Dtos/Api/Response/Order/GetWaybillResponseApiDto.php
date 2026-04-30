<?php

namespace BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Order;

class GetWaybillResponseApiDto
{
	/** @var bool|null */
	protected ?bool $isSuccess;

	/** @var string|null */
	protected ?string $message;

	/** @var string|null */
	protected ?string $filename;

	/** @var string|null */
	protected ?string $mime;

	/** @var string|null */
	protected ?string $content;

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
	 * @return string|null
	 */
	public function getFilename(): ?string {
		return $this->filename;
	}

	/**
	 * @param string|null $filename
	 */
	public function setFilename( ?string $filename ): void {
		$this->filename = $filename;
	}

	/**
	 * @return string|null
	 */
	public function getMime(): ?string {
		return $this->mime;
	}

	/**
	 * @param string|null $mime
	 */
	public function setMime( ?string $mime ): void {
		$this->mime = $mime;
	}

	/**
	 * @return string|null
	 */
	public function getContent(): ?string {
		return $this->content;
	}

	/**
	 * @param string|null $content
	 */
	public function setContent( ?string $content ): void {
		$this->content = $content;
	}
}