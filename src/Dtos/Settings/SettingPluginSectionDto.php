<?php

namespace BLPaczka\BLPaczkaWoocommerce\Dtos\Settings;

class SettingPluginSectionDto
{
	/** @var string|null */
	private ?string $name;

	/** @var string|null */
	private ?string $label;

	/** @var array|null */
	private ?array $optionKeys;

	/** @var bool|null */
	private ?bool $hideSaveButton;

	public function __construct(
		?string $name,
		?string $label,
		?array $optionKeys,
		bool $hideSaveButton = false
	)
	{
		$this->name             = $name;
		$this->label            = $label;
		$this->optionKeys       = $optionKeys;
		$this->hideSaveButton   = $hideSaveButton;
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
	public function getLabel(): ?string {
		return $this->label;
	}

	/**
	 * @return array|null
	 */
	public function getOptionKeys(): ?array {
		return $this->optionKeys;
	}

	/**
	 * @return bool|null
	 */
	public function getHideSaveButton(): ?bool {
		return $this->hideSaveButton;
	}

	/**
	 * @param bool|null $hideSaveButton
	 */
	public function setHideSaveButton( ?bool $hideSaveButton ): void {
		$this->hideSaveButton = $hideSaveButton;
	}
}