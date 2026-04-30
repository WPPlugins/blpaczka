@php
    use BLPaczka\BLPaczkaWoocommerce\Dtos\Settings\OptionKeyDto;

	/** @var OptionKeyDto $optionKeyDto */
@endphp

<div class="blpaczka__settings__item_container" data-blpaczka-form-item-type="{{ $optionKeyDto->getType() }}">
    @if ('select' === $optionKeyDto->getType())
        @include('components.forms._partials.select')
    @elseif ('textarea' === $optionKeyDto->getType())
        {{-- include do textarea --}}
    @else
        @include('components.forms._partials.input')
    @endif
</div>

