(function($) {

    let blockCheckoutChosenShippingMethod   = {
        rate_id: null,
        method_id: null,
        instance_id: null,
        postcode: null,
        country: null
    };
    const blpaczkaMapUrl                    = blpaczkaPublic['apiUrl'];
    const nonce                             = blpaczkaPublic['nonce'];
    const blpaczkaPudoContainerId           = 'blpaczka_pudo_container'
    const paczkomatyCodes                   = [
        'paczkomaty',
        'paczkomaty_allegro_smart',
        'paczkomaty_eco',
        'paczkomaty_to_door',
        'inpost_eco',
    ];

    const BLPaczkaShipmentForm = {
        'init' : () => {
            BLPaczkaShipmentForm.initModal();
            BLPaczkaShipmentForm.initAjaxHeader();

            if (true === BLPaczkaShipmentForm.isBlockCheckout()) {
                BLPaczkaShipmentForm.initBlockCheckout();
            } else {
                BLPaczkaShipmentForm.initShortcodeCheckout();
            }
        },

        'initAjaxHeader' : () => {
            $.ajaxSetup({
                beforeSend: function (xhr) {
                    xhr.setRequestHeader('X-WP-Nonce', nonce);
                }
            });
        },

        'initModal' : () => {
            const modalHtmlContent = `<div id="blpaczka-point-checkout-modal">
                                            <div class="blpaczka-point-modal-content">
                                                <span class="blpaczka-point-modal-close">&times;</span>
                                                <iframe class="blpaczka-point-iframe"></iframe>
                                            </div>
                                        </div>`;
            $('body').prepend(modalHtmlContent);
            BLPaczkaShipmentForm.initModalMapEvent();
        },

        'isBlockCheckout' : () => {
            return null !== document.querySelector('.wc-block-checkout');
        },

        'initBlockCheckout' : () => {
            BLPaczkaShipmentForm.blockCheckoutInitChangeShippingMethod();
        },

        'blockCheckoutInitChangeShippingMethod' : async () => {
            window.wp.data.subscribe(() => {
                const store = window.wp.data.select('wc/store/cart');
                if (undefined === typeof store) {
                    return;
                }

                const packages = store.getShippingRates();
                if (!packages || !packages.length) {
                    return;
                }

                const selectedRate = packages
                    .flatMap(pkg => pkg.shipping_rates)
                    .find(rate => rate.selected);

                if (!selectedRate) {
                    return;
                }

                const address       = BLPaczkaShipmentForm.getShippingAddress();
                const currentMethod = {
                    ...selectedRate,
                    postcode: address.postcode,
                    country: address.country
                };

                if (
                    currentMethod.rate_id !== blockCheckoutChosenShippingMethod.rate_id ||
                    currentMethod.postcode !== blockCheckoutChosenShippingMethod.postcode ||
                    currentMethod.country !== blockCheckoutChosenShippingMethod.country
                ) {
                    blockCheckoutChosenShippingMethod = currentMethod;

                    BLPaczkaShipmentForm.clearPudoPoint();
                    BLPaczkaShipmentForm.deletePudoContainer();
                    BLPaczkaShipmentForm.blockCheckoutInitActionsForChosenShippingMethod();
                }
            });

            const origFetch = window.fetch;
            window.fetch    = async function(...args) {
                const response = await origFetch(...args);
                if (args[0].includes('/wc/store/v1/batch')) {
                    response.clone().json().then(() => {
                        BLPaczkaShipmentForm.blockCheckoutInitActionsForChosenShippingMethod();
                    });
                }

                return response;
            };
        },

        'blockCheckoutInitActionsForChosenShippingMethod' : () => {
            const shippingMethodsContainerEl    = $('#shipping-option')
                .find('.wc-block-components-checkout-step__content');

            BLPaczkaShipmentForm.showLoaderForElement(shippingMethodsContainerEl);

            BLPaczkaShipmentForm.getChosenShippingMethodInfo(
                blockCheckoutChosenShippingMethod.instance_id,
                blockCheckoutChosenShippingMethod.method_id
            ).then((chosenShippingMethodInfo) => {
                if (true === chosenShippingMethodInfo.show_pudo) {
                    let rateLayoutEl = $('input[value="' +
                        blockCheckoutChosenShippingMethod.method_id + ':' +
                        blockCheckoutChosenShippingMethod.instance_id +
                        '"]')
                        .closest('.wc-block-components-radio-control__option')
                        .find('.wc-block-components-radio-control__option-layout');

                    // A single available rate is rendered without a radio (e.g. one InPost International rate
                    // for a foreign country): the layout is a direct child of the package element.
                    if (0 === rateLayoutEl.length) {
                        rateLayoutEl = $('#shipping-option')
                            .find('.wc-block-components-shipping-rates-control__package')
                            .children('.wc-block-components-radio-control__option-layout')
                            .first();
                    }

                    BLPaczkaShipmentForm.initPudoContainer(
                        rateLayoutEl,
                        BLPaczkaShipmentForm.getCourierCode(chosenShippingMethodInfo.courier)
                    );
                }

                BLPaczkaShipmentForm.hideLoaderForElement(shippingMethodsContainerEl);
            });
        },

        'showLoaderForElement' : (element) => {
            element.block({
                message: null,
                overlayCSS: {
                    background: '#fff',
                    opacity: 0.6
                }
            })
        },

        'hideLoaderForElement' : (element) => {
            element.unblock();
        },

        'initShortcodeCheckout' : () => {
            const postcodeEl = $('#billing_postcode');
            postcodeEl.off('change.blpaczka');
            postcodeEl.on('change.blpaczka', function () {
                $('body').trigger('update_checkout');
            });

            $(document.body).on('updated_checkout', async function () {
                const chosenShippingMethodEl    = BLPaczkaShipmentForm.getClassicChosenShippingMethodEl();

                if (chosenShippingMethodEl.length > 0) {
                    const chosenShippingMethod      = chosenShippingMethodEl.val();
                    const chosenShippingMethodArr   = chosenShippingMethod.split(':');

                    const shippingMethodsContainerEl    = $('#shipping_method');
                    const currentShippingMethod         = {
                        rate_id: chosenShippingMethod,
                        method_id: chosenShippingMethodArr[0],
                        instance_id: chosenShippingMethodArr[1],
                        postcode: BLPaczkaShipmentForm.getShippingAddress().postcode,
                        country: BLPaczkaShipmentForm.getShippingAddress().country
                    }

                    if (
                        currentShippingMethod.rate_id !== blockCheckoutChosenShippingMethod.rate_id ||
                        currentShippingMethod.postcode !== blockCheckoutChosenShippingMethod.postcode ||
                        currentShippingMethod.country !== blockCheckoutChosenShippingMethod.country
                    ) {
                        blockCheckoutChosenShippingMethod = currentShippingMethod;

                        BLPaczkaShipmentForm.clearPudoPoint();
                        BLPaczkaShipmentForm.deletePudoContainer();

                        BLPaczkaShipmentForm.showLoaderForElement(shippingMethodsContainerEl);
                        BLPaczkaShipmentForm.getChosenShippingMethodInfo(
                            chosenShippingMethodArr[1],
                            chosenShippingMethodArr[0]
                        ).then((chosenShippingMethodInfo) => {
                            if (true === chosenShippingMethodInfo.show_pudo) {
                                BLPaczkaShipmentForm.initPudoContainer(
                                    BLPaczkaShipmentForm.getClassicRateContainer(chosenShippingMethodEl),
                                    BLPaczkaShipmentForm.getCourierCode(chosenShippingMethodInfo.courier)
                                );
                            }

                            BLPaczkaShipmentForm.hideLoaderForElement(shippingMethodsContainerEl);
                        });
                    }
                }

                BLPaczkaCheckoutForm.initRecalculateShippingRatesAfterChangePaymentMethod();
            });
        },

        // Countries whose postal codes have 4 digits; the rest of the supported countries use at least 5 characters.
        'shortPostalCodeCountries' : ['AT', 'BE', 'BG', 'DK', 'HU', 'LU', 'SI', 'LV'],

        // Country and postal code of the address the order is shipped to (the one WooCommerce uses for rates).
        'getShippingAddress' : () => {
            let country  = '';
            let postcode = '';

            if (true === BLPaczkaShipmentForm.isBlockCheckout()) {
                const customerData = window.wp?.data?.select?.('wc/store/cart')?.getCustomerData?.();
                const address      = customerData?.shippingAddress;

                country  = address?.country || $('#shipping-country').val() || '';
                postcode = address?.postcode || $('#shipping-postcode').val() || '';
            } else {
                const shipToDifferent = $('#ship-to-different-address-checkbox').is(':checked');
                const prefix          = shipToDifferent ? '#shipping_' : '#billing_';

                country  = $(prefix + 'country').val() || '';
                postcode = $(prefix + 'postcode').val() || '';
            }

            return {
                country: String(country).toUpperCase() || 'PL',
                // Whitespace is dropped because the map rejects codes with spaces (e.g. "110 00");
                // the first dash is dropped as before ("00-001" -> "00001").
                postcode: String(postcode).replace(/\s+/g, '').replace('-', '')
            };
        },

        'isPostalCodeComplete' : (postcode, country) => {
            const minLength = BLPaczkaShipmentForm.shortPostalCodeCountries.includes(country) ? 4 : 5;

            return typeof postcode === 'string' && postcode.length >= minLength;
        },

        'getChosenShippingMethodInfo' : (instanceId, instanceName) => {
            return new Promise((resolve) => {
                $.get(window.wpApiSettings.root + 'blpaczka/check-instance-pudo-map', {
                    instanceId: instanceId,
                    instanceName: instanceName
                }).done(response => resolve(response));
            });
        },

        'getCourierCode' : (courierCode) => {
            if (paczkomatyCodes.includes(courierCode)) {
                courierCode = 'paczkomaty';
            }

            return courierCode;
        },

        'initPudoContainer' : (chosenShippingMethodContainer, courierCode) => {
            if (1 === $('#' + blpaczkaPudoContainerId).length) {
                return;
            }

            const shippingAddress   = BLPaczkaShipmentForm.getShippingAddress();
            const selectedCountry   = shippingAddress.country;
            const postalCode        = shippingAddress.postcode;

            if (!BLPaczkaShipmentForm.isPostalCodeComplete(postalCode, selectedCountry)) {
                const message = $('<div>', {
                    class   : 'custom_shipping_option_message',
                    text    : 'Żeby wyświetlić opcje nadania paczki, podaj dane dostawy'
                });

                $('<div id="'+blpaczkaPudoContainerId+'" class="custom_shipping_option_input_container">'+
                    message[0].outerHTML
                    + '</div>').appendTo(chosenShippingMethodContainer);
            } else {
                let BLPACZKA_map_address    = blpaczkaMapUrl + '/pudo-map?api_type=' + courierCode +
                    '&postalCode=' + encodeURIComponent(postalCode);

                if ('PL' !== selectedCountry) {
                    BLPACZKA_map_address += '&country=' + encodeURIComponent(selectedCountry);
                }

                const BLPACZKA_modalBtn     = $('<button>', {
                    text: 'Wybierz punkt',
                    class: 'blpaczka-point-modal-btn',
                    type: 'button'
                });

                // The map is loaded only when the modal is opened (see click handler below). Loading it into
                // a hidden (display: none) iframe makes Leaflet measure a 0x0 container and render tiles
                // in a fragment of the map after the shipping method changes.
                const modalEl = $('#blpaczka-point-checkout-modal');
                modalEl.data('map-src', BLPACZKA_map_address);

                const blPaczkaPointEl           = $('#blpaczka-point');
                const currentSelectedRate       = BLPaczkaShipmentForm.getSelectedRateId();

                $('<div id="'+blpaczkaPudoContainerId+'" class="custom_shipping_option_input_container"></div>')
                    .appendTo(chosenShippingMethodContainer);

                $('#' + blpaczkaPudoContainerId).html(
                    blPaczkaPointEl.attr('data-selected-rate-id') === currentSelectedRate &&
                    'undefined' !== typeof blPaczkaPointEl.attr('data-html-point-info') ?
                        JSON.parse(blPaczkaPointEl.attr('data-html-point-info')).html :
                        BLPACZKA_modalBtn[0].outerHTML
                );

                const BLPaczkaPudoBtnEl = chosenShippingMethodContainer.find('.blpaczka-point-modal-btn');
                BLPaczkaPudoBtnEl.off('click.blpaczka')
                BLPaczkaPudoBtnEl.on('click.blpaczka', function (e) {
                    e.preventDefault();

                    const blPaczkaModalEl = $('#blpaczka-point-checkout-modal');
                    if (1 === blPaczkaModalEl.length) {
                        blPaczkaModalEl.css('display', 'flex');

                        const mapIframeEl = blPaczkaModalEl.find('iframe');
                        // Remember whether the map finished loading while the modal was visible. A map that
                        // loaded in the hidden iframe (modal closed before the load finished) has a 0x0
                        // container and renders no markers, so it has to be loaded again on the next open.
                        mapIframeEl.off('load.blpaczka').on('load.blpaczka', function () {
                            mapIframeEl.data('loaded-visible', blPaczkaModalEl.is(':visible'));
                        });

                        if (
                            mapIframeEl.attr('src') !== blPaczkaModalEl.data('map-src') ||
                            false === mapIframeEl.data('loaded-visible')
                        ) {
                            mapIframeEl.removeData('loaded-visible');
                            mapIframeEl.attr('src', blPaczkaModalEl.data('map-src'));
                        }

                        const blPaczkaButtonCloseEl = $('.blpaczka-point-modal-close');
                        blPaczkaButtonCloseEl.off('click.blpaczka');
                        blPaczkaButtonCloseEl.on('click.blpaczka', function () {
                            blPaczkaModalEl.hide();
                        });
                    }
                });
            }
        },

        'initModalMapEvent' : () => {
            window.addEventListener('message', function (event) {
                // Accept messages only from our own map iframe. Its origin is not compared with the API URL:
                // the map host may redirect to another domain (e.g. sandbox.blpaczka.com -> sandbox.basecourier.com).
                const mapIframe = $('#blpaczka-point-checkout-modal iframe')[0];

                if (!mapIframe || event.source !== mapIframe.contentWindow) {
                    return;
                }

                if (event.data.type === 'SELECT_CHANGE') {
                    let point = event.data.value;

                    if (point) {
                        let customShippingOptionInputEl     = $('#custom_shipping_option_input');
                        const blpaczkaChosenPointInfo       = $('.blpaczka-chosen-point-info');
                        const BLPACZKA_modalBtn             = $('.blpaczka-point-modal-btn');
                        const BLPACZKA_newInputContainer    = $('.custom_shipping_option_input_container');

                        if (1 === customShippingOptionInputEl.length) {
                            customShippingOptionInputEl.remove();
                        }

                        $(BLPACZKA_newInputContainer).append(
                            $('<input>', {
                                type: 'text',
                                id: 'custom_shipping_option_input',
                                name: 'custom_shipping_option_input',
                                hidden: 'hidden',
                                value: point.name
                            })
                        );

                        $('#custom_shipping_option_input').val(point.name);

                        if (blpaczkaChosenPointInfo.length) {
                            blpaczkaChosenPointInfo.remove();
                        }

                        const BLPACZKA_chosenPointInfo = $('<span>', {
                            html: event.data.value.pointData,
                            class: 'blpaczka-chosen-point-info'
                        });

                        // The context goes first: the server rejects a point chosen for another rate/country/postcode.
                        BLPaczkaShipmentForm.setPudoPoint(
                            BLPaczkaShipmentForm.getPointContext(),
                            document.getElementById('blpaczka-point-context')
                        );
                        BLPaczkaShipmentForm.setPudoPoint(
                            point.name,
                            document.getElementById('blpaczka-point')
                        );

                        $('#blpaczka-point-checkout-modal').hide();

                        BLPACZKA_modalBtn.text('Zmień punkt');
                        $(BLPACZKA_newInputContainer).append(BLPACZKA_chosenPointInfo);

                        const blPaczkaPointEl = $('#blpaczka-point');
                        blPaczkaPointEl.attr(
                            'data-selected-rate-id',
                            BLPaczkaShipmentForm.getSelectedRateId()
                        )
                        blPaczkaPointEl.attr('data-html-point-info', JSON.stringify({
                            html: $('#' + blpaczkaPudoContainerId)[0].innerHTML
                        }));

                        $('.wc-block-components-notice-banner').hide();
                    }
                }
            });
        },

        'setPudoPoint' : (val, container) => {
            if (container instanceof jQuery) {
                container = container[0];
            }

            if (typeof container !== 'undefined' && container && container.tagName === 'INPUT') {
                const setInputValue = Object.getOwnPropertyDescriptor(window.HTMLInputElement.prototype, "value").set;

                setInputValue.call(container, val);
                container.dispatchEvent(new Event('change', { bubbles: true }));

            }
        },

        // What the chosen point is valid for; sent with the order and compared by the server (src/pickup-point.php).
        'getPointContext' : () => {
            const address = BLPaczkaShipmentForm.getShippingAddress();

            return [BLPaczkaShipmentForm.getSelectedRateId() || '', address.country, address.postcode].join('|');
        },

        // Rate id of the checked shipping method (block and classic checkout use different markup).
        'getSelectedRateId' : () => {
            return true === BLPaczkaShipmentForm.isBlockCheckout() ?
                ($('#shipping-option').find('input:checked').val() || blockCheckoutChosenShippingMethod.rate_id) :
                BLPaczkaShipmentForm.getClassicChosenShippingMethodEl().val();
        },

        // Classic checkout: the checked radio, or the hidden input WooCommerce renders instead of radios
        // when only one rate is available (e.g. a single InPost International rate for a foreign country).
        'getClassicChosenShippingMethodEl' : () => {
            const checkedEl = $('input[name^="shipping_method"]:checked');

            return checkedEl.length ? checkedEl : $('input[type="hidden"][name^="shipping_method"]').first();
        },

        // A single rate has no <li>: attach the map button next to its (hidden) input.
        'getClassicRateContainer' : (chosenShippingMethodEl) => {
            const itemEl = chosenShippingMethodEl.closest('li');

            return itemEl.length ? itemEl : chosenShippingMethodEl.parent();
        },

        // The selected point belongs to the previous rate/country/postcode - the customer has to choose again.
        'clearPudoPoint' : () => {
            const blPaczkaPointEl = $('#blpaczka-point');

            if (blPaczkaPointEl.length && '' !== blPaczkaPointEl.val()) {
                BLPaczkaShipmentForm.setPudoPoint('', blPaczkaPointEl[0]);
            }

            const blPaczkaContextEl = $('#blpaczka-point-context');
            if (blPaczkaContextEl.length && '' !== blPaczkaContextEl.val()) {
                BLPaczkaShipmentForm.setPudoPoint('', blPaczkaContextEl[0]);
            }

            blPaczkaPointEl.removeAttr('data-selected-rate-id').removeAttr('data-html-point-info');
            $('#custom_shipping_option_input').remove();

            // The map keeps its own "selected point" state; with an unchanged map URL it would not be reloaded
            // and would still show the cleared point, so force a reload on the next open.
            $('#blpaczka-point-checkout-modal iframe').removeAttr('src').removeData('loaded-visible');
        },

        'deletePudoContainer' : () => {
            $('#' + blpaczkaPudoContainerId).remove();
        }
    }

    const BLPaczkaCheckoutForm = {
        'init' : () => {
            BLPaczkaCheckoutForm.initRecalculateShippingRatesAfterChangePaymentMethod();
        },

        'initRecalculateShippingRatesAfterChangePaymentMethod' : () => {
            if (false === BLPaczkaShipmentForm.isBlockCheckout()) {
                const paymentMethodEl = $('input[name="payment_method"]');

                paymentMethodEl.off('change.blpaczkaCheckoutForm');
                paymentMethodEl.on('change.blpaczkaCheckoutForm', function () {
                    $('body').trigger('update_checkout', {
                        update_shipping_method: true
                    });
                });
            }
        }
    }

    $(document).ready(function () {
        BLPaczkaCheckoutForm.init();
        BLPaczkaShipmentForm.init();
    });
})(jQuery);