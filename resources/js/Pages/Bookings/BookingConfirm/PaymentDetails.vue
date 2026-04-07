<template>
    <div class="flex flex-col p-4">
        <div
            class="border-2 border-dashed rounded-lg bg-gray-50 border-gray-300 dark:border-main flex-auto font-medium p-4">
            <!-- Responsive Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Left Column -->
                <div class="w-full">
                    <h2 class="text-lg font-bold mb-4">SELECT A PAYMENT METHOD</h2>

                    <!-- Depart -->
                    <section
                        class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-4 shadow mb-4">

                        <Accordion v-model:activeIndex="activeIndex">
                            <!-- Tab 1: Pay from Wallet -->
                            <AccordionTab header="PAY FROM WALLET" :key="0">
                                <div
                                    class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-900">
                                    <div class="flex items-center justify-between gap-4">
                                        <div>
                                            <p class="text-sm text-gray-700">Wallet Balance</p>
                                            <p class="text-lg font-semibold text-gray-900">
                                                {{ formatCurrency(balance) }}
                                            </p>
                                        </div>
                                        <span
                                            class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold text-black dark:text-white"
                                            :class="balance >= price.finalPrice
                                                ? 'bg-green-50 dark:bg-green-700'
                                                : 'bg-red-50 dark:bg-red-700'">
                                            {{ balance >= price.finalPrice ? 'Sufficient' : 'Insufficient' }}
                                        </span>

                                    </div>

                                    <div class="mt-4 border-t border-dashed pt-4 dark:border-gray-700">
                                        <div v-if="balance >= price.finalPrice" class="flex items-start gap-3">
                                            <input type="checkbox" id="payWithWallet" v-model="localPayUsingWallet"
                                                class="mt-1 h-4 w-4 rounded border-gray-300 text-main focus:ring-main" />
                                            <label for="payWithWallet" class="text-sm font-medium text-gray-800">
                                                Pay using Wallet
                                                <span class="block text-xs text-gray-600">
                                                    Instantly deducts the total from your wallet balance.
                                                </span>
                                            </label>
                                        </div>

                                        <!-- If wallet balance is NOT enough -->
                                        <div v-else class="text-sm font-medium text-gray-800">
                                            Insufficient credit in wallet to cover the total amount.
                                        </div>
                                    </div>
                                </div>
                            </AccordionTab>


                            <!-- Tab 2: Credit/Debit Card -->
                            <AccordionTab header="CREDIT/DEBIT CARD" :key="1">
                                <div class="flex flex-col gap-3">
                                    <label>
                                        Card Number:
                                        <input type="text" placeholder="xxxx-xxxx-xxxx-xxxx"
                                            class="border rounded p-2 w-full" />
                                    </label>
                                    <label>
                                        Expiry Date:
                                        <input type="month" class="border rounded p-2 w-full" />
                                    </label>
                                    <label>
                                        CVV:
                                        <input type="password" placeholder="CVV" class="border rounded p-2 w-full" />
                                    </label>
                                </div>
                            </AccordionTab>

                            <!-- Tab 3: Request OD - Pay Later -->
                            <AccordionTab header="REQUEST OD - Pay Later" :key="2">
                                <div class="flex flex-col gap-3">
                                    <label>
                                        Request Amount:
                                        <input type="number" placeholder="Enter amount"
                                            class="border rounded p-2 w-full" />
                                    </label>
                                    <label>
                                        Notes:
                                        <textarea placeholder="Additional notes"
                                            class="border rounded p-2 w-full"></textarea>
                                    </label>
                                </div>
                            </AccordionTab>
                        </Accordion>
                    </section>
                </div>

                <!-- Right Column -->
                <div class="w-full max-w-lg mx-auto p-4 mt-[1.8rem]">

                    <div class="border border-gray-300 rounded-lg p-4 bg-white shadow">
                        <div class="flex justify-between items-center mb-6">
                            <h2 class="font-bold">BOOKING INFO</h2>
                            <!-- <h2 class="text-sm flex items-center gap-1">
                                Details
                                <span class="material-icons text-base">
                                    keyboard_arrow_right
                                </span>
                            </h2> -->
                        </div>
                        <div v-for="flight in flightInfo">

                            <header class="flex items-center gap-2 mb-3">
                                <span class="bg-main text-white text-xs font-bold uppercase px-2 py-1 rounded">
                                    {{ flight.tripType }}
                                </span>
                                <span class="text-xs text-gray-500">{{ formatReceivedDate(flight.departureTime)
                                    }}</span>
                                <span class="text-gray-500">|</span>
                                <span class="text-xs text-gray-500">Duration {{ flight.duration }}</span>
                            </header>

                            <div class="grid grid-cols-[4rem,1fr] gap-4 py-2 border-t border-dashed border-gray-300">
                                <div class="text-sm font-bold">{{ formatReceivedTime(flight.departureTime) }}</div>
                                <div class="flex items-center gap-3">
                                    <div class="relative w-10 h-10 flex-shrink-0">
                                        <img :src="getAirlineLogo(flight.airlineCode)"
                                            :alt="getAirLineFullName(flight.airlineCode)"
                                            class="w-10 h-10 rounded object-contain bg-white border border-gray-100 shadow-sm"
                                            @error="handleImageError" />
                                        <div
                                            class="absolute inset-0 w-10 h-10 rounded bg-gray-50 border border-gray-100 items-center justify-center hidden">
                                            <span class="material-icons text-xs text-gray-400">flight</span>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="text-sm font-semibold">
                                            {{ getAirportFullName(flight.departureAirport) }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div
                                class="grid grid-cols-[4rem,1fr] gap-4 py-2 border-t border-dashed border-gray-300 mb-4">
                                <div class="text-sm font-bold">{{ formatReceivedTime(flight.arrivalTime) }}</div>
                                <div>
                                    <div class="text-sm font-semibold">{{ getAirportFullName(flight.arrivalAirport) }}
                                    </div>
                                </div>
                            </div>

                        </div>



                        <!-- <header class="flex items-center gap-2 mb-3">
                            <span class="border-2 border-main text-main text-xs font-bold uppercase px-2 py-1 rounded">
                                Return
                            </span>
                            <span class="text-xs text-gray-500">Sat, Apr 27</span>
                            <span class="text-gray-500">|</span>
                            <span class="text-xs text-gray-500">Duration 3h 50m</span>
                        </header>

                        <div class="grid grid-cols-[4rem,1fr] gap-4 py-2 border-t border-dashed border-gray-300">
                            <div class="text-sm font-bold">20:10</div>
                            <div>
                                <div class="text-sm font-semibold">SIN Singapore Changi Airport T3</div>
                            </div>
                        </div>

                        <div class="grid grid-cols-[4rem,1fr] gap-4 py-2 border-t border-dashed border-gray-300">
                            <div class="text-sm font-bold">21:30</div>
                            <div>
                                <div class="text-sm font-semibold">
                                    CMB Colombo Bandaranaike International Airport
                                </div>
                            </div>
                        </div> -->
                        <!-- Total -->
                        <div class="flex justify-between items-center mt-6 p-3 bg-gray-100 rounded">
                            <span class="font-bold text-base md:text-lg">Total Price</span>
                            <span class="font-mono font-bold text-base md:text-lg">{{ formatCurrency(price.finalPrice)
                                }}</span>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
/* Optional: input styling */
input,
textarea {
    outline: none;
}
</style>

<script setup>
import { ref, computed, h, onMounted, watch } from 'vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import Accordion from 'primevue/accordion';
import AccordionTab from "primevue/accordiontab";
import airportsData from '@/data/airports.json'
import airlinesData from '@/data/airlines.json'

const props = defineProps({
    bookedData: Object,
    currency: String,
    balance: Number,
    payUsingWallet: Boolean,
    finalPrice: Number,
})


const emit = defineEmits(['update:payUsingWallet', 'update:finalPrice']);

const fares = ref({});
const flightInfo = ref({});
const passengerDetails = ref([]);
const price = ref([]);
const localPayUsingWallet = ref(false);

// Load from localStorage when component mounts
onMounted(() => {
    // const tempBookingData = JSON.parse(localStorage.getItem('tempBookingData')) || {}
    const tempBookingData = mapBookingToTempData(props.bookedData);
    console.log("Temp Booking Data in Payment Details:", tempBookingData);
    fares.value = tempBookingData.fare || {};
    flightInfo.value = tempBookingData.flightInfo || {};
    passengerDetails.value = tempBookingData.passengerDetails || [];
    price.value = tempBookingData.price || [];

});

watch(localPayUsingWallet, (value) => {
    emit('update:payUsingWallet', !!value);
}, { immediate: true });

watch(() => props.payUsingWallet, (value) => {
    if (value !== undefined) {
        localPayUsingWallet.value = !!value;
    }
}, { immediate: true });

watch(() => price.value?.finalPrice, (value) => {
    emit('update:finalPrice', Number(value) || 0);
}, { immediate: true });

function mapBookingToTempData(booking) {

    const parseDateTime = (isoString) => {
        if (!isoString) return { date: null, time: null };

        const date = new Date(isoString);
        const day = String(date.getDate()).padStart(2, '0');
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const year = String(date.getFullYear()).slice(-2);
        const hours = String(date.getHours()).padStart(2, '0');
        const minutes = String(date.getMinutes()).padStart(2, '0');

        return {
            date: `${day}${month}${year}`,
            time: `${hours}:${minutes}`
        };
    };


    // Helper function to calculate duration between two dates
    const calculateDuration = (departureISO, arrivalISO) => {
        if (!departureISO || !arrivalISO) return null;

        const departure = new Date(departureISO);
        const arrival = new Date(arrivalISO);
        const diffMs = arrival - arrival;
        const diffMins = Math.floor(diffMs / 60000);
        const hours = Math.floor(diffMins / 60);
        const minutes = diffMins % 60;

        return `${hours}h ${minutes}m`;
    };

    console.log('Mapping booking dataaaaaaaaaaaa:', booking.departure_at);

    // Parse departure and arrival times
    const departure = parseDateTime(booking.departure_at ?? '');
    const arrival = parseDateTime(booking.arrival_at);
    const duration = calculateDuration(booking.departure_at, booking.arrival_at);

    // Extract price breakdown data
    const priceBreakdown = booking.price_breakdown || [];

    // Calculate totals from price breakdown
    const totalBaseFare = priceBreakdown.reduce((sum, item) =>
        sum + (Number(item.netFareAmount) || 0), 0
    );

    const totalTaxes = priceBreakdown.reduce((sum, item) =>
        sum + (Number(item.totalTaxAmount) || 0), 0
    );

    const totalCommission = priceBreakdown.reduce((sum, item) =>
        sum + (Number(item.airlineCommission) || 0), 0
    );

    const totalMarkup = priceBreakdown.reduce((sum, item) =>
        sum + (Number(item.businessMarkup) || 0), 0
    );
    console.log('Departure:', departure);
    // Build the tempBookingData object
    const tempBookingData = {
        fare: {
            type: booking.fare_type || 'Economy',
            rules: booking.fare_rules || {
                services: null,
                cancelFee: null,
                changeFee: null
            },
            price: Number(booking.fare_price) || 0,
            originalPrice: Number(booking.total_amount) || 0,
            commission: totalCommission,
            markup: totalMarkup,
            fareFamily: null,
            breakdown: priceBreakdown.map(item => ({
                type: item.passengerType,
                count: item.qty,
                baseFare: Number(item.netFareAmount) || 0,
                tax: Number(item.totalTaxAmount) || 0,
                other: 0,
                total: Number(item.finalPrice) || 0
            })),
            baggage: booking.baggage_details ? {
                checked: booking.baggage_details.checked || null,
                carry: booking.baggage_details.carry || null
            } : null,
        },


        flightInfo: [
            {
                flightCode: `${booking.flight_code}${booking.flight_number}`,
                airlineCode: booking.airline_code,
                departureTime: `${departure.date},${departure.time}`,
                departureAirport: booking.departure_airport,
                duration: duration,
                arrivalTime: `${arrival.date},${arrival.time}`,
                arrivalAirport: booking.arrival_airport,
                tripType: 'Depart',
                cabinCode: null,
                classType: booking.fare_type,
                rbd: null,
            },
        ],

        passengerDetails: priceBreakdown.map(item => ({
            passengerType: item.passengerType,
            qty: item.qty,
            netFareAmount: Number(item.netFareAmount) || 0,
            totalTaxAmount: Number(item.totalTaxAmount) || 0,
            totalFareAmount: Number(item.totalFareAmount) || 0,
            airlineCommission: Number(item.airlineCommission) || 0,
            airlineCommissionPercent: item.airlineCommissionPercent,
            priceAfterCommission: Number(item.priceAfterCommission) || 0,
            businessMarkup: Number(item.businessMarkup) || 0,
            businessMarkupPercent: Number(item.businessMarkupPercent) || 0,
            businessMarkupType: item.businessMarkupType,
            finalPrice: Number(item.finalPrice) || 0,
        })),

        price: {
            basicPrice: Number(booking.cost) || 0,
            totalBaseFare: totalBaseFare,
            airlineCommission: totalCommission,
            airlineCommissionPercent: priceBreakdown[0]?.airlineCommissionPercent || null,
            priceAfterCommission: totalBaseFare - totalCommission,
            businessMarkup: totalMarkup,
            businessMarkupPercent: priceBreakdown[0]?.businessMarkupPercent || 0,
            businessMarkupType: priceBreakdown[0]?.businessMarkupType || null,
            totalTaxes: totalTaxes,
            finalPrice: Number(booking.total_amount) || 0,
            commission: totalCommission,
            passengerDetails: priceBreakdown.map(item => ({
                passengerType: item.passengerType,
                qty: item.qty,
                netFareAmount: Number(item.netFareAmount) || 0,
                totalTaxAmount: Number(item.totalTaxAmount) || 0,
                totalFareAmount: Number(item.totalFareAmount) || 0,
                airlineCommission: Number(item.airlineCommission) || 0,
                airlineCommissionPercent: item.airlineCommissionPercent,
                priceAfterCommission: Number(item.priceAfterCommission) || 0,
                businessMarkup: Number(item.businessMarkup) || 0,
                businessMarkupPercent: Number(item.businessMarkupPercent) || 0,
                businessMarkupType: item.businessMarkupType,
                finalPrice: Number(item.finalPrice) || 0,
            })),
            cabins: [booking.fare_type],
            fares: [
                {
                    type: booking.fare_type,
                    rules: booking.fare_rules || {},
                    price: Number(booking.fare_price) || 0,
                    originalPrice: Number(booking.total_amount) || 0,
                    commission: totalCommission,
                    markup: totalMarkup,
                    fareFamily: null,
                },
            ],
            fareFamily: null,
        },

        // Additional metadata
        pnr: booking.pnr,
        bookingId: booking.id,
        bookingStatus: booking.booking_status,
        paymentStatus: booking.payment_status,
        currency: booking.currency || 'LKR',
        primaryPassenger: {
            name: booking.primary_passenger_name,
            email: booking.primary_email,
            phone: booking.primary_phone,
        },
    };

    return tempBookingData;
}


// Airline Logo Helpers
const getAirlineLogo = (airlineCode) => {
    return `https://images.kiwi.com/airlines/64/${airlineCode}.png`;
}

const handleImageError = (event) => {
    event.target.style.display = 'none';
    event.target.nextElementSibling.style.display = 'flex';
}

function getAirportFullName(code) {
    const airport = airportsData.find(a => a.iata_code === code);
    if (!airport) return code;
    return `${airport.iata_code} ${airport.name || ''}`.trim();
}

function getAirLineFullName(code) {
    const airline = airlinesData.find(a => a.iata_designator === code);
    if (!airline) return code;
    return `${airline.airline_name}`.trim();
}


function formatReceivedDate(receivedDateTime) {
    // Split the string
    const [datePart, timePart] = receivedDateTime.split(",");
    const day = datePart.slice(0, 2);
    const month = datePart.slice(2, 4);
    const year = "20" + datePart.slice(4, 6); // 25 → 2025

    // Create a Date object
    const date = new Date(`${year}-${month}-${day}T${timePart}:00`);

    // Format the date to "Fri, Apr 19"
    const options = { weekday: "short", month: "short", day: "numeric" };
    const formatted = date.toLocaleDateString("en-US", options);

    return formatted;
}

function formatReceivedTime(receivedDateTime) {
    // Split the string
    const [datePart, timePart] = receivedDateTime.split(",");

    return timePart;
}

function formatCurrency(value) {
    return new Intl.NumberFormat('en-LK', {
        style: 'currency',
        currency: 'LKR',
        minimumFractionDigits: 2
    }).format(value);
}


// Example tabs data
const tabs = ref([
    { title: "PAY FROM WALLET", value: "0", content: "Details about your flight go here." },
    { title: "CREDIT/DEBIT CARD", value: "1", content: "Passenger information and seat preferences." },
    { title: "REQUEST OD - Pay Later", value: "2", content: "Payment options and confirmation details." }
]);

const activeIndex = ref("0");
</script>
