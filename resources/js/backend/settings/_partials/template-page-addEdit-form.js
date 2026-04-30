import BlpaczkaRestApi from "../../../blpaczka-rest-api.js";
import BlpaczkaModal from "../../../components/blpaczka-modal.js";
import {BLPaczkaSettingsTemplatePage as BlPaczkaTemplatePage, BLPaczkaSettingsTemplatePage} from "../template-page.js";
import BlpaczkaEvents from "../../../components/blpaczka-events.js";
import {BLPaczkaSettingsTemplatePageTemplatesList} from "./template-page-templates-list.js";

export class BLPaczkaSettingsTemplatePageAddEditForm {

    constructor() {
        this.errorClass         = 'is-invalid';
        this.errorLabelClass    = 'error-label';
        this.errorLabelsMap     = new Map();
        this.lastValidStatus    = '';
    }

    init () {
        this.initAddButtons()
    }

    initAddButtons () {
        const instance = this;

        $('.blpaczka__settings__template').find('button.add').each(function () {
            const buttonEl = $(this);

            buttonEl.off('click.blPaczkaSettingsTemplate');
            buttonEl.on('click.blPaczkaSettingsTemplate', function () {
                instance.initLoadAddEditModal();
            });
        });
    }

    initLoadAddEditModal (editItem) {
        BLPaczkaSettingsTemplatePage.showLoader();

        this.getAddEditForm(editItem).then(response => {
            if (true === response.success) {
                BlpaczkaModal.show(
                    response.data.html,
                    {
                        complete: () => {
                            this.initAddEditForm();
                        }
                    }
                );
            }

            BLPaczkaSettingsTemplatePage.hideLoader();
        });
    }

    getAddEditForm (editItem) {
        return new BlpaczkaRestApi().sendRequest(
            'GET_ADD_EDIT_FORM_SETTINGS_TEMPLATE',
            {
                item: editItem
            }
        );
    }

    initAddEditForm () {
        this.initSendAddEditForm();
    }

    initSendAddEditForm () {
        const instance      = this;
        const addEditFormEl = $('#blpaczka-template-settings-add-edit-form');
        const sendBtnEl     = addEditFormEl.find('button[type="submit"]');

        sendBtnEl.off('click.bLPaczkaSettingsTemplatePageAddEditForm');
        sendBtnEl.on('click.bLPaczkaSettingsTemplatePageAddEditForm', async function () {

            if (true === instance.validateFields()) {

                BlpaczkaModal.closeModal();

                let formData = {};
                addEditFormEl.find('input, select, textarea').each(function () {
                    const formItemEl = $(this);

                    let itemValue = formItemEl.val();

                    if (formItemEl.is(':checkbox') || formItemEl.is(':radio')) {
                        itemValue = true === formItemEl.is(':checked') ? 1 : 0;
                    }

                    Object.assign(formData,{
                        [$.trim(formItemEl.closest('.blpaczka__settings__item_container').find('label').html())]: itemValue
                    });
                });



                await instance.sendForm(formData).then(() => {
                    new BLPaczkaSettingsTemplatePageTemplatesList().initLoadTemplatesList()
                });

            }
        });
    }

    sendForm (formData) {
        return new BlpaczkaRestApi().sendRequest(
            'SAVE_ADD_EDIT_FORM_SETTINGS_TEMPLATE',
            formData
        );
    }

    validateFields() {
        this.fields             = document.querySelectorAll('#blpaczka-template-settings-add-edit-form [required]');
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
        }

        return isValid;
    }
}