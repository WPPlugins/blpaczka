(function($) {

    let blockCheckoutChosenShippingMethod   = {
        rate_id: null,
        method_id: null,
        instance_id: null,
        postcode: null
    };
    const blpaczkaApiUrl                    = blpaczkaPublic['apiUrl'];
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
                                                <iframe width="100%" height="100%" style="border: none; overflow: hidden;"></iframe> 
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

                const currentMethod = selectedRate;

                if (currentMethod.rate_id !== blockCheckoutChosenShippingMethod.rate_id) {
                    blockCheckoutChosenShippingMethod = currentMethod;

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
                    BLPaczkaShipmentForm.initPudoContainer(
                        $('input[value="' +
                            blockCheckoutChosenShippingMethod.method_id + ':' +
                            blockCheckoutChosenShippingMethod.instance_id +
                            '"]')
                            .closest('.wc-block-components-radio-control__option')
                            .find('.wc-block-components-radio-control__option-layout'),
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
                const chosenShippingMethodEl    = $('input[name^="shipping_method"]:checked');

                if (chosenShippingMethodEl.length > 0) {
                    const chosenShippingMethod      = chosenShippingMethodEl.val();
                    const chosenShippingMethodArr   = chosenShippingMethod.split(':');

                    const shippingMethodsContainerEl    = $('#shipping_method');
                    const currentShippingMethod         = {
                        rate_id: chosenShippingMethod,
                        method_id: chosenShippingMethodArr[0],
                        instance_id: chosenShippingMethodArr[1],
                        postcode: $('#billing_postcode').val()
                    }

                    if (
                        currentShippingMethod.rate_id !== blockCheckoutChosenShippingMethod.rate_id ||
                        currentShippingMethod.postcode !== blockCheckoutChosenShippingMethod.postcode
                    ) {
                        blockCheckoutChosenShippingMethod = currentShippingMethod;

                        BLPaczkaShipmentForm.deletePudoContainer();

                        BLPaczkaShipmentForm.showLoaderForElement(shippingMethodsContainerEl);
                        BLPaczkaShipmentForm.getChosenShippingMethodInfo(
                            chosenShippingMethodArr[1],
                            chosenShippingMethodArr[0]
                        ).then((chosenShippingMethodInfo) => {
                            if (true === chosenShippingMethodInfo.show_pudo) {
                                BLPaczkaShipmentForm.initPudoContainer(
                                    chosenShippingMethodEl.closest('li'),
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

        'getChosenShippingMethodInfo' : (instanceId, instanceName) => {
            return new Promise((resolve) => {
                $.get(window.wpApiSettings.root + 'blpaczka/check-instance-pudo-map', {
                    instanceId: instanceId,
                    instanceName: instanceName
                }).success(response => resolve(response));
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

            const postalCode = true === BLPaczkaShipmentForm.isBlockCheckout() ?
                $('#shipping-postcode')?.val()?.replace('-', '') :
                $('#billing_postcode')?.val()?.replace('-', '');

            if (postalCode === undefined || postalCode === '' || postalCode.length < 5) {
                const message = $('<div>', {
                    class   : 'custom_shipping_option_message',
                    text    : 'Żeby wyświetlić opcje nadania paczki, podaj dane dostawy'
                });

                $('<div id="'+blpaczkaPudoContainerId+'" class="custom_shipping_option_input_container">'+
                    message[0].outerHTML
                    + '</div>').appendTo(chosenShippingMethodContainer);
            } else {
                const selectedCountry       = $('#shipping-country').val();
                let BLPACZKA_map_address    = blpaczkaMapUrl + '/pudo-map?api_type=' + courierCode + '&postalCode=' + postalCode;

                if ('PL' !== selectedCountry) {
                    BLPACZKA_map_address += '&country=' + selectedCountry;
                }

                const BLPACZKA_modalBtn     = $('<button>', {
                    text: 'Wybierz punkt',
                    class: 'blpaczka-point-modal-btn',
                    type: 'button'
                });

                const modalEl = $('#blpaczka-point-checkout-modal');
                modalEl.find('iframe').attr('src', BLPACZKA_map_address);

                const blPaczkaPointEl           = $('#blpaczka-point');
                const currentSelectedRate       = true === BLPaczkaShipmentForm.isBlockCheckout() ?
                    $('#shipping-option').find('input:checked').val() :
                    $('input[name^="shipping_method"]:checked').val();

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
                if (BLPaczkaShipmentForm.getDomain(event.origin) !== BLPaczkaShipmentForm.getDomain(blpaczkaApiUrl)) {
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
                            $('#shipping-option').find('input:checked').val()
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

        'getDomain' : (url) => {
            const hostname  = new URL(url).hostname;
            const parts     = hostname.split('.');

            return parts.slice(-2).join('.');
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