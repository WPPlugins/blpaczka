<?php

namespace BLPaczka\BLPaczkaWoocommerce\Services\RestApi;

use BLPaczka\BLPaczkaWoocommerce\Exceptions\BLPaczkaApiException;
use BLPaczka\BLPaczkaWoocommerce\Factories\RestApiServiceFactory;

class GetValuationRestApiService extends RestApiServiceFactory
{
	/**
	 * @return string[]
	 */
	public function rulesJsonBody (): array
	{
		return [
			'CourierSearch'             => 'required|array',
			'CourierSearch.type'        => 'required',
			'CourierSearch.weight'      => 'required|numeric',
			'CourierSearch.side_x'      => 'required|numeric',
			'CourierSearch.side_y'      => 'required|numeric',
			'CourierSearch.side_z'      => 'required|numeric',
		];
	}

	/**
	 * @return void
	 * @throws BLPaczkaApiException
	 */
	public function handleRequest (): void
	{
		if (!empty($this->requestBody['CourierSearch']['sortable'])) {
			$this->requestBody['CourierSearch']['sortable'] = (bool) $this->requestBody['CourierSearch']['sortable'];
		}

		if (!empty($this->requestBody['CourierSearch']['no_pickup'])) {
			$this->requestBody['CourierSearch']['no_pickup'] = (bool) $this->requestBody['CourierSearch']['no_pickup'];
		}

		$this->requestBody['CourierSearch']['origin'] = 'woocommerce';

		$getValuationOrderResponseApiDto = $this->orderApiService->getValuation($this->requestBody);

		if (!empty($getValuationOrderResponseApiDto->getResults())) {
			$this->response->success([
				'results' => $this->preparedResults(
					$getValuationOrderResponseApiDto->getResults(),
					!empty($this->requestBody['Cart'][0]['Order']['taker_point'])
				),
			]);
		} else {
			$this->response->error([
				'message'   => $getValuationOrderResponseApiDto->getMessage(),
				'errors'    => $getValuationOrderResponseApiDto->getErrors()
			]);
		}
	}

	/**
	 * @param array $results
	 * @param bool $onlyHasPoint
	 *
	 * @return array
	 */
	protected function preparedResults (array $results, bool $onlyHasPoint = false): array
	{
		return array_values(
			array_filter( $results, static function ( $valuatedItem ) use ( $onlyHasPoint ) {
				return ( true === $onlyHasPoint && ! empty( $valuatedItem['Courier']['taker_point_required'] ) ) ||
				       ( false === $onlyHasPoint && empty( $valuatedItem['Courier']['taker_point_required'] ) );
			} )
		);
	}
}