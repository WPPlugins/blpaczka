<?php

namespace BLPaczka\BLPaczkaWoocommerce\Facades;

use BLPaczka\BLPaczkaWoocommerce\Factories\FacadeFactory;
use BLPaczka\BLPaczkaWoocommerce\Services\CacheService;

/**
 * @see CacheService::remember()
 * @method static mixed remember(string $cacheKey, callable $callback, int $ttl = 14400)
 */
class CacheFacade extends FacadeFactory
{
	/** @var string|null */
	public static ?string $serviceSingletonName = CacheService::class;
}