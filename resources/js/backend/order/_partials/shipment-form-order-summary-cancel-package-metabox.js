import BlpaczkaModal from "../../../components/blpaczka-modal.js";
import {BLPaczkaShipmentOrderMetaBox} from "../shipment-order-metabox.js";
import BlpaczkaRestApi from "../../../blpaczka-rest-api.js";
import SerializerDivForm from "../../../components/serializer-div-form.js";

export class BLPaczkaShipmentSummaryCancelPackageMetaBox {
    init () {
        this.initClickButton();
    }

    initClickButton () {
        const instance              = this;
        const cancelPackageButtonEl = $('.blpaczka-cancel-package-button');

        cancelPackageButtonEl.off('click.bLPaczkaShipmentSummaryCancelPackageMetaBox');
        cancelPackageButtonEl.on('click.bLPaczkaShipmentSummaryCancelPackageMetaBox', function () {
            const el = $(this);

            BlpaczkaModal.confirm('Czy na pewno chcesz anulować to zamówienie?', {
                afterConfirmed: async () => {
                    BLPaczkaShipmentOrderMetaBox.showLoader();

                    instance.sendCancelPackageRequest(
                        el.attr('data-shop-order-id'),
                        el.attr('data-blpaczka-order-id')
                    ).then((response) => {
                        if (true === response.success) {
                            BLPaczkaShipmentOrderMetaBox.reloadBox();
                        }
                    })
                }
            });
        });
    }

    sendCancelPackageRequest (shopOrderId, blPaczkaOrderId) {
        return new BlpaczkaRestApi().sendRequest(
            'CANCEL_ORDER',
            {
                blpaczka_order_id   : blPaczkaOrderId,
                shop_order_id       : shopOrderId,
            }
        );
    }
}