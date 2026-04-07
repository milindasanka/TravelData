import { defineStore } from 'pinia';
import { ref, computed } from 'vue';

const STORAGE_KEY = 'flightSearchState';
const MAX_AGE_MS = 30 * 60 * 1000; // 30 minutes

export const useFlightSearchStore = defineStore('flightSearch', () => {
    // --- State ---
    const flights = ref([]);
    const filteredFlights = ref([]);
    const searchParams = ref({
        travelMode: 'one_way',
        from: '',
        to: '',
        fromDisplayName: '',
        toDisplayName: '',
        fromDisplayNameRound: '',
        toDisplayNameRound: '',
        departureDate: null,
        arrivalDate: null,
        adults: 1,
        children: 0,
        infants: 0,
        selectedClass: { id: 'Y', name: 'Economy' },
        multiCityFlights: [],
    });
    const flightMeta = ref({
        flightDate: '',
        departure: '',
        arrival: '',
        airlines: [],
        minFinalPrice: 0,
        maxFinalPrice: 1000,
        minTicketPrice: 'LKR 0.00',
        nonstopFirstTicketPrice: 'LKR XXXXXX',
        shortestDurationTicketPrice: 'LKR XXXXXX',
    });
    const timestamp = ref(null);

    // --- Getters ---
    const hasResults = computed(() => flights.value.length > 0);

    // --- Actions ---
    function saveSearchResults(data) {
        flights.value = data.flights || [];
        filteredFlights.value = data.filteredFlights || data.flights || [];
        searchParams.value = { ...searchParams.value, ...data.searchParams };
        flightMeta.value = { ...flightMeta.value, ...data.flightMeta };
        timestamp.value = Date.now();

        // Persist to sessionStorage
        try {
            const serializable = {
                flights: flights.value,
                filteredFlights: filteredFlights.value,
                searchParams: searchParams.value,
                flightMeta: flightMeta.value,
                timestamp: timestamp.value,
            };
            sessionStorage.setItem(STORAGE_KEY, JSON.stringify(serializable));
        } catch (e) {
            console.warn('FlightSearchStore: Failed to save to sessionStorage', e);
        }
    }

    function restoreFromSession() {
        try {
            const raw = sessionStorage.getItem(STORAGE_KEY);
            if (!raw) return false;

            const data = JSON.parse(raw);

            // Check staleness
            if (!data.timestamp || Date.now() - data.timestamp > MAX_AGE_MS) {
                sessionStorage.removeItem(STORAGE_KEY);
                return false;
            }

            flights.value = data.flights || [];
            filteredFlights.value = data.filteredFlights || [];
            searchParams.value = { ...searchParams.value, ...data.searchParams };
            flightMeta.value = { ...flightMeta.value, ...data.flightMeta };
            timestamp.value = data.timestamp;

            return flights.value.length > 0;
        } catch (e) {
            const raw = sessionStorage.getItem(STORAGE_KEY);
            console.error('FlightSearchStore: Critical failure restoring session. Raw data:', raw, e);
            sessionStorage.removeItem(STORAGE_KEY);
            return false;
        }
    }

    function clearResults() {
        flights.value = [];
        filteredFlights.value = [];
        searchParams.value = {
            travelMode: 'one_way',
            from: '',
            to: '',
            fromDisplayName: '',
            toDisplayName: '',
            fromDisplayNameRound: '',
            toDisplayNameRound: '',
            departureDate: null,
            arrivalDate: null,
            adults: 1,
            children: 0,
            infants: 0,
            selectedClass: { id: 'Y', name: 'Economy' },
            multiCityFlights: [],
        };
        flightMeta.value = {
            flightDate: '',
            departure: '',
            arrival: '',
            airlines: [],
            minFinalPrice: 0,
            maxFinalPrice: 1000,
            minTicketPrice: 'LKR 0.00',
            nonstopFirstTicketPrice: 'LKR XXXXXX',
            shortestDurationTicketPrice: 'LKR XXXXXX',
        };
        timestamp.value = null;
        sessionStorage.removeItem(STORAGE_KEY);
    }

    function updateFlightPricing(refNumber, pricingData) {
        const flightIdx = flights.value.findIndex(f => f.refNumber === refNumber);
        if (flightIdx !== -1) {
            const flight = flights.value[flightIdx];
            
            // Create a new price object to ensure Vue reactivity triggers
            let newPrice = { ...(flight.price || {}) };
            
            // Update pricing_rules
            flight.pricing_rules = pricingData.pricing_rules;
            flight.fare_family = pricingData.fare_family;

            // Extract fares if available directly from pricingData
            if (pricingData.fares) {
                newPrice.fares = pricingData.fares;
            }

            // Update price if total_fare is returned
            if (pricingData.total_fare !== undefined && pricingData.total_fare !== null) {
                newPrice.finalPrice = pricingData.total_fare;
                newPrice.basicPrice = pricingData.total_fare;

                if (newPrice.passengerDetails && newPrice.passengerDetails.length > 0) {
                    // Update primary passenger price
                    newPrice.passengerDetails[0].finalPrice = pricingData.total_fare;
                }
            }
            
            if (pricingData.currency) {
                newPrice.currency = pricingData.currency;
            }
            
            // **Crucial step for Vue Reactivity**: replace the entire price object
            flight.price = newPrice;

            // Update in filteredFlights list as well
            const filteredIdx = filteredFlights.value.findIndex(f => f.refNumber === refNumber);
            if (filteredIdx !== -1) {
                filteredFlights.value[filteredIdx].pricing_rules = flight.pricing_rules;
                filteredFlights.value[filteredIdx].fare_family = flight.fare_family;
                // **Crucial step**: assignment of new object reference
                filteredFlights.value[filteredIdx].price = { ...newPrice };
                // Ensure pricing_loading is false
                filteredFlights.value[filteredIdx].pricing_loading = false;
            }
            
            flight.pricing_loading = false;

            // Update sessionStorage
            saveSearchToSession();
        }
    }

    function saveSearchToSession() {
        try {
            const serializable = {
                flights: flights.value,
                filteredFlights: filteredFlights.value,
                searchParams: searchParams.value,
                flightMeta: flightMeta.value,
                timestamp: timestamp.value,
            };
            sessionStorage.setItem(STORAGE_KEY, JSON.stringify(serializable));
        } catch (e) {
            console.warn('FlightSearchStore: Failed to save to sessionStorage', e);
        }
    }

    return {
        // State
        flights,
        filteredFlights,
        searchParams,
        flightMeta,
        timestamp,
        // Getters
        hasResults,
        // Actions
        saveSearchResults,
        restoreFromSession,
        clearResults,
        updateFlightPricing,
        saveSearchToSession,
    };
});
