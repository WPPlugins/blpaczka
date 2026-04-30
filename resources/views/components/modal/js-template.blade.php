@php use BLPaczka\BLPaczkaWoocommerce\Helpers\BLPaczkaHelper; @endphp

<template id="blpaczka-js-template-components-modal">
    <div id="blpaczka-components-modal-container" class="blpaczka-components-modal-container">
        <div class="blpaczka-components-modal-container__content">
            <div class="blpaczka-components-modal-container__content__header">
                <div class="blpaczka-components-modal-container__content__header__title">
                    <img src="{{ BLPaczkaHelper::assetUrl('img/blpaczka-logo.png') }}" alt=""/>
                </div>
                <div class="blpaczka-components-modal-container__content__header__close">
                    <button id="blpaczka-modal-close-button" type="button">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="m7 7l10 10M7 17L17 7"/></svg>
                    </button>
                </div>
            </div>

            <div class="blpaczka-components-modal-container__content__main"></div>
        </div>
    </div>
</template>

<template id="blpaczka-js-template-components-modal-confirm">
    <div class="blpaczka-components-modal-container__content__main__confirm">
        <div class="blpaczka-components-modal-container__content__main__confirm__content">%%blpaczkaModalContent%%</div>
        <div class="blpaczka-components-modal-container__content__main__confirm__buttons">
            <button id="blpaczka-components-modal-confirm-button" type="button" class="blpaczka__buttons">Tak</button>
            <button id="blpaczka-components-modal-confirm-close-button" type="button" class="blpaczka__buttons blpaczka__buttons--red">Nie</button>
        </div>
    </div>
</template>