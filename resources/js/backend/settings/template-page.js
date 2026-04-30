import {BLPaczkaSettingsTemplatePageAddEditForm} from "./_partials/template-page-addEdit-form.js";
import {BLPaczkaSettingsTemplatePageTemplatesList} from "./_partials/template-page-templates-list.js";

export class BLPaczkaSettingsTemplatePage {

    constructor() {
        this.bLPaczkaSettingsTemplatePageTemplatesList  = new BLPaczkaSettingsTemplatePageTemplatesList();
        this.bBLPaczkaSettingsTemplatePage              = new BLPaczkaSettingsTemplatePageAddEditForm();
    }

    init () {
        this.bLPaczkaSettingsTemplatePageTemplatesList.init();
        this.bBLPaczkaSettingsTemplatePage.init();
    }

    static showLoader() {
        $('.blpaczka__settings__template__table__loader').show();
    }

    static hideLoader() {
        $('.blpaczka__settings__template__table__loader').hide();
    }
}

$(document).ready(function () {
   if ($('.blpaczka__settings__template').length > 0) {
       new BLPaczkaSettingsTemplatePage().init();
   }
});