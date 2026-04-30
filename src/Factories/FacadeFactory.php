<?php

namespace BLPaczka\BLPaczkaWoocommerce\Factories;

use BLPaczka\BLPaczkaWoocommerce\Helpers\AppHelper;

abstract class FacadeFactory
{
	/** @var string|null */
	public static ?string $serviceSingletonName = null;

	/** @var object|null */
	protected static ?object $facadeService = null;

	/**
	 * @return object|null
	 */
	public static function service (): ?object
	{
		if (
			null !== static::$serviceSingletonName &&
			(
				null === static::$facadeService ||
				get_class(static::$facadeService) !== static::$serviceSingletonName
			)
		) {
			self::$facadeService = AppHelper::getInstance()
				->getSingleton(static::$serviceSingletonName);
		}

		return self::$facadeService;
	}

	/**
	 * @param $name
	 * @param $arguments
	 *
	 * @return mixed
	 */
	public static function __callStatic ($name, $arguments): mixed
	{
		if (null === static::$serviceSingletonName) {
			return null;
		}

		$service = static::service();

		if (false === method_exists($service, $name)) {
			return null;
		}

		return $service->$name(...$arguments);
	}
}