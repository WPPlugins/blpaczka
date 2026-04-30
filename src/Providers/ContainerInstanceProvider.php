<?php

namespace BLPaczka\BLPaczkaWoocommerce\Providers;

use BLPaczka\BLPaczkaWoocommerce\Container;
use BLPaczka\BLPaczkaWoocommerce\Maps\Providers\DependenciesProviderMap;

class ContainerInstanceProvider
{
	/**
	 * @param Container $container
	 * @return Container
	 */
	public function register (Container $container): Container
	{
		$this->setInstantiable($container);

		return $container;
	}

	/**
	 * @param Container $container
	 *
	 * @return void
	 */
	protected function setInstantiable (Container $container): void
	{
		foreach (DependenciesProviderMap::get() as $interface => $repository) {
			$container->set(
				$interface,
				fn($container) => $container->build($repository)
			);
		}
	}
}