<?php

namespace BLPaczka\BLPaczkaWoocommerce\Adapters;

use BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\TransientInterface;

class WordpressTransientAdapter implements TransientInterface
{
	/**
	 * @param string $cacheKey
	 *
	 * @return mixed
	 */
	public function get (string $cacheKey): mixed
	{
		return get_transient($cacheKey);
	}

	/**
	 * @param string $cacheKey
	 * @param mixed $value
	 * @param int $ttl
	 *
	 * @return bool
	 */
	public function set (string $cacheKey, mixed $value, int $ttl = 14400): bool
	{
		return set_transient($cacheKey, $value, $ttl);
	}

	/**
	 * @param string $cacheKey
	 *
	 * @return bool
	 */
	public function delete (string $cacheKey): bool
	{
		return delete_transient($cacheKey);
	}
}