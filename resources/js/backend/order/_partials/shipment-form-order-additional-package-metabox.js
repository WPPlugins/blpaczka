import {TemplateRenderer} from "../../../components/template-renderer.js";
import {BLPaczkaShipmentFormOrderValidateMetaBox} from "./shipment-form-order-validate-metabox.js";
import BlpaczkaEvents from "../../../components/blpaczka-events.js";
import BlpaczkaModal from "../../../components/blpaczka-modal.js";

export default class BLPaczkaShipmentFormOrderAdditionalPackageMetaBox {

    constructor() {
        this.additionalPackageIndexNumber = 0;
        this.templateRenderer = new TemplateRenderer(
            'blpaczka-html-template-additional-packages-shipment-order-meta-box',
            '#blpaczka-additional-packages-shipment-order-meta-box'
        );
    }

    init () {
        this.initClickAddPackageButton();
    }

    initClickAddPackageButton () {
        const instance                      = this;
        const blPaczkaAddPackageButtonEl    = $('#blpaczka-add-package-btn');

        blPaczkaAddPackageButtonEl.off('click.bLPaczkaShipmentFormOrderAdditionalPackageMetaBox');
        blPaczkaAddPackageButtonEl.on('click.bLPaczkaShipmentFormOrderAdditionalPackageMetaBox', function () {
            instance.addNewPackage();
        });
    }

    addNewPackage () {
        this.templateRenderer.renderItem({
            'indexNumber': this.additionalPackageIndexNumber
        });

        BLPaczkaShipmentFormOrderValidateMetaBox.getInstance().validateFields();

        this.additionalPackageIndexNumber++;

        if (1 === this.additionalPackageIndexNumber) {
            this.enableDeleteButton();
        }
    }

    enableDeleteButton () {
        $('#blpaczka-delete-package-btn').show();
       this.initDeleteButton();
    }

    initDeleteButton () {
        const instance = this;
        const blPaczkaDeleteButtonEl = $('#blpaczka-delete-package-btn');
        blPaczkaDeleteButtonEl.off('click.bLPaczkaShipmentFormOrderAdditionalPackageMetaBox');
        blPaczkaDeleteButtonEl.on('click.bLPaczkaShipmentFormOrderAdditionalPackageMetaBox', function () {

            BlpaczkaModal.confirm('Czy na pewno chcesz usunąć tą paczkę?', {
                afterConfirmed: () => {
                    $('#blpaczka-additional-packages-shipment-order-meta-box')
                        .find('.blpaczka-order-metabox__shipment_form__section__sub__content__package_params')
                        .eq((instance.additionalPackageIndexNumber) - 1)
                        .fadeOut(function () {
                            $(this).remove();
                            BlpaczkaEvents.create('blpaczka_delete_additional_package_shipment_form_order_meta_box')
                        });

                    instance.additionalPackageIndexNumber--;

                    if (0 === instance.additionalPackageIndexNumber) {
                        instance.disableDeleteButton();
                    }
                }
            });
        });

    }

    disableDeleteButton () {
        $('#blpaczka-delete-package-btn').hide();
    }
}