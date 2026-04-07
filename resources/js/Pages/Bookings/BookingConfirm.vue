<template>
    <Head title="Confirm Flight Booking" />

    <AuthenticatedLayout title="Confirm Flight Booking">
        <Toast />
        <DynamicDialog />
        <div class="py-2">
            <div class="sm:px-2 lg:px-8">
                <div
                    class="overflow-visible bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg"
                >
                    <div class="p-4 text-gray-900">
                        <Stepper value="1" linear>
                            <StepList
                                class="flex flex-row items-center justify-between w-full mb-6"
                            >
                                <Step
                                    value="1"
                                    class="text-center text-sm sm:text-base font-semibold"
                                >
                                    <span class="hidden sm:inline"
                                        >PASSENGER INFO</span
                                    >
                                </Step>
                                <Step
                                    value="2"
                                    class="text-center text-sm sm:text-base font-semibold"
                                >
                                    <span class="hidden sm:inline"
                                        >CONFIRM DETAILS</span
                                    >
                                </Step>
                                <Step
                                    value="3"
                                    class="text-center text-sm sm:text-base font-semibold"
                                >
                                    <span class="hidden sm:inline"
                                        >PAYMENT</span
                                    >
                                </Step>
                            </StepList>
                            <StepPanels>
                                <StepPanel
                                    v-slot="{ activateCallback }"
                                    value="1"
                                >
                                    <PassengerInfo
                                        v-model:PNRForm="PNRForm"
                                        ref="passengerInfoRef"
                                        :destination="computedDestination"
                                        @update:validation-state="
                                            handleValidationUpdate
                                        "
                                    />
                                    <div
                                        class="flex pt-6 justify-between items-center"
                                    >
                                        <!-- Left side: Status indicator -->
                                        <div class="flex items-center gap-3">
                                            <!-- Passenger count badge -->
                                            <div
                                                class="text-sm bg-blue-100 text-blue-800 px-3 py-1 rounded-full"
                                            >
                                                {{ passengerCount }} Passenger{{
                                                    passengerCount !== 1
                                                        ? "s"
                                                        : ""
                                                }}
                                            </div>

                                            <!-- Completion status -->
                                            <div
                                                v-if="passengerCount > 0"
                                                :class="
                                                    allPassengersComplete
                                                        ? 'bg-green-100 text-green-800'
                                                        : 'bg-amber-100 text-amber-800'
                                                "
                                                class="text-sm px-3 py-1 rounded-full flex items-center gap-1"
                                            >
                                                <svg
                                                    v-if="allPassengersComplete"
                                                    class="w-4 h-4"
                                                    fill="currentColor"
                                                    viewBox="0 0 20 20"
                                                >
                                                    <path
                                                        fill-rule="evenodd"
                                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                        clip-rule="evenodd"
                                                    />
                                                </svg>
                                                <svg
                                                    v-else
                                                    class="w-4 h-4"
                                                    fill="currentColor"
                                                    viewBox="0 0 20 20"
                                                >
                                                    <path
                                                        fill-rule="evenodd"
                                                        d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                                        clip-rule="evenodd"
                                                    />
                                                </svg>
                                                {{
                                                    allPassengersComplete
                                                        ? "Ready to book"
                                                        : "Complete required fields"
                                                }}
                                            </div>
                                        </div>

                                        <!-- Right side: Action buttons -->
                                        <div class="flex gap-2">
                                            <!-- Book Now button -->
                                            <PrimaryButton
                                                @click="handleSubmit"
                                                :disabled="
                                                    PNRForm.processing ||
                                                    !allPassengersComplete ||
                                                    loading
                                                "
                                                :class="{
                                                    'opacity-70 cursor-not-allowed':
                                                        !allPassengersComplete,
                                                }"
                                                type="button"
                                                class="relative min-w-[120px]"
                                            >
                                                <!-- Loading spinner -->
                                                <svg
                                                    v-if="loading"
                                                    class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline"
                                                    fill="none"
                                                    viewBox="0 0 24 24"
                                                >
                                                    <circle
                                                        class="opacity-25"
                                                        cx="12"
                                                        cy="12"
                                                        r="10"
                                                        stroke="currentColor"
                                                        stroke-width="4"
                                                    ></circle>
                                                    <path
                                                        class="opacity-75"
                                                        fill="currentColor"
                                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                                                    ></path>
                                                </svg>
                                                {{
                                                    loading
                                                        ? "Processing..."
                                                        : "Book Now"
                                                }}
                                            </PrimaryButton>

                                            <!-- Next button -->
                                            <!-- <PrimaryButton @click="activateCallback('2')">
                                                Next<span class="material-icons">arrow_forward</span>
                                            </PrimaryButton> -->
                                        </div>
                                    </div>
                                </StepPanel>
                                <StepPanel
                                    v-slot="{ activateCallback }"
                                    value="2"
                                >
                                </StepPanel>
                                <StepPanel
                                    v-slot="{ activateCallback }"
                                    value="3"
                                >
                                </StepPanel>
                            </StepPanels>
                        </Stepper>
                    </div>
                </div>
            </div>
        </div>
        <!-- Breakdown prices -->
        <Dialog
            v-model:visible="visible"
            modal
            header="PNR Created"
            :style="{ width: '25rem' }"
            :closable="false"
        >
            <div class="space-y-4 flex flex-col items-center">
                <!-- PNRs / Flights -->
                <div
                    class="flex flex-col md:flex-row md:space-x-4 space-y-4 md:space-y-0 w-full justify-center"
                >
                    <div
                        class="border p-4 rounded bg-gray-50 text-center flex-1"
                    >
                        <p class="text-xs text-gray-600 mt-1">PNR</p>
                        <h4 class="font-semibold">
                            {{ mainBookingData.pnr }}
                            <span
                                v-if="mainBookingData.value?.manuallySet"
                                class="text-xs text-red-600"
                                >(Manually Set)</span
                            >
                        </h4>

                        <!-- Multi-segment flight display -->
                        <div
                            v-if="
                                mainBookingData.segments &&
                                mainBookingData.segments.length > 0
                            "
                            class="mt-3 space-y-2"
                        >
                            <div
                                v-for="(
                                    segment, idx
                                ) in mainBookingData.segments"
                                :key="idx"
                                class="border-t pt-2 first:border-0 first:pt-0"
                            >
                                <span
                                    class="text-xs font-weight-bold text-gray-800"
                                    >Segment {{ idx + 1 }}</span
                                >
                                <p class="text-sm text-gray-600">
                                    {{ segment.flightCode }}
                                    {{ segment.flightNumber }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    {{ segment.from }} → {{ segment.to }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    {{
                                        formatDateTime(
                                            segment.depDate,
                                            segment.depTime
                                        )
                                    }}
                                    -
                                    {{
                                        formatDateTime(
                                            segment.arrDate,
                                            segment.arrTime
                                        )
                                    }}
                                </p>
                            </div>
                        </div>

                        <!-- Fallback: Single segment display -->
                        <div v-else>
                            <span class="text-sm font-weight-bold text-gray-800"
                                >Flight Code</span
                            >
                            <p class="text-sm text-gray-600 mt-1">
                                {{ mainBookingData.flightCode }}
                                {{ mainBookingData.flightNumber }}
                            </p>

                            <span class="text-sm font-weight-bold text-gray-800"
                                >Departure:</span
                            >
                            <p class="text-sm text-gray-600 mt-1">
                                {{ mainBookingData.from }} @
                                {{
                                    formatDateTime(
                                        mainBookingData.departureAt.split(
                                            " "
                                        )[0],
                                        mainBookingData.departureAt.split(
                                            " "
                                        )[1]
                                    )
                                }}
                            </p>

                            <span class="text-sm font-weight-bold text-gray-800"
                                >Arrival:</span
                            >
                            <p class="text-sm text-gray-600 mt-1">
                                {{ mainBookingData.to }} @
                                {{
                                    formatDateTime(
                                        mainBookingData.arrivalAt.split(" ")[0],
                                        mainBookingData.arrivalAt.split(" ")[1]
                                    )
                                }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Passenger Info -->
                <div class="text-center">
                    <span class="text-sm font-weight-bold text-gray-800"
                        >Passengers:</span
                    >

                    <p
                        v-for="(pax, index) in mainBookingData.passengers"
                        :key="index"
                        class="text-sm text-gray-600 mt-1"
                    >
                        {{ pax.surname }} {{ pax.firstName }}
                    </p>

                    <span class="text-sm font-weight-bold text-gray-800"
                        >Email:</span
                    >
                    <p class="text-sm text-gray-600 mt-1">
                        {{ mainBookingData.cusEmail }}
                    </p>

                    <span class="text-sm font-weight-bold text-gray-800"
                        >Phone:</span
                    >
                    <p class="text-sm text-gray-600 mt-1">
                        {{ mainBookingData.cusTel }}
                    </p>
                </div>

                <!-- Close Button -->
                <div class="flex justify-end gap-2 w-full">
                    <PrimaryButton
                        @click="goToConfirm(activateCallback)"
                        class="mt-2"
                    >
                        View Booking Details
                    </PrimaryButton>
                </div>
            </div>
        </Dialog>
    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head } from "@inertiajs/vue3";
import { ref, computed, watch, onMounted, nextTick } from "vue";
import { useForm, usePage } from "@inertiajs/vue3";
import Stepper from "primevue/stepper";
import StepList from "primevue/steplist";
import StepPanels from "primevue/steppanels";
import Step from "primevue/step";
import StepPanel from "primevue/steppanel";
import OutlineButton from "@/Components/OutlineButton.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import PassengerInfo from "@/Pages/Bookings/BookingConfirm/PassengerInfo.vue";
import ConfirmDetails from "@/Pages/Bookings/BookingConfirm/ConfirmDetails.vue";
import PaymentDetails from "@/Pages/Bookings/BookingConfirm/PaymentDetails.vue";
import Toast from "primevue/toast";
import { useToast } from "primevue/usetoast";
import Dialog from "primevue/dialog";
import airportsData from "@/data/airports.json";
import airlinesData from "@/data/airlines.json";
import { router } from "@inertiajs/vue3";

const props = defineProps({
    destination: String,
    selectedFare: Object,
    flightInfo: Array,
});

const computedDestination = ref("");

const fares = ref({});
const flightInfo = ref({});
const loading = ref(false);
const submitting = ref(false);
const visible = ref(false);
const pnrData = ref({});
const toast = useToast();
const mainBookingData = ref({
    pnr: null,
    passengers: [],
    flightCode: null,
    flightNumber: null,
    departureAt: null,
    arrivalAt: null,
    from: null,
    to: null,
    cusName: null,
    cusEmail: null,
    cusTel: null,
    segments: [], // For multi-segment flights
});
const passengerInfoRef = ref(null);
const passengerDataReady = ref(false);

// Track validation state from PassengerInfo component
const validationState = ref({
    allPassengersValid: false,
    passengerCount: 0,
});

// Handle validation updates from PassengerInfo
const handleValidationUpdate = (state) => {
    validationState.value = state;
    passengerDataReady.value = state.allPassengersValid;
};

// Computed properties for template
const allPassengersComplete = computed(() => {
    return validationState.value.allPassengersValid;
});

const passengerCount = computed(() => {
    return validationState.value.passengerCount;
});

onMounted(() => {
    const tempBookingData =
        JSON.parse(localStorage.getItem("tempBookingData")) || {};
    console.log("BookingConfirm: Loaded tempBookingData:", tempBookingData);

    fares.value = tempBookingData.fare || {};
    // MAP BREAKDOWN
    fares.value.breakdown = tempBookingData.passengerDetails || [];

    PNRForm.ticketPrice = tempBookingData.price.finalPrice || 0;
    PNRForm.fares = fares.value;
    console.log("BookingConfirm: PNRForm.fares set to:", PNRForm.fares);

    flightInfo.value = tempBookingData.flightInfo || {};

    // Compute destination if not provided via props
    if (props.destination) {
        computedDestination.value = props.destination;
    } else if (flightInfo.value && flightInfo.value.length > 0) {
        // Get the last segment's arrival airport
        const lastSegment = flightInfo.value[flightInfo.value.length - 1];
        const destCode = lastSegment.arrivalAirport;
        // Find airport name
        const airport = airportsData.find((a) => a.iata_code === destCode);
        computedDestination.value = airport
            ? airport.name || destCode
            : destCode;
    }
});

const PNRForm = useForm({
    bookings: {},
    passengers: {},
    ticketPrice: 0,
    fares: {},
});

const getTicketForm = useForm({
    pnrNumber: "",
    tstReferences: ["1"],
});

const updatePNRFormWithPassengerData = (passengerData) => {
    if (passengerData && passengerData.length > 0) {
        // Update the passengers array in PNRForm
        PNRForm.passengers = passengerData.map((passenger) => ({
            // Map to match your backend expectations
            type: passenger.type || "Adult",
            title: passenger.title || "",
            firstName: passenger.firstName || "",
            surname: passenger.surname || "",
            gender: passenger.gender || "",
            dateOfBirth: passenger.dob || "",
            nationality: passenger.nationality || "",
            frequentFlyerNumber: passenger.frequentFlyer || "",
            passportNumber: passenger.passportNumber || "",
            passportExpiryDate: passenger.passportExpiry || "",
            email: passenger.email || "",
            mobileNumber: passenger.phone || "",
            countryCode: passenger.countryCode || "+94",
        }));

        // Also update the main bookings for backward compatibility
        if (passengerData[0]) {
            PNRForm.bookings.title = passengerData[0].title || "";
            PNRForm.bookings.passengerSurname = passengerData[0].surname || "";
            PNRForm.bookings.passengerFirstName =
                passengerData[0].firstName || "";
            PNRForm.bookings.passengerType = "ADT"; // Default
            PNRForm.bookings.email = passengerData[0].email || "";
            PNRForm.bookings.phone = passengerData[0].phone || "";
        }

        console.log("Updated PNRForm passengers:", PNRForm.passengers);
    }
};

const populatePNRForm = (flightInfo) => {
    if (!flightInfo || flightInfo.length === 0) return;

    // Get the selected fare from stored data to access bookingClass (rbd)
    const tempBookingData =
        JSON.parse(localStorage.getItem("tempBookingData")) || {};
    const selectedFare = tempBookingData.fare || {};

    // IMPORTANT: selectedFare.rbd is the RBD from the fare card the user clicked
    // This MUST take priority over segment rbd (which may be different)
    const selectedBookingClass = selectedFare.rbd;

    console.log("Selected fare rbd:", selectedBookingClass);
    console.log("Selected fare:", selectedFare);

    if (flightInfo.length === 1) {
        flightInfo.forEach((info) => {
            const [depDate, depTime] = info.departureTime.split(",");
            const [arrDate, arrTime] = info.arrivalTime.split(",");
            let ticketDate = depDate;
            PNRForm.bookings = {
                origin: info.departureAirport,
                destination: info.arrivalAirport,
                departureDate: depDate.replace(":", ""),
                departureTime: depTime.replace(":", ""),
                arrivalDate: arrDate.replace(":", ""),
                arrivalTime: arrTime.replace(":", ""),
                marketingCompany: info.marketingCompany || info.airlineCode,
                operatingCompany: info.operatingCompany || info.airlineCode,
                flightNumber:
                    info.flightNumber || info.flightCode?.split(" ")[1] || "",
                bookingClass: selectedBookingClass || info.rbd || "Y",
                flightIndicator: info.flightIndicator || "ET",
                passengerSurname: "",
                passengerFirstName: "",
                title: "",
                passengerType: "ADT",
                email: "",
                phone: "",
                reference: "",
                ticketDate: ticketDate,
                selectedFare: props.selectedFare,
            };
        });
    } else {
        const tempSeg = [];
        let ticketDate = "";
        flightInfo.forEach((info) => {
            const [depDate, depTime] = info.departureTime.split(",");
            const [arrDate, arrTime] = info.arrivalTime.split(",");
            ticketDate = depDate;

            tempSeg.push({
                origin: info.departureAirport,
                destination: info.arrivalAirport,
                departureDate: depDate.replace(":", ""),
                departureTime: depTime.replace(":", ""),
                arrivalDate: arrDate.replace(":", ""),
                arrivalTime: arrTime.replace(":", ""),
                marketingCompany: info.marketingCompany || info.airlineCode,
                operatingCompany: info.operatingCompany || info.airlineCode,
                flightNumber:
                    info.flightNumber || info.flightCode?.split(" ")[1] || "",
                bookingClass: selectedBookingClass || info.rbd || "Y",
                segmentType: "AIR", // Required for Amadeus API
            });
        });

        PNRForm.bookings = {
            segments: tempSeg,
            flightIndicator: flightInfo[0]?.flightIndicator || "ET",
            passengerSurname: "",
            passengerFirstName: "",
            title: "",
            passengerType: "ADT",
            email: "",
            phone: "",
            reference: "",
            ticketDate: ticketDate,
            selectedFare: props.selectedFare,
        };
    }
};

function formatDateTime(date, time) {
    const day = date.slice(0, 2);
    const month = date.slice(2, 4);
    const year = "20" + date.slice(4, 6);
    const hours = time.slice(0, 2);
    const minutes = time.slice(2, 4);
    return `${day}-${month}-${year} ${hours}:${minutes}`;
}

populatePNRForm(JSON.parse(localStorage.getItem("tempBookingData")).flightInfo);

const goToConfirm = () => {
    // visible.value = false;
    router.visit(route("booking.list"));
};

// Watch for passenger info ref to be available
watch(passengerInfoRef, (newRef) => {
    if (newRef) {
        // Setup a watcher on the passengerInfo's allPassengers
        watch(
            () => newRef.allPassengers,
            (newPassengers) => {
                if (newPassengers && newPassengers.length > 0) {
                    updatePNRFormWithPassengerData(newPassengers);
                }
            },
            { deep: true, immediate: true }
        );
    }
});

const handleSubmit = async () => {
    if (loading.value) return;

    // Debug: Check current state
    console.log("Passenger data ready:", passengerDataReady.value);
    console.log("PNRForm.passengers:", PNRForm.passengers);
    console.log("PassengerInfoRef:", passengerInfoRef.value?.allPassengers);

    if (passengerInfoRef.value) {
        const isValid = passengerInfoRef.value.validateAll();

        if (!isValid) {
            toast.add({
                severity: "error",
                summary: "Incomplete Information",
                detail: "Please fill in all required fields marked with *",
                life: 4000,
            });
            return;
        }

        // Manually get passenger data from the component
        if (passengerInfoRef.value.allPassengers) {
            updatePNRFormWithPassengerData(
                passengerInfoRef.value.allPassengers
            );
        }
    } else {
        toast.add({
            severity: "error",
            summary: "Validation Error",
            detail: "Cannot validate form. Please try again.",
            life: 4000,
        });
        return;
    }

    // Final check before submission
    if (!PNRForm.passengers || PNRForm.passengers.length === 0) {
        toast.add({
            severity: "error",
            summary: "Missing Passenger Data",
            detail: "Passenger information is required",
            life: 4000,
        });
        return;
    }

    loading.value = true;
    try {
        await submitForm();
    } finally {
        loading.value = false;
    }
};

const submitForm = () => {
    submitting.value = true;
    loading.value = true;

    if (localStorage.getItem("PNRNumber")) {
        localStorage.removeItem("PNRNumber");
    }

    PNRForm.post("/flights/booking/create/pnr", {
        preserveScroll: true,
        onSuccess: (res) => {
            if (res.props.success) {
                submitting.value = false;
                loading.value = false;
                console.log("PNR Creation Response:", res);
                if (res.props.success) {
                    const pnrDataTmp = res.props.pnrData || [];

                    if (Object.keys(pnrDataTmp).length > 0) {
                        const flightCode =
                            pnrDataTmp.flightDta?.flightCode || null;
                        const flightNumber =
                            pnrDataTmp.flightDta?.flightNumber || null;
                        const departureAt =
                            pnrDataTmp.flightDta?.depDate &&
                            pnrDataTmp.flightDta?.depTime
                                ? `${pnrDataTmp.flightDta.depDate} ${pnrDataTmp.flightDta.depTime}`
                                : null;
                        const arrivalAt =
                            pnrDataTmp.flightDta?.arrDate &&
                            pnrDataTmp.flightDta?.arrTime
                                ? `${pnrDataTmp.flightDta.arrDate} ${pnrDataTmp.flightDta.arrTime}`
                                : null;
                        const from = pnrDataTmp.flightDta?.departure || null;
                        const to = pnrDataTmp.flightDta?.destination || null;
                        const allPaxes = pnrDataTmp.passengers || [
                            pnrDataTmp.passenger,
                        ];
                        const cusName = allPaxes
                            .map((p) =>
                                `${p.surname || ""} ${p.firstName || ""}`.trim()
                            )
                            .join(", ");
                        const cusEmail = pnrDataTmp.contact?.email || null;
                        const cusTel = pnrDataTmp.contact?.phone || null;
                        const bookingId = pnrDataTmp.pnr;
                        const bookingDate = departureAt;
                        const module = "Flight";
                        const user = usePage().props.auth.user;
                        const subAgentEmail = user.u_email;
                        const subAgentName = user.u_first_name;
                        const airline = getAirLineFullName(
                            flightInfo.value[0]?.airlineCode || ""
                        );
                        const paxName = cusName;
                        const bookingStatus = "Pending";
                        const paymentStatus = "Unpaid";

                        // Use confirmed fare from PNR creation (from Fare_PricePNRWithBookingClass)
                        const confirmedFare = pnrDataTmp.confirmedFare || 0;
                        const originalFare =
                            pnrDataTmp.originalFare || fares.value.price || 0;
                        const fareCurrency = pnrDataTmp.currency || "LKR";

                        // Notify user if fare changed from search price
                        if (
                            confirmedFare > 0 &&
                            originalFare > 0 &&
                            Math.abs(confirmedFare - originalFare) > 1
                        ) {
                            toast.add({
                                severity:
                                    confirmedFare > originalFare
                                        ? "warn"
                                        : "info",
                                summary: "Price Updated",
                                detail: `Confirmed fare: ${formatCurrency(
                                    confirmedFare
                                )} (was ${formatCurrency(
                                    originalFare
                                )} from search)`,
                                life: 8000,
                            });
                        }

                        const cost = formatCurrency(
                            confirmedFare || fares.value.price || 0
                        );
                        const totalAmount = formatCurrency(
                            confirmedFare || fares.value.price || 0
                        );
                        const departureDate = formatToReadableDate(departureAt);
                        const arrivalDate = formatToReadableDate(arrivalAt);
                        const departureTime = formatToReadableTime(departureAt);
                        const arrivalTime = formatToReadableTime(arrivalAt);
                        const departFrom = getAirportFullName(from);
                        const arriveTo = getAirportFullName(to);

                        // Build segments array for multi-segment flights
                        const tempBookingData =
                            JSON.parse(
                                localStorage.getItem("tempBookingData")
                            ) || {};
                        const segments = (tempBookingData.flightInfo || []).map(
                            (seg) => ({
                                flightCode:
                                    seg.marketingCompany || seg.airlineCode,
                                flightNumber:
                                    seg.flightNumber ||
                                    seg.flightCode?.split(" ")[1] ||
                                    "",
                                from: seg.departureAirport,
                                to: seg.arrivalAirport,
                                depDate: seg.departureTime?.split(",")[0] || "",
                                depTime: seg.departureTime?.split(",")[1] || "",
                                arrDate: seg.arrivalTime?.split(",")[0] || "",
                                arrTime: seg.arrivalTime?.split(",")[1] || "",
                            })
                        );

                        mainBookingData.value = {
                            pnr: pnrDataTmp.pnr || null,
                            passengers: allPaxes,
                            flightCode,
                            flightNumber,
                            departureAt,
                            arrivalAt,
                            from,
                            to,
                            cusName,
                            cusEmail,
                            cusTel,
                            bookingId,
                            bookingDate,
                            module,
                            subAgentEmail,
                            subAgentName,
                            airline,
                            paxName,
                            bookingStatus,
                            paymentStatus,
                            cost,
                            totalAmount,
                            departureDate,
                            arrivalDate,
                            departureTime,
                            arrivalTime,
                            departFrom,
                            arriveTo,
                            segments: segments, // Multi-segment flight data
                        };

                        localStorage.setItem(
                            "PNRNumber",
                            mainBookingData.value.pnr || ""
                        );

                        const storedBookings = JSON.parse(
                            localStorage.getItem("myBookingsTemp") || "[]"
                        );
                        storedBookings.push(mainBookingData.value);
                        localStorage.setItem(
                            "myBookingsTemp",
                            JSON.stringify(storedBookings)
                        );

                        togglePopover();
                    }
                } else {
                    const errorMessage = res.props.error || "Please try again!";
                    toast.add({
                        severity: "error",
                        summary: "Booking failed",
                        detail: errorMessage,
                        life: 4000,
                    });
                }
            } else {
                submitting.value = false;
                loading.value = false;
                const errorMessage = res.props.error || "Please try again!";
                toast.add({
                    severity: "error",
                    summary: "Booking failed",
                    detail: errorMessage,
                    life: 4000,
                });
            }
        },
        onError: (errors) => {
            submitting.value = false;
            loading.value = false;
            console.error("Form Submission Errors:", errors);
            const firstError =
                Object.values(errors)[0] ||
                "An error occurred while submitting the form.";
            toast.add({
                severity: "error",
                summary: "Submission Error",
                detail: firstError,
                life: 4000,
            });
        },
    });
};

function togglePopover() {
    visible.value = !visible.value;
}

function getAirLineFullName(code) {
    const airline = airlinesData.find((a) => a.iata_designator === code);
    return airline ? `${airline.airline_name}`.trim() : code;
}

function getAirportFullName(code) {
    const airport = airportsData.find((a) => a.iata_code === code);
    return airport ? `${airport.iata_code} ${airport.name || ""}`.trim() : code;
}

function formatCurrency(value) {
    return new Intl.NumberFormat("en-LK", {
        style: "currency",
        currency: "LKR",
        minimumFractionDigits: 2,
    }).format(value);
}

function formatToReadableTime(dateTimeStr) {
    if (!dateTimeStr) return "";
    const parts = dateTimeStr.split(" ");
    const timePart = parts[1];
    if (!timePart || timePart.length !== 4) return "";
    const hours = timePart.slice(0, 2);
    const minutes = timePart.slice(2, 4);
    return `${hours}:${minutes}`;
}

function formatToReadableDate(dateTimeStr) {
    if (!dateTimeStr) return "";
    const [datePart] = dateTimeStr.split(" ");
    if (datePart.length !== 6) return datePart;
    const day = datePart.slice(0, 2);
    const month = datePart.slice(2, 4);
    const year = "20" + datePart.slice(4, 6);
    return `${day}-${month}-${year}`;
}

const getTicket = () => {
    const pnrNumber = localStorage.getItem("PNRNumber");
    if (!pnrNumber) {
        toast.add({
            severity: "error",
            summary: "PNR Number not found",
            detail: "Please create a PNR first!",
            life: 4000,
        });
        return;
    }

    getTicketForm.pnrNumber = pnrNumber;
    getTicketForm.post("/flights/booking/get/ticket", {
        preserveScroll: true,
        onSuccess: (res) => {
            if (!res.props.success) {
                toast.add({
                    severity: "error",
                    summary: "Ticket issuance failed",
                    detail: "Please try again!",
                    life: 4000,
                });
            }
        },
        onError: (errors) => {
            toast.add({
                severity: "error",
                summary: "Ticket Error",
                detail: "An error occurred while getting the ticket.",
                life: 4000,
            });
        },
    });
};
</script>
