<?php

namespace BLPaczka\BLPaczkaWoocommerce\Interfaces\Repositories\Api;


use BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Order\CancelOrderResponseApiDto;
use BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Order\CreateOrderResponseApiDto;
use BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Order\GetOrderDetailsResponseApiDto;
use BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Order\GetValuationOrderResponseApiDto;
use BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Order\GetWaybillResponseApiDto;
use BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Order\GetWaybillTrackingResponseApiDto;
use BLPaczka\BLPaczkaWoocommerce\Exceptions\BLPaczkaApiException;

interface OrderApiRepositoryInterface
{
	/**
	 * @param array $params
	 *
	 * @return CreateOrderResponseApiDto
	 * @throws BLPaczkaApiException
	 */
	public function createOrder (array $params): CreateOrderResponseApiDto;

	/**
	 * @param array $params
	 *
	 * @return GetValuationOrderResponseApiDto
	 * @throws BLPaczkaApiException
	 */
	public function getValuation (array $params): GetValuationOrderResponseApiDto;

	/**
	 * @param string $blPaczkaOrderId
	 *
	 * @return CancelOrderResponseApiDto
	 * @throws BLPaczkaApiException
	 */
	public function cancelOrder (string $blPaczkaOrderId): CancelOrderResponseApiDto;

	/**
	 * @param string $blPaczkaOrderId
	 *
	 * @return GetOrderDetailsResponseApiDto
	 * @throws BLPaczkaApiException
	 */
	public function getOrderDetails (string $blPaczkaOrderId): GetOrderDetailsResponseApiDto;

	/**
	 * @param int $blPaczkaOrderId
	 * @param string $printerType
	 *
	 * @return GetWaybillResponseApiDto
	 * @throws BLPaczkaApiException
	 */
	public function getWaybill (int $blPaczkaOrderId, string $printerType = 'A4'): GetWaybillResponseApiDto;

	/**
	 * @param int $blPaczkaOrderId
	 *
	 * @return GetWaybillTrackingResponseApiDto
	 * @throws BLPaczkaApiException
	 */
	public function getWaybillTracking (int $blPaczkaOrderId): GetWaybillTrackingResponseApiDto;
}