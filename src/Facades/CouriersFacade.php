<?php

namespace BLPaczka\BLPaczkaWoocommerce\Facades;

use BLPaczka\BLPaczkaWoocommerce\Factories\FacadeFactory;
use BLPaczka\BLPaczkaWoocommerce\Services\CouriersService;

/**
 * @see CouriersService::getAllAvailableCouriersFromBLPaczka()
 * @method static array getAllAvailableCouriersFromBLPaczka()
 */
class CouriersFacade extends FacadeFactory
{
	/** @var string|null */
	public static ?string $serviceSingletonName = CouriersService::class;
}