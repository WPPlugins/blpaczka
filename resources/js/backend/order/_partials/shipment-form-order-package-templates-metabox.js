import BlpaczkaEvents from "../../../components/blpaczka-events.js";

export default class BLPaczkaShipmentFormOrderPackageTemplatesMetaBox {
    init () {
        if (true === this.checkIsSelectHasDefinedPackages()) {
            this.initChangePackageTemplate();
        }
    }

    checkIsSelectHasDefinedPackages () {
        return undefined !== typeof $('#blpaczka-template-package').attr('data-templates');
    }

    initChangePackageTemplate () {
        const selectEl  = $('#blpaczka-template-package');
        const templates = JSON.parse(selectEl.attr('data-templates'));

        selectEl.off('change.bLPaczkaShipmentFormOrderPackageTemplatesMetaBox');
        selectEl.on('change.bLPaczkaShipmentFormOrderPackageTemplatesMetaBox', function () {
            const value = $(this).val();

            if (!value || !templates[value]) {
                return;
            }

            const template = templates[value];

            $('#type')
                .val(template['Typ paczki'] || 'package')
                .trigger('change');

            $('#weight').val(template['Waga paczki (kg)'] || '');
            $('#side_x').val(template['Długość paczki (cm)'] || '');
            $('#side_y').val(template['Szerokość paczki (cm)'] || '');
            $('#side_z').val(template['Wysokość paczki (cm)'] || '');

            $('#sortable').prop(
                'checked',
                !!template['Paczka sortowalna (paczka o&nbsp;kształcie prostopadłościanu)']
            ).trigger('change');

            $('#no_pickup').prop(
                'checked',
                !!template['Nie zamawiaj podjazdu']
            ).trigger('change');


        });
    }
}