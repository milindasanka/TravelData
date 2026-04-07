import axios from 'axios';

const flightApi = {
    async searchFlights(params) {
        return axios.post(route('flt.search.submit'), params);
    },

    async getPricingRules(params) {
        const { data } = await axios.post(route('flt.api.pricing'), params);
        return data;
    },

    async getMiniRules(params) {
        const { data } = await axios.post(route('flt.api.minirules'), params);
        return data;
    },

    async retrievePNR(pnrLocator) {
        const { data } = await axios.post(route('flt.api.retrieve'), { pnr_locator: pnrLocator });
        return data;
    },

    async farePricePNR(pnrLocator) {
        const { data } = await axios.post(route('flt.api.fareprice'), { pnr_locator: pnrLocator });
        return data;
    },

    async issueTicket(pnrId) {
        const { data } = await axios.post(route('flt.api.ticket'), { pnr_id: pnrId });
        return data;
    },

    async cancelPNR(pnrId) {
        const { data } = await axios.post(route('flt.api.cancel'), { pnr_id: pnrId });
        return data;
    },
};

export default flightApi;
