import BLPaczkaShipmentFormGetValuateMetaBox from "./shipment-form-order-get-valuate-metabox.js";
import BLPaczkaShipmentFormOrderAdditionalPackageMetaBox from "./shipment-form-order-additional-package-metabox.js";
import BlpaczkaEvents from "../../../components/blpaczka-events.js";
import {BLPaczkaShipmentFormOrderPriceMetaBox} from "./shipment-form-order-price-metabox.js";
import BLPaczkaShipmentFormOrderPackageTemplatesMetaBox from "./shipment-form-order-package-templates-metabox.js";
import {BLPaczkaShipmentFormPlaceOrderMetaBox} from "./shipment-form-place-order-metabox.js";

export default class BLPaczkaShipmentFormOrderMetaBox {

    constructor() {
        this.blPaczkaShipmentFormOrderGetValuateMetaBox         = new BLPaczkaShipmentFormGetValuateMetaBox();
        this.blPaczkaShipmentFormOrderAdditionalPackageMetaBox  = new BLPaczkaShipmentFormOrderAdditionalPackageMetaBox();
        this.bLPaczkaShipmentFormOrderPriceMetaBox              = new BLPaczkaShipmentFormOrderPriceMetaBox();
        this.bLPaczkaShipmentFormOrderPackageTemplatesMetaBox   = new BLPaczkaShipmentFormOrderPackageTemplatesMetaBox();
        this.bLPaczkaShipmentFormPlaceOrderMetaBox              = new BLPaczkaShipmentFormPlaceOrderMetaBox;
    }

    init () {
        BlpaczkaEvents.create('blpaczka_init_shipment_form_order_meta_box', {
            'instance' : this
        });

        this.initNoPickupToggleContent();

        this.blPaczkaShipmentFormOrderGetValuateMetaBox.init();
        this.blPaczkaShipmentFormOrderAdditionalPackageMetaBox.init();
        this.bLPaczkaShipmentFormOrderPriceMetaBox.init();
        this.bLPaczkaShipmentFormOrderPackageTemplatesMetaBox.init();
        this.bLPaczkaShipmentFormPlaceOrderMetaBox.init();
    }

    initNoPickupToggleContent() {
        const noPickupCheckboxEl = $('#no_pickup');
        noPickupCheckboxEl.off('change.bLPaczkaShipmentFormOrderMetaBox');
        noPickupCheckboxEl.on('change.bLPaczkaShipmentFormOrderMetaBox', function() {
            const el                = $(this);
            const noPickupContentEl = $('#blpaczka_pickup_data');

            if (true === el.is(':checked')) {
                noPickupContentEl.slideUp('fast');
            } else {
                noPickupContentEl.slideDown('fast');
            }

        })
    }
}