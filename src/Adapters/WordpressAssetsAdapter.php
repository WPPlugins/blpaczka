<?php

namespace BLPaczka\BLPaczkaWoocommerce\Adapters;

use BLPaczka\BLPaczkaWoocommerce\Facades\ViewFacade;
use BLPaczka\BLPaczkaWoocommerce\Helpers\BLPaczkaHelper;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\AssetsInterface;

class WordpressAssetsAdapter implements AssetsInterface
{
	/**
	 * @param array $cssFiles
	 * @param array $jsFiles
	 * @param array $variables
	 *
	 * @return void
	 */
	public function addBackendAssets (array $cssFiles = [], array $jsFiles = [], array $variables = []): void
	{
		add_action ('admin_enqueue_scripts', function () use ($cssFiles, $jsFiles, $variables) {
			if (!empty($cssFiles)) {
				$this->addCssFiles($cssFiles);
			}

			if (!empty($jsFiles)) {
				$this->addJsFiles($jsFiles);
			}

			if (!empty($variables)) {
				$this->addVariables($variables);
			}

		}, PHP_INT_MAX);
	}

	/**
	 * @param array $cssFiles
	 *
	 * @return void
	 */
	protected function addCssFiles (array $cssFiles): void
	{
		foreach ($cssFiles as $cssFile) {
			wp_enqueue_style(
				sprintf('blpaczka/%s', pathinfo($cssFile, PATHINFO_FILENAME)),
				BLPaczkaHelper::assetUrl($cssFile),
				false,
				BLPACZKA_PLUGIN_VERSION
			);
		}
	}

	/**
	 * @param array $jsFiles
	 *
	 * @return void
	 */
	protected function addJsFiles (array $jsFiles): void
	{
		foreach ($jsFiles as $jsFile) {
			wp_enqueue_script(
				sprintf('blpaczka/%s', pathinfo($jsFile, PATHINFO_FILENAME)),
				BLPaczkaHelper::assetUrl($jsFile),
				['jquery'],
				BLPACZKA_PLUGIN_VERSION
			);
		}
	}

	/**
	 * @param array $variables
	 *
	 * @return void
	 */
	protected function addVariables (array $variables): void
	{
		foreach ($variables as $variableForScriptNamespace => $items) {
			foreach ($items as $itemName => $itemValue) {
				wp_localize_script( $variableForScriptNamespace, $itemName, $itemValue );
			}
		}
	}

	/**
	 * @return void
	 */
	public function addJSConstToHead (): void
	{
		add_action ('init', function () {

			$jsConstantsScriptTagContent = ViewFacade::render('_partials.js-constants', [
				'blPaczkaRestApiUrl' => sprintf('%sblpaczka/', get_rest_url())
			]);


			add_action ('admin_head', function () use ($jsConstantsScriptTagContent) {
				echo $jsConstantsScriptTagContent;
			});

			add_action ('wp_head', function () use ($jsConstantsScriptTagContent) {
				echo $jsConstantsScriptTagContent;
			});
		});

	}
}