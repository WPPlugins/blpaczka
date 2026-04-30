<?php

namespace BLPaczka\BLPaczkaWoocommerce\Facades;

use BLPaczka\BLPaczkaWoocommerce\Factories\FacadeFactory;
use BLPaczka\BLPaczkaWoocommerce\Services\AccountService;

/**
 * @method static array getProfileData()
 * @see AccountService::getProfileData()
 */
class AccountFacade extends FacadeFactory
{
	/** @var string|null */
	public static ?string $serviceSingletonName = AccountService::class;
}