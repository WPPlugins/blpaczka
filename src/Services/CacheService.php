<?php

namespace BLPaczka\BLPaczkaWoocommerce\Services;

use BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\TransientInterface;

class CacheService
{
	/** @var TransientInterface */
	protected TransientInterface $transient;

	/**
	 * @param TransientInterface $transient
	 */
	public function __construct (TransientInterface $transient)
	{
		$this->transient = $transient;
	}

	/**
	 * @param string $cacheKey
	 *
	 * @return string
	 */
	public function generateCacheKey (string $cacheKey): string
	{
		return 0 !== strpos($cacheKey, 'blpaczka_') ?
			sprintf('blpaczka_%s', $cacheKey) :
			$cacheKey;
	}

	/**
	 * @param string $cacheKey
	 * @param callable $callback
	 * @param int $ttl
	 *
	 * @return mixed
	 */
	public function remember (string $cacheKey, callable $callback, int $ttl = 14400)
	{
		$cacheKey   = $this->generateCacheKey($cacheKey);
		$cached     = $this->transient->get($cacheKey);

		if (false === $cached) {
			$cached = call_user_func($callback);

			if (!empty($cached)) {
				$this->transient->set($cacheKey, $cached, $ttl);
			}
		}

		return $cached;
	}

	/**
	 * @param string $cacheKey
	 *
	 * @return bool
	 */
	public function delete (string $cacheKey): bool
	{
		return $this->transient->delete(
			$this->generateCacheKey($cacheKey)
		);
	}
}