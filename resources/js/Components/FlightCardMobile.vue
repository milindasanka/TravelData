<template>

    <div class="bg-gray-100 sm:rounded-lg shadow-md p-4 mb-4 flex flex-col md:flex-row md:justify-between gap-6">

        <div v-for="(info, index) in flightInfo" :key="index">
            <!-- Top Section -->
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-2">
                    <img :src="getFlightImage(info.flightCode)" alt="Airplane" class="w-12"
                        @error="$event.target.src = '/images/AirLineImages/default.png'">
                    <span class="text-xs text-gray-500">{{ info.flightCode }}</span>
                </div>
                <span class="text-xs text-gray-500">{{ info.duration || '' }}</span>
            </div>

            <!-- Flight Route -->
            <div class="flex justify-between items-center mt-3">
                <div class="text-center">
                    <p class="font-bold text-lg text-gray-700">{{ info.departureTime?.split(',')[1] || '' }}</p>
                    <p class="text-sm text-pink-700">{{ info.departureAirport || '' }}</p>
                </div>

                <div class="flex items-center w-full my-1 px-4">
                    <div class="w-2 h-2 bg-gray-400 rounded-full"></div>
                    <div class="flex-1 h-px bg-gray-300"></div>
                    <div class="w-2 h-2 bg-gray-400 rounded-full"></div>
                </div>
                <div class="text-center relative">
                    <!-- Right-top corner small text -->
                    <span
                        class="absolute -top-3 right-0 text-[10px] sm:text-xs font-medium text-main bg-gray-100 py-[1px] rounded" v-if="getDayDifference(info.departureTime.split(',')[0], info.arrivalTime.split(',')[0]) > 0">
                        +{{ getDayDifference(info.departureTime.split(',')[0], info.arrivalTime.split(',')[0]) }}
                    </span>

                    <p class="font-bold text-lg text-gray-700">
                        {{ info.arrivalTime?.split(',')[1] || '' }}
                    </p>
                    <p class="text-sm text-pink-700">
                        {{ info.arrivalAirport || '' }}
                    </p>
                </div>
            </div>
        </div>
        <!-- Bottom Section -->
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-2 text-gray-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                </svg>
                <span class="text-sm">{{ flightInfo.length > 1 ? 'Transit' : 'Nonstop' }}</span>
            </div>
            <span class="font-semibold text-gray-800" @click="togglePopover">{{ formatCurrency(price?.basicPrice ?? 0)
            }}</span>
        </div>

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

    <!-- Expandable Section -->
    <transition name="fade">
        <form @submit.prevent="submitForm">
            <div v-if="isExpanded" class="bg-gray-100 sm:rounded-lg shadow-md p-3 mb-4"
                :style="{ maxWidth: 280 + 'px', marginTop: '-25px' }">
                <!-- :style="{ maxWidth: screenWidth + 'px'}"> -->

                <div class="overflow-x-auto">
                    <div class="flex space-x-4">
                        <div v-for="(fare, index) in fares" :key="index"
                            class="min-w-[250px]  bg-white sm:rounded-lg p-4 flex flex-col justify-between">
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
                                    {{
                                        formatChangeFee(fare.rules.changeFee) }}</p>
                                <p class="text-sm text-gray-600" v-if="fare.rules.cancelFee">Cancellation Fee : {{
                                    fare.rules.cancelFee }}</p>
                                <p class="text-sm text-gray-600" v-if="fare.rules.services">Services : {{
                                    fare.rules.services }}</p>
                            </div>

                            <!-- Price -->
                            <div class="text-pink-700 font-bold text-lg mb-3">
                                <template v-if="!fare.price">
                                    <span class="animate-pulse text-gray-400">Loading...</span>
                                </template>
                                <template v-else>
                                    {{ formatCurrency(fare.price) }}
                                    <span class="text-sm font-normal text-black">Round-trip</span>
                                </template>
                            </div>

                            <!-- Action -->
                            <PrimaryButton type="submit" @click="bookNow(fare)" :disabled="form.processing || !fare.price" :class="!fare.price ? 'bg-gray-400 cursor-not-allowed border-none' : ''">
                                {{ !fare.price ? 'Loading...' : 'Book Now' }}
                                <svg v-if="fare.price" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 ml-2 inline-block" fill="none" viewBox="0 0 24 24"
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

const form = useForm({
    destinaion: 'CMB',
    selectedFare: null,
})


const props = defineProps({
    flightInfo: Array,
    price: Object,
    flightIndex: Number,
});

const bookNow = (fare) => {
    form.selectedFare = fare // assign clicked fare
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
    form.post(route('booking.confirm'), {
        onSuccess: () => {
            // redirect handled by Inertia automatically if backend returns redirect
            console.log('Form submitted successfully')
        },
        onError: () => {
            console.log('Validation errors:', form.errors)
        }
    })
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
