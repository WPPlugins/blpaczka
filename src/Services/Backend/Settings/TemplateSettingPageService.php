<?php

namespace BLPaczka\BLPaczkaWoocommerce\Services\Backend\Settings;

use BLPaczka\BLPaczkaWoocommerce\Facades\SettingsFacade;
use BLPaczka\BLPaczkaWoocommerce\Facades\ViewFacade;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\AssetsInterface;
use BLPaczka\BLPaczkaWoocommerce\Interfaces\Adapters\TemplateSettingBackendInterface;
use BLPaczka\BLPaczkaWoocommerce\Settings\OptionKeys;

class TemplateSettingPageService
{
	/** @var AssetsInterface */
	protected AssetsInterface $assets;

	/** @var TemplateSettingBackendInterface */
	protected TemplateSettingBackendInterface $templateSettingBackend;

	/**
	 * @param AssetsInterface $assets
	 * @param TemplateSettingBackendInterface $templateSettingBackend
	 */
	public function __construct (
		AssetsInterface $assets,
		TemplateSettingBackendInterface $templateSettingBackend
	)
	{
		$this->assets                   = $assets;
		$this->templateSettingBackend   = $templateSettingBackend;
	}

	/**
	 * @return void
	 */
	public function init (): void
	{
		if (!empty($_GET['page']) && 'wc-settings' === $_GET['page']) {
			$this->initAssets();
			$this->initPageContent();
		}
	}

	/**
	 * @return void
	 */
	protected function initAssets (): void
	{
		$this->assets->addBackendAssets(
			[
				'https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800',
				'backend/settings/template-page.css'
			],
			['backend/settings/template-page.js'],
		);
	}

	/**
	 * @return void
	 */
	protected function initPageContent (): void
	{
		$this->templateSettingBackend->initPageContent(
			$this->getPageContent()
		);
	}

	/**
	 * @return string
	 */
	public function getPageContent (): string
	{
		return ViewFacade::render('backend.settings.template-page');
	}

	/**
	 * @return array|null
	 */
	protected function getSettings (): ?array
	{
		$settings = SettingsFacade::get(OptionKeys::TEMPLATES);

		return false !== $settings ? $settings : null;
	}

	/**
	 * @return string
	 */
	public function getTableList (): string
	{
		return ViewFacade::render('backend.settings._partials.template-table-list', [
			'templates' => $this->prepareSettingsForTableList(
				$this->getSettings()
			)
		]);
	}

	/**
	 * @param $settings
	 *
	 * @return array
	 */
	protected function prepareSettingsForTableList ($settings): array
	{
		$preparedSettings = [];

		if (!empty($settings)) {
            $settings                   = array_filter($settings);
			$preparedSettings['header'] = array_keys(reset($settings));
			$preparedSettings['list']   = array_map (static function ($templateItem) {
				return array_values($templateItem);
			}, $settings);
		}

		return $preparedSettings;
	}

	/**
	 * @param string|null $template
	 *
	 * @return string
	 */
	public function getAddEditForm (?string $template = null): string
	{
		return ViewFacade::render('backend.settings._partials.template-form', [
			'template' => !empty($this->getSettings()[$template]) ?
							$this->getSettings()[$template] :
							null,
		]);
	}

	/**
	 * @param array $templateData
	 *
	 * @return bool
	 */
	public function save (array $templateData): bool {
		return $this->templateSettingBackend->save($templateData);
	}

	public function delete (string $templateName): bool
	{
		return $this->templateSettingBackend->delete($templateName);
	}
}