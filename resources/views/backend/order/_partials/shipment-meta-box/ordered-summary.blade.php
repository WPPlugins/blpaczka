@php use BLPaczka\BLPaczkaWoocommerce\Helpers\BLPaczkaHelper; @endphp
<div id="blpaczka-order-metabox__ordered_summary" class="blpaczka-order-metabox__ordered_summary"
     data-blpaczka-order-params='{!! json_encode($shopOrderDto->getBlpaczkaOrderParams(), JSON_THROW_ON_ERROR) !!}'>
    <div class="blpaczka-order-metabox__ordered_summary__title">Dziękujemy za złożenie zamówienia :-)</div>
    <div class="blpaczka-order-metabox__ordered_summary__basic_info">
        <div class="blpaczka-order-metabox__ordered_summary__basic_info__blPaczka_number">
            <label>Numer zamówienia w Base Courier:</label>
            <a href="{{ BLPaczkaHelper::getOrderDetailsUrl($blPaczkaOrderId) }}" target="_blank">
                #{{ $blPaczkaOrderId }}
            </a>
        </div>
        <div class="blpaczka-order-metabox__ordered_summary__basic_info__waybills">
            <button type="button"
                    data-blpaczka-order-id="{{ $shopOrderDto->getBlPaczkaOrderParams()['BLPACZKA_blpaczka_order_id'] }}"
                    data-waybill-printer-type="A4"
                    class="blpaczka__buttons blpaczka-waybill-download-button">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path fill="currentColor"
                          d="M16.707 7.404c-.189-.188-.448-.283-.707-.283s-.518.095-.707.283L13 9.697V3a1 1 0 0 0-2 0v6.697L8.707 7.404a.997.997 0 0 0-1.414 0a1 1 0 0 0 0 1.414L12 13.5l4.709-4.684a1 1 0 0 0-.002-1.412M20.987 16a1 1 0 0 0-.039-.316l-2-6A1 1 0 0 0 18 9h-.219c-.094.188-.21.368-.367.525L15.932 11h1.348l1.667 5H5.054l1.667-5h1.348L6.586 9.525A2 2 0 0 1 6.219 9H6a1 1 0 0 0-.948.684l-2 6a1 1 0 0 0-.039.316C3 16 3 21 3 21a1 1 0 0 0 1 1h16a1 1 0 0 0 1-1s0-5-.013-5"/>
                </svg>
                Pobierz etykietę A4
            </button>

            <button type="button"
                    data-blpaczka-order-id="{{ $shopOrderDto->getBlPaczkaOrderParams()['BLPACZKA_blpaczka_order_id'] }}"
                    data-waybill-printer-type="LBL"
                    class="blpaczka__buttons blpaczka-waybill-download-button">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path fill="currentColor"
                          d="M16.707 7.404c-.189-.188-.448-.283-.707-.283s-.518.095-.707.283L13 9.697V3a1 1 0 0 0-2 0v6.697L8.707 7.404a.997.997 0 0 0-1.414 0a1 1 0 0 0 0 1.414L12 13.5l4.709-4.684a1 1 0 0 0-.002-1.412M20.987 16a1 1 0 0 0-.039-.316l-2-6A1 1 0 0 0 18 9h-.219c-.094.188-.21.368-.367.525L15.932 11h1.348l1.667 5H5.054l1.667-5h1.348L6.586 9.525A2 2 0 0 1 6.219 9H6a1 1 0 0 0-.948.684l-2 6a1 1 0 0 0-.039.316C3 16 3 21 3 21a1 1 0 0 0 1 1h16a1 1 0 0 0 1-1s0-5-.013-5"/>
                </svg>
                Pobierz etykietę A6 (LBL)
            </button>
        </div>
    </div>

    <div class="blpaczka-order-metabox__ordered_summary__package_info">
        <div class="blpaczka-order-metabox__ordered_summary__package_info__item">
            <div class="blpaczka-order-metabox__ordered_summary__package_info__item__title">Dane nadawcy</div>
            <div class="blpaczka-order-metabox__ordered_summary__package_info__item__data">
                @if ($orderDetails['vat_company'])
                    <div class="blpaczka-order-metabox__ordered_summary__package_info__item__data__description">{{ $orderDetails['vat_company'] }}</div>
                @endif

                <div class="blpaczka-order-metabox__ordered_summary__package_info__item__data__description">{{ $orderDetails['name'] }}</div>
                <div class="blpaczka-order-metabox__ordered_summary__package_info__item__data__description">
                    {{ $orderDetails['street'] }} {{ $orderDetails['house_no'] }}
                    @if ($orderDetails['locum_no'])
                        / {{ $orderDetails['locum_no'] }}
                    @endif
                </div>
                <div class="blpaczka-order-metabox__ordered_summary__package_info__item__data__description">{{ $orderDetails['postal'] }} {{ $orderDetails['city'] }}</div>
                <div class="blpaczka-order-metabox__ordered_summary__package_info__item__data__description">{{ $orderDetails['phone'] }}</div>
                <div class="blpaczka-order-metabox__ordered_summary__package_info__item__data__description">{{ $orderDetails['email'] }}</div>
            </div>
        </div>

        <div class="blpaczka-order-metabox__ordered_summary__package_info__item">
            <div class="blpaczka-order-metabox__ordered_summary__package_info__item__title">Dane odbiorcy</div>
            <div class="blpaczka-order-metabox__ordered_summary__package_info__item__data">
                @if (!empty($orderDetails['taker_vat_company']) && '\u{A0}' !== $orderDetails['taker_vat_company'])
                    <div class="blpaczka-order-metabox__ordered_summary__package_info__item__data__description">{{ $orderDetails['taker_vat_company'] }}</div>
                @endif

                <div class="blpaczka-order-metabox__ordered_summary__package_info__item__data__description">{{ $orderDetails['taker_name'] }}</div>
                <div class="blpaczka-order-metabox__ordered_summary__package_info__item__data__description">
                    {{ $orderDetails['taker_street'] }} {{ $orderDetails['taker_taker_house_no'] }}
                    @if ($orderDetails['taker_locum_no'])
                        / {{ $orderDetails['taker_locum_no'] }}
                    @endif
                </div>
                <div class="blpaczka-order-metabox__ordered_summary__package_info__item__data__description">{{ $orderDetails['taker_postal'] }} {{ $orderDetails['taker_city'] }}</div>
                <div class="blpaczka-order-metabox__ordered_summary__package_info__item__data__description">{{ $orderDetails['taker_phone'] }}</div>
                <div class="blpaczka-order-metabox__ordered_summary__package_info__item__data__description">{{ $orderDetails['taker_email'] }}</div>
            </div>
        </div>
    </div>

    <div class="blpaczka-order-metabox__ordered_summary__return_info">
        <template id="blpaczka-html-template-modal-create-return-order-metabox">
            <div class="blpaczka-order-metabox__shipment_form__place_order_modal">
                <div class="blpaczka-order-metabox__shipment_form__place_order_modal__icon">
                    <img src="{!! BLPaczkaHelper::assetUrl('img/blpaczka-loader.gif') !!}" alt=""/>
                </div>
                <div class="blpaczka-order-metabox__shipment_form__place_order_modal__description">
                    Trwa składanie zamówienia...
                </div>
            </div>
        </template>
        <div class="blpaczka-order-metabox__ordered_summary__return_info__title">Etykieta zwrotna</div>
        <div class="blpaczka-order-metabox__ordered_summary__return_info__buttons">
            @if (!empty($shopOrderDto->getBlPaczkaOrderParams()['BLPACZKA_blpaczka_return_order_id']))
                <button type="button"
                        data-blpaczka-order-id="{{ $shopOrderDto->getBlPaczkaOrderParams()['BLPACZKA_blpaczka_return_order_id'] }}"
                        data-waybill-printer-type="A4"
                        class="blpaczka__buttons blpaczka-waybill-download-button">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path fill="currentColor"
                              d="M16.707 7.404c-.189-.188-.448-.283-.707-.283s-.518.095-.707.283L13 9.697V3a1 1 0 0 0-2 0v6.697L8.707 7.404a.997.997 0 0 0-1.414 0a1 1 0 0 0 0 1.414L12 13.5l4.709-4.684a1 1 0 0 0-.002-1.412M20.987 16a1 1 0 0 0-.039-.316l-2-6A1 1 0 0 0 18 9h-.219c-.094.188-.21.368-.367.525L15.932 11h1.348l1.667 5H5.054l1.667-5h1.348L6.586 9.525A2 2 0 0 1 6.219 9H6a1 1 0 0 0-.948.684l-2 6a1 1 0 0 0-.039.316C3 16 3 21 3 21a1 1 0 0 0 1 1h16a1 1 0 0 0 1-1s0-5-.013-5"/>
                    </svg>
                    Pobierz etykietę A4
                </button>

                <button type="button"
                        data-blpaczka-order-id="{{ $shopOrderDto->getBlPaczkaOrderParams()['BLPACZKA_blpaczka_return_order_id'] }}"
                        data-waybill-printer-type="LBL"
                        class="blpaczka__buttons blpaczka-waybill-download-button">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path fill="currentColor"
                              d="M16.707 7.404c-.189-.188-.448-.283-.707-.283s-.518.095-.707.283L13 9.697V3a1 1 0 0 0-2 0v6.697L8.707 7.404a.997.997 0 0 0-1.414 0a1 1 0 0 0 0 1.414L12 13.5l4.709-4.684a1 1 0 0 0-.002-1.412M20.987 16a1 1 0 0 0-.039-.316l-2-6A1 1 0 0 0 18 9h-.219c-.094.188-.21.368-.367.525L15.932 11h1.348l1.667 5H5.054l1.667-5h1.348L6.586 9.525A2 2 0 0 1 6.219 9H6a1 1 0 0 0-.948.684l-2 6a1 1 0 0 0-.039.316C3 16 3 21 3 21a1 1 0 0 0 1 1h16a1 1 0 0 0 1-1s0-5-.013-5"/>
                    </svg>
                    Pobierz etykietę A6 (LBL)
                </button>
            @else
                <button
                        id="blpaczka-generate-return-waybill"
                        data-shop-order-id="{{ $shopOrderDto->getShopOrderId() }}"
                        data-blpaczka-order-id="{{ $shopOrderDto->getBlPaczkaOrderParams()['BLPACZKA_blpaczka_return_order_id'] }}"
                        type="button"
                        class="blpaczka__buttons"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5"><path stroke-linejoin="round" d="M3 13V8h18v5c0 3.771 0 5.657-1.172 6.828S16.771 21 13 21h-2c-3.771 0-5.657 0-6.828-1.172S3 16.771 3 13"/><path d="m3 8l.865-1.923C4.537 4.585 4.872 3.84 5.552 3.42S7.105 3 8.85 3h6.3c1.745 0 2.617 0 3.298.42c.68.42 1.015 1.165 1.687 2.657L21 8m-9 0V3"/><path stroke-linejoin="round" d="M8.5 13.5H14a2 2 0 1 1 0 4h-1m-3-6l-2 2l2 2"/></g></svg>
                    Generuj etykietę zwrotną
                </button>
            @endif

        </div>
    </div>

    <div class="blpaczka-order-metabox__ordered_summary__cancel">
        <div class="blpaczka-order-metabox__ordered_summary__cancel__title">Anulowanie zamówienia</div>
        <div class="blpaczka-order-metabox__ordered_summary__cancel__button">
            <button type="button"
                    data-shop-order-id="{{ $shopOrderDto->getShopOrderId() }}"
                    data-blpaczka-order-id="{{ $shopOrderDto->getBlPaczkaOrderParams()['BLPACZKA_blpaczka_order_id'] }}"
                    class="blpaczka__buttons blpaczka__buttons--red blpaczka-cancel-package-button">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><defs><mask id="SVG8U564Hdz"><g stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path fill="none" stroke-dasharray="62" d="M13.5 3l5.5 5.5v11.5c0 0.55 -0.45 1 -1 1h-12c-0.55 0 -1 -0.45 -1 -1v-16c0 -0.55 0.45 -1 1 -1Z"><animate fill="freeze" attributeName="stroke-dashoffset" dur="0.6s" values="62;0"/></path><path fill="#fff" d="M14 3.5l0 4.5l4.5 0Z" opacity="0"><set fill="freeze" attributeName="opacity" begin="0.6s" to="1"/><animate fill="freeze" attributeName="d" begin="0.6s" dur="0.2s" values="M14 3.5l2.25 2.25l2.25 2.25Z;M14 3.5l0 4.5l4.5 0Z"/></path></g><path d="M18.5 11c4.14 0 7.5 3.36 7.5 7.5c0 4.14 -3.36 7.5 -7.5 7.5c-4.14 0 -7.5 -3.36 -7.5 -7.5c0 -4.14 3.36 -7.5 7.5 -7.5Z" opacity="0"><set fill="freeze" attributeName="opacity" begin="0.8s" to="1"/></path></mask></defs><path fill="currentColor" d="M0 0h24v24H0z" mask="url(#SVG8U564Hdz)"/><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path stroke-dasharray="32" stroke-dashoffset="32" d="M18.5 14c2.48 0 4.5 2.02 4.5 4.5c0 2.48 -2.02 4.5 -4.5 4.5c-2.48 0 -4.5 -2.02 -4.5 -4.5c0 -2.48 2.02 -4.5 4.5 -4.5Z"><animate fill="freeze" attributeName="stroke-dashoffset" begin="0.8s" dur="0.4s" to="0"/></path><path stroke-dasharray="10" stroke-dashoffset="10" d="M16 16l5 5"><animate fill="freeze" attributeName="stroke-dashoffset" begin="1.2s" dur="0.2s" to="0"/></path></g></svg>
                Anuluj
            </button>
        </div>
    </div>

    @if (!empty($waybillTracking) && null !== $waybillTracking->getTracking())
        <div class="blpaczka-order-metabox__ordered_summary__tracking">
            <div class="blpaczka-order-metabox__ordered_summary__tracking__title">Statusy przesyłki:</div>
            <ul class="blpaczka-order-metabox__ordered_summary__tracking__list">
                @foreach($waybillTracking->getTracking() as $trackingItem)
                    <li class="blpaczka-order-metabox__ordered_summary__tracking__list__list-item">
                        <div class="blpaczka-order-metabox__ordered_summary__tracking__list__list-item__timble">
                            <div class="blpaczka-order-metabox__ordered_summary__tracking__list__list-item__timble__top" style="visibility: hidden;"></div>
                            <div class="blpaczka-order-metabox__ordered_summary__tracking__list__list-item__timble__circle"></div>
                            <div class="blpaczka-order-metabox__ordered_summary__tracking__list__list-item__timble__bottom"></div>
                        </div>
                        <div class="blpaczka-order-metabox__ordered_summary__tracking__list__list-item__text">
                            <div class="blpaczka-order-metabox__ordered_summary__tracking__list__list-item__text__date"><i>{{ $trackingItem['TrackingStatus']['event_time'] }}</i></div>
                            <div class="blpaczka-order-metabox__ordered_summary__tracking__list__list-item__text__description">
                                {{ $trackingItem['TrackingStatus']['status_desc'] }}
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

</div>
