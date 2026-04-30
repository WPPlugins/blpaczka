<?php

namespace BLPaczka\BLPaczkaWoocommerce\Factories;

use BLPaczka\BLPaczkaWoocommerce\Exceptions\BLPaczkaPluginException;
use BLPaczka\BLPaczkaWoocommerce\Helpers\BLPaczkaHelper;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\ShopOrderInterface;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\WpRest\RestApiRequestInterface;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\WpRest\RestApiResponseInterface;
use BLPaczka\BLPaczkaWoocommerce\Services\Api\OrderApiService;
use BLPaczka\BLPaczkaWoocommerce\Services\Api\PaymentApiService;
use Exception;
use JsonException;
use Rakit\Validation\Validator;

abstract class RestApiServiceFactory
{
	/** @var RestApiResponseInterface */
	protected RestApiResponseInterface $response;

	/** @var Validator */
	protected Validator $validator;

	/** @var RestApiRequestInterface|null */
	protected ?RestApiRequestInterface $request;

	/** @var OrderApiService */
	protected OrderApiService $orderApiService;

	/** @var PaymentApiService */
	protected PaymentApiService $paymentApiService;

	/** @var ShopOrderInterface */
	protected ShopOrderInterface $shopOrder;

	/** @var mixed|null */
	protected mixed $requestBody = null;

	/**
	 * @param RestApiResponseInterface $response
	 * @param Validator $validator
	 * @param OrderApiService $orderApiService
	 * @param PaymentApiService $paymentApiService
	 * @param ShopOrderInterface $shopOrder
	 */
	public function __construct(
		RestApiResponseInterface $response,
		Validator $validator,
		OrderApiService $orderApiService,
		PaymentApiService $paymentApiService,
		ShopOrderInterface $shopOrder
	)
	{
		$this->response             = $response;
		$this->validator            = $validator;
		$this->orderApiService      = $orderApiService;
		$this->paymentApiService    = $paymentApiService;
		$this->shopOrder            = $shopOrder;
	}

	/**
	 * @param RestApiRequestInterface $restApiRequest
	 *
	 * @return $this
	 * @throws BLPaczkaPluginException
	 */
	public function setRequest (RestApiRequestInterface $restApiRequest): self
	{
		$this->request = $restApiRequest;

		$this->validateRequest();

		$this->requestBody = $restApiRequest->getBody();

		if (!empty($this->requestBody) && true === BLPaczkaHelper::isJson($this->requestBody)) {
			$this->prepareJsonRequestBody();
			$this->validateJsonRequestBody();
		}

		return $this;
	}

	/**
	 * @return void
	 */
	protected function validateRequest (): void
	{
		if (true === method_exists($this, 'rules')) {
			$validate = $this->validator->validate(
				$this->request->toArray(),
				$this->rules()
			);

			if (true === $validate->fails()) {
				$this->response->error(
					array_map(static function (array $fieldMessages) {
						return array_values($fieldMessages);
					}, $validate->errors()->toArray())
				);
			}

		}
	}

	/**
	 * @return void
	 */
	protected function validateJsonRequestBody (): void
	{
		if (true === method_exists($this, 'rulesJsonBody')) {
			$validate = $this->validator->validate(
				$this->requestBody,
				$this->rulesJsonBody()
			);

			if (true === $validate->fails()) {
				$this->response->error(
					array_map(static function (array $fieldMessages) {
						return array_values($fieldMessages);
					}, $validate->errors()->toArray())
				);
			}
		}
	}

	/**
	 * @throws BLPaczkaPluginException
	 */
	protected function prepareJsonRequestBody (): void
	{
		try {
			$this->requestBody = json_decode(
				$this->request->getBody(),
				true,
				512,
				JSON_THROW_ON_ERROR
			);
		} catch (JsonException|Exception $e) {
			throw new BLPaczkaPluginException($e);
		}
	}
}