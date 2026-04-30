<?php

namespace BLPaczka\BLPaczkaWoocommerce\Enums;

use BLPaczka\BLPaczkaWoocommerce\Services\RestApi\CancelOrderRestApiService;
use BLPaczka\BLPaczkaWoocommerce\Services\RestApi\CreateOrderRestApiService;
use BLPaczka\BLPaczkaWoocommerce\Services\RestApi\CreateReturnOrderRestApiService;
use BLPaczka\BLPaczkaWoocommerce\Services\RestApi\DeleteTemplateSettingsRestApiService;
use BLPaczka\BLPaczkaWoocommerce\Services\RestApi\GetAddEditTemplateSettingsRestApiService;
use BLPaczka\BLPaczkaWoocommerce\Services\RestApi\GetAvailablePaymentMethodsRestApiService;
use BLPaczka\BLPaczkaWoocommerce\Services\RestApi\GetBackendShipmentOrderMetaBoxRestApiService;
use BLPaczka\BLPaczkaWoocommerce\Services\RestApi\GetTemplateSettingsListRestApiService;
use BLPaczka\BLPaczkaWoocommerce\Services\RestApi\GetValuationRestApiService;
use BLPaczka\BLPaczkaWoocommerce\Services\RestApi\GetWaybillRestApiService;
use BLPaczka\BLPaczkaWoocommerce\Services\RestApi\SaveAddEditFormTemplateSettingsRestApiService;
use MyCLabs\Enum\Enum;

class RestApiRoutesEnum extends Enum
{
	/** @var string */
	protected const CREATE_ORDER = 'create-order';

	/** @var string */
	protected const CANCEL_ORDER = 'cancel-order';

	/** @var string */
	protected const GET_VALUATION = 'get-valuation';

	/** @var string */
	protected const GET_BACKEND_SHIPMENT_ORDER_META_BOX = 'get-backend-blpaczka-shipment-meta-box';

	protected const GET_AVAILABLE_PAYMENT_METHODS = 'get-available-payment-methods';

	/** @var string */
	protected const GET_WAYBILL = 'get-waybill';

	/** @var string */
	protected const CREATE_RETURN_ORDER = 'create-return-order';

	/** @var string */
	public const GET_TEMPLATE_SETTINGS_LIST = 'get-template-settings-list';

	/** @var string */
	public const GET_ADD_EDIT_FORM_SETTINGS_TEMPLATE = 'get-add-edit-settings-template';

	/** @var string */
	public const SAVE_ADD_EDIT_FORM_SETTINGS_TEMPLATE = 'save-add-edit-settings-template';

	/** @var string */
	public const DELETE_SETTINGS_TEMPLATE = 'delete-settings-template';

	/**
	 * @var array
	 */
	protected static array $requestMethods = [
		self::CREATE_ORDER                              => RequestMethodsEnum::POST,
		self::CANCEL_ORDER                              => RequestMethodsEnum::POST,
		self::GET_VALUATION                             => RequestMethodsEnum::POST,
		self::GET_BACKEND_SHIPMENT_ORDER_META_BOX       => RequestMethodsEnum::POST,
		self::GET_AVAILABLE_PAYMENT_METHODS             => RequestMethodsEnum::POST,
		self::GET_WAYBILL                               => RequestMethodsEnum::POST,
		self::CREATE_RETURN_ORDER                       => RequestMethodsEnum::POST,
		self::GET_TEMPLATE_SETTINGS_LIST                => RequestMethodsEnum::POST,
		self::GET_ADD_EDIT_FORM_SETTINGS_TEMPLATE       => RequestMethodsEnum::POST,
		self::SAVE_ADD_EDIT_FORM_SETTINGS_TEMPLATE      => RequestMethodsEnum::POST,
		self::DELETE_SETTINGS_TEMPLATE                  => RequestMethodsEnum::POST,
	];

	/**
	 * @var array|array[]
	 */
	protected static array $callbacks = [
		self::CREATE_ORDER                                  => [CreateOrderRestApiService::class, 'handleRequest'],
		self::CANCEL_ORDER                                  => [CancelOrderRestApiService::class, 'handleRequest'],
		self::GET_VALUATION                                 => [GetValuationRestApiService::class, 'handleRequest'],
		self::GET_BACKEND_SHIPMENT_ORDER_META_BOX           => [
			GetBackendShipmentOrderMetaBoxRestApiService::class,
			'handleRequest'
		],
		self::GET_AVAILABLE_PAYMENT_METHODS                 => [
			GetAvailablePaymentMethodsRestApiService::class, 'handleRequest'],
		self::GET_WAYBILL                                   => [GetWaybillRestApiService::class, 'handleRequest'],
		self::CREATE_RETURN_ORDER                           => [CreateReturnOrderRestApiService::class, 'handleRequest'],
		self::GET_TEMPLATE_SETTINGS_LIST                    => [GetTemplateSettingsListRestApiService::class, 'handleRequest'],
		self::GET_ADD_EDIT_FORM_SETTINGS_TEMPLATE           => [GetAddEditTemplateSettingsRestApiService::class, 'handleRequest'],
		self::SAVE_ADD_EDIT_FORM_SETTINGS_TEMPLATE          => [SaveAddEditFormTemplateSettingsRestApiService::class, 'handleRequest'],
		self::DELETE_SETTINGS_TEMPLATE                      => [DeleteTemplateSettingsRestApiService::class, 'handleRequest'],
	];

	/**
	 * @return string
	 */
	public function getEndpointName (): string
	{
		return $this->getValue();
	}

	/**
	 * @return string
	 */
	public function getRequestMethod (): string
	{
		return self::$requestMethods[$this->getValue()];
	}

	/**
	 * @return array
	 */
	public function getCallback (): array
	{
		return self::$callbacks[$this->getValue()];
	}
}