import BlpaczkaEvents from "../../../components/blpaczka-events.js";

export class BLPaczkaShipmentFormOrderValidateMetaBox {

    static instance = null;

    constructor() {
        this.errorClass         = 'is-invalid';
        this.errorLabelClass    = 'error-label';
        this.errorLabelsMap     = new Map();
        this.lastValidStatus    = '';
    }

    static getInstance() {
        if (null === this.instance) {
            this.instance = new BLPaczkaShipmentFormOrderValidateMetaBox();
        }
        return this.instance;
    }

    validateFields() {
        this.fields             = document.querySelectorAll('#blpaczka-shipment-order-meta-box [required]');
        let isValid             = true;
        let firstInvalidField   = null;

        this.fields.forEach(field => {
            const value     = field.value.trim();
            let errorLabel  = this.errorLabelsMap.get(field);

            if (!value) {
                isValid = false;
                field.classList.add(this.errorClass);

                if (!errorLabel) {
                    errorLabel              = document.createElement('div');
                    errorLabel.className    = this.errorLabelClass;
                    errorLabel.innerText    = 'To pole jest wymagane';
                    field.closest('div').append(errorLabel);
                    this.errorLabelsMap.set(field, errorLabel);
                }

                if (!firstInvalidField) {
                    firstInvalidField = field;
                }
            } else {
                field.classList.remove(this.errorClass);
                if (errorLabel) {
                    errorLabel.remove();
                    this.errorLabelsMap.delete(field);
                }
            }
        });

        if (false === isValid && firstInvalidField) {
            firstInvalidField.scrollIntoView({ behavior: 'smooth', block: 'center' });
            firstInvalidField.focus();
        }

        this.fields.forEach(field => {
            field.addEventListener('change', () => this.validateFields());
        });

        if (this.lastValidStatus !== isValid) {
            this.lastValidStatus = isValid;

            BlpaczkaEvents.create('blpaczka_change_validate_status_shipment_form_order_meta_box', {
                'isFormValid' : isValid
            })
        }

        return isValid;
    }
}