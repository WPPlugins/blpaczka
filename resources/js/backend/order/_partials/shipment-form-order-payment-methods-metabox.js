import BlpaczkaRestApi from "../../../blpaczka-rest-api.js";
import SerializerDivForm from "../../../components/serializer-div-form.js";

export class BLPaczkaShipmentFormOrderPaymentMethodsMetaBox {
    init () {
        //this.initAfterSetCourier();
    }

    initAfterSetCourier () {
        $('body').on('blpaczka_change_courier_form_order_meta_box', function (event) {
           const orderPrice = parseFloat(event.detail.courierPriceNetto);

           if (orderPrice > 0) {

               new BlpaczkaRestApi().sendRequest(
                   'GET_AVAILABLE_PAYMENT_METHODS',
                   SerializerDivForm.createJson('blpaczka-shipment-order-meta-box')
               ).then(response => {

               });
           }

        });
    }
}