export class PriceFormatter {
    /**
     * @param {number|string} value
     * @param {string} currencyIso
     * @returns {string}
     */
    static format(value, currencyIso) {
        const number = Number(value);

        if (Number.isNaN(number)) {
            throw new TypeError(`PriceFormatter.toPLN(): invalid value "${value}"`);
        }

        return number.toLocaleString('pl-PL', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }) + ' ' + currencyIso;
    }
}