import {BLPaczkaShipmentOrderMetaBox} from "../shipment-order-metabox.js";
import BlpaczkaRestApi from "../../../blpaczka-rest-api.js";
import BlpaczkaModal from "../../../components/blpaczka-modal.js";

export class BLPaczkaShipmentFormOrderCreateReturnMetaBox {
    init () {
        this.initClickGenerateButton();
    }

    initClickGenerateButton () {
        const instance          = this;
        const generateButtonEl  = $('#blpaczka-generate-return-waybill');

        generateButtonEl.off('click.bLPaczkaShipmentFormOrderCreateReturnMetaBox');
        generateButtonEl.on('click.bLPaczkaShipmentFormOrderCreateReturnMetaBox', function () {
            const el = $(this);
            BLPaczkaShipmentOrderMetaBox.showLoader();

            BlpaczkaModal.show(
                $('#blpaczka-html-template-modal-create-return-order-metabox').html(), {
                    showCloseButton : false,
                    complete        : async () => {
                        instance.createReturnPackage(
                            {
                                blpaczka_order_id   : el.attr('data-blpaczka-order-id'),
                                shop_order_id       : el.attr('data-shop-order-id'),
                            }
                        ).then((response) => {

                            if (true === response.success) {
                                BlpaczkaModal.closeModal();
                                BLPaczkaShipmentOrderMetaBox.reloadBox();
                            } else {
                                BlpaczkaModal.getInstance().setContent(response.data.message);
                            }
                        });
                    }
                }
            );
        });
    }

    createReturnPackage (requestParams) {
        return new BlpaczkaRestApi().sendRequest(
            'CREATE_RETURN_ORDER',
            requestParams
        );
    }
}