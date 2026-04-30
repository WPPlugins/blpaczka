<?php

namespace BLPaczka\BLPaczkaWoocommerce\Factories;

use BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\HttpClientInterface;

abstract class ApiRepositoryFactory
{
	/** @var HttpClientInterface */
	protected HttpClientInterface $httpClient;

	/**
	 * @param HttpClientInterface $wordpressHttpClient
	 */
	public function __construct (HttpClientInterface $wordpressHttpClient)
	{
		$this->httpClient = $wordpressHttpClient;
	}
}