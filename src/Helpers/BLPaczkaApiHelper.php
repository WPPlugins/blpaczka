<?php

namespace BLPaczka\BLPaczkaWoocommerce\Helpers;

class BLPaczkaApiHelper
{
	/** @var string */
	public const ENDPOINT_CREATE_ORDER = 'createOrderV2.json';

	/** @var string */
	public const ENDPOINT_GET_COURIERS = 'couriers';

	/** @var string */
	public const ENDPOINT_CANCEL_ORDER = 'cancelOrder.json';

	/** @var string */
	public const ENDPOINT_GET_COUNTRIES = 'getCountriesOptions.json';

	/** @var string */
	public const ENDPOINT_GET_VALUATION = 'getValuation.json';
}