import {BLPaczkaShipmentOrderMetaBox} from "../shipment-order-metabox.js";
import BlpaczkaRestApi from "../../../blpaczka-rest-api.js";
import {TemplateRenderer} from "../../../components/template-renderer.js";
import {PriceFormatter} from "../../../components/price-formatter.js";
import SerializerDivForm from "../../../components/serializer-div-form.js";
import BlpaczkaEvents from "../../../components/blpaczka-events.js";
import {BLPaczkaShipmentFormOrderValidateMetaBox} from "./shipment-form-order-validate-metabox.js";

export default class BLPaczkaShipmentFormOrderGetValuateMetaBox {

    constructor () {
        this.valuatedCouriersTemplate = new TemplateRenderer(
            'blpaczka-html-template-valuated-courier-shipment-order-meta-box',
            '#blpaczka-order-metabox__shipment_form-valuated-couriers'
        );

        this.notValuatedCouriersTemplate = new TemplateRenderer(
            'blpaczka-html-template-not-valuated-courier-shipment-order-meta-box',
            '#blpaczka-order-metabox__shipment_form-valuated-couriers'
        );
    }

    init () {
        this.initClickValuationButton();
        this.initGetValuateAfterInitMetaBox();
        this.initChangeFormValidation();
        this.initAfterDeleteAdditionalPackage();
        this.initChangeIsValuatedField();
    }

    initGetValuateAfterInitMetaBox() {
        const instance = this;

        BlpaczkaEvents.listen('blpaczka_loaded_order_meta_box', function () {
            instance.getValuation();
        });
    }

    initClickValuationButton () {
        const instance                  = this;
        const blPaczkaValuationButtonEl = $('#blpaczka-valuation-btn');

        blPaczkaValuationButtonEl.off('click.blPaczkaShipmentFormOrderMetaBox');
        blPaczkaValuationButtonEl.on('click.blPaczkaShipmentFormOrderMetaBox', function () {
            BLPaczkaShipmentFormOrderValidateMetaBox.getInstance().validateFields();
            instance.getValuation()
        })
    }

    initChangeFormValidation () {
        const instance = this;

        BlpaczkaEvents.listen('blpaczka_change_validate_status_shipment_form_order_meta_box', function (event) {
            if (true === event.detail.isFormValid) {
                instance.getValuation()
            } else {
                instance.initNotFormValid();
            }
        });
    }

    initAfterDeleteAdditionalPackage () {
        const instance = this;

        BlpaczkaEvents.listen('blpaczka_delete_additional_package_shipment_form_order_meta_box', function () {
            instance.getValuation()
        });
    }

    getValuation () {
        const instance = this;

        if (true === BLPaczkaShipmentFormOrderValidateMetaBox.getInstance().validateFields()) {
            BLPaczkaShipmentOrderMetaBox.showLoader();

            new BlpaczkaRestApi().sendRequest(
                'GET_VALUATION',
                SerializerDivForm.createJson('blpaczka-shipment-order-meta-box')
            ).then(response => {
                instance.valuatedCouriersTemplate.clear();

                if (true === response.success) {
                    response.data.results.forEach(valuatedItem => {
                        instance.valuatedCouriersTemplate.renderItem({
                            'curier_code'           : valuatedItem.Courier.courier_code,
                            'curier_id'             : valuatedItem.Courier.id,
                            'curier_logo'           : valuatedItem.Courier.logo,
                            'curier_name'           : valuatedItem.Courier.name,
                            'curier_price_netto'    : valuatedItem.Price.netto,
                            'curier_price_brutto'   : valuatedItem.Price.value
                        });
                    });

                    instance.initSetCourier();

                    $('#blpaczka-order-metabox__shipment_form-valuated-couriers')
                        .find('.blpaczka-order-metabox__shipment_form__section__sub__content__couriers__item')
                        .eq(0)
                        .find('input')
                        .prop('checked', true)
                        .triggerHandler('change.bLPaczkaShipmentFormOrderGetValuateMetaBox');
                }

                BLPaczkaShipmentOrderMetaBox.hideLoader();
            });
        } else {
            this.initNotFormValid();
        }
    }

    initNotFormValid () {
        this.notValuatedCouriersTemplate.clear();
        this.notValuatedCouriersTemplate.renderItem();

        BlpaczkaEvents.create('blpaczka_change_courier_form_order_meta_box', {
            'courierPriceNetto'     : 0.00,
            'courierPriceBrutto'    : 0.00,
        });
    }

    initSetCourier() {
        const changeCourierEl = $('#blpaczka-order-metabox__shipment_form-valuated-couriers')
            .find('.blpaczka-order-metabox__shipment_form__section__sub__content__couriers__item > input[type="radio"]')

        changeCourierEl.off('change.bLPaczkaShipmentFormOrderGetValuateMetaBox');
        changeCourierEl.on('change.bLPaczkaShipmentFormOrderGetValuateMetaBox', function () {
            const courierEl = $(this).closest('label');

            BlpaczkaEvents.create('blpaczka_change_courier_form_order_meta_box', {
                'courierPriceNetto'     : courierEl.attr('data-courier-price-netto'),
                'courierPriceBrutto'    : courierEl.attr('data-courier-price-brutto'),
            });
        });
    }

    initChangeIsValuatedField () {
        const instance              = this;
        const isValuatedFieldsEl    = $('[data-is-valuated-field="true"]');

        isValuatedFieldsEl.off('change.bLPaczkaShipmentFormOrderGetValuateMetaBox');
        isValuatedFieldsEl.on('change.bLPaczkaShipmentFormOrderGetValuateMetaBox', function () {
            instance.getValuation();
        });
    }
}