@php use BLPaczka\BLPaczkaWoocommerce\Helpers\BLPaczkaHelper; @endphp

@include('components.modal.js-template')

<div class="blpaczka__settings__template">
    <div class="blpaczka__settings__template__header">
        <img src="{{ BLPaczkaHelper::assetUrl('img/blpaczka-logo.png') }}" alt=""/>
        Ustawienia szablonów
    </div>

    <div class="blpaczka__settings__template__add_button" style="display: none">
        <button class="add" type="button">Utwórz nowy szablon</button>
    </div>

    <div class="blpaczka__settings__template__table">
        <div class="blpaczka__settings__template__table__loader" style="display: none">
            <img src="{{ BLPaczkaHelper::assetUrl('img/blpaczka-loader.gif') }}" alt="BL Paczka"/>
        </div>

        <div id="blpaczka__settings__template__content"></div>

    </div>

</div>