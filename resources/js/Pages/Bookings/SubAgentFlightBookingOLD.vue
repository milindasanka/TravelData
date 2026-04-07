<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref, computed, h } from 'vue';
import { useForm } from '@inertiajs/vue3'
import { useDialog } from 'primevue/usedialog';
import axios from 'axios';
import _ from "lodash";
import RadioButton from '@/Components/Radio.vue'
import TextInput from '@/Components/TextInput.vue'
import OutlineButton from '@/Components/OutlineButton.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue';
import FlightCard2 from "@/Components/FlightCard.vue";
import FlightCard2Mobile from "@/Components/FlightCardMobile.vue";
import AirportAutocomplete from "@/Components/Autocomplete.vue";
import FilterModal from '@/Components/FlightFilter.vue';
import DatePicker from 'primevue/datepicker';
import Select from 'primevue/select';
import DynamicDialog from 'primevue/dynamicdialog';
import Toast from 'primevue/toast';
import { useToast } from 'primevue/usetoast';
import SelectButton from 'primevue/selectbutton';



const toast = useToast();
const travelMode = ref('one_way');
// const multiCitySegments = ref([
//     { from: '', to: '', date: '' },
// ]);

// const airlines = [];
let airlines = ref([]);
let minBasicPrice = ref(0);
let maxBasicPrice = ref(1000);
let minTicketPrice = ref("LKRxxxxxx");

// const addSegment = () => {
//     multiCitySegments.value.push({ from: '', to: '', date: '' })
// }

// const removeSegment = (index) => {
//     multiCitySegments.value.splice(index, 1)
// }

// Default 1 row (without close button)
const multiCityFlights = ref([
    { from: "", to: "", departureDate: "" }
]);

// Add a new row
const addMultiCityFlight = () => {
    multiCityFlights.value.push({ from: "", to: "", departureDate: "" });
};


// Remove row by index
const removeMultiCityFlight = (index) => {
    multiCityFlights.value.splice(index, 1);
};

const flights = ref([])   // store API flight results
const selectedAirlines = ref([])
const selectedCategories = ref([])
const filteredFlights = ref([]) // store filtered results
const loading = ref(false)
const error = ref(null)

const from = ref("");
const to = ref("");
const flightDate = ref("");
const departure = ref("");
const arrival = ref("");

// State
const query = ref("");
const results = ref([]);

const airClass = [
    { id: 'Y', name: 'Economy' },
    { id: 'W', name: 'Premium Economy' },
    { id: 'C', name: 'Business' },
    { id: 'F', name: 'First Class' },
];
const selectedClass = ref(null);

const form = useForm({
    travelMode: 'one_way',
    from: '',
    to: '',
    departureDate: '',
    adults: '',
    children: '',
    infants: '',
    selectedClass: null
})

const formRound = useForm({
    travelMode: 'round_trip',
    from: '',
    to: '',
    departureDate: '',
    arrivalDate: '',
    adults: '',
    children: '',
    infants: '',
    selectedClass: null
})

let formMultCity = useForm({
    travelMode: 'multi_city',
    flights: [],
    adults: '',
    children: '',
    infants: '',
    selectedClass: null
})

function formatCurrency(value) {
    return new Intl.NumberFormat('en-LK', {
        style: 'currency',
        currency: 'LKR',
        minimumFractionDigits: 2
    }).format(value);
}

const submitForm = () => {


    if (travelMode.value === 'one_way') {
        if (!form.from || !form.to || !form.departureDate || !form.adults || !form.selectedClass) {
            if (!form.from) toast.add({ severity: 'warn', summary: 'Validation', detail: 'Flying From is required', life: 3000 })
            if (!form.to) toast.add({ severity: 'warn', summary: 'Validation', detail: 'Destination is required', life: 3000 })
            if (!form.departureDate) toast.add({ severity: 'warn', summary: 'Validation', detail: 'Departure Date is required', life: 3000 })
            if (!form.adults) toast.add({ severity: 'warn', summary: 'Validation', detail: 'At least 1 Adult is required', life: 3000 })
            if (!form.selectedClass) toast.add({ severity: 'warn', summary: 'Validation', detail: 'Please select a class', life: 3000 })
            return;
        }
        form.post('/flights/search', {
            preserveScroll: true,
            onSuccess: (res) => {

                if (res.props.success) {
                    if (!res.props.success) {
                        toast.add({ severity: 'info', summary: 'No Flights Found', detail: res.props.message || 'Try different search options.', life: 4000 })
                    } else {
                        toast.add({ severity: 'success', summary: 'Flights Found', detail: `${res.props.flights.length} options available`, life: 4000 })
                    }
                    flights.value = res.props.flights;  // update reactive array
                    filteredFlights.value = res.props.flights;  // update reactive array

                    flightDate.value = res.props.flightDate;

                    departure.value = res.props.departure;
                    arrival.value = res.props.arrival;

                    airlines.value = res.props.airlines;

                    minBasicPrice = parseFloat(res.props.minTicketPrice);
                    maxBasicPrice = parseFloat(res.props.maxTicketPrice);
                    minTicketPrice = formatCurrency(res.props.minTicketPrice);

                } else {
                    flights.value = []
                    filteredFlights.value = []             // clear if no data
                    console.error(res.props.message)
                    toast.add({ severity: 'error', summary: 'Sorry, Please try again', detail: error, life: 4000 })
                }


            },
            onError: (errors) => {
                console.log('Validation errors:', errors)
                flights.value = []  // clear flights if validation fails
                filteredFlights.value = []
                Object.values(errors).forEach(error => {
                    toast.add({ severity: 'error', summary: 'Validation Error', detail: error, life: 4000 })
                })
            },

        })
    } else if (travelMode.value === 'round_trip') {
        if (!formRound.from || !formRound.to || !formRound.departureDate || !formRound.adults || !formRound.selectedClass) {
            if (!formRound.from) toast.add({ severity: 'warn', summary: 'Validation', detail: 'Flying From is required', life: 3000 })
            if (!formRound.to) toast.add({ severity: 'warn', summary: 'Validation', detail: 'Destination is required', life: 3000 })
            if (!formRound.departureDate) toast.add({ severity: 'warn', summary: 'Validation', detail: 'Departure Date is required', life: 3000 })
            if (!formRound.arrivalDate) toast.add({ severity: 'warn', summary: 'Validation', detail: 'Return Date is required', life: 3000 })
            if (!formRound.adults) toast.add({ severity: 'warn', summary: 'Validation', detail: 'At least 1 Adult is required', life: 3000 })
            if (!formRound.selectedClass) toast.add({ severity: 'warn', summary: 'Validation', detail: 'Please select a class', life: 3000 })
            return;
        }
        formRound.post('/flights/search', {
            preserveScroll: true,
            onSuccess: (res) => {
                if (res.props.success) {
                    if (!res.props.success) {
                        toast.add({ severity: 'info', summary: 'No Flights Found', detail: res.props.message || 'Try different search options.', life: 4000 })
                    } else {
                        toast.add({ severity: 'success', summary: 'Flights Found', detail: `${res.props.flights.length} options available`, life: 4000 })
                    }
                    console.log(res.props);

                    flights.value = res.props.flights;  // update reactive array
                    flightDate.value = res.props.flightDate;
                    filteredFlights.value = res.props.flights;
                    departure.value = res.props.departure;
                    arrival.value = res.props.arrival;

                    airlines.value = res.props.airlines;
                    minBasicPrice = parseFloat(res.props.minTicketPrice);
                    maxBasicPrice = parseFloat(res.props.maxTicketPrice);
                    minTicketPrice = formatCurrency(res.props.minTicketPrice);

                } else {
                    flights.value = []
                    filteredFlights.value = []
                    console.error(res.props.message)
                    toast.add({ severity: 'error', summary: 'Sorry, Please try again', detail: error, life: 4000 })
                }
            },
            onError: (errors) => {
                console.log('Validation errors:', errors)
                flights.value = []  // clear flights if validation fails
                filteredFlights.value = []
                Object.values(errors).forEach(error => {
                    toast.add({ severity: 'error', summary: 'Validation Error', detail: error, life: 4000 })
                })

            },
        })
    } else if (travelMode.value === 'multi_city') {
        // if (!formMultCity.from || !formMultCity.departureDate || !formMultCity.adults || !formMultCity.selectedClass) {
        //     if (!formMultCity.from) toast.add({ severity: 'warn', summary: 'Validation', detail: 'Flying From is required', life: 3000 })
        //     if (!formMultCity.to) toast.add({ severity: 'warn', summary: 'Validation', detail: 'Destination is required', life: 3000 })
        //     if (!formMultCity.departureDate) toast.add({ severity: 'warn', summary: 'Validation', detail: 'Departure Date is required', life: 3000 })
        //     if (!formMultCity.adults) toast.add({ severity: 'warn', summary: 'Validation', detail: 'At least 1 Adult is required', life: 3000 })
        //     if (!formMultCity.selectedClass) toast.add({ severity: 'warn', summary: 'Validation', detail: 'Please select a class', life: 3000 })
        //     return;
        // }
        const flightsData = multiCityFlights.value.map((f) => ({
            from: f.from,
            to: f.to,
            departureDate: f.departureDate
        }));

        formMultCity.flights = flightsData;

        formMultCity.post('/flights/search', {
            preserveScroll: true,
            onSuccess: (res) => {
                if (res.props.success) {

                    if (!res.props.success) {
                        toast.add({ severity: 'info', summary: 'No Flights Found', detail: res.props.message || 'Try different search options.', life: 4000 })
                    } else {
                        toast.add({ severity: 'success', summary: 'Flights Found', detail: `${res.props.flights.length} options available`, life: 4000 })
                    }

                    flights.value = res.props.flights;  // update reactive array
                    flightDate.value = res.props.flightDate;
                    filteredFlights.value = res.props.flights;

                    departure.value = res.props.departure;
                    arrival.value = res.props.arrival;

                    airlines.value = res.props.airlines;
                    minBasicPrice = parseFloat(res.props.minTicketPrice);
                    maxBasicPrice = parseFloat(res.props.maxTicketPrice);
                    minTicketPrice = formatCurrency(res.props.minTicketPrice);

                } else {
                    flights.value = []
                    filteredFlights.value = []
                    console.error(res.props.message)
                    toast.add({ severity: 'error', summary: 'Sorry, Please try again', detail: error, life: 4000 })
                }
            },
            onError: (errors) => {
                console.log('Validation errors:', errors)
                flights.value = []  // clear flights if validation fails
                filteredFlights.value = []
                Object.values(errors).forEach(error => {
                    toast.add({ severity: 'error', summary: 'Validation Error', detail: error, life: 4000 })
                })

            },
        })
    }

}

const currentPage = ref(1)
const perPage = 10


// Compute paginated flights
const paginatedFlights = computed(() => {
    const start = (currentPage.value - 1) * perPage
    return filteredFlights.value.slice(start, start + perPage)
})

// Total pages
// const totalPages = computed(() => Math.ceil(filteredFlights.value.length / perPage))
const totalPages = 7;
// Change page
function goToPage(page) {
    if (page >= 1 && page <= 7) {
        currentPage.value = page
    }
}


// Dialog
const dialog = useDialog();

const isDialogOpen = ref(false)
const openDialog = () => {

    const airlinesList = Object.values(airlines.value);

    if (isDialogOpen.value) return // block double-open
    isDialogOpen.value = true
    dialog.open(FilterModal, {
        props: {
            modal: true,
            // style: { width: '30vw', height: '90vh' },
        },
        data: {
            airlines: airlinesList,
            selectedAirlines: selectedAirlines.value,
            selectedCategories: selectedCategories.value,
            minBasicPrice: minBasicPrice,
            maxBasicPrice: maxBasicPrice
        },
        templates: {
            header: () => h('div', { class: 'flex items-center gap-2' }, [
                // h() for the icon element
                h('span', { class: 'material-icons' }, 'tune'),
                // h() for the header text element
                h('h2', { class: 'font-bold text-lg' }, 'Filters')
            ])

        },
        emits: {
            onCancel: (e) => {
                isDialogOpen.value = true
                selectedAirlines.value = [];
                selectedCategories.value = [];
            },
            onSave: (e) => {
                isDialogOpen.value = false;
                if (e.selectedAirlines && e.selectedAirlines.length > 0) {
                    filteredFlights.value = flights.value.filter(flight =>
                        flight.flightInfo.some(segment =>
                            e.selectedAirlines.includes(segment.airlineCode)
                        )
                    )
                    selectedAirlines.value = e.selectedAirlines || [];

                }

                if (e.selectedCategories && e.selectedCategories.length > 0) {

                    if (e.selectedCategories.includes("Nonstop only")) {
                        filteredFlights.value = flights.value.filter(flight => flight.flightInfo.length === 1);
                    }
                    selectedCategories.value = e.selectedCategories;
                }


                //Clear filter
                if (e.selectedAirlines.length == 0 && e.selectedCategories.length == 0) {
                    filteredFlights.value = flights.value
                }



                currentPage.value = 1;

                // <--- Close dialog after save
                isDialogOpen.value = false;

            }
        },
        onClose: () => {
            isDialogOpen.value = false
        }
    })
}

const tripTypes = [
    { label: 'One Way', value: 'one_way' },
    { label: 'Round Trip', value: 'round_trip' },
    { label: 'Multi City', value: 'multi_city' }
];
const selectedTripTypes = ref('One Way');
</script>


<template>

    <Head title="Flight Booking" />

    <AuthenticatedLayout title="Flight Booking">
        <Toast />
        <DynamicDialog />
        <div class="search-screen">
            <div class="py-2 px-2 sm:px-6 lg:px-8">
                <div class="overflow-visible bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">

                        <form @submit.prevent="submitForm">
                            <div class="flight-book-radio-form space-y-6">

                                <!-- Radio buttons
                                <div class="hidden sm:flex flex-wrap gap-2 sm:gap-4 justify-start">
                                    <RadioButton id="oneWay" value="one_way" v-model="travelMode" name="travel_mode"
                                        label="One Way" />
                                    <RadioButton id="roundTrip" value="round_trip" v-model="travelMode"
                                        name="travel_mode" label="Round Trip" />
                                    <RadioButton id="multiCity" value="multi_city" v-model="travelMode"
                                        name="travel_mode" label="Multi City" />
                                </div> -->

                                <div class="flex justify-center sm:justify-start">
                                    <SelectButton class="text-xs sm:text-lg" v-model="travelMode" :options="tripTypes"
                                        optionLabel="label" optionValue="value" />
                                </div>

                                <!-- One Way Form -->
                                <div v-if="travelMode === 'one_way'" class="form-section">
                                    <div class="flex flex-col sm:flex-row flex-wrap gap-2 mb-2 justify-center">
                                        <!-- Airport fields take more space -->
                                        <AirportAutocomplete v-model="form.from" placeholder="Flying From"
                                            class="min-w-[15rem]" />
                                        <AirportAutocomplete v-model="form.to" placeholder="Destination"
                                            class="min-w-[15rem]" />

                                        <!-- Date and Class take medium space -->
                                        <DatePicker class="h-8 text-xs datePick" placeholder="Departure"
                                            v-model="form.departureDate" />
                                        <Select v-model="form.selectedClass" :options="airClass" optionLabel="name"
                                            placeholder="Select Class" class="px-1 text-xs min-w-[10rem]" />

                                        <!-- Number fields take small space -->
                                        <TextInput type="number" placeholder="Adults" class="input"
                                            v-model="form.adults" />
                                        <TextInput type="number" placeholder="Children" class="input"
                                            v-model="form.children" />
                                        <TextInput type="number" placeholder="Infants" class="input"
                                            v-model="form.infants" />


                                        <PrimaryButton type="submit" :disabled="form.processing"
                                            class=" flex items-center justify-center gap-1 min-w-[15rem]">
                                            Search <span class="material-icons">search</span>
                                        </PrimaryButton>
                                        <OutlineButton class=" flex items-center justify-center gap-1 min-w-[15rem]">
                                            Reset <span class="material-icons">close</span>
                                        </OutlineButton>

                                    </div>

                                </div>

                                <!-- Round Trip Form -->
                                <div v-if="travelMode === 'round_trip'" class="form-section">
                                    <div class="flex flex-col sm:flex-row flex-wrap gap-2 mb-2 justify-center">
                                        <AirportAutocomplete v-model="formRound.from" placeholder="Flying From"
                                            class="min-w-[15rem]" />
                                        <AirportAutocomplete v-model="formRound.to" placeholder="Destination"
                                            class="min-w-[15rem]" />
                                        <DatePicker class="h-8 text-xs min-w-[200px] datePick" placeholder="Departure"
                                            v-model="formRound.departureDate" />
                                        <DatePicker class="h-8 text-xs min-w-[200px] datePick" placeholder="Arrival"
                                            v-model="formRound.arrivalDate" />

                                        <TextInput type="number" placeholder="Adults" class="input "
                                            v-model="formRound.adults" />
                                        <TextInput type="number" placeholder="Children" class="input "
                                            v-model="formRound.children" />
                                        <TextInput type="number" placeholder="Infants" class="input "
                                            v-model="formRound.infants" />
                                        <Select v-model="formRound.selectedClass" :options="airClass" optionLabel="name"
                                            placeholder="Select Class" class="px-1 text-xs min-w-[10rem]" />

                                        <PrimaryButton type="submit" :disabled="formRound.processing"
                                            class="flex items-center justify-center gap-1 min-w-[15rem]">
                                            Search <span class="material-icons">search</span>
                                        </PrimaryButton>
                                        <OutlineButton @click="onButtonClick"
                                            class="flex items-center justify-center gap-1 min-w-[15rem]">
                                            Reset <span class="material-icons">close</span>
                                        </OutlineButton>
                                    </div>
                                </div>

                                <!-- Multi City Form -->
                                <div v-if="travelMode === 'multi_city'" class="form-section">
                                    <div v-for="(flight, index) in multiCityFlights" :key="index"
                                        class="flex flex-col sm:flex-row flex-wrap gap-2 mb-2 justify-center">

                                        <AirportAutocomplete v-model="flight.from" placeholder="Flying From"
                                            class="min-w-[15rem]" />
                                        <AirportAutocomplete v-model="flight.to" placeholder="Destination"
                                            class="min-w-[15rem]" />
                                        <DatePicker v-model="flight.departureDate" placeholder="Departure"
                                            class="h-8 text-xs min-w-[120px] datePick" />

                                        <Select v-if="index === 0" v-model="formMultCity.selectedClass"
                                            :options="airClass" optionLabel="name" placeholder="Select Class"
                                            class="px-1 text-xs min-w-[10rem]" />

                                        <OutlineButton v-if="index > 0" type="button"
                                            @click="removeMultiCityFlight(index)" class="self-start md:self-auto">
                                            <span class="material-icons">close</span>
                                        </OutlineButton>

                                        <TextInput v-if="index === 0" type="number" placeholder="Adults" class="input "
                                            v-model="formMultCity.adults" />
                                        <TextInput v-if="index === 0" type="number" placeholder="Children"
                                            class="input " v-model="formMultCity.children" />
                                        <TextInput v-if="index === 0" type="number" placeholder="Infants" class="input "
                                            v-model="formMultCity.infants" />
                                    </div>

                                    <div class="flex flex-row gap-2 mb-2 justify-center">
                                        <OutlineButton type="button" @click="addMultiCityFlight"
                                            class=" flex items-center justify-center gap-1 min-w-[7rem]">
                                            <span class="material-icons">add</span>
                                        </OutlineButton>
                                        <PrimaryButton type="submit"
                                            class=" flex items-center justify-center gap-1 min-w-[7rem]">
                                            Search <span class="material-icons">search</span>
                                        </PrimaryButton>
                                    </div>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Flights Result Section -->
            <div class="py-2 px-2 sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div v-if="flights.length > 0" class="p-6 text-gray-900">

                        <!-- Flight header -->
                        <div class="text-xs sm:text-base relative flex justify-between items-center py-2">
                            <!-- Left side -->
                            <div class="flex items-center gap-2">
                                <div class="number-badge">{{ flights.length }}</div>
                                <span>Flights found</span>
                            </div>

                            <!-- Right side -->
                            <div class="flex items-center gap-2">
                                <span class="material-icons">calendar_today</span>
                                <span>{{ flightDate }}</span>
                            </div>
                        </div>

                        <!-- Flight options -->
                        <div class="flex flex-col md:flex-row justify-between items-start md:items-stretch gap-4">

                            <!-- Buttons: appear FIRST on mobile, SECOND on md+ -->
                            <div class="flex sm:hidden block order-1 md:order-2 flex justify-end w-full md:w-auto">
                                <div class="flex flex-row gap-2">
                                    <PrimaryButton type="button" @click="openDialog"
                                        class="flex items-center justify-center gap-2">
                                        Filter
                                        <img src="/images/icons/FunnelSimple.png" alt="Logo" class="brand-image" />
                                    </PrimaryButton>

                                    <OutlineButton class="flex items-center justify-center gap-2">
                                        <img src="/images/icons/SlidersHorizontal.png" alt="Logo" class="brand-image" />
                                    </OutlineButton>
                                </div>
                            </div>

                            <!-- Flight options: appear SECOND on mobile, FIRST on md+ -->
                            <div class="w-full flex flex-col sm:flex-row items-center justify-between gap-2">
                                <div class="flex-1 w-full order-2 md:order-1">
                                    <div class="flight-options w-full">
                                        <div
                                            class="box-title flex flex-col sm:flex-row items-center justify-between w-full gap-2 sm:gap-0">
                                            <div class="option text-center flex-1">
                                                <h4>Nonstop First</h4>
                                                <p>LKR xxxxxx</p>
                                            </div>
                                            <div class="option text-center flex-1">
                                                <h4>Lowest Price</h4>
                                                <p>{{ minTicketPrice }}</p>
                                            </div>
                                            <div class="option text-center flex-1">
                                                <h4>Shortest Duration</h4>
                                                <p>LKR xxxxxx</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                            </div>
                            <!-- Make this flex on sm+, not block -->
                                <div class="hidden sm:flex order-1 md:order-2 justify-end items-center w-full md:w-auto">
                                    <div class="flex flex-row gap-2">
                                        <PrimaryButton type="button" @click="openDialog"
                                            class="flex items-center justify-center px-4 gap-2">
                                            Filter
                                            <img src="/images/icons/FunnelSimple.png" alt="Logo" class="brand-image" />
                                        </PrimaryButton>
                                        <OutlineButton class="flex items-center justify-center gap-2">
                                            <img src="/images/icons/SlidersHorizontal.png" alt="Logo"
                                                class="brand-image" />
                                        </OutlineButton>
                                    </div>
                                </div>
                        </div>

                        <!-- Flights List with pagination -->
                        <div class="flex flex-col justify-between items-stretch gap-4 mt-4">
                            <div class="p-2 space-y-4">
                                <div class="flex justify-end items-center flex-wrap">
                                    <button class="px-2 py-1 rounded disabled:opacity-50" :disabled="currentPage === 1"
                                        @click="goToPage(currentPage - 1)">«</button>
                                    <button v-for="page in totalPages" :key="page" @click="goToPage(page)"
                                        class="px-2 py-1 rounded"
                                        :class="page === currentPage ? 'primary-btn text-white' : 'hover:bg-gray-100'">{{
                                            page }}</button>
                                    <button class="px-2 py-1 rounded disabled:opacity-50"
                                        :disabled="currentPage === totalPages"
                                        @click="goToPage(currentPage + 1)">»</button>
                                </div>

                                <!-- Desktop only -->
                                <div class="hidden md:block">
                                    <FlightCard2 v-for="(flight, index) in paginatedFlights" :key="index"
                                        :flightInfo="flight.flightInfo" :price="flight.price" :flightIndex="index" />
                                </div>

                                <!-- Mobile only -->
                                <div class="block md:hidden">
                                    <FlightCard2Mobile v-for="(flight, index) in paginatedFlights" :key="index"
                                        :flightInfo="flight.flightInfo" :price="flight.price" :flightIndex="index" />
                                </div>
                            </div>
                        </div>

                    </div>

                    <div v-else class="text-center p-6 text-gray-900">
                        No flights available.
                    </div>
                </div>
            </div>

        </div>
    </AuthenticatedLayout>
</template>
