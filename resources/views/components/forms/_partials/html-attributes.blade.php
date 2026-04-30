@php
    use BLPaczka\BLPaczkaWoocommerce\Dtos\Settings\OptionKeyDto;

	/** @var OptionKeyDto $optionKeyDto */
@endphp

id="blpaczka_form_item_{{ $optionKeyDto->getName() }}"
name="{{ $optionKeyDto->getName() }}"

@if (!empty($optionKeyDto->getClass())) class="{{ $optionKeyDto->getClass() }}" @endif
@if (!empty($optionKeyDto->getAdditionalCss())) style="{{ $optionKeyDto->getAdditionalCss() }}" @endif
@if (!empty($optionKeyDto->getCustomAttributes()))
    @foreach($optionKeyDto->getCustomAttributes() as $customAttributeName => $customAttributeValue)
        {{ $customAttributeName }} = "{{ $customAttributeValue }}"
    @endforeach
@endif

@if (true === $optionKeyDto->getRequired())
    required="required"
@endif