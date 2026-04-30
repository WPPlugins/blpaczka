<?php

namespace BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters;

interface TransientInterface
{
	/**
	 * @param string $cacheKey
	 *
	 * @return mixed
	 */
	public function get (string $cacheKey): mixed;

	/**
	 * @param string $cacheKey
	 * @param mixed $value
	 * @param int $ttl
	 *
	 * @return bool
	 */
	public function set (string $cacheKey, mixed $value, int $ttl = 14400): bool;


	/**
	 * @param string $cacheKey
	 *
	 * @return bool
	 */
	public function delete (string $cacheKey): bool;
}