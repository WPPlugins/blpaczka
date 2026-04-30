import {TemplateRenderer} from "./template-renderer.js";
import {BLPaczkaShipmentOrderMetaBox} from "../backend/order/shipment-order-metabox.js";

export default class BlpaczkaModal
{
    static instance = null;
    defaultSettings = {
        'showCloseButton'   : true,
        'complete'          : null,
    }

    constructor (overwriteSettings = {}) {
        this.settings = {
            ...this.defaultSettings,
            ...overwriteSettings
        }
    }

    static getInstance (overwriteSettings) {
        return new BlpaczkaModal(overwriteSettings);
    }

    init () {
        this.initContainerInBody();
    }

    initContainerInBody () {
        if (false === this.checkIsContainerInBody()) {
            const blPaczkaModalContainerTemplate = new TemplateRenderer(
                'blpaczka-js-template-components-modal',
                'body'
            );
            blPaczkaModalContainerTemplate.renderItem();

            this.initVisibleCloseButton();
        }
    }

    initVisibleCloseButton () {
        const closeButtonEl = $('#blpaczka-modal-close-button');

        if (false === this.settings.showCloseButton) {
            closeButtonEl.hide()
        } else {
            closeButtonEl.show()
        }
    }

    checkIsContainerInBody () {
        return 1 ===  $('body > #blpaczka-components-modal-container').length;
    }

    isModalActive () {
        return 1 ===  $('body > #blpaczka-components-modal-container.active').length;
    }

    static show (content, overwriteSettings) {
        const modalInstance = this.getInstance(overwriteSettings);

        modalInstance.init();
        modalInstance.setContent(content);

        const blPaczkaModalContainer = $('#blpaczka-components-modal-container');

        if (false === blPaczkaModalContainer.hasClass('active')) {
            blPaczkaModalContainer.addClass('active');
        }

        modalInstance.initClose();

        if (null !== modalInstance.settings.complete && 'function' === typeof modalInstance.settings.complete) {
            modalInstance.settings.complete();
        }

        if ('function' === typeof modalInstance.settings.afterConfirmed) {
            const confirmButtonEl = $('#blpaczka-components-modal-confirm-button');

            confirmButtonEl.off('click.blPaczkaModal');
            confirmButtonEl.on('click.blPaczkaModal', () => {
                modalInstance.settings.afterConfirmed();
                modalInstance.closeModal();
            });

            const confirmCloseButtonEl = $('#blpaczka-components-modal-confirm-close-button');

            confirmCloseButtonEl.off('click.blPaczkaModal');
            confirmCloseButtonEl.on('click.blPaczkaModal', () => {
                modalInstance.closeModal();
            })
        }
    }

    static confirm (content, overwriteSettings) {
        const contentTemplate   = new TemplateRenderer(
            'blpaczka-js-template-components-modal-confirm'
        );

        content                 = contentTemplate.renderTemplate({
            blpaczkaModalContent : content
        });

        this.show(content, overwriteSettings);
    }

    initClose () {
        const instance              = this;
        const closeModalButtonEl    = $('#blpaczka-modal-close-button');

        if (true === this.settings.showCloseButton) {
            closeModalButtonEl.show()
        } else {
            closeModalButtonEl.hide();
        }

        closeModalButtonEl.off('click.blPaczkaModal');
        closeModalButtonEl.on('click.blPaczkaModal', function () {
            instance.closeModal();
        });

        if (true === instance.isModalActive()) {
            const modalContainerEl = closeModalButtonEl.closest('#blpaczka-components-modal-container');

            modalContainerEl.off('click.blPaczkaModalCloseWindow');
            modalContainerEl.on('click.blPaczkaModalCloseWindow', function (e) {
                if (!$(e.target).closest('.blpaczka-components-modal-container__content').length) {
                    instance.closeModal();
                    modalContainerEl.off('click.blPaczkaModalCloseWindow');
                }
            });

            const documentBodyEl = $('body');
            documentBodyEl.off('keydown.blPaczkaModalCloseWindow');
            documentBodyEl.on('keydown.blPaczkaModalCloseWindow', function (e) {
                if (e.keyCode === 27) {
                    instance.closeModal();
                }
            });
        }

        BLPaczkaShipmentOrderMetaBox.hideLoader();
    }

    setContent (content) {
        $('#blpaczka-components-modal-container')
            .find('.blpaczka-components-modal-container__content__main')
            .html(content);
    }

    closeModal () {
        const blPaczkaModalContainer = $('#blpaczka-components-modal-container');

        blPaczkaModalContainer.removeClass('active');
        blPaczkaModalContainer.find('.blpaczka-components-modal-container__content__main').html('');
    }

    static closeModal () {
        this.getInstance().closeModal();
    }

}