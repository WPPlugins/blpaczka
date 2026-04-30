<?php

namespace BLPaczka\BLPaczkaWoocommerce\Repositories\Api;

use BLPaczka\BLPaczkaWoocommerce\Builders\Dtos\Api\Response\Order\CancelOrderResponseApiDtoBuilder;
use BLPaczka\BLPaczkaWoocommerce\Builders\Dtos\Api\Response\Order\CreateOrderResponseApiDtoBuilder;
use BLPaczka\BLPaczkaWoocommerce\Builders\Dtos\Api\Response\Order\GetOrderDetailsResponseApiDtoBuilder;
use BLPaczka\BLPaczkaWoocommerce\Builders\Dtos\Api\Response\Order\GetValuationOrderResponseApiDtoBuilder;
use BLPaczka\BLPaczkaWoocommerce\Builders\Dtos\Api\Response\Order\GetWaybillTrackingResponseApiDtoBuilder;
use BLPaczka\BLPaczkaWoocommerce\Builders\Dtos\Api\Response\Order\GetWaybilResponseApiDtoBuilder;
use BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Order\CancelOrderResponseApiDto;
use BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Order\CreateOrderResponseApiDto;
use BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Order\GetOrderDetailsResponseApiDto;
use BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Order\GetValuationOrderResponseApiDto;
use BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Order\GetWaybillResponseApiDto;
use BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Order\GetWaybillTrackingResponseApiDto;
use BLPaczka\BLPaczkaWoocommerce\Exceptions\BLPaczkaApiException;
use BLPaczka\BLPaczkaWoocommerce\Factories\ApiRepositoryFactory;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Repositories\Api\OrderApiRepositoryInterface;
use BLPaczka\BLPaczkaWoocommerce\Requests\Api\Order\CancelOrderApiRequest;
use BLPaczka\BLPaczkaWoocommerce\Requests\Api\Order\CreateOrderApiRequest;
use BLPaczka\BLPaczkaWoocommerce\Requests\Api\Order\GetOrderDetailsApiRequest;
use BLPaczka\BLPaczkaWoocommerce\Requests\Api\Order\GetValuationOrderApiRequest;
use BLPaczka\BLPaczkaWoocommerce\Requests\Api\Order\GetWaybillDownloadApiRequest;
use BLPaczka\BLPaczkaWoocommerce\Requests\Api\Order\GetWaybillTrackingApiRequest;

class OrderApiRepository extends ApiRepositoryFactory implements OrderApiRepositoryInterface
{

	/**
	 * @param array $params
	 *
	 * @return CreateOrderResponseApiDto
	 * @throws BLPaczkaApiException
	 */
	public function createOrder (array $params): CreateOrderResponseApiDto
	{
		return (new CreateOrderResponseApiDtoBuilder())
			->build(
				$this->httpClient->request(
					new CreateOrderApiRequest($params)
				)['responseBody']
			);
	}

	/**
	 * @param array $params
	 *
	 * @return GetValuationOrderResponseApiDto
	 * @throws BLPaczkaApiException
	 */
	public function getValuation (array $params): GetValuationOrderResponseApiDto
	{
		return
			(new GetValuationOrderResponseApiDtoBuilder())
				->build(
					$this->httpClient->request(
						new GetValuationOrderApiRequest($params)
					)['responseBody']
				);
	}

	/**
	 * @param string $blPaczkaOrderId
	 *
	 * @return CancelOrderResponseApiDto
	 * @throws BLPaczkaApiException
	 */
	public function cancelOrder (string $blPaczkaOrderId): CancelOrderResponseApiDto
	{
		return
			(new CancelOrderResponseApiDtoBuilder())
				->build(
					$this->httpClient->request(
						new CancelOrderApiRequest([
							'Order' => [
								'id' => $blPaczkaOrderId,
							]
						])
					)['responseBody']
				);
	}

	/**
	 * @param string $blPaczkaOrderId
	 *
	 * @return GetOrderDetailsResponseApiDto
	 * @throws BLPaczkaApiException
	 */
	public function getOrderDetails (string $blPaczkaOrderId): GetOrderDetailsResponseApiDto
	{
		return
			(new GetOrderDetailsResponseApiDtoBuilder())
				->build(
					$this->httpClient->request(
						new GetOrderDetailsApiRequest([
							'Order' => [
								'id' => $blPaczkaOrderId,
							]
						])
					)['responseBody']
				);
	}

	/**
	 * @param int $blPaczkaOrderId
	 * @param string $printerType
	 *
	 * @return GetWaybillResponseApiDto
	 * @throws BLPaczkaApiException
	 */
	public function getWaybill (int $blPaczkaOrderId, string $printerType = 'A4'): GetWaybillResponseApiDto {
		return
			(new GetWaybilResponseApiDtoBuilder())
				->build(
					$this->httpClient->request(
						new GetWaybillDownloadApiRequest([
							'Order' => [
								'id'            => $blPaczkaOrderId,
								'printer_type'  => $printerType,
							]
						])
					)['responseBody']
				);
	}

	/**
	 * @param int $blPaczkaOrderId
	 *
	 * @return GetWaybillTrackingResponseApiDto
	 * @throws BLPaczkaApiException
	 */
	public function getWaybillTracking (int $blPaczkaOrderId): GetWaybillTrackingResponseApiDto {
		return
			(new GetWaybillTrackingResponseApiDtoBuilder())
				->build(
					$this->httpClient->request(
						new GetWaybillTrackingApiRequest([
							'Order' => [
								'id'            => $blPaczkaOrderId,
							]
						])
					)['responseBody']
				);
	}
}