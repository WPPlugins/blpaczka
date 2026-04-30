<?php

namespace BLPaczka\BLPaczkaWoocommerce;

use BLPaczka\BLPaczkaWoocommerce\Exceptions\BLPaczkaPluginException;
use BLPaczka\BLPaczkaWoocommerce\Providers\ContainerInstanceProvider;
use Exception;
use ReflectionClass;
use ReflectionException;
use ReflectionNamedType;

class Container
{
	/** @var array */
	protected array $bindings = [];

	/** @var array */
	protected array $singletons = [];

	/**
	 * @param mixed $singletonClass
	 *
	 * @return self
	 * @throws BLPaczkaPluginException
	 * @throws ReflectionException
	 */
	public function registerSingleton (string $singletonClass) : self
	{
		$this->singletons[$singletonClass] = $this->build($singletonClass);

		return $this;
	}

	/**
	 * @param string $singletonName
	 *
	 * @return mixed
	 */
	public function getSingleton (string $singletonName) : mixed
	{
		return $this->singletons[$singletonName] ?? null;
	}

	/**
	 * @return self
	 */
	public function setContainerInstanceProvider (): self
	{
		return (new ContainerInstanceProvider())->register($this);
	}

	/**
	 * @param $id
	 * @param $factory
	 * @return void
	 */
	public function set($id, $factory): void
	{
		$this->bindings[$id] = $factory;
	}

	/**
	 * @throws Exception
	 * @throws BLPaczkaPluginException
	 */
	public function get($id)
	{
		if (! isset($this->bindings[$id])) {
			throw new BLPaczkaPluginException(
				sprintf (
					"Target binding [%s] does not exist.",
					$id
				)
			);
		}

		$factory = $this->bindings[$id];

		if (true === is_callable($factory)) {
			return $factory($this);
		}

		return $factory;
	}

	/**
	 * @param string $class
	 *
	 * @return mixed|object|string|null
	 * @throws BLPaczkaPluginException|ReflectionException
	 */
	public function build(string $class): mixed
	{
		try {
			$reflector = new ReflectionClass($class);
		} catch (ReflectionException|Exception $e) {
			throw new BLPaczkaPluginException(
				sprintf("Target class [%s] does not exist.", $class),
				0,
				$e
			);
		}

		if (!$reflector->isInstantiable()) {
			throw new BLPaczkaPluginException(
				sprintf("Target [%s] is not instantiable.", $class)
			);
		}

		$constructor = $reflector->getConstructor();

		if ($constructor === null) {
			return new $class;
		}

		$parameters = $constructor->getParameters();
		$dependencies = [];

		foreach ($parameters as $parameter) {
			$type = $parameter->getType();

			if (! $type instanceof ReflectionNamedType || $type->isBuiltin()) {
				if ($parameter->isDefaultValueAvailable()) {
					$dependencies[] = $parameter->getDefaultValue();
				} else if ($parameter->isVariadic()) {
					$dependencies[] = [];
				}
			}

			$name = $type->getName();

			try {
				$dependency = $this->get($name);
				$dependencies[] = $dependency;
			} catch (Exception $e) {
				if ($parameter->isOptional()) {
					$dependencies[] = $parameter->getDefaultValue();
				} else {
					$dependency = $this->build($parameter->getType()->getName());
					$this->set($name, $dependency);
					$dependencies[] = $dependency;
				}
			}
		}

		return $reflector->newInstanceArgs($dependencies);
	}
}