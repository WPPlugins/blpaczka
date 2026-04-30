<?php

namespace BLPaczka\BLPaczkaWoocommerce\Interfaces\Requests\Api;

interface ApiRequestInterface
{
	/**
	 * @return string
	 */
	public function method(): string;

	/**
	 * @return string
	 */
	public function endpoint (): string;

	/**
	 * @return array
	 */
	public function body (): array;
}