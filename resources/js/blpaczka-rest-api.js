import BlpaczkaModal from "./components/blpaczka-modal.js";

export default class BlpaczkaRestApi {
    constructor() {
        this.blPaczkaRestApiEndpoints   = window.blPaczkaRestApiEndpoints;
        this.axiosInstance              = require('axios').create({
            baseURL     : BLPACZKA_REST_API_URL,
            headers     : {
                'Content-Type'  : 'application/json',
                'X-WP-Nonce'    : window.blpaczkaData.nonce
            }
        });
    }

    /**
     *
     * @param endpointName
     * @param data
     * @returns {Promise<*>}
     */
    async sendRequest (endpointName, data) {
        try {
            const response = await this.axiosInstance.post(
                this.blPaczkaRestApiEndpoints[endpointName],
                data
            );

            return response.data;
        } catch (error) {

            if ('' !== error.response.data.data.message) {
                BlpaczkaModal.show(error.response.data.data.message);
            }

            return error.response.data;
        }
    }
}