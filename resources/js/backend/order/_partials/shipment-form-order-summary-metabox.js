import {BLPaczkaShipmentSummaryDownloadWaybillMetaBox} from "./shipment-form-order-summary-download-waybill-metabox.js";
import {BLPaczkaShipmentSummaryCancelPackageMetaBox} from "./shipment-form-order-summary-cancel-package-metabox.js";
import {BLPaczkaShipmentFormOrderCreateReturnMetaBox} from "./shipment-form-order-create-return-metabox.js";

export default class BLPaczkaShipmentSummaryOrderMetaBox
{
    constructor() {
        this.bLPaczkaShipmentSummaryDownloadWaybillMetaBox  = new BLPaczkaShipmentSummaryDownloadWaybillMetaBox;
        this.bLPaczkaShipmentSummaryCancelPackageMetaBox    = new BLPaczkaShipmentSummaryCancelPackageMetaBox;
        this.bLPaczkaShipmentFormOrderCreateReturnMetaBox    = new BLPaczkaShipmentFormOrderCreateReturnMetaBox;
    }
    init () {
        this.bLPaczkaShipmentSummaryDownloadWaybillMetaBox.init();
        this.bLPaczkaShipmentSummaryCancelPackageMetaBox.init();
        this.bLPaczkaShipmentFormOrderCreateReturnMetaBox.init();
    }

    static getBlPaczkaOrderParams () {
        return JSON.parse(
            $('#blpaczka-order-metabox__ordered_summary').attr('data-blpaczka-order-params')
        );
    }
}