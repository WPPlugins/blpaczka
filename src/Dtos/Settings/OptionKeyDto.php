<?php

namespace BLPaczka\BLPaczkaWoocommerce\Dtos\Settings;

class OptionKeyDto
{
	/** @var null|string */
	private ?string $name;

	/** @var string|null */
	private ?string $type;

	/** @var string|null */
	private ?string $label;

	/** @var string|null */
	private ?string $description;

	/** @var string|null */
	private ?string $additionalCss;

	/** @var string|null */
	private ?string $class;

	/** @var array|null */
	private ?array $options;

	/** @var string|null */
	private ?string $default;

	/** @var array|null */
	private ?array $customAttributes;

	/** @var bool|null */
	private ?bool $required;

	/**
	 * @param string|null $name
	 * @param string|null $type
	 * @param string|null $label
	 * @param string|null $description
	 * @param string|null $additionalCss
	 * @param string|null $class
	 * @param array|null $options
	 * @param string|null $default
	 * @param array|null $customAttributes
	 */
	public function __construct(
		?string $name = null,
		?string $type = null,
		?string $label = null,
		?string $description = null,
		?string $additionalCss = null,
		?string $class = null,
		?array $options = null,
		?string $default = null,
		?array $customAttributes = null,
		?bool $required = null
	)
	{
		$this->name                 = $name;
		$this->type                 = $type;
		$this->label                = $label;
		$this->description          = $description;
		$this->additionalCss        = $additionalCss;
		$this->class                = $class;
		$this->options              = $options;
		$this->default              = $default;
		$this->customAttributes     = $customAttributes;
		$this->required             = $required;
	}

	/**
	 * @return string|null
	 */
	public function getName(): ?string {
		return $this->name;
	}

	/**
	 * @return string|null
	 */
	public function getType(): ?string {
		return $this->type;
	}

	/**
	 * @return string|null
	 */
	public function getLabel(): ?string {
		return $this->label;
	}

	/**
	 * @return string|null
	 */
	public function getDescription(): ?string {
		return $this->description;
	}

	/**
	 * @return string|null
	 */
	public function getAdditionalCss(): ?string {
		return $this->additionalCss;
	}

	/**
	 * @return string|null
	 */
	public function getClass(): ?string {
		return $this->class;
	}

	/**
	 * @return array|null
	 */
	public function getOptions(): ?array {
		return $this->options;
	}

	/**
	 * @return string|null
	 */
	public function getDefault(): ?string {
		return $this->default;
	}

	/**
	 * @return array|null
	 */
	public function getCustomAttributes(): ?array {
		return $this->customAttributes;
	}

	/**
	 * @return bool|null
	 */
	public function getRequired(): ?bool {
		return $this->required;
	}
}