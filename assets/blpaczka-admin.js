jQuery(document).ready(function($) {
    
    function togglePickupPointField() {

        var courierSelect = $('[id$="blpaczka_settings_courier"]');
        var additionalField = $('[id$="blpaczka_require_pickup_point"]');

        if (courierSelect.length && additionalField.length) {
            selectedOption = courierSelect.val();
            couriersPudo = blpaczkaData.couriersPudo;
            courierRequirePudo = blpaczkaData.couriersRequirePudo;
            
            additionalField.parent().removeClass('checkbox-readonly')
            
            if (couriersPudo.includes(selectedOption)) {
                additionalField.parent().show();
                if (courierRequirePudo.includes(selectedOption)) {
                    additionalField.prop('checked', true);
                    additionalField.parent().addClass('checkbox-readonly')

                } else {
                    
                    additionalField.prop('checked', false)
                }
            } else {
                additionalField.prop('checked', false)
                additionalField.parent().hide();
            }
        }
    }

    function handleLoading() {
        
        var courierSelect = $('[id$="blpaczka_settings_courier"]');        
        var additionalField = $('[id$="blpaczka_require_pickup_point"]');
        var selectedOption = courierSelect.val();
        var couriersPudo = blpaczkaData.couriersPudo;
        var courierRequirePudo = blpaczkaData.couriersRequirePudo;

        if (couriersPudo.includes(selectedOption) && courierRequirePudo.includes(selectedOption)) {
            additionalField.prop('checked', true);
            additionalField.parent().addClass('checkbox-readonly')
        }

        $('[id$="blpaczka_settings_courier"]').on('change', function() {
            togglePickupPointField();
        });
    }
    
    if (blpaczkaData.isFlexibleShipping) {
        var courierSelect = $('[id$="blpaczka_settings_courier"]');
        var FlexibleShippingForm = courierSelect.closest('table');
        FlexibleShippingForm.on('change', 'input, select', handleLoading);
    } else {
        $(document).on('wc_backbone_modal_loaded', handleLoading);
    }

    const blPaczkaShippingSettings = {
        'init' : () => {
            blPaczkaShippingSettings.initAfterShowModal();
            blPaczkaShippingSettings.initLoadContent();
        },

        'initAfterShowModal' : () => {
            $(document.body).on('wc_backbone_modal_loaded', function(){
                console.log(
                    blPaczkaShippingSettings.getUrlParam('zone_id')
                )
                //blPaczkaShippingSettings.initLoadContent();
            });
        },

        'initLoadContent' : () => {
            if ($('#woocommerce_flat_rate_blpaczka_settings_courier').length) {
                //blPaczkaShippingSettings.showLoader();
            }
        },

        'getUrlParam' : (getParamName) => {
            const urlParams = new URLSearchParams(
                window.location.search
            );

            return urlParams.get(getParamName);
        },

        'showLoader' : () => {
            /* $('#woocommerce_flat_rate_blpaczka_settings_courier').closest('fieldset').block({
                message: null,
                overlayCSS: {
                    background: '#fff',
                    opacity: 0.6
                }
            }); */
        },

        'hideLoader' : () => {
            //$('#woocommerce_flat_rate_blpaczka_settings_courier').closest('fieldset').unblock();
        },
    }

    const blPaczkaPluginSettings = {
        'init' : () => {
            blPaczkaPluginSettings.initChangeMarkupApiPriceType();
            blPaczkaPluginSettings.showFieldsBySelectedMarkupApiPriceType(
                $('#blpaczka_markup_api_price_type').val()
            )
        },

        'initChangeMarkupApiPriceType' : () => {
            const changeMarkupApiPriceTypeEl = $('#blpaczka_markup_api_price_type');

            changeMarkupApiPriceTypeEl.off('change.blpaczkaPluginSettings');
            changeMarkupApiPriceTypeEl.on('change.blpaczkaPluginSettings', function () {
                blPaczkaPluginSettings.showFieldsBySelectedMarkupApiPriceType($(this).val())
            });
        },

        'showFieldsBySelectedMarkupApiPriceType' : (selectedMarkupApiPriceType) => {
            const markupApiPriceTypeValueFieldsEls = $('.blpaczka_markup_api_price_type_value');

            markupApiPriceTypeValueFieldsEls.each(function () {
                $(this).closest('tr').hide();
            });

            if ('disabled' !== selectedMarkupApiPriceType) {
                const markupApiPriceTypeValueFieldClass =
                    'show-if-blpaczka_markup_api_price_type_' + selectedMarkupApiPriceType
                markupApiPriceTypeValueFieldsEls.each(function() {
                   const el = $(this);

                   if (true === el.hasClass(markupApiPriceTypeValueFieldClass)) {
                       el.closest('tr').show();
                   }
                });
            }
        }
    }

    $(document).ready(function() {
        blPaczkaShippingSettings.init();

        if ($('body.woocommerce_page_wc-settings-blpaczka-settings').length > 0) {
            blPaczkaPluginSettings.init();
        }

    });
});