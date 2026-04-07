<template>

    <Head title="Confirm Flight Booking" />

    <AuthenticatedLayout title="Confirm Flight Booking">
        <Toast />
        <DynamicDialog />
        <div class="py-2">
            <div class="sm:px-2 lg:px-8">
                <div class="overflow-visible bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
                    <div class="p-4 text-gray-900">
                        <Stepper v-model:value="activeStep" linear>
                            <StepList class="flex flex-row items-center justify-between w-full mb-6">
                                <Step value="1" class="text-center text-sm sm:text-base font-semibold">
                                    <span class="hidden sm:inline">PASSENGER INFO</span>
                                </Step>
                                <Step value="2" class="text-center text-sm sm:text-base font-semibold">
                                    <span class="hidden sm:inline">CONFIRM DETAILS</span>
                                </Step>
                                <Step value="3" class="text-center text-sm sm:text-base font-semibold">
                                    <span class="hidden sm:inline">PAYMENT</span>
                                </Step>
                            </StepList>
                            <StepPanels>
                                <StepPanel v-slot="{ activateCallback }" value="1">
                                    <PassengerInfo v-model:PNRForm="PNRForm" ref="passengerInfoRef"
                                        :destination="computedDestination"
                                        @update:validation-state="handleValidationUpdate" />
                                    <div class="flex pt-6 justify-between items-center">
                                        <!-- Left side: Status indicator -->
                                        <div class="flex items-center gap-3">
                                            <!-- Passenger count badge -->
                                            <div class="text-sm bg-blue-100 text-blue-800 px-3 py-1 rounded-full">
                                                {{ passengerCount }} Passenger{{ passengerCount !== 1 ? 's' : '' }}
                                            </div>

                                            <!-- Completion status -->
                                            <div v-if="passengerCount > 0"
                                                :class="allPassengersComplete ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800'"
                                                class="text-sm px-3 py-1 rounded-full flex items-center gap-1">
                                                <svg v-if="allPassengersComplete" class="w-4 h-4" fill="currentColor"
                                                    viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                                <svg v-else class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                                {{ allPassengersComplete ? 'Ready to book' : 'Complete required fields'
                                                }}
                                            </div>
                                        </div>

                                        <!-- Right side: Action buttons -->
                                        <div class="flex gap-2">
                                            <!-- Book Now button -->
                                            <PrimaryButton @click="handleSubmit"
                                                :disabled="PNRForm.processing || !allPassengersComplete || loading"
                                                :class="{ 'opacity-70 cursor-not-allowed': !allPassengersComplete }"
                                                type="button" class="relative min-w-[120px]">
                                                <!-- Loading spinner -->
                                                <svg v-if="loading"
                                                    class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline"
                                                    fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                                        stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor"
                                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                                    </path>
                                                </svg>
                                                {{ loading ? 'Processing...' : 'Book Now' }}
                                            </PrimaryButton>

                                            <!-- Next button -->
                                            <!-- <PrimaryButton @click="activateCallback('2')">
                                                Next<span class="material-icons">arrow_forward</span>
                                            </PrimaryButton> -->
                                        </div>
                                    </div>
                                </StepPanel>
                                <StepPanel v-slot="{ activateCallback }" value="2">
                                    <ConfirmDetails :destination="destination" :fares="props.selectedFare"
                                        :bookedData="props.bookingData" :currency="props.currency"
                                        :balance="props.balance" />
                                    <div class="flex pt-6 justify-between">

                                        <OutlineButton @click="returnToBookings">Return to Bookings<span
                                                class="material-icons">arrow_back</span>
                                        </OutlineButton>
                                        <PrimaryButton @click="activateCallback('3')">Next<span
                                                class="material-icons">arrow_forward</span>
                                        </PrimaryButton>
                                    </div>
                                </StepPanel>
                                <StepPanel v-slot="{ activateCallback }" value="3">
                                    <PaymentDetails :bookedData="props.bookingData" :currency="props.currency"
                                        :balance="props.balance" v-model:payUsingWallet="payWithWallet"
                                        v-model:finalPrice="finalPrice" />
                                    <div class="pt-6 justify-between flex">
                                        <OutlineButton @click="activateCallback('2')">Back<span
                                                class="material-icons">arrow_back</span>
                                        </OutlineButton>
                                        <PrimaryButton @click.stop.prevent="initiateTicketing"
                                            :disabled="Number(props.balance) < Number(finalPrice) || sendingOtp"
                                            :class="{ 'opacity-50 cursor-not-allowed': Number(props.balance) < Number(finalPrice) || sendingOtp }">
                                            <svg v-if="sendingOtp"
                                                class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline" fill="none"
                                                viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                                    stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor"
                                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                                </path>
                                            </svg>
                                            {{ sendingOtp ? 'Sending OTP...' : 'Get new ticket' }}
                                            <span v-if="!sendingOtp" class="material-icons">airplane_ticket</span>
                                        </PrimaryButton>
                                    </div>
                                </StepPanel>
                            </StepPanels>
                        </Stepper>
                    </div>
                </div>
            </div>
        </div>

        <!-- OTP Verification Modal -->
        <Dialog v-model:visible="showOtpModal" modal header="Email OTP Verification" :style="{ width: '400px' }"
            :closable="false">
            <div class="flex flex-col items-center justify-center p-4">
                <i class="material-icons text-blue-500 mb-4" style="font-size: 48px;">mark_email_read</i>
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-2">Verify Your Email</h3>
                <p class="text-sm text-center text-gray-500 dark:text-gray-400 mb-2 font-normal">
                    We've sent a 6-digit verification code to <strong v-if="maskedEmail"
                        class="text-gray-900 dark:text-white">{{ maskedEmail }}</strong><span v-else>your email</span>.
                </p>
                <div
                    class="bg-blue-50 dark:bg-blue-900/20 p-3 rounded-lg mb-6 w-full text-center border border-blue-100 dark:border-blue-800">
                    <span class="text-xs text-main uppercase tracking-wider font-semibold">Total
                        Payment</span>
                    <div class="text-xl font-bold text-main">{{ formatCurrency(finalPrice) }}
                    </div>
                </div>
                <p class="text-sm text-center text-gray-500 dark:text-gray-400 mb-6 font-normal">
                    Please enter it below to confirm your payment and issue the ticket.
                </p>

                <div class="flex gap-2 mb-2 w-full justify-center" @paste="handleOtpPaste">
                    <input v-for="(digit, index) in 6" :key="index" :ref="el => otpInputs[index] = el"
                        v-model="otpValue[index]" type="text" maxlength="1" :class="[
                            'w-12 h-14 text-center text-xl font-bold rounded-lg border focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:text-white transition-all',
                            getTicketForm.errors.otp ? 'border-red-500 bg-red-50 dark:bg-red-900/10' : 'border-gray-300 dark:border-gray-600'
                        ]" @input="handleOtpInput(index, $event)" @keydown="handleOtpKeydown(index, $event)" />
                </div>

                <!-- OTP Error Message -->
                <div v-if="getTicketForm.errors.otp"
                    class="text-red-500 text-xs mt-2 text-center font-medium animate-pulse">
                    {{ getTicketForm.errors.otp }}
                </div>

                <div class="w-full mt-6">
                    <PrimaryButton @click="verifyOtpAndGetTicket" :disabled="!isOtpComplete || verifyingTicket"
                        class="w-full justify-center py-3 relative">
                        <svg v-if="verifyingTicket" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline"
                            fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                            </circle>
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                            </path>
                        </svg>
                        {{ verifyingTicket ? 'Verifying & Issuing...' : 'Verify & Continue' }}
                    </PrimaryButton>

                    <OutlineButton @click="cancelOtpVerification" :disabled="verifyingTicket"
                        class="w-full justify-center mt-3 py-3 border-gray-300 text-gray-700">
                        Cancel
                    </OutlineButton>
                </div>
            </div>
        </Dialog>

    </AuthenticatedLayout>
</template>

<script setup>
import axios from 'axios';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref, computed, watch, onMounted, nextTick } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3'
import Stepper from 'primevue/stepper';
import StepList from 'primevue/steplist';
import StepPanels from 'primevue/steppanels';
import Step from 'primevue/step';
import StepPanel from 'primevue/steppanel';
import OutlineButton from '@/Components/OutlineButton.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue';
import PassengerInfo from '@/Pages/Bookings/BookingConfirm/PassengerInfo.vue';
import ConfirmDetails from '@/Pages/Bookings/BookingConfirm/ConfirmDetails.vue';
import PaymentDetails from '@/Pages/Bookings/BookingConfirm/PaymentDetails.vue';
import Toast from 'primevue/toast';
import { useToast } from 'primevue/usetoast';
import Dialog from 'primevue/dialog';
import airportsData from '@/data/airports.json'
import airlinesData from '@/data/airlines.json'

const props = defineProps({
    destination: String,
    selectedFare: Object,
    flightInfo: Array,
    bookingData: Object,
    currency: String,
    balance: Number,
})

const computedDestination = ref('');

const fares = ref({});
const flightInfo = ref({});
const loading = ref(false)
const submitting = ref(false)
const visible = ref(false);
const pnrData = ref({});
const toast = useToast();
const mainBookingData = ref({});
const passengerInfoRef = ref(null);
const passengerDataReady = ref(false);
const activeStep = ref('2');
const payWithWallet = ref(false);
const finalPrice = ref(0);

// OTP Modal State
const showOtpModal = ref(false);
const otpInputs = ref([]);
const otpValue = ref(['', '', '', '', '', '']);
const verifyingTicket = ref(false);
const sendingOtp = ref(false);
const maskedEmail = ref('');

const isOtpComplete = computed(() => {
    return otpValue.value.every(val => val !== '');
});

// Handle OTP Paste
const handleOtpPaste = (e) => {
    e.preventDefault();
    const pastedData = e.clipboardData.getData('text').slice(0, 6).replace(/\D/g, '');

    if (pastedData) {
        for (let i = 0; i < pastedData.length; i++) {
            if (i < 6) {
                otpValue.value[i] = pastedData[i];
            }
        }
        // Focus the appropriate input after paste
        const focusIndex = Math.min(pastedData.length, 5);
        if (otpInputs.value[focusIndex]) {
            otpInputs.value[focusIndex].focus();
        }
    }
};

// Handle OTP Input
const handleOtpInput = (index, event) => {
    // Only allow numbers
    const value = event.target.value.replace(/\D/g, '');
    otpValue.value[index] = value;

    // Auto focus next
    if (value && index < 5 && otpInputs.value[index + 1]) {
        otpInputs.value[index + 1].focus();
    }
};

// Handle OTP Keydown
const handleOtpKeydown = (index, event) => {
    if (event.key === 'Backspace' && !otpValue.value[index] && index > 0) {
        // Backspace to previous input
        if (otpInputs.value[index - 1]) {
            otpInputs.value[index - 1].focus();
            otpValue.value[index - 1] = '';
        }
    }
};

const cancelOtpVerification = () => {
    showOtpModal.value = false;
    otpValue.value = ['', '', '', '', '', ''];
    verifyingTicket.value = false;
};

// Track validation state from PassengerInfo component
const validationState = ref({
    allPassengersValid: false,
    passengerCount: 0
});

// Handle validation updates from PassengerInfo
const handleValidationUpdate = (state) => {
    validationState.value = state;
    passengerDataReady.value = state.allPassengersValid;
};

const isInsufficientBalance = computed(() => {
    return payWithWallet.value && Number(props.balance) < Number(finalPrice.value);
});

// Computed properties for template
const allPassengersComplete = computed(() => {
    return validationState.value.allPassengersValid;
});

const passengerCount = computed(() => {
    return validationState.value.passengerCount;
});

onMounted(() => {
    // const tempBookingData2 = JSON.parse(localStorage.getItem('tempBookingData')) || {}
    // console.log("Temp Booking DataXXXXXXXXXXXXXXXXXXXXXX:", tempBookingData2);
    // console.log("Props Booking qqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqq:", props.bookingData);
    const tempBookingData = mapBookingToTempData(props.bookingData);

    fares.value = tempBookingData.fare || {};
    fares.value.breakdown = tempBookingData.passengerDetails || [];


    PNRForm.ticketPrice = tempBookingData.price.finalPrice || 0;
    PNRForm.fares = fares.value;
    flightInfo.value = tempBookingData.flightInfo || [];
    finalPrice.value = tempBookingData.price.finalPrice || 0;

    // Compute destination if not provided via props
    if (props.destination) {
        computedDestination.value = props.destination;
    } else if (flightInfo.value && flightInfo.value.length > 0) {
        // Get the arrival airport from the first segment (SecStage has 1 segment mapped)
        const segment = flightInfo.value[0];
        const destCode = segment.arrivalAirport;
        // Find airport name
        const airport = airportsData.find(a => a.iata_code === destCode);
        computedDestination.value = airport ? (airport.name || destCode) : destCode;
    }

});

function mapBookingToTempData(booking) {
    const original = booking._original || {};
    const raw = original.raw || {};


    const tempBookingData = {
        fare: {
            type: original.fare_type || 'Economy',
            rules: original.fare_rules || {},
            parsedRules: (original.fare_rules && original.fare_rules.parsedRules) ? original.fare_rules.parsedRules : null,
            price: Number(original.fare_price?.replace(/,/g, '')) || 0,
            originalPrice: Number(original.total_amount?.replace(/,/g, '')) || 0,
            commission: Number(raw.airlineCommission || 0),
            markup: 0,
            fareFamily: null,
            breakdown: original.price_breakdown || raw.passenger_details || [],
        },


        flightInfo: [
            {
                flightCode: `${original.flight_code} ${original.flight_number}`,
                airlineCode: original.airline_code,
                departureTime: `${original.depart_date},${original.depart_time}`,
                departureAirport: original.depart_airport_code,
                duration: booking.duration || null,
                arrivalTime: `${original.arrival_date},${original.arrival_time}`,
                arrivalAirport: original.arrival_airport_code,
                tripType: 'Depart',
                cabinCode: original.cabin_code || null,
                classType: original.fare_type,
                rbd: null,
            },
        ],


        passengerDetails: raw.passenger_details || [],


        price: {
            basicPrice: Number(raw.cost || 0),
            totalBaseFare: Number(raw.cost || 0),
            airlineCommission: 0,
            airlineCommissionPercent: null,
            priceAfterCommission: Number(raw.cost || 0),
            businessMarkup: 0,
            businessMarkupPercent: 0,
            businessMarkupType: null,
            totalTaxes: Number(original.tax || 0),
            finalPrice: Number(original.total_cost?.replace(/,/g, '')) || 0,
            commission: 0,
            passengerDetails: raw.passenger_details || [],
            cabins: [original.fare_type],
            fares: [
                {
                    type: original.fare_type,
                    rules: original.fare_rules || {},
                    price: Number(original.fare_price?.replace(/,/g, '')) || 0,
                    originalPrice: Number(original.total_amount?.replace(/,/g, '')) || 0,
                    commission: Number(raw.airlineCommission || 0),
                    markup: 0,
                    fareFamily: null,
                },
            ],
            fareFamily: null,
        },
    };

    return tempBookingData;
}

const PNRForm = useForm({
    bookings: {},
    passengers: {},
    ticketPrice: 0,
    fares: {}
});

const getTicketForm = useForm({
    "pnrNumber": "",
    "tstReferences": ["1"],
    "pay_with_wallet": false,
    "final_price": 0,
    "otp": ""
});



function formatDateTime(date, time) {
    const day = date.slice(0, 2);
    const month = date.slice(2, 4);
    const year = "20" + date.slice(4, 6);
    const hours = time.slice(0, 2);
    const minutes = time.slice(2, 4);
    return `${day}-${month}-${year} ${hours}:${minutes}`;
}

const goToConfirm = () => {
    // visible.value = false;
    router.visit(route('booking.list'));
};

function getAirLineFullName(code) {
    const airline = airlinesData.find(a => a.iata_designator === code);
    return airline ? `${airline.airline_name}`.trim() : code;
}

function getAirportFullName(code) {
    const airport = airportsData.find(a => a.iata_code === code);
    return airport ? `${airport.iata_code} ${airport.name || ''}`.trim() : code;
}

function formatCurrency(value) {
    return new Intl.NumberFormat('en-LK', {
        style: 'currency',
        currency: 'LKR',
        minimumFractionDigits: 2
    }).format(value);
}

function formatToReadableTime(dateTimeStr) {
    if (!dateTimeStr) return '';
    const parts = dateTimeStr.split(' ');
    const timePart = parts[1];
    if (!timePart || timePart.length !== 4) return '';
    const hours = timePart.slice(0, 2);
    const minutes = timePart.slice(2, 4);
    return `${hours}:${minutes}`;
}

function formatToReadableDate(dateTimeStr) {
    if (!dateTimeStr) return '';
    const [datePart] = dateTimeStr.split(' ');
    if (datePart.length !== 6) return datePart;
    const day = datePart.slice(0, 2);
    const month = datePart.slice(2, 4);
    const year = '20' + datePart.slice(4, 6);
    return `${day}-${month}-${year}`;
}

const initiateTicketing = async () => {
    const pnrNumber = props.bookingData?.pnr || '';
    if (!pnrNumber) {
        toast.add({
            severity: 'error',
            summary: 'PNR Number not found',
            detail: 'Please create a PNR first!',
            life: 4000
        });
        return;
    }

    sendingOtp.value = true;
    try {
        const response = await axios.post(route('booking.send.otp'), {
            pnrNumber: pnrNumber,
            amount: formatCurrency(finalPrice.value)
        });

        if (response.data.success) {
            maskedEmail.value = response.data.email || '';
            toast.add({
                severity: 'success',
                summary: 'OTP Sent',
                detail: response.data.message || 'OTP has been sent to your email.',
                life: 4000
            });
            // Show modal
            otpValue.value = ['', '', '', '', '', ''];
            showOtpModal.value = true;
            nextTick(() => {
                if (otpInputs.value[0]) otpInputs.value[0].focus();
            });
        }
    } catch (error) {
        toast.add({
            severity: 'error',
            summary: 'Failed to send OTP',
            detail: error.response?.data?.message || 'An error occurred while sending the OTP.',
            life: 4000
        });
    } finally {
        sendingOtp.value = false;
    }
};


const verifyOtpAndGetTicket = () => {
    if (!isOtpComplete.value) return;

    verifyingTicket.value = true;
    const otpString = otpValue.value.join('');

    const pnrNumber = props.bookingData?.pnr || '';
    getTicketForm.pnrNumber = pnrNumber;
    getTicketForm.pay_with_wallet = !!payWithWallet.value;
    getTicketForm.final_price = Number(finalPrice.value) || 0;
    getTicketForm.otp = otpString;

    getTicketForm.clearErrors();

    getTicketForm.post(route('booking.get.ticket'), {
        preserveScroll: true,
        onSuccess: (res) => {
            verifyingTicket.value = false;
            showOtpModal.value = false;
        },
        onError: (errors) => {
            verifyingTicket.value = false;
            // Clear inputs for retry if it's an OTP error
            if (errors.otp) {
                otpValue.value = ['', '', '', '', '', ''];
                nextTick(() => {
                    if (otpInputs.value[0]) otpInputs.value[0].focus();
                });
            } else {
                toast.add({
                    severity: 'error',
                    summary: 'Ticket Error',
                    detail: 'An error occurred while getting the ticket.',
                    life: 4000
                });
            }
        },
    });
};


const returnToBookings = () => {

    router.visit(route('booking.list'));

};
</script>
