<?php

namespace BLPaczka\BLPaczkaWoocommerce\Facades;

use BLPaczka\BLPaczkaWoocommerce\Factories\FacadeFactory;
use BLPaczka\BLPaczkaWoocommerce\Services\ViewService;

/**
 * @method static string render(string $template, array $variables = [])
 * @see ViewService::render()
 */
class ViewFacade extends FacadeFactory
{
	/** @var string|null */
	public static ?string $serviceSingletonName = ViewService::class;
}