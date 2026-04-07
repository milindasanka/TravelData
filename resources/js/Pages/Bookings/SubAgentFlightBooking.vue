<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head } from "@inertiajs/vue3";
import { ref, computed, watch, onMounted, onUnmounted } from "vue";
import { useForm } from "@inertiajs/vue3";
import { useToast } from "primevue/usetoast";
import Toast from "primevue/toast";
import DynamicDialog from "primevue/dynamicdialog";
import FlightCard2 from "@/Components/FlightCard.vue";
import FilterSidePanel from "@/Components/FlightFilterSidePanel.vue";
import DatePicker from "primevue/datepicker";
import Select from "primevue/select";
import AirportCountrySelector from "@/Components/AirportCountrySelector.vue";
import OutlineButton from "@/Components/OutlineButton.vue";
import airlinesData from "@/data/airlines.json";
import axios from "axios";
import { useFlightSearchStore } from "@/stores/useFlightSearchStore";

const flightSearchStore = useFlightSearchStore();
const showRestoreBanner = ref(false);

const props = defineProps({
    MainAirports: Object,
    flights: Array,
    flightDate: String,
    departure: String,
    arrival: String,
    airlines: Array,
    minTicketPrice: Number,
    maxTicketPrice: Number,
    success: Boolean,
    adults: Number,
    children: Number,
    infants: Number,
});

// --- State Refs ---
const allResults = ref([]);
const searchResults = ref([]);
const selectedAirlines = ref([]);
const selectedCategories = ref([]);
const resultsDate = ref("");
const resultsDeparture = ref("");
const resultsArrival = ref("");
const resultsAirlines = ref([]);
const minFinalPrice = ref(0);
const maxFinalPrice = ref(1000);
const displayMinPrice = ref("LKR 0.00");
const nonstopFirstTicketPrice = ref("LKR XXXXXX");
const shortestDurationTicketPrice = ref("LKR XXXXXX");
const airportsByContinent = ref({});
const expandedFlightIndex = ref(null);
const isGeneratingQuotation = ref(false);
const travelMode = ref("one_way");

const toggleExpand = (index) => {
    expandedFlightIndex.value =
        expandedFlightIndex.value === index ? null : index;
};

// Click outside handler
const handleClickOutside = (event) => {
    // Check if click is outside all passenger dropdowns and buttons
    const isOutsideDropdown =
        (!passengerDropdownRef.value ||
            !passengerDropdownRef.value.contains(event.target)) &&
        (!passengerDropdownRoundRef.value ||
            !passengerDropdownRoundRef.value.contains(event.target)) &&
        (!passengerDropdownMultiRef.value ||
            !passengerDropdownMultiRef.value.contains(event.target));

    const isOutsideButton =
        (!passengerButtonRef.value ||
            !passengerButtonRef.value.contains(event.target)) &&
        (!passengerButtonRoundRef.value ||
            !passengerButtonRoundRef.value.contains(event.target)) &&
        (!passengerButtonMultiRef.value ||
            !passengerButtonMultiRef.value.contains(event.target));

    if (isOutsideDropdown && isOutsideButton) {
        showPassengerDropdown.value = false;
        showPassengerDropdownRound.value = false;
        showPassengerDropdownMulti.value = false;
    }

    // Check if click is outside airport country selectors
    const isOutsideAirportSelectorFrom =
        !airportSelectorFromRef.value ||
        !airportSelectorFromRef.value.contains(event.target);
    const isOutsideAirportSelectorTo =
        !airportSelectorToRef.value ||
        !airportSelectorToRef.value.contains(event.target);

    // Close the airport selectors if clicked outside (but not if clicking on input fields)
    if (
        isOutsideAirportSelectorFrom &&
        !event.target.closest('input[type="text"]')
    ) {
        showMainCountriesDropdownFrom.value = false;
    }
    if (
        isOutsideAirportSelectorTo &&
        !event.target.closest('input[type="text"]')
    ) {
        showMainCountriesDropdownTo.value = false;
    }
};

onMounted(() => {
    // MainAirports is only included in the index() response, NOT in search responses.
    // Persist it to sessionStorage so it survives search + navigation back.
    if (props.MainAirports && Object.keys(props.MainAirports).length > 0) {
        airportsByContinent.value = props.MainAirports;
        try {
            sessionStorage.setItem(
                "mainAirportsCache",
                JSON.stringify(props.MainAirports)
            );
        } catch (e) {
            /* ignore quota errors */
        }
    } else {
        // Fallback: restore from sessionStorage when props are missing
        try {
            const cached = sessionStorage.getItem("mainAirportsCache");
            if (cached && cached.startsWith("{")) {
                airportsByContinent.value = JSON.parse(cached);
            }
        } catch (e) {
            console.warn("Failed to parse mainAirportsCache", e);
        }
    }
    document.addEventListener("click", handleClickOutside);

    // Restore previous search results from Pinia store / sessionStorage
    const restored =
        flightSearchStore.hasResults || flightSearchStore.restoreFromSession();
    if (restored && flightSearchStore.flights.length > 0) {
        // Restore flight results
        allResults.value = flightSearchStore.flights;
        searchResults.value = flightSearchStore.filteredFlights;

        // Restore flight metadata
        const meta = flightSearchStore.flightMeta;
        resultsDate.value = meta.flightDate;
        resultsDeparture.value = meta.departure;
        resultsArrival.value = meta.arrival;
        resultsAirlines.value = meta.airlines;
        minFinalPrice.value = meta.minFinalPrice;
        maxFinalPrice.value = meta.maxFinalPrice;
        displayMinPrice.value = meta.minTicketPrice;
        nonstopFirstTicketPrice.value = meta.nonstopFirstTicketPrice;
        shortestDurationTicketPrice.value = meta.shortestDurationTicketPrice;

        // Restore search parameters
        const params = flightSearchStore.searchParams;
        travelMode.value = params.travelMode || "one_way";
        fromDisplayName.value = params.fromDisplayName || "";
        toDisplayName.value = params.toDisplayName || "";
        fromDisplayNameRound.value = params.fromDisplayNameRound || "";
        toDisplayNameRound.value = params.toDisplayNameRound || "";

        if (params.travelMode === "one_way") {
            form.from = params.from || "";
            form.to = params.to || "";
            form.departureDate = params.departureDate
                ? new Date(params.departureDate)
                : null;
            form.adults = params.adults || 1;
            form.children = params.children || 0;
            form.infants = params.infants || 0;
            form.selectedClass = params.selectedClass || {
                id: "M",
                name: "Economy",
            };
        } else if (params.travelMode === "round_trip") {
            formRound.from = params.from || "";
            formRound.to = params.to || "";
            formRound.departureDate = params.departureDate
                ? new Date(params.departureDate)
                : null;
            formRound.arrivalDate = params.arrivalDate
                ? new Date(params.arrivalDate)
                : null;
            formRound.adults = params.adults || 1;
            formRound.children = params.children || 0;
            formRound.infants = params.infants || 0;
            formRound.selectedClass = params.selectedClass || {
                id: "M",
                name: "Economy",
            };
        } else if (
            params.travelMode === "multi_city" &&
            params.multiCityFlights
        ) {
            multiCityFlights.value = params.multiCityFlights;
            formMultCity.adults = params.adults || 1;
            formMultCity.children = params.children || 0;
            formMultCity.infants = params.infants || 0;
            formMultCity.selectedClass = params.selectedClass || {
                id: "M",
                name: "Economy",
            };
        }

        showRestoreBanner.value = true;
        // Auto-dismiss the banner after 6 seconds
        setTimeout(() => {
            showRestoreBanner.value = false;
        }, 6000);
    } else if (props.flights && props.flights.length > 0) {
        // Initialize from server-side rendered props
        allResults.value = props.flights;
        searchResults.value = props.flights;
        resultsDate.value = props.flightDate || '';
        resultsDeparture.value = props.departure || '';
        resultsArrival.value = props.arrival || '';
        resultsAirlines.value = props.airlines || [];
        minFinalPrice.value = props.minTicketPrice || 0;
        maxFinalPrice.value = props.maxTicketPrice || 500000; // Sensible default if 0
    }
});

onUnmounted(() => {
    document.removeEventListener("click", handleClickOutside);
});

const handleMainCountrySelection = (airport) => {
    form.from = airport.iata_code;
    showMainCountriesDropdown.value = false;
};

// Airport autocomplete states
const showFromDropdown = ref(false);
const showToDropdown = ref(false);
const fromAirports = ref([]);
const toAirports = ref([]);

// Display names for airport inputs (shows airport name, but form stores code)
const fromDisplayName = ref("");
const toDisplayName = ref("");
const fromDisplayNameRound = ref("");
const toDisplayNameRound = ref("");

const multiCityFlights = ref([
    {
        from: "",
        to: "",
        fromDisplayName: "",
        toDisplayName: "",
        departureDate: null,
        showFromDropdown: false,
        showToDropdown: false,
        fromResults: [],
        toResults: [],
    },
]);

const addMultiCityFlight = () => {
    multiCityFlights.value.push({
        from: "",
        to: "",
        fromDisplayName: "",
        toDisplayName: "",
        departureDate: null,
        showFromDropdown: false,
        showToDropdown: false,
        fromResults: [],
        toResults: [],
    });
};

const removeMultiCityFlight = (index) => {
    if (multiCityFlights.value.length > 1) {
        multiCityFlights.value.splice(index, 1);
    }
};

const minDate = new Date();
const maxDate = new Date();
maxDate.setFullYear(maxDate.getFullYear() + 1);
const toast = useToast();

// Passenger dropdown states
const showPassengerDropdown = ref(false);
const showMainCountriesDropdown = ref(false);
const showPassengerDropdownRound = ref(false);
const showPassengerDropdownMulti = ref(false);
const showMainCountriesDropdownFrom = ref(false);
const showMainCountriesDropdownTo = ref(false);

const passengerDropdownRef = ref(null);
const passengerDropdownRoundRef = ref(null);
const passengerDropdownMultiRef = ref(null);
const passengerButtonRef = ref(null);
const passengerButtonRoundRef = ref(null);
const passengerButtonMultiRef = ref(null);
const airportSelectorFromRef = ref(null);
const airportSelectorToRef = ref(null);

const airClass = [
    { id: "M", name: "Economy" },
    { id: "M,W", name: "Economy/premium economy" },
    { id: "W", name: "Premium economy" },
    { id: "C,F", name: "Business/first" },
    { id: "C", name: "Business" },
    { id: "F", name: "First" },
];

const form = useForm({
    travelMode: "one_way",
    from: "",
    to: "",
    departureDate: null,
    adults: props.adults ?? 1,
    children: props.children ?? 0,
    infants: props.infants ?? 0,
    selectedClass: { id: "M", name: "Economy" },
});

const formRound = useForm({
    travelMode: "round_trip",
    from: "",
    to: "",
    departureDate: null,
    arrivalDate: null,
    adults: props.adults ?? 1,
    children: props.children ?? 0,
    infants: props.infants ?? 0,
    selectedClass: { id: "M", name: "Economy" },
});

const formMultCity = useForm({
    travelMode: "multi_city",
    flights: [],
    adults: props.adults ?? 1,
    children: props.children ?? 0,
    infants: props.infants ?? 0,
    selectedClass: { id: "M", name: "Economy" },
});

// Airport search function
const searchAirports = async (
    searchTerm,
    isFrom = true,
    flightIndex = null
) => {
    if (!searchTerm || searchTerm.length < 2) return;
    showMainCountriesDropdownFrom.value = false;
    showMainCountriesDropdownTo.value = false;
    try {
        const response = await fetch(
            `/flights/airports/search?q=${searchTerm}`
        );
        const data = await response.json();

        if (flightIndex !== null) {
            // For multi-city flights
            if (isFrom) {
                multiCityFlights.value[flightIndex].fromResults = data;
            } else {
                multiCityFlights.value[flightIndex].toResults = data;
            }
        } else {
            if (isFrom) {
                fromAirports.value = data;
            } else {
                toAirports.value = data;
            }
        }
    } catch (error) {
        console.error("Error searching airports:", error);
    }
};

const handleMainCountrySelectionFrom = (airport) => {
    if (travelMode.value === "one_way") {
        form.from = airport.iata_code;
        fromDisplayName.value = airport.name;
    } else if (travelMode.value === "round_trip") {
        formRound.from = airport.iata_code;
        fromDisplayNameRound.value = airport.name;
    }
    showMainCountriesDropdownFrom.value = false;
};

const handleMainCountrySelectionTo = (airport) => {
    if (travelMode.value === "one_way") {
        form.to = airport.iata_code;
        toDisplayName.value = airport.name;
    } else if (travelMode.value === "round_trip") {
        formRound.to = airport.iata_code;
        toDisplayNameRound.value = airport.name;
    }
    showMainCountriesDropdownTo.value = false;
};

const handleMainCountrySelectionMultiFrom = (airport, index) => {
    multiCityFlights.value[index].from = airport.iata_code;
    showMainCountriesDropdownFrom.value = false;
};

const handleMainCountrySelectionMultiTo = (airport, index) => {
    multiCityFlights.value[index].to = airport.iata_code;
    showMainCountriesDropdownTo.value = false;
};

// Debounce function
const debounce = (func, wait) => {
    let timeout;
    return (...args) => {
        clearTimeout(timeout);
        timeout = setTimeout(() => func(...args), wait);
    };
};

const debouncedSearch = debounce(searchAirports, 300);

const closeFromDropdown = () => {
    showPassengerDropdown.value = false;
    setTimeout(() => {
        showFromDropdown.value = false;
    }, 200);
};

const closeToDropdown = () => {
    showPassengerDropdown.value = false;
    setTimeout(() => {
        showToDropdown.value = false;
    }, 200);
};

const closeMultiCityFromDropdown = (index) => {
    setTimeout(() => {
        multiCityFlights.value[index].showFromDropdown = false;
    }, 200);
};

const closeMultiCityToDropdown = (index) => {
    setTimeout(() => {
        multiCityFlights.value[index].showToDropdown = false;
    }, 200);
};

const selectAirport = (airport, isFrom = true, flightIndex = null) => {
    if (flightIndex !== null) {
        if (isFrom) {
            multiCityFlights.value[flightIndex].from = airport.code;
            multiCityFlights.value[flightIndex].fromDisplayName = airport.name;
            multiCityFlights.value[flightIndex].showFromDropdown = false;
        } else {
            multiCityFlights.value[flightIndex].to = airport.code;
            multiCityFlights.value[flightIndex].toDisplayName = airport.name;
            multiCityFlights.value[flightIndex].showToDropdown = false;
        }
    } else {
        if (travelMode.value === "one_way") {
            if (isFrom) {
                form.from = airport.code;
                fromDisplayName.value = airport.name;
                showFromDropdown.value = false;
            } else {
                form.to = airport.code;
                toDisplayName.value = airport.name;
                showToDropdown.value = false;
            }
        } else {
            if (isFrom) {
                formRound.from = airport.code;
                fromDisplayNameRound.value = airport.name;
                showFromDropdown.value = false;
            } else {
                formRound.to = airport.code;
                toDisplayNameRound.value = airport.name;
                showToDropdown.value = false;
            }
        }
    }
};

const swapAirports = () => {
    if (travelMode.value === "one_way") {
        const tempCode = form.from;
        const tempName = fromDisplayName.value;
        form.from = form.to;
        fromDisplayName.value = toDisplayName.value;
        form.to = tempCode;
        toDisplayName.value = tempName;
    } else {
        const tempCode = formRound.from;
        const tempName = fromDisplayNameRound.value;
        formRound.from = formRound.to;
        fromDisplayNameRound.value = toDisplayNameRound.value;
        formRound.to = tempCode;
        toDisplayNameRound.value = tempName;
    }
};

const getTotalPassengers = (formData) => {
    return (
        (formData.adults || 0) +
        (formData.children || 0) +
        (formData.infants || 0)
    );
};

const getPassengerSummary = (formData) => {
    const parts = [];
    if (formData.adults > 0) {
        parts.push(
            `${formData.adults} ${formData.adults === 1 ? "Adult" : "Adults"}`
        );
    }
    if (formData.children > 0) {
        parts.push(
            `${formData.children} ${formData.children === 1 ? "Child" : "Children"
            }`
        );
    }
    if (formData.infants > 0) {
        parts.push(
            `${formData.infants} ${formData.infants === 1 ? "Infant" : "Infants"
            }`
        );
    }
    return parts.join(", ") || "1 Adult";
};

function formatCurrency(value) {
    return new Intl.NumberFormat("en-LK", {
        style: "currency",
        currency: "LKR",
        minimumFractionDigits: 2,
    }).format(value);
}

const resetForm = () => {
    if (travelMode.value === "one_way") {
        form.reset();
        form.adults = 1;
        form.children = 0;
        form.infants = 0;
        form.selectedClass = { id: "M", name: "Economy" };
        fromDisplayName.value = "";
        toDisplayName.value = "";
    } else if (travelMode.value === "round_trip") {
        formRound.reset();
        formRound.adults = 1;
        formRound.children = 0;
        formRound.infants = 0;
        formRound.selectedClass = { id: "M", name: "Economy" };
        fromDisplayNameRound.value = "";
        toDisplayNameRound.value = "";
    } else {
        formMultCity.reset();
        formMultCity.adults = 1;
        formMultCity.children = 0;
        formMultCity.infants = 0;
        formMultCity.selectedClass = { id: "M", name: "Economy" };
        multiCityFlights.value = [
            {
                from: "",
                to: "",
                fromDisplayName: "",
                toDisplayName: "",
                departureDate: null,
                showFromDropdown: false,
                showToDropdown: false,
                fromResults: [],
                toResults: [],
            },
        ];
    }
    allResults.value = [];
    searchResults.value = [];
    showRestoreBanner.value = false;
    flightSearchStore.clearResults();
};

const submitForm = () => {
    if (travelMode.value === "one_way") {
        if (
            !form.from ||
            !form.to ||
            !form.departureDate ||
            !form.adults ||
            !form.selectedClass
        ) {
            if (!form.from)
                toast.add({
                    severity: "warn",
                    summary: "Validation",
                    detail: "Flying From is required",
                    life: 3000,
                });
            if (!form.to)
                toast.add({
                    severity: "warn",
                    summary: "Validation",
                    detail: "Destination is required",
                    life: 3000,
                });
            if (!form.departureDate)
                toast.add({
                    severity: "warn",
                    summary: "Validation",
                    detail: "Departure Date is required",
                    life: 3000,
                });
            if (!form.adults)
                toast.add({
                    severity: "warn",
                    summary: "Validation",
                    detail: "At least 1 Adult is required",
                    life: 3000,
                });
            if (!form.selectedClass)
                toast.add({
                    severity: "warn",
                    summary: "Validation",
                    detail: "Please select a class",
                    life: 3000,
                });
            return;
        }

        // Convert date to local date string for API without mutating form state directly
        // This prevents DatePicker crashes
        const currentDepartureDate = form.departureDate;

        form.transform((data) => ({
            ...data,
            departureDate: data.departureDate instanceof Date
                ? data.departureDate.toLocaleDateString('en-CA')
                : data.departureDate
        })).post("/flights/search", {
            preserveScroll: true,
            onSuccess: (res) => {
                if (res.props.success) {
                    expandedFlightIndex.value = null;
                    toast.add({
                        severity: "success",
                        summary: "Flights Found",
                        detail: `${res.props.flights.length} options available`,
                        life: 4000,
                    });
                    allResults.value = res.props.flights;
                    searchResults.value = res.props.flights;
                    resultsDate.value = res.props.flightDate;
                    resultsDeparture.value = res.props.departure;
                    resultsArrival.value = res.props.arrival;
                    resultsAirlines.value = res.props.airlines;
                    minFinalPrice.value = parseFloat(res.props.minTicketPrice);

                    // Handle max price initialization- if 0 from backend, calculate from results
                    let maxP = parseFloat(res.props.maxTicketPrice);
                    if (!maxP || maxP === 0) {
                        maxP = res.props.flights.length > 0
                            ? Math.max(...res.props.flights.map(f => f.price?.basicPrice || f.price?.finalPrice || 0))
                            : 500000;
                    }
                    maxFinalPrice.value = maxP;

                    displayMinPrice.value = formatCurrency(
                        res.props.minTicketPrice
                    );

                    // Get nonstop first flight price
                    const nonStopResult = getNonStopFlightPrice(
                        res.props.flights
                    );
                    nonstopFirstTicketPrice.value = formatCurrency(
                        nonStopResult.price
                    );

                    // Get shortest duration flight price
                    const shortestResult = getShortestDurationFlightPrice(
                        res.props.flights
                    );
                    shortestDurationTicketPrice.value = formatCurrency(
                        shortestResult.price
                    );

                    // Save to Pinia store for persistence
                    saveSearchToStore();
                } else {
                    allResults.value = [];
                    searchResults.value = [];
                    expandedFlightIndex.value = null;
                    toast.add({
                        severity: "error",
                        summary: "Sorry, Please try again",
                        detail: res.props.message,
                        life: 4000,
                    });
                }
            },
            onError: (errors) => {
                allResults.value = [];
                searchResults.value = [];
                expandedFlightIndex.value = null;
                Object.values(errors).forEach((error) => {
                    toast.add({
                        severity: "error",
                        summary: "Validation Error",
                        detail: error,
                        life: 4000,
                    });
                });
            },
        });
    } else if (travelMode.value === "round_trip") {
        if (
            !formRound.from ||
            !formRound.to ||
            !formRound.departureDate ||
            !formRound.arrivalDate ||
            !formRound.adults ||
            !formRound.selectedClass
        ) {
            if (!formRound.from)
                toast.add({
                    severity: "warn",
                    summary: "Validation",
                    detail: "Flying From is required",
                    life: 3000,
                });
            if (!formRound.to)
                toast.add({
                    severity: "warn",
                    summary: "Validation",
                    detail: "Destination is required",
                    life: 3000,
                });
            if (!formRound.departureDate)
                toast.add({
                    severity: "warn",
                    summary: "Validation",
                    detail: "Departure Date is required",
                    life: 3000,
                });
            if (!formRound.arrivalDate)
                toast.add({
                    severity: "warn",
                    summary: "Validation",
                    detail: "Return Date is required",
                    life: 3000,
                });
            if (!formRound.adults)
                toast.add({
                    severity: "warn",
                    summary: "Validation",
                    detail: "At least 1 Adult is required",
                    life: 3000,
                });
            if (!formRound.selectedClass)
                toast.add({
                    severity: "warn",
                    summary: "Validation",
                    detail: "Please select a class",
                    life: 3000,
                });
            return;
        }

        // Use transform instead of direct mutation to avoid DatePicker crashes
        formRound.transform((data) => ({
            ...data,
            departureDate: data.departureDate instanceof Date
                ? data.departureDate.toLocaleDateString('en-CA')
                : data.departureDate,
            arrivalDate: data.arrivalDate instanceof Date
                ? data.arrivalDate.toLocaleDateString('en-CA')
                : data.arrivalDate
        })).post("/flights/search", {
            preserveScroll: true,
            onSuccess: (res) => {
                if (res.props.success) {
                    expandedFlightIndex.value = null;
                    toast.add({
                        severity: "success",
                        summary: "Flights Found",
                        detail: `${res.props.flights.length} options available`,
                        life: 4000,
                    });
                    allResults.value = res.props.flights;
                    searchResults.value = res.props.flights;
                    resultsDate.value = res.props.flightDate;
                    resultsDeparture.value = res.props.departure;
                    resultsArrival.value = res.props.arrival;
                    resultsAirlines.value = res.props.airlines;
                    minFinalPrice.value = parseFloat(res.props.minTicketPrice);

                    // Handle max price initialization
                    let maxP = parseFloat(res.props.maxTicketPrice);
                    if (!maxP || maxP === 0) {
                        maxP = res.props.flights.length > 0
                            ? Math.max(...res.props.flights.map(f => f.price?.basicPrice || f.price?.finalPrice || 0))
                            : 500000;
                    }
                    maxFinalPrice.value = maxP;

                    displayMinPrice.value = formatCurrency(
                        res.props.minTicketPrice
                    );

                    // Get nonstop first flight price
                    const nonStopResult = getNonStopFlightPrice(
                        res.props.flights
                    );
                    nonstopFirstTicketPrice.value = formatCurrency(
                        nonStopResult.price
                    );

                    // Get shortest duration flight price
                    const shortestResult = getShortestDurationFlightPrice(
                        res.props.flights
                    );
                    shortestDurationTicketPrice.value = formatCurrency(
                        shortestResult.price
                    );

                    // Save to Pinia store for persistence
                    saveSearchToStore();
                } else {
                    allResults.value = [];
                    searchResults.value = [];
                    expandedFlightIndex.value = null;
                    toast.add({
                        severity: "error",
                        summary: "Sorry, Please try again",
                        detail: res.props.message,
                        life: 4000,
                    });
                }
            },
            onError: (errors) => {
                allResults.value = [];
                searchResults.value = [];
                expandedFlightIndex.value = null;
                Object.values(errors).forEach((error) => {
                    toast.add({
                        severity: "error",
                        summary: "Validation Error",
                        detail: error,
                        life: 4000,
                    });
                });
            },
        });
    } else if (travelMode.value === "multi_city") {
        formMultCity.transform((data) => ({
            ...data,
            flights: data.flights.map(f => ({
                ...f,
                departureDate: f.departureDate instanceof Date
                    ? f.departureDate.toLocaleDateString('en-CA')
                    : f.departureDate
            }))
        })).post("/flights/search", {
            preserveScroll: true,
            onSuccess: (res) => {
                expandedFlightIndex.value = null;
                if (res.props.success) {
                    toast.add({
                        severity: "success",
                        summary: "Flights Found",
                        detail: `${res.props.flights.length} options available`,
                        life: 4000,
                    });
                    allResults.value = res.props.flights;
                    searchResults.value = res.props.flights;
                    resultsDate.value = res.props.flightDate;
                    resultsDeparture.value = res.props.departure;
                    resultsArrival.value = res.props.arrival;
                    resultsAirlines.value = res.props.airlines;
                    minFinalPrice.value = parseFloat(res.props.minTicketPrice);

                    // Handle max price initialization
                    let maxP = parseFloat(res.props.maxTicketPrice);
                    if (!maxP || maxP === 0) {
                        maxP = res.props.flights.length > 0
                            ? Math.max(...res.props.flights.map(f => f.price?.basicPrice || f.price?.finalPrice || 0))
                            : 500000;
                    }
                    maxFinalPrice.value = maxP;

                    displayMinPrice.value = formatCurrency(
                        res.props.minTicketPrice
                    );

                    // Get nonstop first flight price
                    const nonStopResult = getNonStopFlightPrice(
                        res.props.flights
                    );
                    nonstopFirstTicketPrice.value = formatCurrency(
                        nonStopResult.price
                    );

                    // Get shortest duration flight price
                    const shortestResult = getShortestDurationFlightPrice(
                        res.props.flights
                    );
                    shortestDurationTicketPrice.value = formatCurrency(
                        shortestResult.price
                    );

                    // Save to Pinia store for persistence
                    saveSearchToStore();
                } else {
                    allResults.value = [];
                    searchResults.value = [];
                    expandedFlightIndex.value = null;
                    toast.add({
                        severity: "error",
                        summary: "Sorry, Please try again",
                        detail: res.props.message,
                        life: 4000,
                    });
                }
            },
            onError: (errors) => {
                allResults.value = [];
                searchResults.value = [];
                expandedFlightIndex.value = null;
                Object.values(errors).forEach((error) => {
                    toast.add({
                        severity: "error",
                        summary: "Validation Error",
                        detail: error,
                        life: 4000,
                    });
                });
            },
        });
    }
};

// Helper to save current search state to Pinia store
const saveSearchToStore = () => {
    const currentForm =
        travelMode.value === "round_trip"
            ? formRound
            : travelMode.value === "multi_city"
                ? formMultCity
                : form;

    flightSearchStore.saveSearchResults({
        flights: allResults.value,
        filteredFlights: searchResults.value,
        searchParams: {
            travelMode: travelMode.value,
            from: currentForm.from || "",
            to: currentForm.to || "",
            fromDisplayName: fromDisplayName.value,
            toDisplayName: toDisplayName.value,
            fromDisplayNameRound: fromDisplayNameRound.value,
            toDisplayNameRound: toDisplayNameRound.value,
            departureDate: currentForm.departureDate,
            arrivalDate:
                travelMode.value === "round_trip"
                    ? formRound.arrivalDate
                    : null,
            adults: currentForm.adults,
            children: currentForm.children,
            infants: currentForm.infants,
            selectedClass: currentForm.selectedClass,
            multiCityFlights:
                travelMode.value === "multi_city" ? multiCityFlights.value : [],
        },
        flightMeta: {
            flightDate: resultsDate.value,
            departure: resultsDeparture.value,
            arrival: resultsArrival.value,
            airlines: resultsAirlines.value,
            minFinalPrice: minFinalPrice.value,
            maxFinalPrice: maxFinalPrice.value,
            minTicketPrice: displayMinPrice.value,
            nonstopFirstTicketPrice: nonstopFirstTicketPrice.value,
            shortestDurationTicketPrice: shortestDurationTicketPrice.value,
        },
    });
};

const loadPricingForFlight = async (flight) => {
    if (flight.pricing_loading || flight.pricing_rules || flight.pricing_error) return;

    flight.pricing_loading = true;
    flight.pricing_error = null;

    try {
        const currentForm =
            travelMode.value === "one_way"
                ? form
                : travelMode.value === "round_trip"
                    ? formRound
                    : formMultCity;

        const response = await axios.post(route("flights.fetch-pricing"), {
            flight,
            adults: currentForm.adults,
            children: currentForm.children,
            infants: currentForm.infants,
        });
        console.log("Pricing response for", flight.refNumber, response.data);
        const pricingData = Array.isArray(response.data)
            ? response.data[0]
            : response.data;

        // Check if backend returned an error
        if (pricingData && pricingData.error) {
            console.error("Backend pricing error for", flight.refNumber, pricingData.error);
            flight.pricing_error = pricingData.error;
        } else if (pricingData && pricingData.price) {
            // SUCCESS: Backend returned price data
            flight.price = {
                ...flight.price,
                ...pricingData.price,
                parsedRules: pricingData.parsedRules
            };
            flight.pricing_rules = pricingData.pricing_rules;
            if (pricingData.fare_family) {
                flight.fare_family = pricingData.fare_family;
            }

            // Update store for persistence
            flightSearchStore.updateFlightPricing(flight.refNumber, pricingData);
        } else {
            // Unexpected response structure
            console.warn("Unexpected pricing response for", flight.refNumber, pricingData);
            flight.pricing_error = "Unable to load pricing information";
        }
    } catch (e) {
        console.error("Failed to load pricing for flight", flight.refNumber, e);
        flight.pricing_error = "Failed to fetch pricing. Please try again.";
    } finally {
        // ALWAYS clear loading flag
        flight.pricing_loading = false;
    }
};

const currentPage = ref(1);
const perPage = 10;

const paginatedFlights = computed(() => {
    if (!searchResults.value || !Array.isArray(searchResults.value)) return [];
    const start = (currentPage.value - 1) * perPage;
    return searchResults.value.slice(start, start + perPage);
});

const totalPages = computed(() => {
    return Math.ceil(searchResults.value.length / perPage);
});

// Watch for changes in paginated results and load pricing for flights that don't have it
watch(
    paginatedFlights,
    (newFlights) => {
        if (!newFlights || !Array.isArray(newFlights)) return;
        newFlights.forEach((flight) => {
            if (flight && !flight.pricing_rules && !flight.pricing_loading && !flight.pricing_error) {
                loadPricingForFlight(flight);
            }
        });
    },
    { immediate: true, deep: false }
);

// Watch for changes in passenger counts from props (after search) and update forms
watch(
    () => [props.adults, props.children, props.infants],
    ([newAdults, newChildren, newInfants]) => {
        if (newAdults !== undefined && newAdults !== null) {
            form.adults = newAdults;
            formRound.adults = newAdults;
            formMultCity.adults = newAdults;
        }
        if (newChildren !== undefined && newChildren !== null) {
            form.children = newChildren;
            formRound.children = newChildren;
            formMultCity.children = newChildren;
        }
        if (newInfants !== undefined && newInfants !== null) {
            form.infants = newInfants;
            formRound.infants = newInfants;
            formMultCity.infants = newInfants;
        }
        // Sync to store
        saveSearchToStore();
    }
);

function goToPage(page) {
    if (page >= 1 && page <= totalPages.value) {
        currentPage.value = page;
    }
}

const roundTripDateRange = computed({
    get() {
        if (formRound.departureDate && formRound.arrivalDate) {
            return [formRound.departureDate, formRound.arrivalDate];
        }
        return null;
    },
    set(newRange) {
        if (newRange && Array.isArray(newRange) && newRange.length === 2) {
            formRound.departureDate = newRange[0];
            formRound.arrivalDate = newRange[1];
        } else {
            formRound.departureDate = null;
            formRound.arrivalDate = null;
        }
    },
});

const handleFilterChange = (filterData) => {
    let tempFiltered = [...allResults.value];

    // Price filter - check both basicPrice and finalPrice for robustness
    if (
        filterData.minPrice !== undefined &&
        filterData.maxPrice !== undefined
    ) {
        tempFiltered = tempFiltered.filter((flight) => {
            const price =
                flight.price?.basicPrice || flight.price?.finalPrice || 0;
            return price >= filterData.minPrice && price <= filterData.maxPrice;
        });
    }

    // Airline filter
    if (filterData.selectedAirlines && filterData.selectedAirlines.length > 0) {
        tempFiltered = tempFiltered.filter((flight) =>
            flight.flightInfo?.some((segment) =>
                filterData.selectedAirlines.includes(segment.airlineCode)
            )
        );
        selectedAirlines.value = filterData.selectedAirlines;
    } else {
        selectedAirlines.value = [];
    }

    // Category filters
    if (
        filterData.selectedCategories &&
        filterData.selectedCategories.length > 0
    ) {
        selectedCategories.value = filterData.selectedCategories;

        // Nonstop only - filter to single-segment flights
        if (filterData.selectedCategories.includes("Nonstop only")) {
            tempFiltered = tempFiltered.filter(
                (flight) => flight.flightInfo && flight.flightInfo.length === 1
            );
        }

        // Free baggage filter - check fares for baggage info, or include all if fares not available
        if (filterData.selectedCategories.includes("Includes free baggage")) {
            tempFiltered = tempFiltered.filter((flight) => {
                // If fares exist, check for baggage
                if (flight.price?.fares && flight.price.fares.length > 0) {
                    return flight.price.fares.some(
                        (fare) =>
                            fare.baggage &&
                            (fare.baggage.checked || fare.baggage.carry)
                    );
                }
                // If no fares array, assume baggage might be included (most flights have basic baggage)
                return true;
            });
        }

        // Carry-on baggage filter
        if (
            filterData.selectedCategories.includes("Carry-on baggage included")
        ) {
            tempFiltered = tempFiltered.filter((flight) => {
                if (flight.price?.fares && flight.price.fares.length > 0) {
                    return flight.price.fares.some(
                        (fare) => fare.baggage && fare.baggage.carry
                    );
                }
                // If no fares array, assume carry-on might be included
                return true;
            });
        }
    } else {
        selectedCategories.value = [];
    }

    // Stop filter
    if (filterData.selectedStop && filterData.selectedStop.length > 0) {
        if (filterData.selectedStop.includes("1 Transfer Or Less")) {
            tempFiltered = tempFiltered.filter(
                (flight) => flight.flightInfo && flight.flightInfo.length <= 2
            );
        }
    }

    searchResults.value = tempFiltered;
    currentPage.value = 1;
};

const handleFilterReset = () => {
    selectedAirlines.value = [];
    selectedCategories.value = [];
    searchResults.value = allResults.value;
    currentPage.value = 1;
};

const tripTypes = [
    { label: "One Way", value: "one_way" },
    { label: "Round Trip", value: "round_trip" },
    { label: "Multi City", value: "multi_city" },
];

// Calculate total flight duration in minutes
const calculateFlightDuration = (flightInfo) => {
    let totalMinutes = 0;

    flightInfo.forEach((segment) => {
        const duration = segment.duration;
        const hourMatch = duration.match(/(\d+)\s*H/);
        const minMatch = duration.match(/(\d+)\s*Min/);

        const hours = hourMatch ? parseInt(hourMatch[1]) : 0;
        const minutes = minMatch ? parseInt(minMatch[1]) : 0;

        totalMinutes += hours * 60 + minutes;
    });

    return totalMinutes;
};

// Parse time string to minutes from midnight
const parseTimeToMinutes = (dateTime) => {
    // Format: "310126,04:00" (DDMMYY,HH:MM)
    const timePart = dateTime.split(",")[1];
    const [hours, minutes] = timePart.split(":").map(Number);
    return hours * 60 + minutes;
};

// Find earliest departing non-stop flight price
const getNonStopFlightPrice = (flights) => {
    const nonStopFlights = flights.filter(
        (flight) => flight.flightInfo.length === 1
    );

    if (nonStopFlights.length === 0) {
        return {
            success: false,
            message: "No non-stop flights available",
            price: null,
        };
    }

    // Find the earliest departing non-stop flight
    let earliestFlight = null;
    let earliestTime = Infinity;

    console.log(nonStopFlights);

    nonStopFlights.forEach((flight) => {
        const departureTime = parseTimeToMinutes(
            flight.flightInfo[0].departureTime
        );

        if (departureTime < earliestTime) {
            earliestTime = departureTime;
            earliestFlight = flight;
        }
    });

    const primaryPassenger = earliestFlight.price.passengerDetails
        ? earliestFlight.price.passengerDetails.find((p) => p.passengerType === "Adult") || earliestFlight.price.passengerDetails[0]
        : null;

    return {
        success: true,
        price: primaryPassenger ? primaryPassenger.finalPrice : earliestFlight.price.finalPrice,
        refNumber: earliestFlight.refNumber,
        flightCode: earliestFlight.flightInfo[0].flightCode,
        departureTime: earliestFlight.flightInfo[0].departureTime,
        flight: earliestFlight,
    };
};

// Find shortest duration flight price
const getShortestDurationFlightPrice = (flights) => {
    if (!flights || allResults.length === 0) {
        return { success: false, message: "No flights available", price: null };
    }

    let shortestFlight = null;
    let shortestDuration = Infinity;

    flights.forEach((flight) => {
        const duration = calculateFlightDuration(flight.flightInfo);
        if (duration < shortestDuration) {
            shortestDuration = duration;
            shortestFlight = flight;
        }
    });

    if (!shortestFlight) {
        return {
            success: false,
            message: "Could not determine shortest flight",
            price: null,
        };
    }

    const primaryPassenger = shortestFlight.price?.passengerDetails
        ? shortestFlight.price.passengerDetails.find((p) => p.passengerType === "Adult") || shortestFlight.price.passengerDetails[0]
        : null;

    const hours = Math.floor(shortestDuration / 60);
    const minutes = shortestDuration % 60;
    const durationText = `${hours}h ${minutes}m`;

    return {
        success: true,
        price: primaryPassenger ? primaryPassenger.finalPrice : shortestFlight.price.finalPrice,
        duration: shortestDuration,
        durationFormatted: durationText,
        refNumber: shortestFlight.refNumber,
        flightCodes: shortestFlight.flightInfo
            .map((f) => f.flightCode)
            .join(" → "),
        segments: shortestFlight.flightInfo.length,
        flight: shortestFlight,
    };
};

// Helper functions for passenger increment/decrement with validation
const incrementAdults = (formData) => {
    const total = getTotalPassengers(formData);
    if (total >= 9) {
        toast.add({
            severity: "warn",
            summary: "Maximum Passengers",
            detail: "Maximum 9 passengers allowed",
            life: 3000,
        });
        return;
    }
    formData.adults++;
};

const decrementAdults = (formData) => {
    if (formData.adults <= 1) return;

    // Check if reducing adults would violate infant rules
    if (formData.infants > 0 && formData.adults - 1 < formData.infants) {
        toast.add({
            severity: "warn",
            summary: "Restriction",
            detail: "Number of adults cannot be less than infants",
            life: 3000,
        });
        return;
    }

    // Check strict rule: If 2 infants, must have 2 adults
    if (formData.infants >= 2 && formData.adults - 1 < 2) {
        toast.add({
            severity: "warn",
            summary: "Restriction",
            detail: "Minimum 2 adults required for 2 infants",
            life: 3000,
        });
        return;
    }

    formData.adults--;
};

const incrementChildren = (formData) => {
    const total = getTotalPassengers(formData);
    if (total >= 9) {
        toast.add({
            severity: "warn",
            summary: "Maximum Passengers",
            detail: "Maximum 9 passengers allowed",
            life: 3000,
        });
        return;
    }

    // Ensure at least 1 adult exists (standard rule, though adults min is 1)
    if (formData.adults < 1) {
        toast.add({
            severity: "warn",
            summary: "Restriction",
            detail: "Minimum 1 adult required when travelling with children",
            life: 3000,
        });
        return;
    }

    formData.children++;
};

const decrementChildren = (formData) => {
    if (formData.children > 0) {
        formData.children--;
    }
};

const incrementInfants = (formData) => {
    const total = getTotalPassengers(formData);
    if (total >= 9) {
        toast.add({
            severity: "warn",
            summary: "Maximum Passengers",
            detail: "Maximum 9 passengers allowed",
            life: 3000,
        });
        return;
    }

    if (formData.infants >= 2) {
        toast.add({
            severity: "warn",
            summary: "Maximum Infants",
            detail: "Maximum 2 infants allowed",
            life: 3000,
        });
        return;
    }

    // Check if adding infant would exceed adult count
    if (formData.infants + 1 > formData.adults) {
        toast.add({
            severity: "warn",
            summary: "Restriction",
            detail: "Cannot have more infants than adults",
            life: 3000,
        });
        return;
    }

    formData.infants++;
};

const decrementInfants = (formData) => {
    if (formData.infants > 0) {
        formData.infants--;
    }
};

// Get minimum date for multi-city flight
const getMinDateForMultiCityFlight = (index) => {
    if (index === 0) {
        return minDate;
    }
    const previousFlight = multiCityFlights.value[index - 1];
    if (previousFlight.departureDate) {
        return new Date(previousFlight.departureDate);
    }
    return minDate;
};

const generateQuotationNo = () => {
    const now = new Date();
    const datePart =
        now.getDate().toString().padStart(2, "0") +
        (now.getMonth() + 1).toString().padStart(2, "0") +
        now.getFullYear();
    const randomPart = Math.floor(10000 + Math.random() * 90000);
    return `Q${datePart}-${randomPart}`;
};

const downloadQuotationPDF = async () => {
    if (searchResults.value.length === 0) {
        toast.add({
            severity: "warn",
            summary: "No Flights",
            detail: "Please search for flights first",
            life: 3000,
        });
        return;
    }

    try {
        isGeneratingQuotation.value = true;

        // Use selected flights if any, otherwise fallback to top 3
        const flightsToExport =
            selectedFlights.value.length > 0
                ? selectedFlights.value
                : searchResults.value.slice(0, 3);

        const response = await axios.post(
            route("flights.quotation.pdf"),
            {
                flights: flightsToExport,
                quotationNo: generateQuotationNo(),
            },
            {
                responseType: "blob",
            }
        );

        // Create a link to download the PDF
        const url = window.URL.createObjectURL(new Blob([response.data]));
        const link = document.createElement("a");
        link.href = url;
        link.setAttribute(
            "download",
            `Quotation_${new Date().toISOString().slice(0, 10)}.pdf`
        );
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);

        const detailMsg =
            selectedFlights.value.length > 0
                ? `Quotation with ${selectedFlights.value.length} selected flights generated`
                : "Quotation with top 3 flights generated";

        toast.add({
            severity: "success",
            summary: "Quotation Generated",
            detail: detailMsg,
            life: 3000,
        });
    } catch (error) {
        console.error("Quotation generation error:", error);
        toast.add({
            severity: "error",
            summary: "Generation Failed",
            detail: "Failed to generate quotation PDF via server.",
            life: 4000,
        });
    } finally {
        isGeneratingQuotation.value = false;
    }
};

const getAirlineName = (flightCode) => {
    if (!flightCode) return "";
    const code = flightCode.substring(0, 2).toUpperCase();
    const airline = airlinesData.find((a) => a.iata_designator === code);
    return airline?.airline_name || flightCode;
};

const getAirportName = (code) => {
    const airportNames = {
        CMB: "Bandaranaike International Airport",
        MLE: "Velana International Airport",
        DXB: "Dubai International Airport",
    };
    return airportNames[code] || code;
};

// Quotation Selection Logic
const selectedFlights = ref([]);

const toggleFlightSelection = (flight) => {
    const index = selectedFlights.value.findIndex(
        (f) =>
            f.flightInfo[0].flightCode === flight.flightInfo[0].flightCode &&
            f.flightInfo[0].departureTime ===
            flight.flightInfo[0].departureTime &&
            f.price.finalPrice === flight.price.finalPrice
    );

    if (index > -1) {
        selectedFlights.value.splice(index, 1);
    } else {
        selectedFlights.value.push(flight);
    }
};

const isFlightSelected = (flight) => {
    return selectedFlights.value.some(
        (f) =>
            f.flightInfo[0].flightCode === flight.flightInfo[0].flightCode &&
            f.flightInfo[0].departureTime ===
            flight.flightInfo[0].departureTime &&
            f.price.finalPrice === flight.price.finalPrice
    );
};

// Reset selected flights when new flights are searched
watch(allResults, () => {
    selectedFlights.value = [];
});
</script>

<template>

    <Head title="Flight Booking" />

    <AuthenticatedLayout title="Flight Booking">
        <Toast />
        <DynamicDialog />

        <div class="search-screen">
            <!-- Modern Flight Search Form -->
            <div class="py-2 px-2 sm:px-6 lg:px-8">
                <div class="bg-white shadow-sm sm:rounded-lg">
                    <div class="bg-white rounded-md shadow-lg">
                        <div class="p-6 sm:p-8">
                            <form @submit.prevent="submitForm">
                                <div class="space-y-6">
                                    <!-- Trip Type Selector -->
                                    <div class="flex justify-start gap-2 border-b pb-4">
                                        <button v-for="trip in tripTypes" :key="trip.value" type="button"
                                            @click="travelMode = trip.value" :class="[
                                                'px-6 py-2.5 rounded-lg font-medium text-sm transition-all duration-200',
                                                travelMode === trip.value
                                                    ? 'bg-main text-white shadow-md'
                                                    : 'bg-gray-100 text-gray-700 hover:bg-gray-200',
                                            ]">
                                            {{ trip.label }}
                                        </button>
                                    </div>

                                    <!-- One Way Form -->
                                    <div v-if="travelMode === 'one_way'" class="form-section">
                                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                                            <!-- From Airport -->
                                            <div class="relative">
                                                <label class="block text-xs font-medium text-gray-600 mb-1.5">Leaving
                                                    from</label>
                                                <input type="text" v-model="fromDisplayName" @click="
                                                    showMainCountriesDropdownFrom = true;
                                                showMainCountriesDropdownTo = false;
                                                " @input="
                                                    debouncedSearch(
                                                        $event.target.value,
                                                        true
                                                    )
                                                    " @focus="
                                                            showFromDropdown = true
                                                            " @blur="closeFromDropdown" placeholder="City or airport"
                                                    class="w-full px-4 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-50 transition-all outline-none" />

                                                <!-- Main countries selection -->
                                                <div ref="airportSelectorFromRef">
                                                    <AirportCountrySelector v-if="
                                                        showMainCountriesDropdownFrom
                                                    " :airports="airportsByContinent
                                                        " @airport-selected="
                                                                handleMainCountrySelectionFrom
                                                            " />
                                                </div>

                                                <!-- Airport Dropdown -->
                                                <div v-if="
                                                    showFromDropdown &&
                                                    fromAirports.length > 0
                                                "
                                                    class="absolute z-[100] mt-2 w-full bg-white rounded-lg shadow-xl border border-gray-200 max-h-80 overflow-y-auto">
                                                    <div class="p-2">
                                                        <div class="text-xs font-semibold text-gray-500 px-3 py-2">
                                                            Popular cities
                                                        </div>
                                                        <button v-for="airport in fromAirports" :key="airport.code"
                                                            type="button" @click="
                                                                selectAirport(
                                                                    airport,
                                                                    true
                                                                )
                                                                "
                                                            class="w-full text-left px-3 py-2.5 hover:bg-gray-50 rounded-lg transition-all">
                                                            <div class="flex items-center gap-3">
                                                                <span
                                                                    class="material-icons text-gray-400 text-xl">flight_takeoff</span>
                                                                <div>
                                                                    <div class="font-medium text-gray-900">
                                                                        {{
                                                                            airport.name
                                                                        }}
                                                                    </div>
                                                                    <div class="text-xs text-gray-500">
                                                                        {{
                                                                            airport.code
                                                                        }}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- To Airport -->
                                            <div class="relative">
                                                <label class="block text-xs font-medium text-gray-600 mb-1.5">Going
                                                    to</label>
                                                <input type="text" v-model="toDisplayName" @click="
                                                    showMainCountriesDropdownTo = true;
                                                showMainCountriesDropdownFrom = false;
                                                " @input="
                                                    debouncedSearch(
                                                        $event.target.value,
                                                        false
                                                    )
                                                    " @focus="
                                                            showToDropdown = true
                                                            " @blur="closeToDropdown" placeholder="City or airport"
                                                    class="w-full px-4 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-50 transition-all outline-none" />
                                                <!-- Swap Button -->
                                                <button type="button" @click="swapAirports"
                                                    class="absolute left-[-12px] top-[32px] bg-white border-2 border-main rounded-full hover:bg-blue-50 transition-all z-10"
                                                    title="Swap airports">
                                                    <span class="material-icons text-main text-sm">swap_horiz</span>
                                                </button>
                                                <!-- Main countries selection -->
                                                <div ref="airportSelectorToRef">
                                                    <AirportCountrySelector v-if="
                                                        showMainCountriesDropdownTo
                                                    " :airports="airportsByContinent
                                                        " @airport-selected="
                                                                handleMainCountrySelectionTo
                                                            " />
                                                </div>

                                                <!-- Airport Dropdown -->
                                                <div v-if="
                                                    showToDropdown &&
                                                    toAirports.length > 0
                                                "
                                                    class="absolute z-[100] mt-2 w-full bg-white rounded-lg shadow-xl border border-gray-200 max-h-80 overflow-y-auto">
                                                    <div class="p-2">
                                                        <div class="text-xs font-semibold text-gray-500 px-3 py-2">
                                                            Popular cities
                                                        </div>
                                                        <button v-for="airport in toAirports" :key="airport.code"
                                                            type="button" @click="
                                                                selectAirport(
                                                                    airport,
                                                                    false
                                                                )
                                                                "
                                                            class="w-full text-left px-3 py-2.5 hover:bg-gray-50 rounded-lg transition-all">
                                                            <div class="flex items-center gap-3">
                                                                <span
                                                                    class="material-icons text-gray-400 text-xl">flight_land</span>
                                                                <div>
                                                                    <div class="font-medium text-gray-900">
                                                                        {{
                                                                            airport.name
                                                                        }}
                                                                    </div>
                                                                    <div class="text-xs text-gray-500">
                                                                        {{
                                                                            airport.code
                                                                        }}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Departure Date -->
                                            <div>
                                                <label
                                                    class="block text-xs font-medium text-gray-600 mb-1.5">Departure</label>
                                                <DatePicker
                                                    class="w-full rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all outline-none datePick"
                                                    placeholder="Departure" v-model="form.departureDate"
                                                    :minDate="minDate" :maxDate="maxDate" />
                                            </div>

                                            <!-- Passengers & Class -->
                                            <div class="relative">
                                                <label class="block text-xs font-medium text-gray-600 mb-1.5">Passengers
                                                    & Class</label>
                                                <button type="button" ref="passengerButtonRef" @click="
                                                    showPassengerDropdown =
                                                    !showPassengerDropdown
                                                    "
                                                    class="w-full px-2 py-1.5 rounded-lg border border-gray-300 text-left flex items-center justify-between hover:border-main transition-all">
                                                    <div>
                                                        <div
                                                            class="text-sm font-medium text-gray-500 flex items-center gap-2 truncate">
                                                            <span
                                                                class="material-icons text-gray-400 text-lg">person</span>
                                                            {{
                                                                getPassengerSummary(
                                                                    form
                                                                )
                                                            }}
                                                            ·
                                                            {{
                                                                form
                                                                    .selectedClass
                                                                    ?.name ||
                                                                "Economy"
                                                            }}
                                                        </div>
                                                        <div class="text-xs text-gray-500"></div>
                                                    </div>
                                                    <span class="material-icons text-gray-400">expand_more</span>
                                                </button>

                                                <!-- Passenger Dropdown -->
                                                <div v-if="showPassengerDropdown" ref="passengerDropdownRef"
                                                    class="w-full absolute mt-2 bg-white rounded-md shadow-2xl border border-gray-200 p-3 z-[1000] right-0">
                                                    <!-- Adults -->
                                                    <div class="flex items-center justify-between py-2 border-b">
                                                        <div>
                                                            <div class="font-small text-gray-900">
                                                                Adults
                                                            </div>
                                                            <div class="text-xs text-gray-500">
                                                                12+ years old
                                                            </div>
                                                        </div>
                                                        <div class="flex items-center gap-3">
                                                            <button type="button" @click="
                                                                decrementAdults(
                                                                    form
                                                                )
                                                                " :disabled="form.adults <=
                                                                    1
                                                                    "
                                                                class="w-7 h-7 rounded-full border border-gray-300 flex items-center justify-center hover:bg-gray-100 transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                                                                <span class="material-icons text-sm">remove</span>
                                                            </button>
                                                            <span class="w-8 text-center font-medium">{{
                                                                form.adults
                                                                }}</span>
                                                            <button type="button" @click="
                                                                incrementAdults(
                                                                    form
                                                                )
                                                                "
                                                                class="w-7 h-7 rounded-full bg-main text-white flex items-center justify-center transition-all">
                                                                <span class="material-icons text-sm">add</span>
                                                            </button>
                                                        </div>
                                                    </div>

                                                    <!-- Children -->
                                                    <div class="flex items-center justify-between py-2 border-b">
                                                        <div>
                                                            <div class="font-small text-gray-900">
                                                                Children
                                                            </div>
                                                            <div class="text-xs text-gray-500">
                                                                2–11 years old
                                                            </div>
                                                        </div>
                                                        <div class="flex items-center gap-3">
                                                            <button type="button" @click="
                                                                decrementChildren(
                                                                    form
                                                                )
                                                                " :disabled="form.children <=
                                                                    0
                                                                    "
                                                                class="w-8 h-8 rounded-full border border-gray-300 flex items-center justify-center hover:bg-gray-100 transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                                                                <span class="material-icons text-sm">remove</span>
                                                            </button>
                                                            <span class="w-8 text-center font-medium">{{
                                                                form.children
                                                                }}</span>
                                                            <button type="button" @click="
                                                                incrementChildren(
                                                                    form
                                                                )
                                                                "
                                                                class="w-8 h-8 rounded-full bg-main text-white flex items-center justify-center transition-all">
                                                                <span class="material-icons text-sm">add</span>
                                                            </button>
                                                        </div>
                                                    </div>

                                                    <!-- Infants -->
                                                    <div class="flex items-center justify-between py-2 border-b">
                                                        <div>
                                                            <div class="font-small text-gray-900">
                                                                Infants on lap
                                                            </div>
                                                            <div class="text-xs text-gray-500">
                                                                Under 2 years
                                                                old
                                                            </div>
                                                        </div>
                                                        <div class="flex items-center gap-3">
                                                            <button type="button" @click="
                                                                decrementInfants(
                                                                    form
                                                                )
                                                                " :disabled="form.infants <=
                                                                    0
                                                                    "
                                                                class="w-8 h-8 rounded-full border border-gray-300 flex items-center justify-center hover:bg-gray-100 transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                                                                <span class="material-icons text-sm">remove</span>
                                                            </button>
                                                            <span class="w-8 text-center font-medium">{{
                                                                form.infants
                                                                }}</span>
                                                            <button type="button" @click="
                                                                incrementInfants(
                                                                    form
                                                                )
                                                                "
                                                                class="w-8 h-8 rounded-full bg-main text-white flex items-center justify-center transition-all">
                                                                <span class="material-icons text-sm">add</span>
                                                            </button>
                                                        </div>
                                                    </div>

                                                    <!-- Class Selection -->
                                                    <div class="pt-2">
                                                        <label
                                                            class="block text-sm font-medium text-gray-900 mb-2">Class</label>
                                                        <Select v-model="form.selectedClass
                                                            " :options="airClass" optionLabel="name"
                                                            placeholder="Select Class" class="px-1 text-xs w-full" />
                                                    </div>

                                                    <button type="button" @click="
                                                        showPassengerDropdown = false
                                                        "
                                                        class="w-full mt-3 py-2.5 bg-main text-white rounded-lg font-medium transition-all">
                                                        Done
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Action Buttons -->
                                        <div class="flex mt-3 justify-end">
                                            <button type="submit" :disabled="form.processing"
                                                class="px-4 py-2 bg-main text-white rounded-lg font-semibold text-base transition-all flex items-center justify-center gap-2 disabled:opacity-50">
                                                <span class="material-icons">search</span>
                                                Search
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Round Trip Form -->
                                    <div v-if="travelMode === 'round_trip'" class="form-section">
                                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                                            <!-- From Airport -->
                                            <div class="relative">
                                                <label class="block text-xs font-medium text-gray-600 mb-1.5">Leaving
                                                    from</label>
                                                <input type="text" v-model="fromDisplayNameRound
                                                    " @click="
                                                        showMainCountriesDropdownFrom = true;
                                                    showMainCountriesDropdownTo = false;
                                                    " @input="
                                                        debouncedSearch(
                                                            $event.target.value,
                                                            true
                                                        )
                                                        " @focus="
                                                            showFromDropdown = true
                                                            " @blur="closeFromDropdown" placeholder="City or airport"
                                                    class="w-full px-4 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-50 transition-all outline-none" />

                                                <!-- Main countries selection -->
                                                <div ref="airportSelectorFromRef">
                                                    <AirportCountrySelector v-if="
                                                        showMainCountriesDropdownFrom
                                                    " :airports="airportsByContinent
                                                        " @airport-selected="
                                                                handleMainCountrySelectionFrom
                                                            " />
                                                </div>

                                                <div v-if="
                                                    showFromDropdown &&
                                                    fromAirports.length > 0
                                                "
                                                    class="absolute z-[100] mt-2 w-full bg-white rounded-lg shadow-xl border border-gray-200 max-h-80 overflow-y-auto">
                                                    <div class="p-2">
                                                        <div class="text-xs font-semibold text-gray-500 px-3 py-2">
                                                            Popular cities
                                                        </div>
                                                        <button v-for="airport in fromAirports" :key="airport.code"
                                                            type="button" @click="
                                                                selectAirport(
                                                                    airport,
                                                                    true
                                                                )
                                                                "
                                                            class="w-full text-left px-3 py-2.5 hover:bg-gray-50 rounded-lg transition-all">
                                                            <div class="flex items-center gap-3">
                                                                <span
                                                                    class="material-icons text-gray-400 text-xl">flight_takeoff</span>
                                                                <div>
                                                                    <div class="font-medium text-gray-900">
                                                                        {{
                                                                            airport.name
                                                                        }}
                                                                    </div>
                                                                    <div class="text-xs text-gray-500">
                                                                        {{
                                                                            airport.code
                                                                        }}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- To Airport -->
                                            <div class="relative">
                                                <label class="block text-xs font-medium text-gray-600 mb-1.5">Going
                                                    to</label>
                                                <input type="text" v-model="toDisplayNameRound" @click="
                                                    showMainCountriesDropdownTo = true;
                                                showMainCountriesDropdownFrom = false;
                                                " @input="
                                                    debouncedSearch(
                                                        $event.target.value,
                                                        false
                                                    )
                                                    " @focus="
                                                            showToDropdown = true
                                                            " @blur="closeToDropdown" placeholder="City or airport"
                                                    class="w-full px-4 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-50 transition-all outline-none" />

                                                <!-- Swap Button -->
                                                <button type="button" @click="swapAirports"
                                                    class="absolute left-[-12px] top-[32px] bg-white border-2 border-main rounded-full hover:bg-blue-50 transition-all z-10"
                                                    title="Swap airports">
                                                    <span class="material-icons text-main text-sm">swap_horiz</span>
                                                </button>

                                                <!-- Main countries selection -->
                                                <div ref="airportSelectorToRef">
                                                    <AirportCountrySelector v-if="
                                                        showMainCountriesDropdownTo
                                                    " :airports="airportsByContinent
                                                        " @airport-selected="
                                                                handleMainCountrySelectionTo
                                                            " />
                                                </div>

                                                <div v-if="
                                                    showToDropdown &&
                                                    toAirports.length > 0
                                                "
                                                    class="absolute z-[100] mt-2 w-full bg-white rounded-lg shadow-xl border border-gray-200 max-h-80 overflow-y-auto">
                                                    <div class="p-2">
                                                        <div class="text-xs font-semibold text-gray-500 px-3 py-2">
                                                            Popular cities
                                                        </div>
                                                        <button v-for="airport in toAirports" :key="airport.code"
                                                            type="button" @click="
                                                                selectAirport(
                                                                    airport,
                                                                    false
                                                                )
                                                                "
                                                            class="w-full text-left px-3 py-2.5 hover:bg-gray-50 rounded-lg transition-all">
                                                            <div class="flex items-center gap-3">
                                                                <span
                                                                    class="material-icons text-gray-400 text-xl">flight_land</span>
                                                                <div>
                                                                    <div class="font-medium text-gray-900">
                                                                        {{
                                                                            airport.name
                                                                        }}
                                                                    </div>
                                                                    <div class="text-xs text-gray-500">
                                                                        {{
                                                                            airport.code
                                                                        }}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Date Range for Round Trip -->
                                            <div>
                                                <label class="block text-xs font-medium text-gray-600 mb-1.5">Departure
                                                    & Return</label>

                                                <DatePicker v-model="roundTripDateRange" selectionMode="range"
                                                    :manualInput="false" placeholder="Select departure & return dates"
                                                    class="w-full rounded-lg focus:ring-2 focus:ring-blue-200 transition-all outline-none datePick"
                                                    :showIcon="true" iconDisplay="input" dateFormat="yy-mm-dd"
                                                    :minDate="minDate" :maxDate="maxDate" />
                                            </div>

                                            <div class="relative">
                                                <label class="block text-xs font-medium text-gray-600 mb-1.5">Passengers
                                                    & Class</label>
                                                <button type="button" ref="passengerButtonRoundRef" @click="
                                                    showPassengerDropdownRound =
                                                    !showPassengerDropdownRound
                                                    "
                                                    class="w-full px-2 py-1.5 rounded-lg border border-gray-300 text-left flex items-center justify-between hover:border-main transition-all">
                                                    <div>
                                                        <div
                                                            class="text-sm font-medium text-gray-500 flex items-center gap-2">
                                                            <span
                                                                class="material-icons text-gray-400 text-lg">person</span>
                                                            {{
                                                                getPassengerSummary(
                                                                    formRound
                                                                )
                                                            }}
                                                            ·
                                                            {{
                                                                formRound
                                                                    .selectedClass
                                                                    ?.name ||
                                                                "Economy"
                                                            }}
                                                        </div>
                                                        <div class="text-xs text-gray-500"></div>
                                                    </div>
                                                    <span class="material-icons text-gray-400">expand_more</span>
                                                </button>

                                                <!-- Passenger Dropdown -->
                                                <div v-if="
                                                    showPassengerDropdownRound
                                                " ref="passengerDropdownRoundRef"
                                                    class="w-full absolute mt-2 bg-white rounded-xl shadow-2xl border border-gray-200 p-3 z-[1000] right-0">
                                                    <!-- Adults -->
                                                    <div class="flex items-center justify-between py-2 border-b">
                                                        <div>
                                                            <div class="font-medium text-gray-900">
                                                                Adults
                                                            </div>
                                                            <div class="text-xs text-gray-500">
                                                                12+ years old
                                                            </div>
                                                        </div>
                                                        <div class="flex items-center gap-3">
                                                            <button type="button" @click="
                                                                decrementAdults(
                                                                    formRound
                                                                )
                                                                " :disabled="formRound.adults <=
                                                                    1
                                                                    "
                                                                class="w-7 h-7 rounded-full border border-gray-300 flex items-center justify-center hover:bg-gray-100 transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                                                                <span class="material-icons text-sm">remove</span>
                                                            </button>
                                                            <span class="w-8 text-center font-medium">{{
                                                                formRound.adults
                                                                }}</span>
                                                            <button type="button" @click="
                                                                incrementAdults(
                                                                    formRound
                                                                )
                                                                "
                                                                class="w-7 h-7 rounded-full bg-main text-white flex items-center justify-center transition-all">
                                                                <span class="material-icons text-sm">add</span>
                                                            </button>
                                                        </div>
                                                    </div>

                                                    <!-- Children -->
                                                    <div class="flex items-center justify-between py-2 border-b">
                                                        <div>
                                                            <div class="font-medium text-gray-900">
                                                                Children
                                                            </div>
                                                            <div class="text-xs text-gray-500">
                                                                2–11 years old
                                                            </div>
                                                        </div>
                                                        <div class="flex items-center gap-3">
                                                            <button type="button" @click="
                                                                decrementChildren(
                                                                    formRound
                                                                )
                                                                " :disabled="formRound.children <=
                                                                    0
                                                                    "
                                                                class="w-7 h-7 rounded-full border border-gray-300 flex items-center justify-center hover:bg-gray-100 transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                                                                <span class="material-icons text-sm">remove</span>
                                                            </button>
                                                            <span class="w-8 text-center font-medium">{{
                                                                formRound.children
                                                                }}</span>
                                                            <button type="button" @click="
                                                                incrementChildren(
                                                                    formRound
                                                                )
                                                                "
                                                                class="w-7 h-7 rounded-full bg-main text-white flex items-center justify-center transition-all">
                                                                <span class="material-icons text-sm">add</span>
                                                            </button>
                                                        </div>
                                                    </div>

                                                    <!-- Infants -->
                                                    <div class="flex items-center justify-between py-2 border-b">
                                                        <div>
                                                            <div class="font-medium text-gray-900">
                                                                Infants on lap
                                                            </div>
                                                            <div class="text-xs text-gray-500">
                                                                Under 2 years
                                                                old
                                                            </div>
                                                        </div>
                                                        <div class="flex items-center gap-3">
                                                            <button type="button" @click="
                                                                decrementInfants(
                                                                    formRound
                                                                )
                                                                " :disabled="formRound.infants <=
                                                                    0
                                                                    "
                                                                class="w-7 h-7 rounded-full border border-gray-300 flex items-center justify-center hover:bg-gray-100 transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                                                                <span class="material-icons text-sm">remove</span>
                                                            </button>
                                                            <span class="w-8 text-center font-medium">{{
                                                                formRound.infants
                                                                }}</span>
                                                            <button type="button" @click="
                                                                incrementInfants(
                                                                    formRound
                                                                )
                                                                "
                                                                class="w-7 h-7 rounded-full bg-main text-white flex items-center justify-center transition-all">
                                                                <span class="material-icons text-sm">add</span>
                                                            </button>
                                                        </div>
                                                    </div>

                                                    <!-- Class Selection -->
                                                    <div class="pt-2">
                                                        <label
                                                            class="block text-sm font-medium text-gray-900 mb-2">Class</label>
                                                        <Select v-model="formRound.selectedClass
                                                            " :options="airClass" optionLabel="name"
                                                            placeholder="Select Class" class="px-1 text-xs w-full" />
                                                    </div>

                                                    <button type="button" @click="
                                                        showPassengerDropdownRound = false
                                                        "
                                                        class="w-full mt-2 py-2 bg-main text-white rounded-lg font-medium transition-all">
                                                        Done
                                                    </button>
                                                </div>
                                                <!-- Action Buttons -->
                                                <div class="flex mt-3 justify-end">
                                                    <button type="submit" :disabled="formRound.processing
                                                        "
                                                        class="px-4 py-2 bg-main text-white rounded-lg font-semibold text-base transition-all flex items-center justify-center gap-2 disabled:opacity-50">
                                                        <span class="material-icons">search</span>
                                                        Search
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Multi City Form -->
                                    <div v-if="travelMode === 'multi_city'" class="form-section">
                                        <div class="space-y-4">
                                            <div v-for="(
flight, index
                                                ) in multiCityFlights" :key="index"
                                                class="bg-gray-50 rounded-xl relative">
                                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                                                    <div class="relative">
                                                        <label
                                                            class="block text-xs font-medium text-gray-600 mb-1.5">From</label>
                                                        <input type="text" v-model="flight.from
                                                            " @click="
                                                                showMainCountriesDropdownFrom = true;
                                                            showMainCountriesDropdownTo = false;
                                                            " @input="
                                                                debouncedSearch(
                                                                    $event
                                                                        .target
                                                                        .value,
                                                                    true,
                                                                    index
                                                                )
                                                                " @focus="
                                                                    flight.showFromDropdown = true
                                                                    " @blur="
                                                                    () =>
                                                                        closeMultiCityFromDropdown(
                                                                            index
                                                                        )
                                                                " placeholder="City or airport"
                                                            class="w-full px-4 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-50 transition-all outline-none" />

                                                        <!-- Main countries selection -->
                                                        <div ref="airportSelectorFromRef">
                                                            <AirportCountrySelector v-if="
                                                                showMainCountriesDropdownFrom
                                                            " :airports="airportsByContinent
                                                                " @airport-selected="
                                                                        (airport) =>
                                                                            handleMainCountrySelectionMultiFrom(
                                                                                airport,
                                                                                index
                                                                            )
                                                                    " />
                                                        </div>

                                                        <div v-if="
                                                            flight.showFromDropdown &&
                                                            flight
                                                                .fromResults
                                                                ?.length > 0
                                                        "
                                                            class="absolute z-[100] mt-2 w-full bg-white rounded-lg shadow-xl border border-gray-200 max-h-60 overflow-y-auto">
                                                            <div class="p-2">
                                                                <button v-for="airport in flight.fromResults" :key="airport.code
                                                                    " type="button" @click="
                                                                        selectAirport(
                                                                            airport,
                                                                            true,
                                                                            index
                                                                        )
                                                                        "
                                                                    class="w-full text-left px-3 py-2 hover:bg-gray-50 rounded-lg transition-all">
                                                                    <div class="flex items-center gap-2">
                                                                        <span
                                                                            class="material-icons text-gray-400 text-sm">flight_takeoff</span>
                                                                        <div>
                                                                            <div
                                                                                class="font-medium text-sm text-gray-900">
                                                                                {{
                                                                                    airport.name
                                                                                }}
                                                                            </div>
                                                                            <div class="text-xs text-gray-500">
                                                                                {{
                                                                                    airport.code
                                                                                }}
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="relative">
                                                        <label
                                                            class="block text-xs font-medium text-gray-600 mb-1.5">To</label>
                                                        <input type="text" v-model="flight.to" @click="
                                                            showMainCountriesDropdownTo = true;
                                                        showMainCountriesDropdownFrom = false;
                                                        " @input="
                                                            debouncedSearch(
                                                                $event
                                                                    .target
                                                                    .value,
                                                                false,
                                                                index
                                                            )
                                                            " @focus="
                                                                    flight.showToDropdown = true
                                                                    " @blur="
                                                                    () =>
                                                                        closeMultiCityToDropdown(
                                                                            index
                                                                        )
                                                                " placeholder="City or airport"
                                                            class="w-full px-4 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-50 transition-all outline-none" />

                                                        <!-- Main countries selection -->
                                                        <div ref="airportSelectorToRef">
                                                            <AirportCountrySelector v-if="
                                                                showMainCountriesDropdownTo
                                                            " :airports="airportsByContinent
                                                                " @airport-selected="
                                                                        (airport) =>
                                                                            handleMainCountrySelectionMultiTo(
                                                                                airport,
                                                                                index
                                                                            )
                                                                    " />
                                                        </div>
                                                        <div v-if="
                                                            flight.showToDropdown &&
                                                            flight.toResults
                                                                ?.length > 0
                                                        "
                                                            class="absolute z-[100] mt-2 w-full bg-white rounded-lg shadow-xl border border-gray-200 max-h-60 overflow-y-auto">
                                                            <div class="p-2">
                                                                <button v-for="airport in flight.toResults" :key="airport.code
                                                                    " type="button" @click="
                                                                        selectAirport(
                                                                            airport,
                                                                            false,
                                                                            index
                                                                        )
                                                                        "
                                                                    class="w-full text-left px-3 py-2 hover:bg-gray-50 rounded-lg transition-all">
                                                                    <div class="flex items-center gap-2">
                                                                        <span
                                                                            class="material-icons text-gray-400 text-sm">flight_land</span>
                                                                        <div>
                                                                            <div
                                                                                class="font-medium text-sm text-gray-900">
                                                                                {{
                                                                                    airport.name
                                                                                }}
                                                                            </div>
                                                                            <div class="text-xs text-gray-500">
                                                                                {{
                                                                                    airport.code
                                                                                }}
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="flex items-end gap-2">
                                                        <div class="flex-1">
                                                            <label
                                                                class="block text-xs font-medium text-gray-600 mb-1.5">Departure</label>
                                                            <DatePicker
                                                                class="w-full rounded-lg focus:ring-2 focus:ring-blue-200 transition-all outline-none datePick"
                                                                placeholder="Departure" v-model="flight.departureDate
                                                                    " :minDate="getMinDateForMultiCityFlight(
                                                                        index
                                                                    )
                                                                        " :maxDate="maxDate
                                                                        " />
                                                        </div>

                                                        <div class="flex items-end h-[42px]">
                                                            <button v-if="
                                                                multiCityFlights.length >
                                                                1
                                                            " type="button" @click="
                                                                removeMultiCityFlight(
                                                                    index
                                                                )
                                                                " class="text-main transition-all p-1">
                                                                <span class="material-icons">delete</span>
                                                            </button>
                                                        </div>
                                                    </div>

                                                    <!-- Swap Button for Multi-City -->
                                                    <!-- <div class="flex items-end">
                                                        <button v-if="index < multiCityFlights.length - 1" type="button"
                                                            @click="swapMultiCityAirports(index)"
                                                            class="w-8 h-8 bg-white border-2 border-main rounded-full flex items-center justify-center hover:bg-blue-50 transition-all"
                                                            title="Swap airports">
                                                            <span
                                                                class="material-icons text-main text-sm">swap_horiz</span>
                                                        </button>
                                                    </div> -->
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Passengers & Class Row for Multi-City -->
                                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 sm:mt-[-64px]">
                                            <!-- Empty columns for alignment -->
                                            <div></div>
                                            <div></div>
                                            <div></div>

                                            <!-- Passengers & Class -->
                                            <div class="relative">
                                                <label class="block text-xs font-medium text-gray-600 mb-1.5">Passengers
                                                    & Class</label>
                                                <button type="button" ref="passengerButtonMultiRef" @click="
                                                    showPassengerDropdownMulti =
                                                    !showPassengerDropdownMulti
                                                    "
                                                    class="w-full px-2 py-1.5 rounded-lg border border-gray-300 text-left flex items-center justify-between hover:border-main transition-all">
                                                    <div>
                                                        <div
                                                            class="text-sm font-medium text-gray-500 flex items-center gap-2">
                                                            <span
                                                                class="material-icons text-gray-400 text-lg">person</span>
                                                            {{
                                                                getPassengerSummary(
                                                                    formMultCity
                                                                )
                                                            }}
                                                            ·
                                                            {{
                                                                formMultCity
                                                                    .selectedClass
                                                                    ?.name ||
                                                                "Economy"
                                                            }}
                                                        </div>
                                                        <div class="text-xs text-gray-500"></div>
                                                    </div>
                                                    <span class="material-icons text-gray-400">expand_more</span>
                                                </button>

                                                <!-- Passenger Dropdown -->
                                                <div v-if="
                                                    showPassengerDropdownMulti
                                                " ref="passengerDropdownMultiRef"
                                                    class="w-full absolute mt-2 bg-white rounded-xl shadow-2xl border border-gray-200 p-3 z-[1000] right-0">
                                                    <!-- Adults -->
                                                    <div class="flex items-center justify-between py-2 border-b">
                                                        <div>
                                                            <div class="font-medium text-gray-900">
                                                                Adults
                                                            </div>
                                                            <div class="text-xs text-gray-500">
                                                                12+ years old
                                                            </div>
                                                        </div>
                                                        <div class="flex items-center gap-3">
                                                            <button type="button" @click="
                                                                decrementAdults(
                                                                    formMultCity
                                                                )
                                                                " :disabled="formMultCity.adults <=
                                                                    1
                                                                    "
                                                                class="w-8 h-8 rounded-full border border-gray-300 flex items-center justify-center hover:bg-gray-100 transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                                                                <span class="material-icons text-sm">remove</span>
                                                            </button>
                                                            <span class="w-8 text-center font-medium">{{
                                                                formMultCity.adults
                                                                }}</span>
                                                            <button type="button" @click="
                                                                incrementAdults(
                                                                    formMultCity
                                                                )
                                                                "
                                                                class="w-8 h-8 rounded-full bg-main text-white flex items-center justify-center transition-all">
                                                                <span class="material-icons text-sm">add</span>
                                                            </button>
                                                        </div>
                                                    </div>

                                                    <!-- Children -->
                                                    <div class="flex items-center justify-between py-2 border-b">
                                                        <div>
                                                            <div class="font-medium text-gray-900">
                                                                Children
                                                            </div>
                                                            <div class="text-xs text-gray-500">
                                                                2–11 years old
                                                            </div>
                                                        </div>
                                                        <div class="flex items-center gap-3">
                                                            <button type="button" @click="
                                                                decrementChildren(
                                                                    formMultCity
                                                                )
                                                                " :disabled="formMultCity.children <=
                                                                    0
                                                                    "
                                                                class="w-8 h-8 rounded-full border border-gray-300 flex items-center justify-center hover:bg-gray-100 transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                                                                <span class="material-icons text-sm">remove</span>
                                                            </button>
                                                            <span class="w-8 text-center font-medium">{{
                                                                formMultCity.children
                                                                }}</span>
                                                            <button type="button" @click="
                                                                incrementChildren(
                                                                    formMultCity
                                                                )
                                                                "
                                                                class="w-8 h-8 rounded-full bg-main text-white flex items-center justify-center transition-all">
                                                                <span class="material-icons text-sm">add</span>
                                                            </button>
                                                        </div>
                                                    </div>

                                                    <!-- Infants -->
                                                    <div class="flex items-center justify-between py-2 border-b">
                                                        <div>
                                                            <div class="font-medium text-gray-900">
                                                                Infants on lap
                                                            </div>
                                                            <div class="text-xs text-gray-500">
                                                                Under 2 years
                                                                old
                                                            </div>
                                                        </div>
                                                        <div class="flex items-center gap-3">
                                                            <button type="button" @click="
                                                                decrementInfants(
                                                                    formMultCity
                                                                )
                                                                " :disabled="formMultCity.infants <=
                                                                    0
                                                                    "
                                                                class="w-8 h-8 rounded-full border border-gray-300 flex items-center justify-center hover:bg-gray-100 transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                                                                <span class="material-icons text-sm">remove</span>
                                                            </button>
                                                            <span class="w-8 text-center font-medium">{{
                                                                formMultCity.infants
                                                                }}</span>
                                                            <button type="button" @click="
                                                                incrementInfants(
                                                                    formMultCity
                                                                )
                                                                "
                                                                class="w-8 h-8 rounded-full bg-main text-white flex items-center justify-center transition-all">
                                                                <span class="material-icons text-sm">add</span>
                                                            </button>
                                                        </div>
                                                    </div>

                                                    <!-- Class Selection -->
                                                    <div class="pt-2">
                                                        <label
                                                            class="block text-sm font-medium text-gray-900 mb-2">Class</label>
                                                        <Select v-model="formMultCity.selectedClass
                                                            " :options="airClass" optionLabel="name"
                                                            placeholder="Select Class" class="px-1 text-xs w-full" />
                                                    </div>

                                                    <button type="button" @click="
                                                        showPassengerDropdownMulti = false
                                                        "
                                                        class="w-full mt-2 py-2 bg-main text-white rounded-lg font-medium transition-all">
                                                        Done
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Action Buttons -->
                                        <div class="flex gap-3 mt-7 justify-end">
                                            <button type="button" @click="addMultiCityFlight"
                                                class="px-4 py-2 border-2 border-main text-main rounded-lg font-semibold hover:bg-blue-50 transition-all flex items-center gap-2">
                                                <span class="material-icons">add</span>
                                                Add Another Flight
                                            </button>
                                            <button type="submit"
                                                class="px-4 py-2 bg-main text-white rounded-lg font-semibold text-base transition-all flex items-center justify-center gap-2">
                                                <span class="material-icons">search</span>
                                                Search
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Restored Search Banner -->
                    <transition name="banner-collapse">
                        <div v-if="showRestoreBanner && allResults.length > 0" class="banner-wrapper">
                            <div class="py-2 px-2 sm:px-6 lg:px-8">
                                <div class="relative overflow-hidden rounded-xl shadow-lg">
                                    <!-- Gradient background -->
                                    <div class="absolute inset-0 bg-gradient-to-r from-pink-600 to-pink-700 opacity-95">
                                    </div>
                                    <!-- Decorative pattern -->
                                    <div class="absolute inset-0 opacity-10">
                                        <div
                                            class="absolute top-0 right-0 w-40 h-40 bg-white rounded-full -translate-y-1/2 translate-x-1/2">
                                        </div>
                                        <div
                                            class="absolute bottom-0 left-0 w-24 h-24 bg-white rounded-full translate-y-1/2 -translate-x-1/2">
                                        </div>
                                    </div>
                                    <!-- Content -->
                                    <div class="relative flex items-center justify-between px-5 py-4">
                                        <div class="flex items-center gap-4">
                                            <div
                                                class="flex items-center justify-center w-11 h-11 bg-white/20 backdrop-blur-sm rounded-xl shadow-inner">
                                                <span class="material-icons text-white text-2xl">flight_takeoff</span>
                                            </div>
                                            <div>
                                                <p class="text-white font-bold text-sm tracking-wide">
                                                    Previous Search Restored
                                                </p>
                                                <p class="text-pink-100 text-xs mt-0.5">
                                                    <span class="font-semibold text-white">{{ resultsDeparture }}</span>
                                                    <span class="mx-1.5">→</span>
                                                    <span class="font-semibold text-white">{{ resultsArrival }}</span>
                                                    <span class="mx-2 opacity-60">·</span>
                                                    <span>{{
                                                        allResults.length
                                                        }}
                                                        flights</span>
                                                    <span class="mx-2 opacity-60">·</span>
                                                    <span>{{
                                                        resultsDate
                                                    }}</span>
                                                </p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <button @click="
                                                resetForm();
                                            showRestoreBanner = false;
                                            "
                                                class="text-xs text-pink-200 hover:text-white font-medium px-3 py-1.5 rounded-lg hover:bg-white/10 transition-all">
                                                New Search
                                            </button>
                                            <button @click="
                                                showRestoreBanner = false
                                                "
                                                class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-white/15 transition-all">
                                                <span
                                                    class="material-icons text-white/70 hover:text-white text-lg">close</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </transition>

                    <transition name="results-fade" appear>
                        <div v-if="allResults.length > 0" class="py-2 px-2 sm:px-6 lg:px-8">
                            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                                <div class="p-6 text-gray-900">
                                    <div class="flex flex-col lg:flex-row gap-4">
                                        <!-- Filter Side Panel -->
                                        <div class="w-full lg:w-80 lg:sticky lg:top-4 lg:self-start">
                                            <FilterSidePanel :airlines="resultsAirlines" :selectedAirlines="selectedAirlines
                                                " :selectedCategories="selectedCategories
                                                    " :minFinalPrice="minFinalPrice" :maxFinalPrice="maxFinalPrice"
                                                @filter-change="
                                                    handleFilterChange
                                                " @filter-reset="
                                                    handleFilterReset
                                                " />
                                        </div>

                                        <!-- Flights List -->
                                        <div class="flex-1">
                                            <!-- Flight header -->
                                            <div
                                                class="text-xs sm:text-base relative flex justify-between items-center py-2">
                                                <div class="flex items-center gap-2">
                                                    <div
                                                        class="bg-main text-white rounded-full w-8 h-8 flex items-center justify-center font-bold text-sm">
                                                        {{
                                                            searchResults.length
                                                        }}
                                                    </div>
                                                    <span>Flights
                                                        {{
                                                            searchResults.length !==
                                                                allResults.length
                                                                ? "matched"
                                                                : "found"
                                                        }}</span>
                                                </div>
                                                <div class="flex items-center gap-2">
                                                    <div v-if="
                                                        selectedFlights.length >
                                                        0
                                                    " class="flex items-center gap-2 mr-2 animate-pulse">
                                                        <span
                                                            class="text-[10px] font-bold text-pink-700 bg-pink-50 px-2 py-1 rounded-full border border-pink-200">
                                                            {{
                                                                selectedFlights.length
                                                            }}
                                                            Selected
                                                        </span>
                                                        <button @click="
                                                            selectedFlights =
                                                            []
                                                            "
                                                            class="text-[10px] text-gray-500 hover:text-pink-700 underline font-medium">
                                                            Clear
                                                        </button>
                                                    </div>
                                                    <OutlineButton @click="
                                                        downloadQuotationPDF
                                                    " :disabled="isGeneratingQuotation ||
                                                        allResults.length === 0
                                                        ">
                                                        {{
                                                            isGeneratingQuotation
                                                                ? "Generating..."
                                                                : "Get Quotes"
                                                        }}<span class="material-icons text-lg">request_quote</span>
                                                    </OutlineButton>

                                                    <span class="material-icons text-gray-600">calendar_today</span>

                                                    <span>{{
                                                        resultsDate
                                                    }}</span>
                                                </div>
                                            </div>

                                            <!-- Flight options -->
                                            <div v-if="
                                                searchResults.length > 0
                                            "
                                                class="flex flex-col md:flex-row justify-between items-start md:items-stretch gap-4 mb-4">
                                                <div
                                                    class="w-full flex flex-col sm:flex-row items-center justify-between gap-2">
                                                    <div class="flex-1">
                                                        <div class="bg-gray-50 rounded-lg p-3">
                                                            <div
                                                                class="w-full flex flex-col sm:flex-row items-center justify-between gap-2 sm:gap-4">
                                                                <div class="text-center flex-1">
                                                                    <h4 class="text-xs font-semibold text-gray-600">
                                                                        Nonstop
                                                                        First
                                                                    </h4>
                                                                    <p class="text-sm font-bold text-gray-900">
                                                                        {{
                                                                            nonstopFirstTicketPrice
                                                                        }}
                                                                    </p>
                                                                </div>
                                                                <div
                                                                    class="text-center flex-1 bg-blue-50 rounded px-2 py-1">
                                                                    <h4 class="text-xs font-semibold text-main">
                                                                        Lowest
                                                                        Price
                                                                    </h4>
                                                                    <p class="text-sm font-bold text-main">
                                                                        {{
                                                                            displayMinPrice
                                                                        }}
                                                                    </p>
                                                                </div>
                                                                <div class="text-center flex-1">
                                                                    <h4 class="text-xs font-semibold text-gray-600">
                                                                        Shortest
                                                                        Duration
                                                                    </h4>
                                                                    <p class="text-sm font-bold text-gray-900">
                                                                        {{
                                                                            shortestDurationTicketPrice
                                                                        }}
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Pagination -->
                                                <div class="hidden sm:flex justify-end items-center w-full">
                                                    <div class="flex justify-end items-center flex-wrap gap-1">
                                                        <button
                                                            class="px-3 py-2 rounded disabled:opacity-50 hover:bg-gray-100"
                                                            :disabled="currentPage ===
                                                                1
                                                                " @click="
                                                                    goToPage(
                                                                        currentPage -
                                                                        1
                                                                    )
                                                                    ">
                                                            <span class="material-icons text-sm">chevron_left</span>
                                                        </button>
                                                        <button v-for="page in totalPages" :key="page" @click="
                                                            goToPage(page)
                                                            " class="px-3 py-2 rounded transition-all" :class="page ===
                                                                currentPage
                                                                ? 'bg-main text-white'
                                                                : 'hover:bg-gray-100'
                                                                ">
                                                            {{ page }}
                                                        </button>
                                                        <button
                                                            class="px-3 py-2 rounded disabled:opacity-50 hover:bg-gray-100"
                                                            :disabled="currentPage ===
                                                                totalPages
                                                                " @click="
                                                                    goToPage(
                                                                        currentPage +
                                                                        1
                                                                    )
                                                                    ">
                                                            <span class="material-icons text-sm">chevron_right</span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Flight Cards List -->
                                            <div v-if="
                                                searchResults.length > 0
                                            " class="flex-1">
                                                <div class="p-2 space-y-4">
                                                    <FlightCard2 v-for="(
flight, index
                                                        ) in paginatedFlights" :key="index" :flightInfo="flight.flightInfo
                                                            " :price="flight.price" :flightIndex="index" :isExpanded="expandedFlightIndex ===
                                                                index
                                                                " :isSelected="isFlightSelected(
                                                                flight
                                                            )
                                                                " :searchParams="flightSearchStore.searchParams"
                                                        :isLoadingPricing="flight.pricing_loading"
                                                        :fareFamily="flight.fare_family"
                                                        :pricingError="flight.pricing_error" @toggle-expand="
                                                            toggleExpand
                                                        " @select-change="
                                                            toggleFlightSelection(
                                                                flight
                                                            )
                                                            " />
                                                </div>
                                            </div>

                                            <!-- No Results Message -->
                                            <div v-else class="flex-1">
                                                <div class="text-center p-12 text-gray-500 bg-gray-50 rounded-xl">
                                                    <div class="flex flex-col items-center gap-4">
                                                        <span
                                                            class="material-icons text-6xl text-gray-300">search_off</span>
                                                        <h3 class="text-xl font-bold text-gray-700">
                                                            No flights match
                                                            your filters
                                                        </h3>
                                                        <p class="text-sm">
                                                            Try adjusting your
                                                            filters to see more
                                                            results
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </transition>

                    <!-- Empty State (when no flights) -->
                    <div v-if="allResults.length === 0" class="py-2 px-2 sm:px-6 lg:px-8">
                        <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                            <div class="text-center p-12 text-gray-500">
                                <div class="flex flex-col items-center gap-4">
                                    <span class="material-icons text-6xl text-gray-300">flight_takeoff</span>
                                    <h3 class="text-xl font-bold text-gray-700">
                                        Ready to find your perfect flight?
                                    </h3>
                                    <p class="text-sm text-gray-500">
                                        Enter your travel details above to
                                        search for available flights
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
@media (max-width: 640px) {
    .material-icons {
        font-size: 18px;
    }
}

* {
    transition-property: background-color, border-color, color, fill, stroke;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    transition-duration: 150ms;
}

.overflow-y-auto::-webkit-scrollbar {
    width: 6px;
}

.overflow-y-auto::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.overflow-y-auto::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 10px;
}

.overflow-y-auto::-webkit-scrollbar-thumb:hover {
    background: #555;
}

input:focus,
select:focus,
button:focus {
    outline: none;
}

.absolute {
    animation: slideDown 0.2s ease-out;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

button:not(:disabled):hover {
    transform: translateY(-1px);
}

button:not(:disabled):active {
    transform: translateY(0);
}

.shadow-lg:hover {
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1),
        0 10px 10px -5px rgba(0, 0, 0, 0.04);
}

/* ── Banner collapse transition (smooth height + opacity) ── */
.banner-wrapper {
    overflow: hidden;
}

.banner-collapse-enter-active {
    animation: bannerSlideIn 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

.banner-collapse-leave-active {
    animation: bannerSlideOut 0.4s cubic-bezier(0.4, 0, 0.2, 1) forwards;
}

@keyframes bannerSlideIn {
    0% {
        max-height: 0;
        opacity: 0;
        transform: translateY(-8px);
    }

    60% {
        opacity: 1;
    }

    100% {
        max-height: 120px;
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes bannerSlideOut {
    0% {
        max-height: 120px;
        opacity: 1;
        transform: translateY(0);
    }

    40% {
        opacity: 0;
    }

    100% {
        max-height: 0;
        opacity: 0;
        transform: translateY(-4px);
    }
}

/* ── Flight results fade-up entrance ── */
.results-fade-enter-active {
    animation: resultsFadeIn 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

.results-fade-leave-active {
    animation: resultsFadeOut 0.3s ease-in forwards;
}

@keyframes resultsFadeIn {
    0% {
        opacity: 0;
        transform: translateY(16px);
    }

    100% {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes resultsFadeOut {
    0% {
        opacity: 1;
        transform: translateY(0);
    }

    100% {
        opacity: 0;
        transform: translateY(8px);
    }
}
</style>
