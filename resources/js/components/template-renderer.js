export class TemplateRenderer {
    /**
     * @param {string} templateId - ID <script type="text/html">
     * @param {HTMLElement|string} container - element lub selektor
     */
    constructor(templateId, container) {
        this.templateEl = document.getElementById(templateId);
        if (!this.templateEl) throw new Error(`Template with id "${templateId}" not found`);

        if (container) {
            this.container = typeof container === 'string'
                ? document.querySelector(container)
                : container;

            if (!this.container) throw new Error(`Container "${container}" not found`);
        }
    }

    /**
     * Renderuje jeden element z danych
     * @param {Object} data - {klucz: wartosc}
     */
    renderItem(data) {
        const temp = this.renderTemplate(data)

        Array.from(temp.children).forEach(child => {
            this.container.insertBefore(child, this.container.firstChild);
        });
    }

    renderTemplate(data) {
        let html = this.templateEl.innerHTML;

        for (const key in data) {
            const regex = new RegExp(`%%${key}%%`, 'g');
            html = html.replace(regex, data[key]);
        }

        const temp      = document.createElement('div');
        temp.innerHTML  = html;

        return temp;
    }

    /**
     * Renderuje tablicę obiektów JSON
     * @param {Array<Object>} dataArray
     */
    renderAll(dataArray) {
        dataArray.forEach(data => this.renderItem(data));
    }

    /**
     * Czyści kontener
     */
    clear() {
        this.container.innerHTML = '';
    }
}