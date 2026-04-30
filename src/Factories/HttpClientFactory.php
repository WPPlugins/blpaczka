<?php

namespace BLPaczka\BLPaczkaWoocommerce\Factories;

use BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\LoggerInterface;

abstract class HttpClientFactory
{
	/** @var LoggerInterface */
	protected LoggerInterface $logger;

	/**
	 * @param LoggerInterface $logger
	 */
	public function __construct( LoggerInterface $logger ) {
		$this->logger = $logger;
	}

	/**
	 * @param string $endpoint
	 *
	 * @return string
	 */
	protected function prepareUrl( string $endpoint ): string
	{
		return sprintf( '%s/api/%s', BLPACZKA_API_URL, $endpoint );
	}

	/**
	 * @param array $requestArgs
	 *
	 * @return array
	 */
	protected function prepareRequestArgsToLog( array $requestArgs ): array
	{
		if ( ! empty( $requestArgs['body']['auth'] ) ) {
			unset( $requestArgs['body']['auth'] );
		}

		return $requestArgs;
	}
}