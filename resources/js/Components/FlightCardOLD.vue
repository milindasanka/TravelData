<template>

    <div class="bg-gray-100 sm:rounded-lg shadow-md p-4 mb-4 flex flex-col md:flex-row md:justify-between gap-6">

        <!-- Flight Info -->
        <div class="flex flex-col justify-center gap-6 flex-1 w-full ">
            <!-- Flight Informations -->
            <div v-for="(info, index) in flightInfo" :key="index"
                class="flex flex-col sm:flex-row sm:justify-between sm:items-center w-full text-center sm:text-left">

                <!-- Flight code -->
                <div class="flex flex-col w-full sm:w-20 items-center justify-center pr-0 sm:pr-2 text-center">
                    <div class="w-12 h-12 sm:w-16 sm:h-10 flex items-center justify-center">
                        <img :src="getFlightImage(info.flightCode)" alt="Airplane"
                            class="w-full h-full pt-0 object-contain"
                            @error="$event.target.src = '/images/AirLineImages/default.png'">
                    </div>
                    <span class="text-xs text-gray-500 mt-1">{{ info.flightCode }}</span>
                </div>

                <!-- Departure -->
                <div class="flex flex-col flex-1 items-center text-center px-8 sm:px-10">
                    <span class="text-md md:text-md font-bold">{{ info.departureTime?.split(',')[1] || '' }}</span>
                    <span class="text-xs xs:text-xs" style="width: max-content;">{{ info.departureTime?.split(',')[0] ||
                        '' }}</span>
                    <span class="text-md text-pink-700">{{ info.departureAirport || '' }}</span>
                </div>

                <!-- Duration -->
                <div class="flex flex-col items-center mt-2 w-40 sm:w-full mx-auto">
                    <span class="text-xs text-gray-500 mb-1">{{ info.duration || '' }}</span>

                    <div class="flex items-center w-full my-1">
                        <div class="w-2 h-2 bg-gray-400 rounded-full"></div>
                        <div class="flex-1 h-px bg-gray-300"></div>
                        <div class="w-2 h-2 bg-gray-400 rounded-full"></div>
                    </div>

                    <span class="text-xs text-gray-400 mt-1">
                        {{ flightInfo.length > 1 ? 'Transit' : 'Nonstop' }}
                    </span>
                </div>

                <!-- Arrival -->
                <div class="relative flex flex-col flex-1 items-center text-center px-6 sm:px-8">

                    <!-- Top-right corner text -->
                    <span v-if="getDayDifference(info.departureTime.split(',')[0], info.arrivalTime.split(',')[0]) > 0"
                        class="absolute top-0 mt-[-10px] right-4 text-[10px] sm:text-sm font-medium text-main">
                        +{{ getDayDifference(info.departureTime.split(',')[0], info.arrivalTime.split(',')[0]) }}
                    </span>

                    <span class="text-md md:text-md font-bold">
                        {{ info.arrivalTime?.split(',')[1] || '' }}
                    </span>

                    <span class="text-xs xs:text-xs" style="width: max-content;">
                        {{ info.arrivalTime?.split(',')[0] || '' }}
                    </span>

                    <span class="text-md text-pink-700">
                        {{ info.arrivalAirport || '' }}
                    </span>
                </div>
            </div>

        </div>


        <!-- Price & Actions (Single Column, Vertically Centered) -->
        <div class="flex flex-col justify-center items-center md:items-end gap-4 w-full md:w-auto md:ml-6">
            <!-- Price -->
            <div class="text-center md:text-right cursor-pointer" @click="togglePopover">
                <span class="block text-lg md:text-xl font-bold">{{ formatCurrency(price?.basicPrice ?? 0) }}</span>
                <span class="text-xs text-gray-500">Return</span>
            </div>
        </div>
        <div class="flex flex-col justify-center items-center md:items-end gap-4 w-full md:w-auto md:ml-6">

            <!-- Actions (stacked vertically) -->
            <div class="flex flex-col gap-2 w-full md:w-auto">
                <button
                    class="bg-pink-700 text-white px-4 py-2 w-full md:w-auto rounded-lg hover:bg-pink-800 text-sm md:text-base">
                    Quote
                </button>
                <button @click="toggleExpand(props.flightIndex)"
                    class="border border-pink-700 text-pink-700 px-4 py-2 w-full md:w-auto rounded-lg hover:bg-pink-100 text-sm md:text-base">
                    Select
                </button>
            </div>
        </div>
    </div>

    <!-- Expandable Section -->
    <transition name="fade">
        <form @submit.prevent="submitForm">
            <div v-if="isExpanded" class="bg-gray-100 sm:rounded-lg shadow-md p-3 mb-4"
                :style="{ maxWidth: screenWidth + 'px', marginTop: '-25px' }">
                <!-- :style="{ maxWidth: screenWidth + 'px'}"> -->

                <div class="w-full overflow-x-auto">
                    <div class="flex space-x-4">
                        <div v-for="(fare, index) in fares" :key="index"
                            class="min-w-[250px] flex-shrink-0 bg-white sm:rounded-lg p-4 flex flex-col justify-between">
                            <!-- Title -->
                            <h3 class="font-semibold text-lg mb-3">{{ fare.type }}</h3>

                            <!-- Baggage -->
                            <div class="mb-3" v-if="fare.baggage && (fare.baggage.checked || fare.baggage.carry)">
                                <h4 class="font-medium">Baggage</h4>
                                <p class="text-sm text-gray-600" v-if="fare.baggage.checked">Checked Baggage : {{
                                    fare.baggage.checked }}</p>
                                <p class="text-sm text-gray-600" v-if="fare.baggage.carry">Carry-on Baggage : {{
                                    fare.baggage.carry }}</p>
                            </div>

                            <!-- Fare Rules -->
                            <div class="mb-3"
                                v-if="fare.rules && (fare.rules.changeFee || fare.rules.cancelFee || fare.rules.services)">
                                <h4 class="font-medium">Fare Rules</h4>
                                <p class="text-sm text-gray-600"
                                    v-if="fare.rules.changeFee && isValidChangeFee(fare.rules.changeFee)">Change Fee :
                                    {{ formatChangeFee(fare.rules.changeFee)
                                    }}</p>
                                <p class="text-sm text-gray-600" v-if="fare.rules.cancelFee">Cancellation Fee : {{
                                    fare.rules.cancelFee }}</p>
                                <p class="text-sm text-gray-600" v-if="fare.rules.services">Services : {{
                                    fare.rules.services }}</p>
                            </div>

                            <!-- Price -->
                            <div class="text-pink-700 font-bold text-lg mb-3">
                                {{ formatCurrency(fare.price) }}
                                <span class="text-sm font-normal text-black">Round-trip</span>
                            </div>

                            <!-- Action -->
                            <PrimaryButton type="submit" @click="bookNow(fare,flightInfo)">
                                Book Now
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </PrimaryButton>
                        </div>
                    </div>
                </div>
            </div>

        </form>

    </transition>



    <!-- Breakdown prices -->
    <Dialog v-model:visible="visible" modal header="SUMMERY OF PRICES" :style="{ width: '25rem' }">
        <div class="w-full max-w-lg mx-auto">

            <div v-for="(passenger, index) in price.passengerDetails" :key="index" class="space-y-1 text-sm p-2">
                <div class="flex justify-between">
                    <span class="text-sm font-semibold">{{ passenger.passengerType }} Ticket</span>
                    <span class="text-gray-600 text-sm font-semibold">{{ formatCurrency(passenger.totalFareAmount) }} x
                        {{ passenger.qty }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Fare</span>
                    <span class="text-gray-600">{{ formatCurrency(passenger.netFareAmount) }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Markup</span>
                    <span class="text-gray-600">{{ formatCurrency(price.commission) }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Taxes & fees</span>
                    <span class="text-gray-600">{{ formatCurrency(passenger.totalTaxAmount) }}</span>
                </div>
                <div class="w-full border-t-2 border-dotted border-gray-300"></div>
            </div>

            <!-- Total -->
            <div class="flex justify-between items-center mt-2 p-2 bg-gray-100 rounded">
                <span class="font-bold text-base md:text-lg">Total Price</span>
                <span class="font-mono font-bold text-base md:text-lg">{{ formatCurrency(price.finalPrice) }}</span>
            </div>

        </div>
    </Dialog>

</template>

<script setup>

import { ref, computed, h, onMounted, onUnmounted } from 'vue';
import {Head, useForm, router } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import Dialog from 'primevue/dialog';
import airlinesData from '@/data/airlines.json'




const props = defineProps({
    flightInfo: Array,
    price: Object,
    flightIndex: Number,
});



const expandedFlightIndex = ref(null);

// Dummy fare options (you can fetch from API or props)
let fares = ref([]);

onMounted(() => {
    window.addEventListener('resize', updateWidth);
});

onUnmounted(() => {
    window.removeEventListener('resize', updateWidth);
});

const screenWidth = ref(window.innerWidth);
const updateWidth = () => {
    screenWidth.value = window.innerWidth;
};

const visible = ref(false);
const isExpanded = ref(false);

const toggleExpand = (flightIndex) => {

    isExpanded.value = !isExpanded.value;

    // isExpanded.value = !isExpanded.value;

    if (isExpanded.value) {
        fares.value = [];
        // Use real fares data from Amadeus response
        if (props.price?.fares && props.price.fares.length > 0) {
            fares.value = props.price.fares;
        } else if (props.price?.cabins) {
            // Fallback to cabins if fares not available
            props.price.cabins.forEach(element => {
                fares.value.push({
                    type: element,
                    baggage: { checked: '', carry: '' },
                    rules: { changeFee: '', cancelFee: '', services: '' },
                    price: props.price?.basicPrice || 0,
                });
            });
        }
    }
};

const form = useForm({
    destinaion: 'CMB',
    selectedFare: null,
    flightInfo:[],
})

// when clicking "Book Now"
const bookNow = (fare,flightInfo) => {
    // form.selectedFare = fare;
    // form.flightInfo = [...flightInfo];
    localStorage.removeItem("tempBookingData");
    console.log('fare ',fare);
    console.log('flightInfo ', flightInfo);
    const tempBookingData = {
        fare:fare,
        flightInfo:flightInfo,
    }

    localStorage.setItem("tempBookingData", JSON.stringify(tempBookingData));
    router.get('/flights/booking/confirm');

}

function togglePopover() {
    visible.value = !visible.value;
}

function getFlightImage(flightCode) {

    if (!flightCode) {
        return "/images/AirLineImages/default.png"; // fallback if code missing
    }

    let flightCodeTmp = flightCode.substring(0, 2).toUpperCase();
    let airline = airlinesData.find(a => a.iata_designator === flightCodeTmp);

    if (airline && airline.airline_name) {
        return `/images/AirLineImages/${airline.airline_name.replace(/\s+/g, '')}.png`;
    }

    return "/images/AirLineImages/default.png"; // fallback if no airline found

}


function formatCurrency(value) {
    return new Intl.NumberFormat('en-LK', {
        style: 'currency',
        currency: 'LKR',
        minimumFractionDigits: 2
    }).format(value);
}

const submitForm = () => {
    // form.post(route('booking.confirm'));
    // form.fares = []; // clear previous
    // form.fares = fares.value;
    // form.post(route('booking.confirm'), {
    //     onSuccess: () => {
    //         // redirect handled by Inertia automatically if backend returns redirect
    //         console.log('Form submitted successfully')
    //     },
    //     onError: () => {
    //         console.log('Validation errors:', form.errors)
    //     }
    // })
}

function getDayDifference(departure, arrival) {
  if (!departure || !arrival) return 0;

  // Parse strings like '311025' → 2025-10-31
  const parseDate = (str) => {
    console.log(str);
    if (str.length !== 6) return null;
    const day = str.slice(0, 2);
    const month = str.slice(2, 4);
    const year = '20' + str.slice(4, 6); // assumes 20xx
    return new Date(`${year}-${month}-${day}`);
  };

  const depDate = parseDate(departure);
  const arrDate = parseDate(arrival);

  if (!depDate || !arrDate || isNaN(depDate) || isNaN(arrDate)) return 0;

  const diffInDays = Math.floor((arrDate - depDate) / (1000 * 60 * 60 * 24));
  return diffInDays > 0 ? diffInDays : 0;
}

// Check if fee string contains a valid number
const isValidChangeFee = (fee) => {
    if (!fee) return false
    // Must contain at least one digit
    return /\d/.test(fee)
}

// Format number (e.g., "15400 LKR" → "15,400 LKR")
const formatChangeFee = (fee) => {
    if (!fee) return ''

    // Extract numeric and currency parts (e.g. "15400 LKR" → ["15400", "LKR"])
    const match = fee.match(/([\d,.]+)\s*([A-Za-z]+)/)
    if (!match) return fee

    const [, numberPart, currency] = match
    const number = parseFloat(numberPart.replace(/,/g, ''))

    // Format with commas + 2 decimal places
    const formattedNumber = number.toLocaleString(undefined, {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    })

    return `${currency} ${formattedNumber}`
}
</script>
<style>
.fade-enter-active,
.fade-leave-active {
    transition: all 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
    opacity: 0;
    transform: translateY(-5px);
}

div.scrollmenu {
    background-color: #333;
    overflow: auto;
    white-space: nowrap;
}

div.scrollmenu a {
    display: inline-block;
    color: white;
    text-align: center;
    padding: 14px;
    text-decoration: none;
}

div.scrollmenu a:hover {
    background-color: #777;
}
</style>
