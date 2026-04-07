<template>

    <Head title="Sub Agent Bookings" />

    <AuthenticatedLayout title="View Bookings">
        <div class="search-screen">
            <div class="py-2 px-2 sm:px-6 lg:px-8">
                <div class="overflow-visible bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <!-- Header -->
                        <div class="flex flex-col md:flex-row md:justify-between border-b border-main pb-4">
                            <div class="space-y-2">
                                <span
                                    class="text-base sm:text-lg md:text-xl lg:text-xl font-bold text-main uppercase">Booking
                                    Details</span>

                                <div
                                    class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-x-6 gap-y-2 md:text-base text-sm">
                                    <div class="flex justify-between md:justify-start md:gap-2">
                                        <strong class="text-text-dark">Booking ID:</strong>
                                        <span class="text-text">{{ tempData.bookingId }}</span>
                                    </div>
                                    <div class="flex justify-between md:justify-start md:gap-2">
                                        <strong class="text-text-dark">Booking Date:</strong>
                                        <span class="text-text">{{ tempData.bookingDate }}</span>
                                    </div>

                                    <div class="flex justify-between md:justify-start md:gap-2">
                                        <strong class="text-text-dark">PNR#:</strong>
                                        <span class="text-text">{{ tempData.bookingId }}</span>
                                    </div>

                                    <div class="flex justify-between md:justify-start md:gap-2">
                                        <strong class="text-text-dark">Booking Status:</strong>
                                        <span class="text-text">{{ tempData.bookingStatus }}</span>
                                    </div>

                                    <div class="flex justify-between md:justify-start md:gap-2">
                                        <strong class="text-text-dark">Sub Agent:</strong>
                                        <span class="text-text">{{ tempData.subAgent }}</span>
                                    </div>

                                    <div class="flex justify-between md:justify-start md:gap-2">
                                        <strong class="text-text-dark">Payment Status:</strong>
                                        <span class="text-text">{{ tempData.paymentStatus }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 md:mt-0 text-right">
                                <p class="text-lg font-semibold">
                                    Total Amount :
                                    <span class="text-text-dark">Total Amount :{{ tempData.totalAmount }}</span>
                                </p>
                            </div>
                        </div>

                        <!-- Pax & Fare Details -->
                        <div class="grid md:grid-cols-[3fr_1fr] gap-8 border-b border-main pt-3 pb-6">
                            <!-- Pax Details -->
                            <div>
                                <div class="flex items-center gap-3 mb-4">
                                    <span
                                        class="text-base sm:text-lg md:text-xl lg:text-xl font-bold text-main uppercase">
                                        Passenger Details
                                    </span>
                                    <span class="text-xs bg-main text-white px-2 py-1 rounded-full">
                                        {{ passengers.length }} Passenger{{ passengers.length > 1 ? 's' : '' }}
                                    </span>
                                </div>

                                <!-- Loop through all passengers -->
                                <div class="space-y-4">
                                    <div v-for="(passenger, index) in passengers" :key="index"
                                        class="border border-gray-200 rounded-lg p-4 bg-gray-50">
                                        <!-- Passenger Header -->
                                        <div class="flex items-center gap-2 mb-3 pb-2 border-b border-gray-200">
                                            <div class="w-6 h-6 bg-main rounded-full flex items-center justify-center">
                                                <span class="text-white text-xs font-bold">{{ index + 1 }}</span>
                                            </div>
                                            <span class="font-semibold text-main">
                                                {{ index === 0 ? 'Primary Passenger' : 'Passenger ' + (index + 1) }}
                                            </span>
                                            <span class="text-xs text-gray-500">({{ passenger.type || '-' }})</span>
                                        </div>

                                        <!-- Passenger Details Grid -->
                                        <div
                                            class="grid grid-cols-1 md:grid-cols-3 gap-y-2 gap-x-4 md:text-base text-sm">
                                            <div
                                                class="flex flex-row justify-between md:flex-col md:justify-start md:gap-1">
                                                <strong class="text-text-dark">Title:</strong>
                                                <span class="text-text">{{ passenger.title || '-' }}</span>
                                            </div>

                                            <div
                                                class="flex flex-row justify-between md:flex-col md:justify-start md:gap-1">
                                                <strong class="text-text-dark">First Name:</strong>
                                                <span class="text-text">{{ passenger.firstName || '-' }}</span>
                                            </div>

                                            <div
                                                class="flex flex-row justify-between md:flex-col md:justify-start md:gap-1">
                                                <strong class="text-text-dark">Last Name:</strong>
                                                <span class="text-text">{{ passenger.surname || '-' }}</span>
                                            </div>

                                            <div
                                                class="flex flex-row justify-between md:flex-col md:justify-start md:gap-1">
                                                <strong class="text-text-dark">Date of Birth:</strong>
                                                <span class="text-text">{{ formatDate(passenger.dob) || '-' }}</span>
                                            </div>

                                            <div
                                                class="flex flex-row justify-between md:flex-col md:justify-start md:gap-1">
                                                <strong class="text-text-dark">Gender:</strong>
                                                <span class="text-text">{{ passenger.gender || '-' }}</span>
                                            </div>

                                            <div
                                                class="flex flex-row justify-between md:flex-col md:justify-start md:gap-1">
                                                <strong class="text-text-dark">Nationality:</strong>
                                                <span class="text-text">{{ passenger.nationality || '-' }}</span>
                                            </div>

                                            <div
                                                class="flex flex-row justify-between md:flex-col md:justify-start md:gap-1">
                                                <strong class="text-text-dark">Passport No.:</strong>
                                                <span class="text-text">{{ passenger.passportNumber || '-' }}</span>
                                            </div>

                                            <div
                                                class="flex flex-row justify-between md:flex-col md:justify-start md:gap-1">
                                                <strong class="text-text-dark">Passport Expiry:</strong>
                                                <span class="text-text">{{ formatDate(passenger.passportExpiry) || '-'
                                                }}</span>
                                            </div>

                                            <div
                                                class="flex flex-row justify-between md:flex-col md:justify-start md:gap-1">
                                                <strong class="text-text-dark">Email:</strong>
                                                <span class="text-text text-xs">{{ passenger.email || '-' }}</span>
                                            </div>

                                            <div
                                                class="flex flex-row justify-between md:flex-col md:justify-start md:gap-1">
                                                <strong class="text-text-dark">Phone:</strong>
                                                <span class="text-text">{{ passenger.countryCode }}{{ passenger.phone ||
                                                    '-' }}</span>
                                            </div>

                                            <!-- Passenger Specific Rules -->
                                            <div class="flex flex-row justify-between md:flex-col md:justify-start md:gap-1 col-span-1 md:col-span-3 mt-2 pt-2 border-t border-dashed"
                                                v-if="getPassengerBaggage(passenger.type)">
                                                <strong class="text-text-dark">Baggage Allowance:</strong>
                                                <span class="text-text font-medium text-blue-600">{{
                                                    getPassengerBaggage(passenger.type) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Fare Details -->
                            <div>
                                <span class="text-base sm:text-lg md:text-xl lg:text-xl font-bold text-main uppercase">
                                    Fare Detailsaaaaa
                                </span>

                                <!-- Detailed Breakdown Table -->
                                <div v-if="priceBreakdown && priceBreakdown.length > 0" class="mt-2 overflow-x-auto">
                                    <table class="w-full text-sm text-left border rounded-lg overflow-hidden">
                                        <thead class="text-xs text-gray-700 uppercase bg-gray-100 border-b">
                                            <tr>
                                                <th scope="col" class="px-3 py-2">Type</th>
                                                <th scope="col" class="px-3 py-2 text-right">Base</th>
                                                <th scope="col" class="px-3 py-2 text-right">Tax</th>
                                                <th scope="col" class="px-3 py-2 text-right">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(item, index) in priceBreakdown" :key="index"
                                                class="bg-white border-b">
                                                <td class="px-2 py-2 font-medium text-gray-900 leading-tight">
                                                    {{ item.type }} <span class="text-xs text-gray-500">(x{{ item.count
                                                    }})</span>
                                                </td>
                                                <td class="px-2 py-2 text-right">{{ formatCurrency(item.baseFare || 0)
                                                }}</td>
                                                <td class="px-2 py-2 text-right">{{ formatCurrency(item.tax || 0) }}
                                                </td>
                                                <td class="px-2 py-2 text-right">{{ formatCurrency(item.other || 0) }}
                                                </td>
                                                <td class="px-2 py-2 text-right font-semibold">{{
                                                    formatCurrency(item.total || 0) }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Simple Total (Fallback) -->
                                <div v-else class="text-sm md:text-base space-y-1 mt-2">
                                    <div class="flex justify-between md:gap-2">
                                        <strong class="text-text-dark">Ticket Fare:</strong>
                                        <span class="text-text">{{ tempData.totalAmount }}</span>
                                    </div>
                                </div>

                                <div class="mt-4 space-y-2">
                                    <div class="flex justify-between items-center text-gray-600">
                                        <span class="text-xs font-medium">Base Fare</span>
                                        <span class="text-sm font-semibold">LKR {{ formatCurrency(totalBaseFare)
                                        }}</span>
                                    </div>
                                    <div class="flex justify-between items-center text-gray-600">
                                        <span class="text-xs font-medium">Tax</span>
                                        <span class="text-sm font-semibold">LKR {{ formatCurrency(totalTax) }}</span>
                                    </div>
                                    <div v-if="totalOther > 0" class="flex justify-between items-center text-gray-600">
                                        <span class="text-xs font-medium">Others (Markup/Fees)</span>
                                        <span class="text-sm font-semibold">LKR {{ formatCurrency(totalOther) }}</span>
                                    </div>
                                    <div class="flex justify-between md:gap-2 font-semibold mt-2 border-t pt-2">
                                        <strong class="text-text-dark">Total Cost:</strong>
                                        <span class="text-text">LKR {{
                                            formatCurrency(tempData._original?.raw?.total_amount || tempData.totalAmount
                                                || 0) }}</span>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- Flight Details -->
                        <div class="space-y-4 pt-3 border-t border-main mt-4">
                            <span
                                class="text-base sm:text-lg md:text-xl lg:text-xl font-bold text-main uppercase">Flight
                                Details</span>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-y-2 gap-x-4 text-sm md:text-base">
                                <div class="flex items-center gap-3">
                                    <div class="relative w-12 h-12 flex-shrink-0">
                                        <img :src="getAirlineLogo(tempData._original?.airline_code)"
                                            :alt="tempData.airline"
                                            class="w-12 h-12 rounded-lg object-contain bg-white border border-gray-100 shadow-sm"
                                            @error="handleImageError" />
                                        <div
                                            class="absolute inset-0 w-12 h-12 rounded-lg bg-gray-50 border border-gray-100 items-center justify-center hidden">
                                            <span class="material-icons text-xl text-gray-400">flight</span>
                                        </div>
                                    </div>
                                    <div class="flex flex-col">
                                        <strong class="text-text-dark">Airline:</strong>
                                        <span class="text-text font-semibold text-lg">{{ tempData.airline }} ({{
                                            tempData._original.airline_code
                                            }})</span>
                                    </div>
                                </div>
                                <div class="flex justify-between md:justify-start md:gap-2">
                                    <strong class="text-text-dark">Flight Number:</strong>
                                    <span class="text-text">{{ tempData._original.flight_code }}{{
                                        tempData._original.flight_number }}</span>
                                </div>

                                <div class="flex flex-col">
                                    <strong class="text-xs text-gray-500 uppercase">Fare Type</strong>
                                    <span class="text-text font-semibold">{{ tempData._original.fare_type }}</span>
                                </div>
                            </div>
                            <div
                                class="grid grid-cols-1 sm:grid-cols-2 gap-y-2 gap-x-4 text-sm md:text-base border-t pt-4">

                                <!-- Baggage Information -->


                                <!-- Baggage Information -->
                                <div class="rounded-lg">
                                    <h4 class="font-semibold text-text-dark mb-3">Baggage Information :</h4>
                                    <div class="space-y-2 text-sm md:text-base">
                                        <div class="flex justify-between sm:justify-start gap-2">
                                            <strong class="text-text-dark">Checked Baggage:</strong>
                                            <span class="text-text">{{ baggageInfo.checked || '-' }}</span>
                                        </div>
                                        <div class="flex justify-between sm:justify-start gap-2">
                                            <strong class="text-text-dark">Carry-On:</strong>
                                            <span class="text-text">{{ baggageInfo.carryOn || '-' }}</span>
                                        </div>
                                        <div class="flex justify-between sm:justify-start gap-2"
                                            v-if="tempData._original?.cabin_baggage_status">
                                            <strong class="text-text-dark">Cabin Baggage Status:</strong>
                                            <span class="text-text">{{ tempData._original.cabin_baggage_status }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="rounded-lg"
                                    v-if="fareRules.changeFee !== '-' || fareRules.cancelFee !== '-'">
                                    <h4 class="font-semibold text-text-dark mb-3">Fare Rules & Conditions :</h4>
                                    <div class="space-y-2 text-sm md:text-base">
                                        <div class="flex justify-between">
                                            <strong class="text-text-dark">Change Fee:</strong>
                                            <span class="text-text">{{ fareRules.changeFee }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <strong class="text-text-dark">Cancellation Fee:</strong>
                                            <span class="text-text">{{ fareRules.cancelFee }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <strong class="text-text-dark">Services:</strong>
                                            <span class="text-text">{{ fareRules.services }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- <div class="flex justify-between md:justify-start md:gap-2">
                                    <strong class="text-text-dark">Cabin Baggage:</strong>
                                    <span class="text-text">{{ flight.cabinBaggage }}</span>
                                </div>

                                <div class="flex justify-between md:justify-start md:gap-2">
                                    <strong class="text-text-dark">Baggage:</strong>
                                    <span class="text-text">-</span>
                                </div>

                                <div class="flex justify-between md:justify-start md:gap-2">
                                    <strong class="text-text-dark">Flight Type:</strong>
                                    <span class="text-text">-</span>
                                </div> -->
                            </div>


                            <div class="space-y-4 text-sm">
                                <div class="flex flex-col sm:flex-row sm:items-center gap-2 border-t border-main pt-2">
                                    <div class="flex items-center gap-2 text-gray-700">
                                        <span class="material-icons text-base">calendar_today</span> {{
                                            tempData.departureDate }}
                                    </div>
                                    <div class="flex items-center gap-2 text-gray-700">
                                        <span class="material-icons text-base">schedule</span> {{ tempData.departureTime
                                        }}
                                    </div>
                                    <p class="font-medium text-text-dark">
                                        Depart From {{ tempData.departFrom }}
                                    </p>
                                </div>

                                <div class="flex flex-col sm:flex-row sm:items-center gap-2  pt-2">
                                    <div class="flex items-center gap-2 text-gray-700">
                                        <span class="material-icons text-base">calendar_today</span> {{
                                            tempData.arrivalDate }}
                                    </div>
                                    <div class="flex items-center gap-2 text-gray-700">
                                        <span class="material-icons text-base">schedule</span> {{ tempData.arrivalTime
                                        }}
                                    </div>
                                    <p class="font-medium text-text-dark">
                                        Arrive At {{ tempData.arriveTo }}
                                    </p>
                                </div>

                                <p class="text-xs text-gray-500">
                                    Trip Duration: {{ flight.duration }}
                                </p>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="flex flex-col sm:flex-row justify-end gap-3 pt-4 border-t border-main">

                            <OutlineButton class="px-4 py-2 bg-blue-600 rounded text-sm text-main transition">
                                Cancel
                            </OutlineButton>
                            <PrimaryButton v-if="tempData.bookingStatus?.toUpperCase() !== 'TICKETED'"
                                class="px-4 py-2 bg-green-600 text-white rounded text-sm transition">
                                Pay
                            </PrimaryButton>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, usePage } from '@inertiajs/vue3';
import { ref, computed, onMounted } from 'vue';
import OutlineButton from '@/Components/OutlineButton.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const { props } = usePage()
const tempData = props.tempData
console.log('Booking Data:', tempData);
console.log('Price Breakdown from DB:', tempData._original?.price_breakdown);

// Airline Logo Helpers
const getAirlineLogo = (airlineCode) => {
    return `https://images.kiwi.com/airlines/64/${airlineCode}.png`;
}

const handleImageError = (event) => {
    event.target.style.display = 'none';
    event.target.nextElementSibling.style.display = 'flex';
}

// Extract passengers from booking data
const passengers = computed(() => {
    // Try to get passengers from different possible locations in the data structure
    if (tempData._original?.passengers && Array.isArray(tempData._original.passengers)) {
        return tempData._original.passengers;
    }

    // If passengers is stored in raw data
    if (tempData._original?.raw?.passengers && Array.isArray(tempData._original.raw.passengers)) {
        return tempData._original.raw.passengers;
    }

    // Get from booking_passengers pivot if available
    if (tempData._original?.booking_passengers && Array.isArray(tempData._original.booking_passengers)) {
        return tempData._original.booking_passengers.map(bp => ({
            ...bp.passenger,
            type: bp.passenger_type
        }));
    }

    // Fallback: create single passenger from passenger_details if that exists
    if (tempData._original?.raw?.passenger_details) {
        const pd = tempData._original.raw.passenger_details;
        return [{
            title: pd.title || '',
            firstName: pd.firstName || pd.first_name || '',
            surname: pd.surname || pd.last_name || '',
            gender: pd.gender || '',
            dob: pd.dob || pd.date_of_birth || '',
            nationality: pd.nationality || '',
            passportNumber: pd.passportNumber || pd.passport_number || '',
            passportExpiry: pd.passportExpiry || pd.passport_expiry || '',
            email: tempData._original?.email || '',
            phone: tempData._original?.phone || '',
            countryCode: '',
            type: 'Adult'
        }];
    }

    // Final fallback: create passenger from booking name if available
    if (tempData._original?.name || tempData.paxName) {
        const nameParts = (tempData._original?.name || tempData.paxName || '').split(' ');
        return [{
            title: '',
            firstName: nameParts[0] || '',
            surname: nameParts.slice(1).join(' ') || '',
            gender: '',
            dob: tempData._original?.date_of_birth || '',
            nationality: '',
            passportNumber: tempData._original?.passport_no || '',
            passportExpiry: tempData._original?.passport_expiry || '',
            email: tempData._original?.email || '',
            phone: tempData._original?.phone || '',
            countryCode: '',
            type: 'Adult'
        }];
    }

    // Final fallback: empty array
    return [];
});

// Baggage info computed property
const baggageInfo = computed(() => {
    const orig = tempData._original || {};

    // Try multiple sources for baggage data
    return {
        checked: orig.baggage_size || orig.baggage?.checked || '-',
        carryOn: orig.carry_on_baggage || orig.baggage?.carry_on || '-',
        cabinStatus: orig.cabin_baggage_status || ''
    };
});

// Fare rules computed property
const fareRules = computed(() => {
    const orig = tempData._original || {};

    // Try to get fare rules from different sources
    const rules = orig.fare_rules || orig.raw?.fare_rules || {};

    return {
        changeFee: rules.change_fee || rules.changeFee || '-',
        cancelFee: rules.cancel_fee || rules.cancelFee || '-',
        services: rules.services || '-'
    };
});

// Price breakdown computed property
const priceBreakdown = computed(() => {
    let rawData = [];

    // Check if price_breakdown exists in _original (from DB)
    if (tempData._original?.price_breakdown && Array.isArray(tempData._original.price_breakdown)) {
        rawData = tempData._original.price_breakdown;
    }
    // Check raw data or other sources if needed
    else if (tempData._original?.raw?.price_breakdown) {
        rawData = tempData._original.raw.price_breakdown;
    }

    // If no data found, return empty array
    if (!rawData || rawData.length === 0) {
        return [];
    }

    // Map the data to the expected format for the template
    return rawData.map(item => {
        const taxAmount = item.tax || item.taxAmount || item.taxes || item.totalTaxAmount ||
            (item.totalFareAmount && item.netFareAmount ? (item.totalFareAmount - item.netFareAmount) : 0) ||
            (item.finalPrice && item.netFareAmount ? (item.finalPrice - item.netFareAmount - (item.businessMarkup || 0)) : 0);

        const otherCharges = item.other || item.businessMarkup || item.markup || item.fees || 0;

        const totalAmount = item.total || item.finalPrice || item.totalFareAmount ||
            ((item.netFareAmount || 0) + taxAmount + otherCharges);

        return {
            type: item.type || item.passengerType || 'Adult',
            count: item.count || item.qty || 1,
            baseFare: item.baseFare || item.netFareAmount || item.basePrice || 0,
            tax: taxAmount,
            other: otherCharges,
            total: totalAmount
        };
    });
});

const totalBaseFare = computed(() => {
    return priceBreakdown.value.reduce((sum, item) => sum + (item.baseFare * item.count), 0);
});

const totalTax = computed(() => {
    return priceBreakdown.value.reduce((sum, item) => sum + (item.tax * item.count), 0);
});

const totalOther = computed(() => {
    return priceBreakdown.value.reduce((sum, item) => sum + (item.other * item.count), 0);
});

// Helper to get baggage info for specific passenger type
function getPassengerBaggage(type) {
    if (!type) return null;

    // Get baggage details from original data
    const baggage = tempData._original?.baggage_details || tempData._original?.baggage;

    if (!baggage || typeof baggage === 'string') return null;

    // Map type to key (ADT, CHD, INF)
    let key = 'ADT';
    const t = type.toLowerCase();
    if (t.includes('child') || t === 'chd') key = 'CHD';
    else if (t.includes('infant') || t === 'inf') key = 'INF';

    if (baggage[key]) {
        const val = baggage[key];
        if (typeof val === 'string') return val;
        if (val.checked && val.carry) return `Checked: ${val.checked} + ${val.carry} Carry-on`;
        if (val.checked) return val.checked;
    }

    return null;
}

// Format date helper function
function formatDate(dateValue) {
    if (!dateValue) return '-';

    try {
        // Handle Date object
        if (dateValue instanceof Date) {
            return dateValue.toLocaleDateString('en-GB', {
                day: '2-digit',
                month: 'short',
                year: 'numeric'
            });
        }

        // Handle ISO string or other date formats
        const date = new Date(dateValue);
        if (!isNaN(date.getTime())) {
            return date.toLocaleDateString('en-GB', {
                day: '2-digit',
                month: 'short',
                year: 'numeric'
            });
        }

        // Return as-is if can't parse
        return dateValue;
    } catch (e) {
        return dateValue || '-';
    }
}

const flight = {
    airline: "UL",
    cabinBaggage: "Included",
    baggage: "20 KG",
    type: "Oneway 2015",
    departDate: "28-03-2024",
    departTime: "12:10",
    departFrom: "CMB",
    departCountry: "Sri Lanka",
    arriveDate: "28-03-2024",
    arriveTime: "20:40",
    arriveTo: "SIN",
    arriveCountry: "Singapore",
    duration: "01:25:00"
}

function formatCurrency(value) {
    return value.toLocaleString('en-LK', { minimumFractionDigits: 0 })
}

</script>
<style scoped>
.material-icons {
    font-size: 1rem;
    vertical-align: middle;
}
</style>
