<?php

namespace BLPaczka\BLPaczkaWoocommerce\Repositories;

use BLPaczka\BLPaczkaWoocommerce\Exceptions\BLPaczkaApiException;
use BLPaczka\BLPaczkaWoocommerce\Helpers\BLPaczkaHelper;
use JsonException;
use WP_Error;

class BLPaczkaApiRepository
{

	/**
	 * @param string $endpoint
	 * @param array $params
	 *
	 * @return array
	 * @throws BLPaczkaApiException
	 * @throws JsonException
	 */
	public function post (string $endpoint, array $params = []): array
	{
		$response = wp_remote_post( esc_url( sprintf('%s/api/%s', BLPACZKA_API_URL, $endpoint) ), [
			'body'    => wp_json_encode( [
				'auth'  => [
					'login'   => sanitize_text_field( get_option( 'blpaczka_auth_login' ) ),
					'api_key' => sanitize_text_field( get_option( 'blpaczka_auth_key' ) ),
				]
			] + $params ),
			'headers' => [
				'Content-Type' => 'application/json',
				'User-Agent' => 'basecuriertest'
			]
		] );

		dd ($response);

		if (true === $response instanceof WP_Error) {
			throw new BLPaczkaApiException(
				$response->get_error_message()
			);
		}

		if (
			empty($response['response']['code']) ||
			false === in_array($response['response']['code'], [200, 201], true) ||
			(
				!empty($response['body']) && false === BLPaczkaHelper::isJson($response['body'])
			)
		) {
			throw new BLPaczkaApiException(
				sprintf('Bad response: %s', json_encode( $response, JSON_THROW_ON_ERROR ) )
			);
		}

		$decodedResponse = json_decode( $response['body'], true, 512, JSON_THROW_ON_ERROR );

		if (false === $decodedResponse['success']) {
			throw new BLPaczkaApiException(
				sprintf (
					'%s',
					!empty($decodedResponse['message']) ? $decodedResponse['message'] : 'Bad response'
				)
			);
		}

		return $decodedResponse;
	}
}