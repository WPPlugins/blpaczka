@php
    use BLPaczka\BLPaczkaWoocommerce\Dtos\Settings\OptionKeyDto;

	/** @var OptionKeyDto $optionKeyDto */
@endphp

@if (!empty($optionKeyDto->getLabel()))
    <label for="blpaczka_form_item_{{ $optionKeyDto->getName() }}">{!! $optionKeyDto->getLabel() !!}</label>
@endif