<?php

namespace BLPaczka\BLPaczkaWoocommerce\Services\Api;


use BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Order\CancelOrderResponseApiDto;
use BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Order\CreateOrderResponseApiDto;
use BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Order\GetOrderDetailsResponseApiDto;
use BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Order\GetValuationOrderResponseApiDto;
use BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Order\GetWaybillResponseApiDto;
use BLPaczka\BLPaczkaWoocommerce\Dtos\Api\Response\Order\GetWaybillTrackingResponseApiDto;
use BLPaczka\BLPaczkaWoocommerce\Exceptions\BLPaczkaApiException;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Repositories\Api\OrderApiRepositoryInterface;

class OrderApiService
{
	/** @var OrderApiRepositoryInterface */
	protected OrderApiRepositoryInterface $orderApiRepository;

	/**
	 * @param OrderApiRepositoryInterface $orderApiRepository
	 */
	public function __construct (OrderApiRepositoryInterface $orderApiRepository)
	{
		$this->orderApiRepository = $orderApiRepository;
	}

	/**
	 * @param array $params
	 *
	 * @return CreateOrderResponseApiDto
	 * @throws BLPaczkaApiException
	 */
	public function createOrder (array $params): CreateOrderResponseApiDto
	{
		return $this->orderApiRepository->createOrder($params);
	}

	/**
	 * @param array $params
	 *
	 * @return GetValuationOrderResponseApiDto
	 * @throws BLPaczkaApiException
	 */
	public function getValuation (array $params): GetValuationOrderResponseApiDto
	{
		return $this->orderApiRepository->getValuation($params);
	}

	/**
	 * @param string $orderId
	 *
	 * @return CancelOrderResponseApiDto
	 * @throws BLPaczkaApiException
	 */
	public function cancelOrderByBLPaczkaOrderId (string $orderId): CancelOrderResponseApiDto
	{
		return $this->orderApiRepository->cancelOrder($orderId);
	}

	/**
	 * @param string $orderId
	 *
	 * @return GetOrderDetailsResponseApiDto
	 * @throws BLPaczkaApiException
	 */
	public function getOrderDetails (string $orderId): GetOrderDetailsResponseApiDto
	{
		return $this->orderApiRepository->getOrderDetails( $orderId );
	}

	/**
	 * @param int $orderId
	 * @param string $printerType
	 *
	 * @return GetWaybillResponseApiDto
	 * @throws BLPaczkaApiException
	 */
	public function getWaybill (int $orderId, string $printerType = 'A4'): GetWaybillResponseApiDto {
		return $this->orderApiRepository->getWaybill($orderId, $printerType);
	}

	/**
	 * @param int $blPaczkaOrderId
	 *
	 * @return GetWaybillTrackingResponseApiDto
	 * @throws BLPaczkaApiException
	 */
	public function getWaybillTracking (int $blPaczkaOrderId): GetWaybillTrackingResponseApiDto {
		return $this->orderApiRepository->getWaybillTracking($blPaczkaOrderId);
	}
}