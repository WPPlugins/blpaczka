<?php

namespace BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters;

use BLPaczka\BLPaczkaWoocommerce\Dtos\ShopOrder\ShopOrderDto;

interface ShopOrderInterface
{
	/**
	 * @param int $shopOrderId
	 *
	 * @return WC_Order|null
	 */
	public function getOrderById (int $shopOrderId);

	/**
	 * @return ShopOrderDto
	 */
	public function getOrderDto (): ShopOrderDto;

	/**
	 * @return bool
	 */
	public function deleteBlPaczkaPackagesInformation (): bool;

	/**
	 * @return array
	 */
	public function getBlPaczkaOrderParams (): array;

	/**
	 * @param array $blPaczkaOrderParams
	 *
	 * @return void
	 */
	public function setBlPaczkaPackagesInformation (array $blPaczkaOrderParams): void;
}