export default class SerializerDivForm {
    static createJson (divFormInstanceId) {
        let object      = {};
        const div       = document.getElementById(divFormInstanceId);
        const fields    = div.querySelectorAll('input, select, textarea');

        fields.forEach((field) => {
            let name = field.name;
            if (!name) {
                return;
            }

            let keys    = name.split('.');
            let lastKey = keys.pop();

            let deepRef = keys.reduce((acc, curr) => {
                if (!acc[curr]) {
                    acc[curr] = {};
                }

                return acc[curr];
            }, object);

            let value;

            if (field.type === 'checkbox') {
                value = field.checked;
            } else if (field.type === 'radio') {
                if (field.checked) {
                    value = field.value;
                }
                else {
                    return;
                }
            } else {
                value = field.value;
            }

            deepRef[lastKey] = value;
        });

        return JSON.stringify(object);
    }
}