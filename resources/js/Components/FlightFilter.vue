<template>

    <div class="bg-gray-100 sm:rounded-lg shadow-md p-4 mb-4 flex flex-col md:flex-row md:justify-between gap-6">

        <!-- Flight Info -->
        <div class="flex flex-col justify-center gap-6 flex-1 w-full ">
            <!-- Flight Informations - Only show first and last segment -->
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center w-full text-center sm:text-left">

                <!-- Flight code - Show first flight -->
                <div class="flex flex-col w-full sm:w-20 items-center justify-center pr-0 sm:pr-2 text-center">
                    <div class="w-12 h-12 sm:w-16 sm:h-10 flex items-center justify-center">
                        <img :src="getFlightImage(firstSegment.flightCode)" alt="Airplane"
                            class="w-full h-full pt-0 object-contain"
                            @error="$event.target.src = '/images/AirLineImages/default.png'">
                    </div>
                    <span class="text-xs text-gray-500 mt-1">{{ getAirlineName(firstSegment.flightCode) }}</span>
                </div>

                <!-- Departure - First segment -->
                <div class="flex flex-col flex-1 items-center text-center px-8 sm:px-10">
                    <span class="text-md md:text-md font-bold">{{ firstSegment.departureTime?.split(',')[1] || ''
                        }}</span>
                    <span class="text-xs xs:text-xs" style="width: max-content;">{{
                        firstSegment.departureTime?.split(',')[0] ||
                        '' }}</span>
                    <span class="text-md text-pink-700">{{ firstSegment.departureAirport || '' }}</span>
                </div>

                <!-- Duration with Transfer Info -->
                <div class="flex flex-col items-center mt-2 w-40 sm:w-full mx-auto">
                    <span class="text-xs text-gray-500 mb-1">{{ totalDuration }}</span>

                    <div class="flex items-center w-full my-1">
                        <div class="w-2 h-2 bg-gray-400 rounded-full"></div>
                        <div class="flex-1 h-px bg-gray-300"></div>
                        <div class="w-2 h-2 bg-gray-400 rounded-full"></div>
                    </div>

                    <!-- Transfer Info - Clickable if there are transfers -->
                    <div v-if="hasTransfers"
                        class="text-xs text-blue-600 mt-1 cursor-pointer hover:underline flex items-center gap-1"
                        @click="toggleTransferPopover" ref="transferButton">
                        <span>{{ transferText }}</span>
                        <span class="material-icons text-sm">info</span>
                    </div>
                    <span v-else class="text-xs text-gray-400 mt-1">Nonstop</span>
                </div>

                <!-- Arrival - Last segment -->
                <div class="relative flex flex-col flex-1 items-center text-center px-6 sm:px-8">

                    <!-- Top-right corner text for day difference -->
                    <span
                        v-if="getDayDifference(firstSegment.departureTime.split(',')[0], lastSegment.arrivalTime.split(',')[0]) > 0"
                        class="absolute top-0 mt-[-10px] right-4 text-[10px] sm:text-sm font-medium text-main">
                        +{{ getDayDifference(firstSegment.departureTime.split(',')[0],
                            lastSegment.arrivalTime.split(',')[0]) }}
                    </span>

                    <span class="text-md md:text-md font-bold">
                        {{ lastSegment.arrivalTime?.split(',')[1] || '' }}
                    </span>

                    <span class="text-xs xs:text-xs" style="width: max-content;">
                        {{ lastSegment.arrivalTime?.split(',')[0] || '' }}
                    </span>

                    <span class="text-md text-pink-700">
                        {{ lastSegment.arrivalAirport || '' }}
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
                <!-- <OutlineButton class=" flex items-center justify-center gap-1 min-w-[15rem]">
                    Reset <span class="material-icons">close</span>
                </OutlineButton> -->
                <button @click="toggleExpand(props.flightIndex)"
                    class="border border-pink-700 text-pink-700 px-4 py-2 w-full md:w-auto rounded-lg hover:bg-pink-100 text-sm md:text-base">
                    Select
                </button>
            </div>
        </div>
    </div>

    <!-- Transfer Details Popover -->
    <Popover ref="transferPopover">
        <div class="p-4 max-w-md">
            <div class="flex items-center gap-2 mb-3 pb-2 border-b">
                <span class="material-icons text-pink-700">flight_takeoff</span>
                <h3 class="font-semibold text-base">Flight Route Details</h3>
            </div>

            <div class="space-y-3">
                <div v-for="(segment, index) in flightInfo" :key="index">
                    <!-- Departure -->
                    <div class="flex items-start gap-3">
                        <div class="flex flex-col items-center">
                            <div class="w-3 h-3 rounded-full bg-pink-700"></div>
                            <div v-if="index < flightInfo.length - 1" class="w-0.5 h-20 bg-gray-300"></div>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="font-bold text-sm">{{ segment.departureTime?.split(',')[1] || '' }}</span>
                                <span class="text-xs text-gray-600">{{ getAirportName(segment.departureAirport)
                                    }}</span>
                            </div>

                            <!-- Flight Info -->
                            <div class="flex items-center gap-2 text-xs text-gray-600 bg-gray-50 p-2 rounded mb-2">
                                <img :src="getFlightImage(segment.flightCode)" alt="Airline"
                                    class="w-6 h-6 object-contain"
                                    @error="$event.target.src = '/images/AirLineImages/default.png'">
                                <span>{{ segment.flightCode }}</span>
                                <span class="text-gray-400">•</span>
                                <span>Flight time: {{ segment.duration }}</span>
                            </div>

                            <!-- Arrival of this segment -->
                            <div class="flex items-center gap-2 mb-1">
                                <span class="font-bold text-sm">{{ segment.arrivalTime?.split(',')[1] || '' }}</span>
                                <span class="text-xs text-gray-600">{{ getAirportName(segment.arrivalAirport) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Transfer info between segments -->
                    <div v-if="index < flightInfo.length - 1" class="flex items-start gap-3 my-3">
                        <div class="flex flex-col items-center">
                            <div class="w-3 h-3 rounded-full border-2 border-gray-400 bg-white"></div>
                        </div>
                        <div class="flex-1 bg-blue-50 p-2 rounded border border-blue-200">
                            <div class="text-xs text-blue-700 font-medium">
                                Transfer in {{ segment.arrivalAirport }} {{ getTransferDuration(segment,
                                flightInfo[index + 1]) }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </Popover>

    <!-- Expandable Section -->
    <transition name="fade">
        <form @submit.prevent="submitForm">
            <div v-if="isExpanded" class="bg-gray-100 sm:rounded-lg shadow-md p-3 mb-4"
                :style="{ maxWidth: screenWidth + 'px', marginTop: '-25px' }">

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
                            <PrimaryButton type="submit" @click="bookNow(fare, flightInfo)">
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
import { Head, useForm, router } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import Dialog from 'primevue/dialog';
import Popover from 'primevue/popover';
import airlinesData from '@/data/airlines.json'
import OutlineButton from '@/Components/OutlineButton.vue'

const props = defineProps({
    flightInfo: Array,
    price: Object,
    flightIndex: Number,
});

// Computed properties for first and last segments
const firstSegment = computed(() => props.flightInfo?.[0] || {});
const lastSegment = computed(() => props.flightInfo?.[props.flightInfo.length - 1] || {});
const hasTransfers = computed(() => props.flightInfo && props.flightInfo.length > 1);
const transferCount = computed(() => Math.max(0, (props.flightInfo?.length || 0) - 1));

// Get transfer text
const transferText = computed(() => {
    if (!hasTransfers.value) return '';

    const count = transferCount.value;
    const transfers = props.flightInfo.slice(0, -1).map(seg => seg.arrivalAirport);
    const location = transfers[0];

    if (count === 1) {
        return `Transfer in ${location}`;
    }
    return `${count} Transfers`;
});

// Calculate total duration
const totalDuration = computed(() => {
    if (!props.flightInfo || props.flightInfo.length === 0) return '';

    if (props.flightInfo.length === 1) {
        return props.flightInfo[0].duration || '';
    }

    const first = props.flightInfo[0];
    const last = props.flightInfo[props.flightInfo.length - 1];

    const depTime = first.departureTime?.split(',')[1];
    const arrTime = last.arrivalTime?.split(',')[1];

    if (!depTime || !arrTime) return '';

    const [depH, depM] = depTime.split(':').map(Number);
    const [arrH, arrM] = arrTime.split(':').map(Number);

    let totalMinutes = (arrH * 60 + arrM) - (depH * 60 + depM);

    const dayDiff = getDayDifference(
        first.departureTime.split(',')[0],
        last.arrivalTime.split(',')[0]
    );
    totalMinutes += dayDiff * 24 * 60;

    const hours = Math.floor(totalMinutes / 60);
    const minutes = totalMinutes % 60;

    return `${hours}h ${minutes}m`;
});

// Popover reference
const transferPopover = ref();
const transferButton = ref();

const toggleTransferPopover = (event) => {
    transferPopover.value.toggle(event);
};

// Get airline name
const getAirlineName = (flightCode) => {
    if (!flightCode) return '';
    const code = flightCode.substring(0, 2).toUpperCase();
    const airline = airlinesData.find(a => a.iata_designator === code);
    return airline?.airline_name || flightCode;
};

// Get airport name (in real app, you'd have airport data)
const getAirportName = (code) => {
    // For now, just return the code. You can add airport name mapping later
    const airportNames = {
        'CMB': 'CMB Bandaranaike International Airport',
        'MLE': 'MLE Velana International Airport T1',
        'DXB': 'DXB Dubai International Airport T3',
    };
    return airportNames[code] || code;
};

// Get transfer duration between two segments
const getTransferDuration = (currentSeg, nextSeg) => {
    if (!currentSeg.arrivalTime || !nextSeg.departureTime) return '';

    const arrTime = currentSeg.arrivalTime.split(',')[1];
    const depTime = nextSeg.departureTime.split(',')[1];

    if (!arrTime || !depTime) return '';

    const [arrH, arrM] = arrTime.split(':').map(Number);
    const [depH, depM] = depTime.split(':').map(Number);

    let minutes = (depH * 60 + depM) - (arrH * 60 + arrM);

    if (minutes < 0) minutes += 24 * 60;

    const hours = Math.floor(minutes / 60);
    const mins = minutes % 60;

    return `${hours}h ${mins}m`;
};

const expandedFlightIndex = ref(null);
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

    if (isExpanded.value) {
        fares.value = [];
        if (props.price?.fares && props.price.fares.length > 0) {
            fares.value = props.price.fares;
        } else if (props.price?.cabins) {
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
    flightInfo: [],
})

const bookNow = (fare, flightInfo) => {
    localStorage.removeItem("tempBookingData");
    console.log('fare ', fare);
    console.log('flightInfo ', flightInfo);
    const tempBookingData = {
        fare: fare,
        flightInfo: flightInfo,
    }

    localStorage.setItem("tempBookingData", JSON.stringify(tempBookingData));
    router.get('/flights/booking/confirm');
}

function togglePopover() {
    visible.value = !visible.value;
}

function getFlightImage(flightCode) {
    if (!flightCode) {
        return "/images/AirLineImages/default.png";
    }

    let flightCodeTmp = flightCode.substring(0, 2).toUpperCase();
    let airline = airlinesData.find(a => a.iata_designator === flightCodeTmp);

    if (airline && airline.airline_name) {
        return `/images/AirLineImages/${airline.airline_name.replace(/\s+/g, '')}.png`;
    }

    return "/images/AirLineImages/default.png";
}

function formatCurrency(value) {
    return new Intl.NumberFormat('en-LK', {
        style: 'currency',
        currency: 'LKR',
        minimumFractionDigits: 2
    }).format(value);
}

const submitForm = () => {
    // Form submission logic
}

function getDayDifference(departure, arrival) {
    if (!departure || !arrival) return 0;

    const parseDate = (str) => {
        if (str.length !== 6) return null;
        const day = str.slice(0, 2);
        const month = str.slice(2, 4);
        const year = '20' + str.slice(4, 6);
        return new Date(`${year}-${month}-${day}`);
    };

    const depDate = parseDate(departure);
    const arrDate = parseDate(arrival);

    if (!depDate || !arrDate || isNaN(depDate) || isNaN(arrDate)) return 0;

    const diffInDays = Math.floor((arrDate - depDate) / (1000 * 60 * 60 * 24));
    return diffInDays > 0 ? diffInDays : 0;
}

const isValidChangeFee = (fee) => {
    if (!fee) return false
    return /\d/.test(fee)
}

const formatChangeFee = (fee) => {
    if (!fee) return ''

    const match = fee.match(/([\d,.]+)\s*([A-Za-z]+)/)
    if (!match) return fee

    const [, numberPart, currency] = match
    const number = parseFloat(numberPart.replace(/,/g, ''))

    const formattedNumber = number.toLocaleString(undefined, {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    })

    return `${currency} ${formattedNumber}`
}
</script>

<style scoped>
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
