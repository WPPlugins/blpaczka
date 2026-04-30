import BlpaczkaRestApi from "../../../blpaczka-rest-api.js";
import BLPaczkaShipmentSummaryOrderMetaBox from "./shipment-form-order-summary-metabox.js";
import {BLPaczkaShipmentOrderMetaBox} from "../shipment-order-metabox.js";

export class BLPaczkaShipmentSummaryDownloadWaybillMetaBox {

    constructor() {
        this.blPaczkaOrderParams = BLPaczkaShipmentSummaryOrderMetaBox.getBlPaczkaOrderParams();
    }

    init () {
        this.initButtonClick();
    }

    initButtonClick () {
        const instance                  = this;
        const downloadWaybillButtonEl   = $('.blpaczka-waybill-download-button');

        downloadWaybillButtonEl.off('click.bLPaczkaShipmentFormDownloadWaybillMetaBox');
        downloadWaybillButtonEl.on('click.bLPaczkaShipmentFormDownloadWaybillMetaBox', async function () {
            const el = $(this);

            BLPaczkaShipmentOrderMetaBox.showLoader();

            new BlpaczkaRestApi().sendRequest(
                'GET_WAYBILL',
                {
                    'blPaczkaOrderId'   : el.attr('data-blpaczka-order-id'),
                    'printerType'       : el.attr('data-waybill-printer-type')
                }
            ).then(async response => {
                if (true === response.success) {
                    const blob  = new Blob([instance.base64ToArrayBuffer(response.data.content)], { type: 'application/pdf'});
                    const url   = window.URL.createObjectURL(blob);
                    const a     = document.createElement("a");

                    a.href = url;
                    a.download = response.data.filename;
                    a.click();
                }

                BLPaczkaShipmentOrderMetaBox.hideLoader()
            });

        });
    }

    base64ToArrayBuffer(base64) {
        const binaryString  =  window.atob(base64);
        const binaryLen     = binaryString.length;
        const bytes         = new Uint8Array(binaryLen);

        for (let i = 0; i < binaryLen; i++) {
            const ascii = binaryString.charCodeAt(i);
            bytes[i]    = ascii;
        }

        return bytes;
    }
}