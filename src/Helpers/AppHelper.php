<?php

namespace BLPaczka\BLPaczkaWoocommerce\Helpers;

use BLPaczka\BLPaczkaWoocommerce\Container;
use BLPaczka\BLPaczkaWoocommerce\Exceptions\BLPaczkaPluginException;
use ReflectionException;

class AppHelper
{
	/** @var Container|null */
	protected static ?Container $appContainerInstance = null;

	/**
	 * @param mixed $class
	 *
	 * @return mixed
	 * @throws BLPaczkaPluginException
	 * @throws ReflectionException
	 */
	public static function buildInstance (mixed $class): mixed
	{
		self::$appContainerInstance = (new Container())
			->setContainerInstanceProvider();

		return self::$appContainerInstance
			->build($class);
	}

	/**
	 * @return Container
	 */
	public static function getInstance (): Container
	{
		return self::$appContainerInstance;
	}
}