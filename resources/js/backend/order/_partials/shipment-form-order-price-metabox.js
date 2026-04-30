import BlpaczkaEvents from "../../../components/blpaczka-events.js";
import {PriceFormatter} from "../../../components/price-formatter.js";

export class BLPaczkaShipmentFormOrderPriceMetaBox {
    init () {
        this.initAfterChangeCourier();
    }

    initAfterChangeCourier () {
        const instance = this;

        BlpaczkaEvents.listen('blpaczka_change_courier_form_order_meta_box', function (event) {
            instance.changePrice(
                PriceFormatter.format(event.detail.courierPriceNetto, 'zł'),
                PriceFormatter.format(event.detail.courierPriceBrutto, 'zł'),
            )
        })
    }

    changePrice (priceNetto, priceBrutto) {
        $('.blpaczka-order-metabox__shipment_form__section__sub__content__price_summary__netto__price').text(priceNetto);
        $('.blpaczka-order-metabox__shipment_form__section__sub__content__price_summary__brutto__price').text(priceBrutto);
    }
}