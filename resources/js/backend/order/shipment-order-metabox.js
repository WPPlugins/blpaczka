import BlpaczkaRestApi from '../../blpaczka-rest-api.js';
import BLPaczkaShipmentFormOrderMetaBox from "./_partials/shipment-form-order-metabox.js";
import BlpaczkaEvents from "../../components/blpaczka-events.js";
import {BLPaczkaShipmentConnectionErrorMetaBox} from "./_partials/BLPaczkaShipmentConnectionErrorMetaBox.js";
import BLPaczkaShipmentSummaryOrderMetaBox from "./_partials/shipment-form-order-summary-metabox.js";

export class BLPaczkaShipmentOrderMetaBox {

    static instance = null;

    constructor() {
        this.shopOrderId    = BLPaczkaShipmentOrderMetaBox.getShopOrderId();
        this.jsClassessMap  = {
            'form'              : BLPaczkaShipmentFormOrderMetaBox,
            'connectionError'   : BLPaczkaShipmentConnectionErrorMetaBox,
            'ordered'           : BLPaczkaShipmentSummaryOrderMetaBox
        }
    }

    static getInstance () {
        if (null === this.instance) {
            this.instance = new BLPaczkaShipmentOrderMetaBox();
        }

        return this.instance;
    }

    init() {
        this.getContent();
    }

    static reloadBox () {
        this.getInstance().init();
    }

    static getShopOrderId() {
        return parseInt($('.blpaczka-order-metabox').attr('data-shop-orderId'));
    }

    getContent () {
        BLPaczkaShipmentOrderMetaBox.showLoader();

        new BlpaczkaRestApi().sendRequest(
            'GET_BACKEND_SHIPMENT_ORDER_META_BOX',
            {
                'shopOrderId' : this.shopOrderId,
            }
        ).then(response => {
            if (true === response.success) {
                const blPaczkaOrderMetaBoxContentEl = $('.blpaczka-order-metabox__content');
                const blPaczkaOrderMetaBoxMode      = response.data.orderMetaBoxContent.metaBoxModeContent;

                blPaczkaOrderMetaBoxContentEl.attr('data-mode', blPaczkaOrderMetaBoxMode)
                blPaczkaOrderMetaBoxContentEl.html(response.data.orderMetaBoxContent.html);

                this.initMetaBoxInstance(blPaczkaOrderMetaBoxMode);

                BlpaczkaEvents.create('blpaczka_loaded_order_meta_box', {
                    'modeInstance' : this.jsClassessMap[blPaczkaOrderMetaBoxMode],
                });
            }

            BLPaczkaShipmentOrderMetaBox.hideLoader();
        });
    }

    initMetaBoxInstance (metaBoxModeContent) {
        new this.jsClassessMap[metaBoxModeContent]().init();
    }

    static showLoader() {
        $('.blpaczka-order-metabox__loader').show();
    }

    static hideLoader() {
        $('.blpaczka-order-metabox__loader').hide();
    }
}

$(document).ready(() => {
    if ($('.blpaczka-order-metabox').length > 0) {
        new BLPaczkaShipmentOrderMetaBox().init();
    }
});