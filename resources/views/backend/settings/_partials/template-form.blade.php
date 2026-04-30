@php use BLPaczka\BLPaczkaWoocommerce\Settings\TemplatesKeys; @endphp
<div id="blpaczka-template-settings-add-edit-form">
    @foreach(TemplatesKeys::prepareOptions($template) as $optionKeyDto)
            @include(
	            'components.forms.option-field',
	            ['optionKeyDto' => $optionKeyDto]
	        )
    @endforeach

    <div class="blpaczka__settings__item_container" data-blpaczka-form-item-type="button">
        <button type="submit">Zapisz</button>
    </div>
</div>