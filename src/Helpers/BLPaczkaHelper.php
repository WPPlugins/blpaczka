<?php

namespace BLPaczka\BLPaczkaWoocommerce\Helpers;

class BLPaczkaHelper
{
	/**
	 * @param string $jsonString
	 *
	 * @return bool
	 */
	public static function isJson (string $jsonString): bool
	{
		if ('' === $jsonString) {
			return false;
		}

		json_decode($jsonString);
		return json_last_error() === JSON_ERROR_NONE;
	}

	/**
	 * @param string $cacheKey
	 *
	 * @return string
	 */
	public static function generateCacheKey (string $cacheKey): string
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
	public static function cache (string $cacheKey, callable $callback, int $ttl = 14400): mixed
	{
		$cacheKey   = self::generateCacheKey($cacheKey);
		$cached     = get_transient($cacheKey);

		if (false === $cached) {
			$cached = call_user_func($callback);
			set_transient($cacheKey, $cached, $ttl);
		}

		return $cached;
	}

	/**
	 * @param string $assetFile
	 *
	 * @return string
	 */
	public static function assetUrl (string $assetFile): string
	{
		return 0 === strpos($assetFile, 'http') ?
			$assetFile :
			sprintf('%s/%s', BLPACZKA_PLUGIN_ASSETS_URL, $assetFile);
	}

	/**
	 * @param string $blPaczkaOrderId
	 *
	 * @return string
	 */
	public static function getOrderDetailsUrl (string $blPaczkaOrderId): string
	{
		return sprintf(
			'%s/panel/order/package/%s',
			BLPACZKA_API_URL,
			$blPaczkaOrderId
		);
	}
}