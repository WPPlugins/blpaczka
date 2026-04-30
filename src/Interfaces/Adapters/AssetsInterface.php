<?php

namespace BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters;

interface AssetsInterface
{
	/**
	 * @param array $cssFiles
	 * @param array $jsFiles
	 * @param array $variables
	 *
	 * @return void
	 */
	public function addBackendAssets (array $cssFiles = [], array $jsFiles = [], array $variables = []): void;

	/**
	 * @return void
	 */
	public function addJSConstToHead (): void;
}