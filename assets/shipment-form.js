(function($) {
    $(document).ready(function () {
        const blpaczkaApiUrl    = blpaczkaPublic['apiUrl'];
        const blpaczkaMapUrl    = blpaczkaPublic['apiUrl'];
        const nonce             = blpaczkaPublic['nonce'];

        const paczkomatyCodes = [
            'paczkomaty',
            'paczkomaty_allegro_smart',
            'paczkomaty_eco',
            'paczkomaty_to_door',
            'inpost_eco',
        ];

        $.ajaxSetup({
            beforeSend: function (xhr) {
                xhr.setRequestHeader('X-WP-Nonce', nonce);
            }
        });

        function isBlockCheckout() {
            return !!document.querySelector('.wc-block-checkout');
        }

        if (true === isBlockCheckout()) {
            const origFetch = window.fetch;
            window.fetch    = async function(...args) {
                const response = await origFetch(...args);
                if (args[0].includes('/wc/store/v1/batch')) {
                    response.clone().json().then(data => {
                        BLPACZKA_addPudoMapToChecked($('#shipping-option'))
                    });
                }
                return response;
            };
        }

        function addPudoPointButton (BLPACZKA_map_address)
        {
            const BLPACZKA_newInputContainer = $('<div>', {
                class: 'custom_shipping_option_input_container'
            });
            const BLPACZKA_modalBtn = $('<button>', {
                text: 'Wybierz punkt',
                class: 'blpaczka-point-modal-btn',
                type: 'button'
            });

            if (!isBlockCheckout()) {
                $('input.shipping_method:checked')
                    .closest('li')
                    .append(BLPACZKA_newInputContainer.append(BLPACZKA_modalBtn))
            } else {
                $('#shipping-option')
                    .find('input.wc-block-components-radio-control__input:checked')
                    .closest('.wc-block-components-radio-control__option')
                    .append(BLPACZKA_newInputContainer.append(BLPACZKA_modalBtn));
            }

            BLPACZKA_modalBtn.off('click.blpaczka')
            BLPACZKA_modalBtn.on('click.blpaczka', function (e) {
                e.preventDefault();

                const BLPACZKA_modal = ` 
                                        <div id="blpaczka-point-checkout-modal">
                                            <div class="blpaczka-point-modal-content">
                                                <span class="blpaczka-point-modal-close">&times;</span>
                                                <iframe src="${BLPACZKA_map_address}" width="100%" height="100%" style="border: none; overflow: hidden;"></iframe> 
                                            </div>
                                        </div>
                                    `;

                $(BLPACZKA_newInputContainer).append(BLPACZKA_modal);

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

        function BLPACZKA_waitForElement(selector) {
            return new Promise((resolve) => {
                function BLPACZKA_checkForElement() {
                    const element = document.querySelector(selector);
                    if (element) {
                        resolve(element);
                        return true;
                    }
                    return false;
                }

                if (BLPACZKA_checkForElement()) return;
                const observer = new MutationObserver(() => {
                    if (BLPACZKA_checkForElement()) {
                        observer.disconnect();
                    }
                });
                observer.observe(document.body, {
                    childList   : true,
                    subtree     : true
                });
            });
        }

        function BLPACZKA_setPudoPoint(val, container) {
            if (container instanceof jQuery) {
                container = container[0];
            }

            if (typeof container !== 'undefined' && container && container.tagName === 'INPUT') {
                const setInputValue = Object.getOwnPropertyDescriptor(window.HTMLInputElement.prototype, "value").set;

                setInputValue.call(container, val);
                container.dispatchEvent(new Event('change', { bubbles: true }));

            }
        }

        function BLPACZKA_addPudoMapToChecked(element) {
            $('.custom_shipping_option_input_container')?.remove();

            const checkedOption         = $(element).find('.wc-block-components-radio-control__option');
            const checkedOptionInputEl  = $(checkedOption).find('input:checked');

            if (0 === checkedOptionInputEl.length) {
                return;
            }

            const checkedOptionId   = checkedOptionInputEl.attr('id');
            const instanceId        = checkedOptionId.substring(checkedOptionId.lastIndexOf(':') + 1);
            const instanceName      = checkedOptionId.substring(checkedOptionId.lastIndexOf('-') + 1, checkedOptionId.lastIndexOf(':'));
            const postalCode        = $('#shipping-postcode')?.val()?.replace('-', '');

            if (postalCode === undefined || postalCode === '' || postalCode.length < 5) {
                const BLPACZKA_newInputContainer = $('<div>', {
                    class: 'custom_shipping_option_input_container'
                });

                const message = $('<div>', {
                    class   : 'custom_shipping_option_message',
                    text    : 'Żeby wyświetlić opcje nadania paczki, podaj dane dostawy'
                });

                $(BLPACZKA_newInputContainer).append(message);
                $(checkedOptionInputEl).closest('.wc-block-components-radio-control__option').append(BLPACZKA_newInputContainer);
            } else {
                $.ajaxSetup({
                    beforeSend: function(xhr) {
                        xhr.setRequestHeader('X-WP-Nonce', window.wpApiSettings.nonce);
                    }
                });


                $.get(
                    window.wpApiSettings.root + 'blpaczka/check-instance-pudo-map',
                    {instanceId: instanceId, instanceName: instanceName}
                )
                    .done(function (response) {
                        BLPACZKA_setPudoPoint('', document.getElementById('blpaczka-point'))
                        if (response !== false) {
                            const courierCode           = getCourierCode(response['courier']);
                            const shipmentRequired      = response['show_pudo'];
                            const BLPACZKA_map_address = blpaczkaMapUrl + '/pudo-map?api_type=' + courierCode + '&postalCode=' + postalCode;

                            window.addEventListener('message', function (event) {

                                if (getDomain(event.origin) !== getDomain(blpaczkaApiUrl)) return;

                                if (event.data.type === 'SELECT_CHANGE') {

                                    let point = event.data.value;

                                    if (point) {
                                        if ($('#custom_shipping_option_input').length) {
                                            $('#custom_shipping_option_input').val(point.name);
                                        } else {
                                            const newInput = $('<input>', {
                                                type: 'text',
                                                id: 'custom_shipping_option_input',
                                                name: 'custom_shipping_option_input',
                                                hidden: 'hidden',
                                                value: point.name
                                            });
                                        }

                                        if ($('.blpaczka-chosen-point-info').length) {
                                            $('.blpaczka-chosen-point-info').remove();
                                        }

                                        const BLPACZKA_chosenPointInfo = $('<span>', {
                                            html: event.data.value.pointData,
                                            class: 'blpaczka-chosen-point-info'
                                        });

                                        BLPACZKA_setPudoPoint(point.name, document.getElementById('blpaczka-point'))
                                        $('#blpaczka-point-checkout-modal').hide();

                                        const BLPACZKA_modalBtn             = $('.blpaczka-point-modal-btn');
                                        const BLPACZKA_newInputContainer    = $('.custom_shipping_option_input_container')

                                        BLPACZKA_modalBtn.text('Zmień punkt');
                                        $(BLPACZKA_newInputContainer).append(BLPACZKA_chosenPointInfo);
                                        $(BLPACZKA_newInputContainer).append($('#custom_shipping_option_input'));

                                        $('.wc-block-components-notice-banner').hide()
                                    }
                                }
                            });

                            if (blpaczkaPublic.BLPACZKA_PUDO_REQUIRED.includes(courierCode)
                                || shipmentRequired
                            ) {
                                addPudoPointButton(BLPACZKA_map_address);
                            }


                        }
                    }
                )
            }
        }

        BLPACZKA_waitForElement('.wc-block-checkout__shipping-fields').then((element) => {
            BLPACZKA_waitForElement('.wc-block-components-shipping-rates-control').then((element) => {
                let filteredElements = $(element).filter(function () {
                    return $(this).parents('.wp-block-woocommerce-cart-order-summary-shipping-block').length === 0;
                });
                if (filteredElements.length === 1) {
                    BLPACZKA_addPudoMapToChecked(element);
                    $(element).on('change', '.wc-block-components-radio-control__input', function () {
                        BLPACZKA_addPudoMapToChecked(element);
                    });
                    $('#shipping-postcode').on('input', function () {
                        BLPACZKA_addPudoMapToChecked(element);
                    });
                }
            });
        });

        if (!isBlockCheckout()) {

            $(document.body).on('updated_checkout', function () {
                const chosenShippingMethodEl    = $('input.shipping_method:checked');
                const checkedOptionId           = chosenShippingMethodEl.val();
                const instanceId                = checkedOptionId.substring(checkedOptionId.lastIndexOf(':') + 1);
                const instanceName              = checkedOptionId.substring(checkedOptionId.lastIndexOf('-') + 1, checkedOptionId.lastIndexOf(':'));
                const postalCode                = $('#shipping_postcode')?.val()?.replace('-', '');

                $.get(
                    window.wpApiSettings.root + 'blpaczka/check-instance-pudo-map',
                    {instanceId: instanceId, instanceName: instanceName}
                )
                    .done(function (response) {
                            BLPACZKA_setPudoPoint('', document.getElementById('blpaczka-point'))
                            if (response !== false) {
                                const courierCode           = getCourierCode(response['courier']);
                                const shipmentRequired      = response['show_pudo'];
                                const BLPACZKA_map_address = blpaczkaMapUrl + '/pudo-map?api_type=' + courierCode + '&postalCode=' + postalCode;

                                window.addEventListener('message', function (event) {

                                    if (getDomain(event.origin) !== getDomain(blpaczkaApiUrl)) return;

                                    if (event.data.type === 'SELECT_CHANGE') {

                                        let point = event.data.value;

                                        if (point) {
                                            if ($('#custom_shipping_option_input').length) {
                                                $('#custom_shipping_option_input').val(point.name);
                                            } else {
                                                const newInput = $('<input>', {
                                                    type: 'text',
                                                    id: 'custom_shipping_option_input',
                                                    name: 'custom_shipping_option_input',
                                                    hidden: 'hidden',
                                                    value: point.name
                                                });
                                            }

                                            if ($('.blpaczka-chosen-point-info').length) {
                                                $('.blpaczka-chosen-point-info').remove();
                                            }

                                            const BLPACZKA_chosenPointInfo = $('<span>', {
                                                html: event.data.value.pointData,
                                                class: 'blpaczka-chosen-point-info'
                                            });

                                            BLPACZKA_setPudoPoint(point.name, document.getElementById('blpaczka-point'))
                                            $('#blpaczka-point-checkout-modal').hide();

                                            const BLPACZKA_modalBtn             = $('.blpaczka-point-modal-btn');
                                            const BLPACZKA_newInputContainer    = $('.custom_shipping_option_input_container')

                                            BLPACZKA_modalBtn.text('Zmień punkt');
                                            $(BLPACZKA_newInputContainer).append(BLPACZKA_chosenPointInfo);
                                            $(BLPACZKA_newInputContainer).append($('#custom_shipping_option_input'));

                                            $('.wc-block-components-notice-banner').hide()
                                        }
                                    }
                                });

                                if (blpaczkaPublic.BLPACZKA_PUDO_REQUIRED.includes(courierCode)
                                    || shipmentRequired
                                ) {
                                    addPudoPointButton(BLPACZKA_map_address);
                                }


                            }
                        }
                    )

            });

            $(document).on('click', '.blpaczka-point-modal-btn', function (e) {
                e.preventDefault();
                if ($('#blpaczka-point-checkout-modal').length === 0) {
                    document.getElementById('blpaczka-point').value = '';
                    const postalCodeSelector    = $('#ship-to-different-address-checkbox').is(':checked') && $('#shipping_postcode').length > 0 ? $('#shipping_postcode') : $('#billing_postcode');
                    const postalCode            = postalCodeSelector.val().replace('-', '');
                    const courierCode           = getCourierCode($('.blpaczka-selected-courier-code').val());

                    const BLPACZKA_map_address  = blpaczkaApiUrl + '/pudo-map?api_type=' + courierCode + '&postalCode=' + postalCode;
                    const BLPACZKA_modal        = ` 
                                        <div id="blpaczka-point-checkout-modal">
                                            <div class="blpaczka-point-modal-content">
                                                <span class="blpaczka-point-modal-close">&times;</span>
                                                <iframe class="blpaczka-point-iframe" src="${BLPACZKA_map_address}" width="100%" height="100%""></iframe> 
                                            </div>
                                        </div>
                                    `;

                    $(BLPACZKA_modal).appendTo('body');

                    window.addEventListener("message", function (event) {
                        if (getDomain(event.origin) === getDomain(blpaczkaApiUrl) && event.data.type === "SELECT_CHANGE" && event.data.value.name.length > 0) {
                            $("#blpaczka-point").val(event.data.value.name).trigger('change');

                            if ($('.blpaczka-chosen-point-info').length) {
                                $('.blpaczka-chosen-point-info').remove();
                            }

                            const BLPACZKA_chosenPointInfo = $('<span>', {
                                html: event.data.value.pointData,
                                class: 'blpaczka-chosen-point-info'
                            });

                            $('#blpaczka-point-checkout-modal').hide();
                            $('.blpaczka-point-modal-btn').text('Zmień punkt');
                            $('.blpaczka-point-modal-btn').after(BLPACZKA_chosenPointInfo);
                        }
                    });

                }
                $('#blpaczka-point-checkout-modal').css('display', 'flex');
                $('.blpaczka-point-modal-close').on('click', function () {
                    $('#blpaczka-point-checkout-modal').hide();
                });
            });
        }

        function getDomain(url) {
            const hostname  = new URL(url).hostname;
            const parts     = hostname.split('.');
            return parts.slice(-2).join('.');
        }

        function getCourierCode(courierCode) {
            if (paczkomatyCodes.includes(courierCode)) {
                courierCode = 'paczkomaty';
            }

            return courierCode;
        }
    });
})(jQuery);