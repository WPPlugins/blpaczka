import {BLPaczkaShipmentFormOrderValidateMetaBox} from "./shipment-form-order-validate-metabox.js";
import {BLPaczkaShipmentOrderMetaBox} from "../shipment-order-metabox.js";
import BlpaczkaRestApi from "../../../blpaczka-rest-api.js";
import SerializerDivForm from "../../../components/serializer-div-form.js";
import BlpaczkaModal from "../../../components/blpaczka-modal.js";

export class BLPaczkaShipmentFormPlaceOrderMetaBox {
    init () {
        this.initClickPlaceOrderButton();
    }

    initClickPlaceOrderButton () {
        const instance              = this;
        const placeOrderButtonEl    = $('#blpaczka-place-order-btn');

        placeOrderButtonEl.off('click.bLPaczkaShipmentFormPlaceOrderMetaBox');
        placeOrderButtonEl.on('click.bLPaczkaShipmentFormPlaceOrderMetaBox', function (e) {
            e.stopPropagation();

            if (true === BLPaczkaShipmentFormOrderValidateMetaBox.getInstance().validateFields()) {
                BLPaczkaShipmentOrderMetaBox.showLoader();

                BlpaczkaModal.show(
                    $('#blpaczka-html-template-modal-place-order-shipment-order-meta-box').html(), {
                        showCloseButton : false,
                        complete        : () => {
                            instance.initPlaceOrder();
                        }
                    }
                );
            }
        });
    }

    initPlaceOrder () {
        new BlpaczkaRestApi().sendRequest(
            'CREATE_ORDER',
            SerializerDivForm.createJson('blpaczka-shipment-order-meta-box')
        ).then(response => {
            console.log(response.data.message);
            if (true === response.success) {
                BLPaczkaShipmentOrderMetaBox.reloadBox();
                BlpaczkaModal.closeModal();
                BLPaczkaShipmentOrderMetaBox.hideLoader();
            } else {
                BlpaczkaModal.getInstance().setContent(response.data.message);
            }
        });
    }
}