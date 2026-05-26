<?php

namespace BLPaczka\BLPaczkaWoocommerce\Adapters;

use BLPaczka\BLPaczkaWoocommerce\Exceptions\BLPaczkaApiException;
use BLPaczka\BLPaczkaWoocommerce\Factories\HttpClientFactory;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\HttpClientInterface;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Requests\Api\ApiRequestInterface;
use Exception;
use JsonException;

class WordpressHttpClientAdapter extends HttpClientFactory implements HttpClientInterface
{
	/**
	 * @param ApiRequestInterface $apiRequest
	 *
	 * @return array
	 * @throws BLPaczkaApiException
	 */
	public function request ( ApiRequestInterface $apiRequest ): array
	{
		try {
			$requestArgs = [
				'url'     => $this->prepareUrl( $apiRequest->endpoint() ),
				'method'  => $apiRequest->method(),
				'headers' => [
					'Content-Type' => 'application/json',
					'User-Agent' => 'basecuriertest'
				],
				'body'    => wp_json_encode( [
					                             'auth' => [
						                             'login'   => sanitize_text_field( get_option( 'blpaczka_auth_login' ) ),
						                             'api_key' => sanitize_text_field( get_option( 'blpaczka_auth_key' ) ),
					                             ]
				                             ] + $apiRequest->body() )
			];

			$apiRequestId = uniqid( '', true );

			$this->logger->info(
				sprintf( '[#%s] Send API request for endpoint: %s', $apiRequestId, $apiRequest->endpoint() ),
				$this->prepareRequestArgsToLog( $requestArgs )
			);

			$apiResponse = wp_remote_request(
				$requestArgs['url'], $requestArgs
			);

			if ( true === is_wp_error( $apiResponse ) ) {
				$this->logger->error(
					sprintf(
						'[#%s] Error response from API request for endpoint: %s',
						$apiRequestId,
						$apiRequest->endpoint()
					),
					$apiResponse->get_error_message()
				);
			}

			$response = [
				'responseStatus' => wp_remote_retrieve_response_code( $apiResponse ),
				'responseBody'   => json_decode(
					wp_remote_retrieve_body( $apiResponse ),
					true,
					512,
					JSON_THROW_ON_ERROR
				)
			];

			if ( 200 === $response['responseStatus'] ) {
				$this->logger->info(
					sprintf(
						'[#%s] Success API response from endpoint: %s',
						$apiRequestId,
						$apiRequest->endpoint()
					),
					$response
				);
			} else {
				$this->logger->error(
					sprintf(
						'[#%s] Error API response from endpoint: %s',
						$apiRequestId,
						$apiRequest->endpoint()
					),
					$response
				);
			}

			$response['responseData'] = $response['responseBody']['data'] ?? [];
		} catch ( JsonException | Exception $exception ) {
			throw new BLPaczkaApiException( $exception );
		}

		return $response;
	}
}