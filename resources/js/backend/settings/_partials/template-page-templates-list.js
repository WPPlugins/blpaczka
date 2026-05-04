import BlpaczkaRestApi from "../../../blpaczka-rest-api.js";
import {BLPaczkaSettingsTemplatePage} from "../template-page.js";
import BlpaczkaModal from "../../../components/blpaczka-modal.js";
import {BLPaczkaSettingsTemplatePageAddEditForm} from "./template-page-addEdit-form.js";

export class BLPaczkaSettingsTemplatePageTemplatesList {

    init () {
        this.initLoadTemplatesList();
    }

    initLoadTemplatesList () {
        BLPaczkaSettingsTemplatePage.showLoader();

        this.getTemplatesList().then((response) => {
            if (true === response.success) {
                const templateContentDomName = '#blpaczka__settings__template__content';

                $(templateContentDomName).html(
                    response.data.html
                );

                console.log('!!!!!!');
                console.log($(templateContentDomName).find('table').length);
                console.log('!!!!!!')

                if ($(templateContentDomName).find('table').length > 0) {
                    this.showAddButton();
                } else {
                    this.hideAddButton();
                    new BLPaczkaSettingsTemplatePageAddEditForm().init();
                }


                this.initTableListActions();

            }

            BLPaczkaSettingsTemplatePage.hideLoader();
        })
    }

    getTemplatesList () {
        return new BlpaczkaRestApi().sendRequest(
            'GET_TEMPLATE_SETTINGS_LIST',
        );
    }

    showAddButton () {
        $('.blpaczka__settings__template__add_button').show();
    }

    hideAddButton () {
        $('.blpaczka__settings__template__add_button').hide();
    }

    initTableListActions () {
        this.initEditItemFromTableActions();
        this.initDeleteItemFromTableActions();
    }

    initEditItemFromTableActions () {
        const editItemButtonEl = $('.blpaczka__settings__template').find('button[data-edit-item]');

        editItemButtonEl.off('click.blPaczkaSettingsTemplate');
        editItemButtonEl.on('click.blPaczkaSettingsTemplate', function () {
            const el = $(this);

            new BLPaczkaSettingsTemplatePageAddEditForm().initLoadAddEditModal(
                el.attr('data-edit-item'),
            );
        });
    }

    initDeleteItemFromTableActions () {
        const instance              = this;
        const deleteItemButtonEl    = $('.blpaczka__settings__template').find('button[data-delete-item]');

        deleteItemButtonEl.off('click.blPaczkaSettingsTemplate');
        deleteItemButtonEl.on('click.blPaczkaSettingsTemplate', function () {
            const el = $(this);

            BlpaczkaModal.confirm('Czy na pewno chcesz usunąć ten szablon?', {
                afterConfirmed: async () => {
                    await instance.deleteItem(el.attr('data-delete-item')).then(() => {
                        instance.initLoadTemplatesList();
                    });
                }
            });
        })
    }

    deleteItem (templateName) {
        return new BlpaczkaRestApi().sendRequest(
            'DELETE_SETTINGS_TEMPLATE',
            {
                templateName: templateName,
            }
        );
    }
}