<?php

namespace BLPaczka\BLPaczkaWoocommerce\Adapters;

use BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\LoggerInterface;
use \WC_Logger;

final class WoocommerceLoggerAdapter implements LoggerInterface
{
	/** @var WC_Logger */
	protected WC_Logger $wcLogger;

	/** @var bool|null */
	protected ?bool $isEnabled;

	public function __construct ()
	{
		$this->wcLogger     = wc_get_logger();
		$this->isEnabled    = $this->checkIsEnabled();
	}

	/**
	 * @return bool
	 */
	protected function checkIsEnabled (): bool
	{
		return 'yes' === esc_attr(get_option('blpaczka_plugin_logger'));
	}

	/**
	 * @param string $message
	 * @param array $context
	 *
	 * @return void
	 */
	public function info ( string $message, array $context = [] ): void {
		if (true === $this->isEnabled) {
			$this->wcLogger->info( $message, [
				'source'    => BLPACZKA_PLUGIN_NAME,
				'context'   => $context,
			] );
		}
	}

	/**
	 * @param string $message
	 * @param array $context
	 *
	 * @return void
	 */
	public function error ( string $message, array $context = [] ): void {
		if (true === $this->isEnabled) {
			$this->wcLogger->error( $message, [
				'source'    => BLPACZKA_PLUGIN_NAME,
				'context'   => $context,
			] );
		}
	}
}