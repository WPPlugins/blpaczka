<?php

namespace BLPaczka\BLPaczkaWoocommerce\Adapters\WpRest;

use BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\WpRest\RestApiRequestInterface;
use \WP_REST_Request;

class WordpressRestApiRequestAdapter implements RestApiRequestInterface
{
	/** @var WP_REST_Request|null */
	protected ?WP_REST_Request $restApiRequest = null;

	/**
	 * @param WP_Rest_Request $restApiRequest
	 */
	public function __construct(WP_Rest_Request $restApiRequest)
	{
		$this->restApiRequest = $restApiRequest;
	}

	/**
	 * @param string $paramName
	 *
	 * @return mixed
	 */
	public function getParam (string $paramName): mixed
	{
		return $this->restApiRequest->get_param($paramName);
	}

	/**
	 * @return mixed
	 */
	public function getBody (): mixed
	{
		return $this->restApiRequest->get_body();
	}

	/**
	 * @return array
	 */
	public function toArray (): array
	{
		return $this->restApiRequest->get_params();
	}
}
