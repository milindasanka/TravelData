<template>
    <div class="flex flex-col lg:p-4">
        <div
            class="border-2 border-dashed rounded-lg bg-gray-50 border-gray-300 dark:border-main flex-auto font-medium p-4">
            <!-- Responsive Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Left Column -->
                <div class="w-full">
                    <h2 class="font-bold mb-2 text-xs sm:text-xl">
                        TRIP TO {{ computedDestination?.toUpperCase() || 'UNKNOWN' }}
                    </h2>

                    <section
                        class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-4 shadow mb-4">

                        <!-- Return Section -->
                        <div v-for="flight in flightInfo">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                <!-- Left Info -->
                                <div class="flex flex-col gap-2 text-center sm:text-left">
                                    <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">
                                        <div class="relative w-10 h-10 flex-shrink-0">
                                            <img :src="getAirlineLogo(flight.airlineCode)"
                                                :alt="getAirLineFullName(flight.airlineCode)"
                                                class="w-10 h-10 rounded object-contain bg-white border border-gray-100"
                                                @error="handleImageError" />
                                            <div
                                                class="absolute inset-0 w-10 h-10 rounded bg-gray-50 border border-gray-100 items-center justify-center hidden">
                                                <span class="material-icons text-xs text-gray-400">flight</span>
                                            </div>
                                        </div>
                                        <span
                                            class="border-2 border-main text-main text-xs font-bold uppercase px-2 py-1 rounded">
                                            {{ flight.tripType }}
                                        </span>
                                        <div class="flex items-center gap-2">
                                            <span class="text-lg font-bold text-gray-600">{{ flight.departureAirport
                                                }}</span>
                                            <span
                                                class="material-icons text-gray-400 text-lg">keyboard_double_arrow_right</span>
                                            <span class="text-lg font-bold text-gray-600">{{ flight.arrivalAirport
                                                }}</span>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-3">

                                        <div>
                                            <p class="text-sm text-gray-400">{{ getAirLineFullName(flight.airlineCode)
                                            }} • {{
                                                    flight.flightCode }} • {{ flight.classType }}</p>
                                        </div>
                                    </div>

                                    <!-- Tags -->
                                    <div class="flex flex-wrap gap-2 justify-center sm:justify-start">
                                        <span class="border border-main text-main text-xs uppercase px-2 py-1 rounded">
                                            Flight Time: {{ flight.duration }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Price & Button -->
                                <div class="flex flex-col sm:items-end items-center gap-2">
                                    <PrimaryButton class="w-full sm:w-auto text-center text-white" @click="openDialog">
                                        Select
                                    </PrimaryButton>
                                </div>
                            </div>
                            <!-- Divider -->
                            <div class="border-t-4 border-gray-300 my-3"></div>
                        </div>

                    </section>
                </div>

                <!-- Right Column: Ticket Price Details -->
                <div class="w-full max-w-md mx-auto mt-[1.8rem]">
                    <div class="border border-gray-300 rounded-lg px-4 py-3 sm:px-4 bg-white shadow">
                        <!-- Header -->
                        <div class="mb-2 w-full flex justify-center sm:justify-start">
                            <h2 class="text-lg font-bold">Ticket Price Details</h2>
                        </div>

                        <!-- Passenger Tickets -->
                        <div v-for="(passenger, index) in passengerDetails" :key="index" class="mb-3">
                            <div
                                class="flex flex-col items-center text-center sm:flex-row sm:justify-between sm:items-center sm:text-left mb-1 text-sm">
                                <span class="font-semibold ">
                                    {{ passenger.passengerType }} × {{ passenger.qty }}
                                </span>
                                <span class="font-mono text-sm md:text-base font-semibold">
                                    {{ formatCurrency(passenger.finalPrice * passenger.qty) }}
                                </span>
                            </div>
                            <div v-if="passenger.netFareAmount"
                                class="flex flex-col items-center text-center sm:flex-row sm:justify-between sm:items-center sm:text-left text-sm">
                                <span class="text-xs text-gray-500 mb-1 sm:mb-0">
                                    Base Fare:
                                </span>
                                <span class="font-mono text-xs">
                                    {{ formatCurrency(passenger.netFareAmount * passenger.qty) }}
                                </span>
                            </div>
                            <div v-if="passenger.totalTaxAmount"
                                class="flex flex-col items-center text-center sm:flex-row sm:justify-between sm:items-center sm:text-left text-sm">
                                <span class="text-xs text-gray-500 font-semibold mb-1 sm:mb-0">
                                    Tax:
                                </span>
                                <span class="font-mono text-xs">
                                    {{ formatCurrency(passenger.totalTaxAmount * passenger.qty) }}
                                </span>
                            </div>
                        </div>

                        <!-- Total Price -->
                        <div
                            class="flex flex-col items-center text-center sm:flex-row sm:justify-between sm:items-center mt-6 p-3 bg-gray-100 rounded text-base md:text-lg font-bold">
                            <span>Total Price</span>
                            <span class="font-mono mt-1 sm:mt-0">{{ formatCurrency(price.finalPrice) }}</span>
                        </div>

                        <div class="border-t border-gray-300 my-3"></div>


                        <div v-if="fares.parsedRules?.fareRules" class="space-y-4 bg-white text-sm">
                            <h4 class="font-bold text-gray-800 mb-2 flex items-center gap-1">
                                <span class="material-icons text-pink-600 text-[18px]">gavel</span>
                                Fare Rules & Conditions
                            </h4>
                            <ul class="space-y-3 ml-1 text-gray-700">

                                <li class="flex items-start gap-3">
                                    <span
                                        class="material-icons text-gray-600 text-[14px] mt-0.5">free_cancellation</span>
                                    <span class="font-medium min-w-[80px]">Cancel:</span>
                                    <span class="text-gray-600 flex-1 leading-snug">{{
                                        formatRefundText(fares.parsedRules.fareRules.cancellation) || 'N/A'
                                    }}</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="material-icons text-gray-600 text-[14px] mt-0.5">edit_calendar</span>
                                    <span class="font-medium min-w-[80px]">Change:</span>
                                    <span class="text-gray-600 flex-1 leading-snug">{{
                                        formatRefundText(fares.parsedRules.fareRules.change) || 'N/A' }}</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="material-icons text-gray-600 text-[14px] mt-0.5">person_off</span>
                                    <span class="font-medium min-w-[80px]">No-show:</span>
                                    <span class="text-gray-600 flex-1 leading-snug">{{
                                        formatRefundText(fares.parsedRules.fareRules.noShow) || 'N/A' }}</span>
                                </li>

                                <!-- <li v-if="fares.parsedRules.fareRules.stopovers && fares.parsedRules.fareRules.stopovers !== 'Not specified'"
                                    class="flex items-start gap-3">
                                    <span
                                        class="material-icons text-gray-600 text-[14px] mt-0.5">transfer_within_a_station</span>
                                    <span class="font-medium min-w-[80px]">Stopovers:</span>
                                    <span class="text-gray-600 flex-1 leading-snug">{{
                                        fares.parsedRules.fareRules.stopovers }}</span>
                                </li> -->

                                <li v-if="fares.parsedRules.fareRules.maxStay && fares.parsedRules.fareRules.maxStay !== 'Not specified'"
                                    class="flex items-start gap-3">
                                    <span class="material-icons text-gray-600 text-[14px] mt-0.5">schedule</span>
                                    <span class="font-medium min-w-[80px]">Max Stay:</span>
                                    <span class="text-gray-600 flex-1 leading-snug">{{
                                        fares.parsedRules.fareRules.maxStay }}</span>
                                </li>

                                <li v-if="fares.parsedRules.fareRules.travelRestrictions && fares.parsedRules.fareRules.travelRestrictions !== 'Not specified'"
                                    class="flex items-start gap-3">
                                    <span class="material-icons text-gray-600 text-[14px] mt-0.5">flight_takeoff</span>
                                    <span class="font-medium min-w-[80px]">Travel Rest.:</span>
                                    <span class="text-gray-600 flex-1 leading-snug text-xs">{{
                                        fares.parsedRules.fareRules.travelRestrictions }}</span>
                                </li>

                                <!-- <li v-if="fare.parsedRules.fareRules.salesRestrictions && fare.parsedRules.fareRules.salesRestrictions !== 'Not specified'"
                                                class="flex items-start gap-3">
                                                <span
                                                    class="material-icons text-gray-600 text-[14px] mt-0.5">info</span>
                                                <span class="font-medium min-w-[80px]">Sales Rest.:</span>
                                                <span class="text-gray-600 flex-1 leading-snug text-xs">{{
                                                    fare.parsedRules.fareRules.salesRestrictions }}</span>
                                            </li> -->
                            </ul>
                        </div>

                        <!-- Baggage Section -->
                        <div v-if="fares.parsedRules?.baggage && fares.parsedRules.baggage.length > 0"
                            class="mt-4 pb-2 space-y-1 text-sm">
                            <div class="w-full flex justify-center pb-3 sm:justify-start">
                                <span class="material-icons text-pink-600 text-[18px]">luggage</span>
                                <h2 class="text-md font-bold">Baggage</h2>
                            </div>
                            <div v-for="(bag, bIdx) in fares.parsedRules.baggage" :key="bIdx"
                                class="flex flex-col items-center text-center sm:flex-row sm:justify-between sm:items-center">
                                <span class="text-xs">{{ bag.segment }}</span>
                                <span class="text-xs text-gray-800 font-semibold">{{ bag.allowance }}</span>
                            </div>
                            <div
                                class="flex flex-col items-center text-center sm:flex-row sm:justify-between sm:items-center">
                                <span class="text-xs">Carry on baggage</span>
                                <span class="text-xs text-gray-800 font-semibold">7 KG</span>
                            </div>
                        </div>

                        <!-- Fare Rules Section -->
                        <!-- <div v-if="fares.parsedRules?.fareRules" class="mt-2 space-y-1 text-sm">
                            <div class="w-full flex justify-center sm:justify-start">
                                <h2 class="text-md font-bold">Fare Rules</h2>
                            </div>
                            <div
                                class="flex flex-col items-center text-center sm:flex-row sm:justify-between sm:items-center">
                                <span class="text-xs">Refund</span>
                                <span class="text-xs text-gray-800 font-semibold">{{ fares.parsedRules.fareRules.refund
                                    || 'N/A' }}</span>
                            </div>
                            <div
                                class="flex flex-col items-center text-center sm:flex-row sm:justify-between sm:items-center">
                                <span class="text-xs">Change</span>
                                <span class="text-xs text-gray-800 font-semibold">{{ fares.parsedRules.fareRules.change
                                    || 'N/A' }}</span>
                            </div>
                            <div
                                class="flex flex-col items-center text-center sm:flex-row sm:justify-between sm:items-center">
                                <span class="text-xs">Cancel</span>
                                <span class="text-xs text-gray-800 font-semibold">{{
                                    fares.parsedRules.fareRules.cancellation || 'N/A' }}</span>
                            </div>
                            <div
                                class="flex flex-col items-center text-center sm:flex-row sm:justify-between sm:items-center">
                                <span class="text-xs">No-show</span>
                                <span class="text-xs text-gray-800 font-semibold">{{ fares.parsedRules.fareRules.noShow
                                    || 'N/A' }}</span>
                            </div>
                        </div>
                        <div v-else-if="fares.rules && (fares.rules.changeFee || fares.rules.cancelFee || fares.rules.services)"
                            class="mt-2 space-y-1 text-sm">
                            <div class="w-full flex justify-center sm:justify-start">
                                <h2 class="text-md font-bold">Fare Rules</h2>
                            </div>

                            <div v-if="fares.rules.changeFee && isValidChangeFee(fares.rules.changeFee)"
                                class="flex flex-col items-center text-center sm:flex-row sm:justify-between sm:items-center">
                                <span class="text-xs">Change Fee</span>
                                <span class="text-xs text-gray-600">{{ formatChangeFee(fares.rules.changeFee) }}</span>
                            </div>

                            <div v-if="fares.rules.cancelFee"
                                class="flex flex-col items-center text-center sm:flex-row sm:justify-between sm:items-center">
                                <span class="text-xs">Cancellation Fee</span>
                                <span class="text-xs text-gray-600">{{ fares.rules.cancelFee }}</span>
                            </div>

                            <div v-if="fares.rules.services"
                                class="flex flex-col items-center text-center sm:flex-row sm:justify-between sm:items-center">
                                <span class="text-xs">Services</span>
                                <span class="text-xs text-gray-600">{{ fares.rules.services }}</span>
                            </div>
                        </div> -->

                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, computed, h, watch } from 'vue';
import airportsData from '@/data/airports.json'
import airlinesData from '@/data/airlines.json'
import countriesData from '@/data/countries.json'
import Select from 'primevue/select'
import Accordion from 'primevue/accordion'
import AccordionPanel from 'primevue/accordionpanel'
import AccordionHeader from 'primevue/accordionheader'
import AccordionContent from 'primevue/accordioncontent'
import countries from 'world-countries'
import DatePicker from 'primevue/datepicker';
import { useToast } from 'primevue/usetoast';

import AutoComplete from 'primevue/autocomplete';
import axios from 'axios';

import PrimaryButton from '@/Components/PrimaryButton.vue';
import Dialog from 'primevue/dialog';
import DynamicDialog from 'primevue/dynamicdialog';
import { useDialog } from 'primevue/usedialog';
import BookingConfirmDialog from '@/Pages/Bookings/BookingConfirm/surpport/BookingConfirmDialog.vue';

const props = defineProps({
    PNRForm: Object,
    destination: String,
    fares: Object,
    bookedData: Object,
})

const computedDestination = ref('');

const emit = defineEmits(['update:PNRForm', 'update:validation-state'])

const toast = useToast();
const showValidation = ref(false);
const MAX_NAME_LENGTH = 25;

// Reactive data
const fares = ref({});
const flightInfo = ref({});
const passengerDetails = ref([]);
const price = ref([]);
const allPassengers = ref([]);
const activeAccordion = ref(['passenger-0']);
const primaryPassengerExpanded = ref(true);
const passengerSuggestions = ref([]);



// Initialize
onMounted(() => {
    // const tempBookingData = JSON.parse(localStorage.getItem('tempBookingData')) || {};

    const tempBookingData = mapBookingToTempData(props.bookedData);

    fares.value = tempBookingData.fare || {};
    flightInfo.value = tempBookingData.flightInfo || {};
    passengerDetails.value = tempBookingData.passengerDetails || [];
    price.value = tempBookingData.price || [];

    // Compute destination if not provided via props
    if (props.destination) {
        computedDestination.value = props.destination;
    } else if (flightInfo.value && flightInfo.value.length > 0) {
        // Get the last segment's arrival airport
        const lastSegment = flightInfo.value[flightInfo.value.length - 1];
        const destCode = lastSegment.arrivalAirport;
        // Find airport name
        const airport = airportsData.find(a => a.iata_code === destCode);
        computedDestination.value = airport ? (airport.name || destCode) : destCode;
    }

});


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

    // Build the tempBookingData object
    const tempBookingData = {
        fare: {
            type: booking.fare_type || 'Economy',
            rules: booking.fare_rules || {
                services: null,
                cancelFee: null,
                changeFee: null
            },
            parsedRules: booking.fare_rules?.parsedRules,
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



// Dialog
const dialog = useDialog();

const isDialogOpen = ref(false);

const openDialog = () => {

    if (isDialogOpen.value) return // block double-open
    isDialogOpen.value = true
    dialog.open(BookingConfirmDialog, {
        props: {
            modal: true,
            style: { width: '50vw', height: '75vh' },
        },
        templates: {
            header: () => h('div', { class: 'flex items-center gap-2' }, [
                // h() for the icon element
                h('span', { class: 'material-icons' }, 'airline_seat_recline_normal'),
                // h() for the header text element
                h('h2', { class: 'font-bold text-lg' }, 'Seat Selection')
            ])
        },
        emits: {
            onCancel: (e) => {
                // <--- Close dialog on cancel
                isDialogOpen.value = false;
            },
            onSave: (e) => {
                // <--- Close dialog after save
                isDialogOpen.value = false;
            }
        },
        onClose: () => {
            isDialogOpen.value = false
        }
    })
}

// Helper functions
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
    return airport ? `${airport.iata_code} ${airport.name || ''}`.trim() : code;
}

function getAirLineFullName(code) {
    const airline = airlinesData.find(a => a.iata_designator === code);
    return airline ? `${airline.airline_name}`.trim() : code;
}

function formatCurrency(value) {
    return new Intl.NumberFormat('en-LK', {
        style: 'currency',
        currency: 'LKR',
        minimumFractionDigits: 2
    }).format(value);
}

// Check if fee string contains a valid number
const isValidChangeFee = (fee) => {
    if (!fee) return false
    // Must contain at least one digit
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

function formatRefundText(text) {
    if (!text) return 'N/A';

    return text.replace(/LKR\s([\d,.]+)/, (match, amount) => {
        const num = parseFloat(amount.replace(/,/g, ''));
        const rounded = Math.ceil(num / 100) * 100;

        return 'LKR ' + rounded.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    });
}


</script>

<style scoped>
.modern-input {
    @apply w-full border-2 border-gray-200 rounded-lg px-4 py-2.5 focus:border-main focus:ring-2 focus:ring-white transition-all duration-200 outline-none;
}

.modern-input:disabled {
    @apply bg-gray-100 cursor-not-allowed;
}

.modern-btn-outline {
    @apply flex items-center gap-2 border-2 border-gray-300 text-gray-700 px-6 py-2.5 rounded-lg hover:bg-gray-50 hover:border-gray-400 transition-all duration-200 font-medium;
}

.btn-black {
    @apply bg-black text-white px-4 py-2 rounded hover:bg-gray-800 transition;
}

.btn-outline {
    @apply border border-black text-black px-4 py-2 rounded hover:bg-gray-100 transition;
}
</style>
