@php
    use BLPaczka\BLPaczkaWoocommerce\Dtos\Settings\OptionKeyDto;

	/** @var OptionKeyDto $optionKeyDto */
@endphp

@include('components.forms._partials.label')

<input
        type="{{ $optionKeyDto->getType() }}"
        @include('components.forms._partials.html-attributes')

        @if (true === in_array($optionKeyDto->getType(), ['checkbox', 'radio'], true))
            value="1"
        @endif

        @if (!empty($optionKeyDto->getDefault()))
            @if (true === in_array($optionKeyDto->getType(), ['checkbox', 'radio'], true))
                checked="checked"
            @else
                value="{{ $optionKeyDto->getDefault() }}"
            @endif
        @endif
/>

@if (!empty($optionKeyDto->getDescription()))
    <span class="blpaczka__settings__item_container__description">{!! $optionKeyDto->getDescription() !!}</span>
@endif