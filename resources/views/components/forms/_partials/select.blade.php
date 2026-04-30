@php
    use BLPaczka\BLPaczkaWoocommerce\Dtos\Settings\OptionKeyDto;

	/** @var OptionKeyDto $optionKeyDto */
@endphp

@include('components.forms._partials.label')

<select @include('components.forms._partials.html-attributes', ['optionKeyDto' => $optionKeyDto])>
    @foreach($optionKeyDto->getOptions() as $optionName => $optionValue)
        <option
                value="{{ $optionName }}"
                @if ($optionKeyDto->getDefault() && $optionName === $optionKeyDto->getDefault())
                    selected="selected"
                @endif
        >{{ $optionValue }}</option>
    @endforeach
</select>