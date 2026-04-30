<?php

namespace BLPaczka\BLPaczkaWoocommerce\Enums;

class ApiEndpointsEnum
{
	/** @var string */
	public const ENDPOINT_GET_VALUATION = 'getValuation.json';

	/** @var string */
	public const ENDPOINT_GET_COUNTRIES = 'getCountriesOptions.json';

	/** @var string */
	public const ENDPOINT_GET_COURIERS = 'couriers';

	/** @var string */
	public const ENDPOINT_CREATE_ORDER = 'createOrderV2.json';

	/** @var string */
	public const ENDPOINT_CANCEL_ORDER = 'cancelOrder.json';

	/** @var string */
	public const ENDPOINT_GET_ORDER_DETAILS = 'getOrderDetails.json';

	/** @var string */
	public const ENDPOINT_GET_AVAILABLE_PAYMENT_METHOD = 'getPaymentOptions.json';

	/** @var string */
	public const ENDPOINT_GET_ORDER_DETAILS_BY_WAYBILL_NO = 'getOrderDetailsByWaybillNo.json';

	/** @var string */
	public const ENDPOINT_GET_ACCOUNT_PROFILE_DATA = 'getProfile.json';

	/** @var string */
	public const ENDPOINT_GET_WAYBILL = 'getWaybill.json';

	public const GET_WAYBILL_TRACKING = 'getWaybillTracking.json';
}