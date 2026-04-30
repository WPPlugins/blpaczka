@php use BLPaczka\BLPaczkaWoocommerce\Helpers\BLPaczkaHelper; @endphp

@include('components.modal.js-template')

<div class="blpaczka-order-metabox" data-shop-orderId="{{ $shopOrderId }}">
    <div class="blpaczka-order-metabox__loader">
        <img src="{{ BLPaczkaHelper::assetUrl('img/blpaczka-loader.gif') }}" alt="BL Paczka"/>
    </div>
    <div class="blpaczka-order-metabox__content"></div>
</div>