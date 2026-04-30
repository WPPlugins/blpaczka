<?php

namespace BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters;

interface LoggerInterface
{
	/**
	 * @param string $message
	 * @param array $context
	 *
	 * @return void
	 */
	public function info (string $message, array $context = []): void;

	/**
	 * @param string $message
	 * @param array $context
	 *
	 * @return void
	 */
	public function error (string $message, array $context = []): void;
}