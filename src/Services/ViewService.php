<?php

namespace BLPaczka\BLPaczkaWoocommerce\Services;

use BLPaczka\BLPaczkaWoocommerce\Exceptions\BLPaczkaPluginException;
use eftec\bladeone\BladeOne;
use Exception;

class ViewService
{
	/** @var BladeOne|null */
	protected ?BladeOne $bladeInstance;

	/**
	 * @throws BLPaczkaPluginException
	 */
	public function __construct ()
	{
		$this->bladeInstance = $this->initBladeInstance();
	}

	/**
	 * @return BladeOne
	 * @throws BLPaczkaPluginException
	 */
	protected function initBladeInstance (): BladeOne
	{
		if (
			( false === file_exists( BLPACZKA_VIEWS_CACHE_DIR ) ) &&
			! mkdir( $concurrentDirectory = BLPACZKA_VIEWS_CACHE_DIR, 0777, true ) &&
			! is_dir( $concurrentDirectory )
		) {
			throw new BLPaczkaPluginException(
				sprintf( 'Directory "%s" was not created', $concurrentDirectory )
			);
		}

		return new BladeOne(
			BLPACZKA_VIEWS_DIR,
			BLPACZKA_VIEWS_CACHE_DIR,
			BladeOne::MODE_AUTO
		);
	}

	/**
	 * @param string $template
	 * @param array $variables
	 *
	 * @return string
	 * @throws BLPaczkaPluginException
	 */
	public function render (string $template, array $variables = []): string
	{
		try {
			return $this->bladeInstance->run($template, $variables);
		} catch (Exception $e) {
			throw new BLPaczkaPluginException($e);
		}
	}
}