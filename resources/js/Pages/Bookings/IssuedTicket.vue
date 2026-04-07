<template>

    <Head title="E-Ticket" />

    <AuthenticatedLayout title="E-Ticket">
        <Toast />
        <DynamicDialog />

        <div class="py-2 no-print">
            <div class="sm:px-2 lg:px-8">
                <!-- Screen View - Compact Ticket Style -->
                <div
                    class="screen-only max-w-3xl mx-auto overflow-visible bg-white dark:bg-gray-900 shadow-xl sm:rounded-xl">
                    <div class="p-3 sm:p-6">

                        <!-- Error Message -->
                        <div v-if="error" class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded shadow-sm">
                            <div class="flex items-center">
                                <span class="material-icons text-red-500 mr-2">error</span>
                                <h3 class="text-red-800 font-bold">Ticketing Failed</h3>
                            </div>
                            <p class="text-red-700 text-sm mt-1 ml-6">{{ error }}</p>
                            <div class="mt-4 ml-6">
                                <button @click="returnToBookings"
                                    class="text-xs font-bold text-red-600 underline hover:text-red-800">
                                    Return to bookings list and try again later
                                </button>
                            </div>
                        </div>

                        <!-- Compact Header -->
                        <div class="bg-[#be185d] text-white rounded-lg p-4 mb-4">
                            <div class="flex justify-between items-center">
                                <div class="flex items-center gap-2">
                                    <div class="relative w-10 h-10 flex-shrink-0 bg-white rounded-lg p-1">
                                        <img :src="getAirlineLogo(bookingData?.airline_code)" :alt="getAirlineName()"
                                            class="w-full h-full object-contain" @error="handleImageError" />
                                        <div
                                            class="absolute inset-0 w-full h-full rounded-lg bg-white items-center justify-center hidden">
                                            <span class="material-icons text-pink-600 text-xl">flight</span>
                                        </div>
                                    </div>
                                    <div>
                                        <h1 class="text-xl font-bold">E-Ticket</h1>
                                        <p class="text-pink-100 text-xs">{{ getAirlineName() }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="text-xs text-pink-100 uppercase">PNR</div>
                                    <div class="text-2xl font-bold font-mono">{{ bookingData?.pnr ||
                                        ticketData?.bookingRef }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Passenger & Date Row -->
                        <div class="bg-gray-50 dark:bg-gray-500 rounded-lg p-3 mb-4">
                            <div class="grid grid-cols-2 gap-3 text-sm">
                                <div>
                                    <div class="text-xs text-gray-500 dark:text-gray-300 uppercase mb-1">Passenger</div>
                                    <div class="font-bold text-black dark:text-white">{{
                                        bookingData?.primary_passenger_name || ticketData?.traveler }}</div>
                                </div>
                                <div class="text-right">
                                    <div class="text-xs text-gray-500 dark:text-gray-300 uppercase mb-1">Issue Date
                                    </div>
                                    <div class="font-semibold text-gray-700 dark:text-white">{{
                                        formatDateShort(ticketData?.issueDate) }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Flight Route - Compact -->
                        <div class="bg-white dark:bg-gray-800 border-2 border-dashed border-main rounded-lg p-4 mb-4">
                            <!-- Desktop Route -->
                            <div class="hidden md:grid grid-cols-[1fr,auto,1fr] gap-4 items-center">
                                <!-- Departure -->
                                <div>
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="material-icons text-[#be185d] text-3xl">flight_takeoff</span>
                                        <span
                                            class="text-sm text-gray-500 dark:text-gray-400 uppercase">Departure</span>
                                    </div>
                                    <div class="text-3xl font-bold text-main mb-1">{{ bookingData?.departure_airport }}
                                    </div>
                                    <!-- <div class="text-sm text-gray-600 dark:text-gray-400 mb-1">{{ getAirportCity(bookingData?.departure_airport) }}</div> -->
                                    <div class="text-xl font-bold text-[#be185d]">{{
                                        formatTime(bookingData?.departure_at) }}</div>
                                    <div class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{
                                        formatDateShort(bookingData?.departure_at) }}</div>
                                </div>

                                <!-- Flight Icon -->
                                <div class="flex flex-col items-center px-4">
                                    <span class="material-icons text-[#be185d] text-5xl mb-1">flight</span>
                                    <div class="text-xl text-gray-600 dark:text-gray-400 whitespace-nowrap">{{
                                        calculateDuration(bookingData?.departure_at, bookingData?.arrival_at) }}</div>
                                </div>

                                <!-- Arrival -->
                                <div class="text-right">
                                    <div class="flex items-center justify-end gap-2 mb-2">
                                        <span class="text-sm text-gray-500 dark:text-gray-400 uppercase">Arrival</span>
                                        <span class="material-icons text-[#be185d] text-3xl">flight_land</span>
                                    </div>
                                    <div class="text-3xl font-bold text-main mb-1">{{ bookingData?.arrival_airport }}
                                    </div>
                                    <!-- <div class="text-sm text-gray-600 dark:text-gray-400 mb-1">{{ getAirportCity(bookingData?.arrival_airport) }}</div> -->
                                    <div class="text-xl font-bold text-[#be185d]">{{ formatTime(bookingData?.arrival_at)
                                        }}</div>
                                    <div class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{
                                        formatDateShort(bookingData?.arrival_at) }}</div>
                                </div>
                            </div>

                            <!-- Mobile Route -->
                            <div class="md:hidden space-y-3">
                                <!-- Departure -->
                                <div>
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="material-icons text-[#be185d] text-lg">flight_takeoff</span>
                                        <span
                                            class="text-xs text-gray-500 dark:text-gray-400 uppercase font-bold">Departure</span>
                                    </div>
                                    <div class="flex justify-between items-end">
                                        <div>
                                            <div class="text-2xl font-bold text-black dark:text-white">{{
                                                bookingData?.departure_airport }}</div>
                                            <div class="text-xs text-gray-600 dark:text-gray-400">{{
                                                getAirportCity(bookingData?.departure_airport) }}</div>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-lg font-bold text-[#be185d]">{{
                                                formatTime(bookingData?.departure_at) }}</div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400">{{
                                                formatDateShort(bookingData?.departure_at) }}</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Duration -->
                                <div class="flex justify-center py-1">
                                    <div class="bg-[#be185d] text-white rounded-full px-3 py-1 text-xs font-semibold">
                                        {{ calculateDuration(bookingData?.departure_at, bookingData?.arrival_at) }} •
                                        Non-stop
                                    </div>
                                </div>

                                <!-- Arrival -->
                                <div>
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="material-icons text-[#be185d] text-lg">flight_land</span>
                                        <span
                                            class="text-xs text-gray-500 dark:text-gray-400 uppercase font-bold">Arrival</span>
                                    </div>
                                    <div class="flex justify-between items-end">
                                        <div>
                                            <div class="text-2xl font-bold text-black dark:text-white">{{
                                                bookingData?.arrival_airport }}</div>
                                            <div class="text-xs text-gray-600 dark:text-gray-400">{{
                                                getAirportCity(bookingData?.arrival_airport) }}</div>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-lg font-bold text-[#be185d]">{{
                                                formatTime(bookingData?.arrival_at) }}</div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400">{{
                                                formatDateShort(bookingData?.arrival_at) }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Flight Details - Compact Grid -->
                        <div class="grid grid-cols-4 gap-2 mb-4">
                            <div class="bg-gray-500 rounded-lg p-2 text-center">
                                <span class="material-icons text-gray-300 text-lg">flight</span>
                                <div class="text-xs text-gray-500 dark:text-gray-300 mt-1">Flight</div>
                                <div class="text-sm font-bold text-black dark:text-white">{{ bookingData?.flight_code
                                    }}{{ bookingData?.flight_number }}</div>
                            </div>
                            <div class="bg-gray-500 rounded-lg p-2 text-center">
                                <span class="material-icons text-gray-300 text-lg">airline_seat_recline_normal</span>
                                <div class="text-xs text-gray-300 mt-1">Class</div>
                                <div class="text-sm font-bold text-black dark:text-white">{{ bookingData?.fare_type }}
                                </div>
                            </div>
                            <div class="bg-gray-500 rounded-lg p-2 text-center">
                                <span class="material-icons text-gray-300 text-lg">luggage</span>
                                <div class="text-xs text-gray-300 mt-1">Baggage</div>
                                <div class="text-sm font-bold text-black dark:text-white">{{ getBaggage() }}</div>
                            </div>
                            <div class="bg-gray-500 rounded-lg p-2 text-center">
                                <span class="material-icons text-gray-300 text-lg">confirmation_number</span>
                                <div class="text-xs text-gray-300 mt-1">Status</div>
                                <div class="text-sm font-bold capitalize" :class="getStatusColor()">{{
                                    bookingData?.booking_status }}</div>
                            </div>
                        </div>

                        <!-- Baggage & Fare Rules Section -->
                        <div v-if="bookingData?.fare_rules?.parsedRules" class="border-t border-gray-300 pt-3 mt-2 mb-4 space-y-4">
                            <!-- Fare Rules -->
                            <div v-if="bookingData.fare_rules.parsedRules.fareRules" class="bg-gray-50 dark:bg-gray-800 rounded-lg p-3">
                                <h4 class="font-bold text-gray-800 dark:text-white mb-2 flex items-center gap-1">
                                    <span class="material-icons text-pink-600 text-[18px]">gavel</span>
                                    Fare Rules
                                </h4>
                                <ul class="space-y-2.5 ml-1 text-xs text-gray-700 dark:text-gray-300">
                                    <li class="flex items-center gap-3">
                                        <span class="material-icons text-gray-600 dark:text-gray-400 text-[14px]">currency_exchange</span>
                                        <span class="font-medium min-w-[70px]">Refund:</span>
                                        <span class="font-bold text-gray-900 dark:text-white">{{ bookingData.fare_rules.parsedRules.fareRules.refund || 'N/A' }}</span>
                                    </li>
                                    <li class="flex items-center gap-3">
                                        <span class="material-icons text-gray-600 dark:text-gray-400 text-[14px]">edit_calendar</span>
                                        <span class="font-medium min-w-[70px]">Change:</span>
                                        <span class="font-bold text-gray-900 dark:text-white">{{ bookingData.fare_rules.parsedRules.fareRules.change || 'N/A' }}</span>
                                    </li>
                                    <li class="flex items-center gap-3">
                                        <span class="material-icons text-gray-600 dark:text-gray-400 text-[14px]">free_cancellation</span>
                                        <span class="font-medium min-w-[70px]">Cancel:</span>
                                        <span class="font-bold text-gray-900 dark:text-white">{{ bookingData.fare_rules.parsedRules.fareRules.cancellation || 'N/A' }}</span>
                                    </li>
                                    <li class="flex items-center gap-3">
                                        <span class="material-icons text-gray-600 dark:text-gray-400 text-[14px]">person_off</span>
                                        <span class="font-medium min-w-[70px]">No-show:</span>
                                        <span class="font-bold text-gray-900 dark:text-white">{{ bookingData.fare_rules.parsedRules.fareRules.noShow || 'N/A' }}</span>
                                    </li>
                                </ul>
                            </div>

                            <!-- Baggage Details -->
                            <div v-if="bookingData.fare_rules.parsedRules.baggage && bookingData.fare_rules.parsedRules.baggage.length > 0" class="bg-gray-50 dark:bg-gray-800 rounded-lg p-3">
                                <h4 class="font-bold text-gray-800 dark:text-white mb-2 flex items-center gap-1">
                                    <span class="material-icons text-pink-600 text-[18px]">luggage</span>
                                    Detailed Baggage Allowance
                                </h4>
                                <ul class="space-y-2 ml-1 text-xs text-gray-700 dark:text-gray-300">
                                    <li v-for="(bag, bIdx) in bookingData.fare_rules.parsedRules.baggage" :key="bIdx"
                                        class="flex items-center gap-3">
                                        <span class="material-icons text-gray-600 dark:text-gray-400 text-[14px]">luggage</span>
                                        <div class="flex-1 flex justify-between pb-1 border-b border-gray-200 dark:border-gray-700 last:border-0">
                                            <span>{{ bag.segment }}</span>
                                            <span class="font-bold text-gray-900 dark:text-white">{{ bag.allowance }}</span>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <!-- Legacy rules fallback if needed -->
                        <div v-if="!bookingData?.fare_rules?.parsedRules && bookingData?.fare_rules && (bookingData.fare_rules.changeFee || bookingData.fare_rules.cancelFee)" class="bg-gray-50 dark:bg-gray-800 rounded-lg p-3 mb-4">
                            <h4 class="font-bold text-gray-800 dark:text-white mb-2 flex items-center gap-1">
                                <span class="material-icons text-pink-600 text-[18px]">gavel</span>
                                Fare Rules
                            </h4>
                            <div class="text-xs space-y-1 text-gray-700 dark:text-gray-300">
                                <div class="flex justify-between" v-if="bookingData.fare_rules.changeFee">
                                    <span>Change Fee</span>
                                    <span class="font-bold text-gray-900 dark:text-white">{{ bookingData.fare_rules.changeFee }}</span>
                                </div>
                                <div class="flex justify-between" v-if="bookingData.fare_rules.cancelFee">
                                    <span>Cancel Fee</span>
                                    <span class="font-bold text-gray-900 dark:text-white">{{ bookingData.fare_rules.cancelFee }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Pricing - Compact -->
                        <div v-if="bookingData?.price_breakdown" class="bg-gray-500 rounded-lg p-3 mb-4">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center gap-2">
                                    <span class="material-icons text-[#be185d] text-3xl">receipt_long</span>
                                    <span class="text-xl font-bold text-white">Fare</span>
                                </div>
                                <span class="text-sm text-white">{{ bookingData.price_breakdown[0].passengerType }} × {{
                                    bookingData.price_breakdown[0].qty }}</span>
                            </div>
                            <div class="flex justify-between items-center px-60">
                                <span class="text-sm text-gray-600 dark:text-white">Base Fare</span>
                                <span class="text-sm font-bold text-white">{{
                                    formatCurrency(bookingData.price_breakdown[0].netFareAmount) }}</span>
                            </div>
                            <div class="flex justify-between items-center px-60">
                                <span class="text-sm text-gray-600 dark:text-white">Taxes & Fees</span>
                                <span class="text-sm font-bold text-white">{{
                                    formatCurrency(bookingData.price_breakdown[0].totalTaxAmount) }}</span>
                            </div>
                            <hr class="bg-white my-2">
                            <div class="flex justify-between items-center px-20">
                                <span class="text-xl text-gray-600 dark:text-white">Total</span>
                                <span class="text-xl font-bold text-white">{{ formatCurrency(bookingData.total_amount)
                                    }}</span>
                            </div>
                        </div>

                        <!-- Important Notice - Compact -->
                        <div
                            class="bg-amber-50 dark:bg-amber-900/50 border border-amber-200 dark:border-amber-800 rounded-lg p-3 mb-4">
                            <div class="flex items-start gap-2">
                                <span class="material-icons text-amber-600 dark:text-amber-400 text-lg">info</span>
                                <div class="text-xs text-gray-700 dark:text-gray-300">
                                    <p class="font-semibold mb-1">Important:</p>
                                    <p>Arrive 3 hours before departure. Valid ID required.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons - Compact -->
                        <div class="flex flex-wrap gap-2 justify-center">
                            <button @click="downloadPDF" :disabled="isGeneratingPDF"
                                class="flex items-center gap-1 bg-[#be185d] hover:bg-pink-700 text-white font-bold px-4 py-2 rounded-lg text-sm shadow hover:shadow-md transition-all duration-200 disabled:opacity-50">
                                <span class="material-icons text-lg">{{ isGeneratingPDF ? 'hourglass_empty' : 'download'
                                    }}</span>
                                <span>{{ isGeneratingPDF ? 'Generating...' : 'Download' }}</span>
                            </button>
                            <button @click="printTicket"
                                class="flex items-center gap-1 bg-gray-800 hover:bg-gray-900 dark:bg-gray-700 text-white font-bold px-4 py-2 rounded-lg text-sm shadow hover:shadow-md transition-all duration-200">
                                <span class="material-icons text-lg">print</span>
                                <span>Print</span>
                            </button>
                            <button @click="returnToBookings"
                                class="flex items-center gap-1 bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 text-gray-800 dark:text-gray-200 font-bold px-4 py-2 rounded-lg text-sm shadow hover:shadow-md transition-all duration-200">
                                <span class="material-icons text-lg">arrow_back</span>
                                <span>Back</span>
                            </button>
                        </div>

                    </div>
                </div>

                <!-- PDF/Print Version - Clean Amadeus Style (Hidden on Screen) -->
                <div id="ticket-content" class="print-only" style="display: none;">
                    <div class="pdf-container">

                        <!-- Agency Header -->
                        <div class="pdf-header" v-if="ticketData?.agency">
                            <div class="agency-label">Agency</div>
                            <h1 class="agency-name">{{ ticketData.agency.name }}</h1>
                            <div class="agency-address">
                                <div v-for="(line, i) in ticketData.agency.address" :key="i">{{ line }}</div>
                            </div>
                            <div class="agency-contact">
                                <div v-if="ticketData.agency.telephone">Telephone {{ ticketData.agency.telephone }}
                                </div>
                                <div v-if="ticketData.agency.fax">Fax {{ ticketData.agency.fax }}</div>
                                <div v-if="ticketData.agency.email">Email {{ ticketData.agency.email }}</div>
                                <div v-if="ticketData.agency.website">Website {{ ticketData.agency.website }}</div>
                            </div>
                        </div>

                        <!-- Trip Details -->
                        <div class="pdf-section">
                            <h2 class="section-title">Your trip</h2>
                            <div class="trip-info">
                                <strong>Booking ref:</strong> {{ bookingData?.pnr || ticketData?.bookingRef }}
                            </div>
                            <div class="trip-info">
                                <strong>Document Issue Date:</strong> {{ formatIssueDateLong(ticketData?.issueDate) }}
                            </div>
                        </div>

                        <!-- Traveler -->
                        <div class="pdf-section">
                            <h2 class="section-title">Traveler</h2>
                            <div class="traveler-name">{{ bookingData?.primary_passenger_name || ticketData?.traveler }}
                            </div>
                        </div>

                        <!-- Flight Details -->
                        <div class="pdf-section">
                            <div class="flight-date-header">{{ formatFlightDateLong(bookingData?.departure_at) }}</div>

                            <div class="check-in-badge">Check-in</div>

                            <div class="flight-details">
                                <div class="flight-line flex items-center gap-3">
                                    <div class="relative w-10 h-10 flex-shrink-0 border border-gray-200 rounded">
                                        <img :src="getAirlineLogo(bookingData?.airline_code)" :alt="getAirlineName()"
                                            class="w-full h-full object-contain" @error="handleImageError" />
                                        <div
                                            class="absolute inset-0 w-full h-full rounded bg-white items-center justify-center hidden">
                                            <span class="material-icons text-gray-400 text-sm">flight</span>
                                        </div>
                                    </div>
                                    <div>
                                        <strong>{{ getAirlineName() }} {{ bookingData?.flight_code }} {{
                                            bookingData?.flight_number }}</strong>
                                        <span class="ml-spacing">Airline Booking Reference {{ bookingData?.pnr }}</span>
                                    </div>
                                </div>

                                <div class="flight-line" v-if="ticketData?.eTicket">
                                    <strong>E-ticket</strong> {{ generateETicketNumber() }}
                                </div>

                                <div class="flight-line">
                                    <strong>Departure</strong> {{ formatFlightTime(bookingData?.departure_at) }}
                                    {{ getAirportCity(bookingData?.departure_airport) }}, ({{
                                        getAirportName(bookingData?.departure_airport) }})
                                </div>

                                <div class="flight-line">
                                    <strong>Arrival</strong> {{ formatFlightTime(bookingData?.arrival_at) }}
                                    {{ getAirportCity(bookingData?.arrival_airport) }}, ({{
                                        getAirportName(bookingData?.arrival_airport) }})
                                </div>

                                <div class="flight-line">
                                    <strong>Duration</strong> {{ calculateDuration(bookingData?.departure_at,
                                        bookingData?.arrival_at) }} (Non stop)
                                </div>

                                <div class="flight-line">
                                    <strong>Class</strong> {{ bookingData?.fare_type || 'Economy' }}
                                </div>

                                <div class="flight-line" v-if="bookingData?.fare_rules?.parsedRules?.baggage && bookingData.fare_rules.parsedRules.baggage.length > 0">
                                    <strong>Baggage allowance</strong>
                                    <ul style="margin: 4px 0 0 20px; padding: 0; list-style-type: disc;">
                                        <li v-for="(bag, bIdx) in bookingData.fare_rules.parsedRules.baggage" :key="bIdx">
                                            {{ bag.segment }}: {{ bag.allowance }}
                                        </li>
                                    </ul>
                                </div>
                                <div class="flight-line" v-else>
                                    <strong>Baggage allowance</strong> {{ getBaggage() }} for {{
                                        bookingData?.primary_passenger_name }}
                                </div>
                                
                                <div class="flight-line" v-if="bookingData?.fare_rules?.parsedRules?.fareRules">
                                    <strong>Fare Rules</strong>
                                    <ul style="margin: 4px 0 0 20px; padding: 0; list-style-type: disc;">
                                        <li>Refund: {{ bookingData.fare_rules.parsedRules.fareRules.refund || 'N/A' }}</li>
                                        <li>Change: {{ bookingData.fare_rules.parsedRules.fareRules.change || 'N/A' }}</li>
                                        <li>Cancel: {{ bookingData.fare_rules.parsedRules.fareRules.cancellation || 'N/A' }}</li>
                                        <li>No-show: {{ bookingData.fare_rules.parsedRules.fareRules.noShow || 'N/A' }}</li>
                                    </ul>
                                </div>
                                <div class="flight-line" v-else-if="bookingData?.fare_rules && (bookingData.fare_rules.changeFee || bookingData.fare_rules.cancelFee)">
                                    <strong>Fare Rules</strong> Change Fee: {{ bookingData.fare_rules.changeFee || 'N/A' }}, Cancel Fee: {{ bookingData.fare_rules.cancelFee || 'N/A' }}
                                </div>

                                <div class="flight-line">
                                    <strong>Flight meal</strong> Meal
                                </div>
                            </div>
                        </div>

                        <!-- General Information -->
                        <div class="pdf-section">
                            <h2 class="section-title">General Information</h2>
                            <div class="general-info">
                                <p v-for="(line, i) in ticketData?.generalInfo" :key="i" class="info-line">
                                    "{{ line }}"
                                </p>
                                <p class="info-line">
                                    Data Protection Notice: Your personal data will be processed in accordance with the
                                    applicable carrier's privacy policy and, if your booking is made via a reservation
                                    system provider ("GDS"), with its privacy policy. These are available at
                                    http://www.iatatravelcenter.com/privacy or from the carrier or GDS directly. You
                                    should read this documentation, which applies to your booking and specifies, for
                                    example, how your personal data is collected, stored, used, disclosed and
                                    transferred. (applicable for interline carriage).
                                </p>
                            </div>
                        </div>

                        <!-- Page Footer -->
                        <div class="pdf-footer">
                            Page 1 of 1
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import Toast from 'primevue/toast';
import DynamicDialog from 'primevue/dynamicdialog';
import { ref, computed } from 'vue';
import { useToast } from 'primevue/usetoast';
import airportsData from '@/data/airports.json';
import airlinesData from '@/data/airlines.json';
import html2pdf from 'html2pdf.js';

const props = defineProps({
    ticketData: Object,
    success: Boolean,
    error: String
});

const toast = useToast();
const isGeneratingPDF = ref(false);

console.log('Ticket Data:', props.ticketData);

// Airline Logo Helpers
const getAirlineLogo = (airlineCode) => {
    return `https://images.kiwi.com/airlines/64/${airlineCode}.png`;
}

const handleImageError = (event) => {
    event.target.style.display = 'none';
    event.target.nextElementSibling.style.display = 'flex';
}

// Extract booking data from the response
const bookingData = computed(() => {
    return props.ticketData?.bookingData?.[0] || null;
});

// Helper Functions
function formatIssueDateLong(dt) {
    if (!dt) return new Date().toLocaleDateString('en-GB', { day: 'numeric', month: 'long', year: 'numeric' });
    return new Intl.DateTimeFormat('en-GB', {
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    }).format(new Date(dt));
}

function formatDateShort(dt) {
    if (!dt) return 'N/A';
    return new Intl.DateTimeFormat('en-GB', {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
    }).format(new Date(dt));
}

function formatFlightDateLong(dt) {
    if (!dt) return 'N/A';
    return new Intl.DateTimeFormat('en-GB', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    }).format(new Date(dt));
}

function formatFlightTime(dt) {
    if (!dt) return 'N/A';
    const date = new Date(dt);
    const day = String(date.getDate()).padStart(2, '0');
    const monthNames = ['January', 'February', 'March', 'April', 'May', 'June',
        'July', 'August', 'September', 'October', 'November', 'December'];
    const month = monthNames[date.getMonth()];
    const hours = String(date.getHours()).padStart(2, '0');
    const minutes = String(date.getMinutes()).padStart(2, '0');

    return `${day} ${month} ${hours}:${minutes}`;
}

function formatTime(dt) {
    if (!dt) return 'N/A';
    return new Intl.DateTimeFormat('en-GB', {
        hour: '2-digit',
        minute: '2-digit',
        hour12: false
    }).format(new Date(dt));
}

function calculateDuration(departure, arrival) {
    if (!departure || !arrival) return 'N/A';

    const dep = new Date(departure);
    const arr = new Date(arrival);
    const diffMs = arr - dep;
    const diffMins = Math.floor(diffMs / 60000);
    const h = Math.floor(diffMins / 60);
    const m = diffMins % 60;

    return `${String(h).padStart(2, '0')}:${String(m).padStart(2, '0')}`;
}

function formatCurrency(value) {
    const currency = bookingData.value?.currency || 'LKR';
    return new Intl.NumberFormat('en-LK', {
        style: 'currency',
        currency: currency,
        minimumFractionDigits: 2
    }).format(value);
}

function getAirlineName() {
    const code = bookingData.value?.airline_code;
    const airline = airlinesData.find(a => a.iata_designator === code);
    return airline?.airline_name || code;
}

function getAirportCity(code) {
    const airport = airportsData.find(a => a.iata_code === code);
    return airport?.city || code;
}

function getAirportName(code) {
    const airport = airportsData.find(a => a.iata_code === code);
    return airport?.name || code;
}

function getBaggage() {
    const segmentBaggage = props.ticketData?.segments?.[0]?.baggage;
    if (segmentBaggage) {
        return segmentBaggage;
    }

    if (bookingData.value?.baggage_details?.checked) {
        return bookingData.value.baggage_details.checked;
    }

    return '30 Kg(s)';
}

function generateETicketNumber() {
    const airline = bookingData.value?.airline_code || '157';
    const randomNum = Math.floor(Math.random() * 10000000000);
    return `${airline}-${randomNum}-99`;
}

function getStatusColor() {
    const status = bookingData.value?.booking_status?.toLowerCase();
    if (status === 'confirmed' || status === 'ticketed') return 'text-green-600 dark:text-green-400';
    if (status === 'pending') return 'text-amber-600 dark:text-amber-400';
    if (status === 'cancelled') return 'text-red-600 dark:text-red-400';
    return 'text-gray-600 dark:text-gray-400';
}

function printTicket() {
    // Show PDF content for printing
    const pdfContent = document.getElementById('ticket-content');
    pdfContent.style.display = 'block';

    // Hide screen content
    const screenContent = document.querySelector('.screen-only');
    screenContent.style.display = 'none';

    // Print
    window.print();

    // Restore after print
    setTimeout(() => {
        pdfContent.style.display = 'none';
        screenContent.style.display = 'block';
    }, 100);
}

async function downloadPDF() {
    try {
        isGeneratingPDF.value = true;

        // Show PDF content
        const pdfContent = document.getElementById('ticket-content');
        pdfContent.style.display = 'block';

        const bookingRef = bookingData.value?.pnr || props.ticketData?.bookingRef;
        const passengerName = (bookingData.value?.primary_passenger_name || props.ticketData?.traveler || 'Passenger')
            .replace(/\s+/g, '_');

        const opt = {
            margin: [10, 10, 10, 10],
            filename: `E-Ticket_${bookingRef}_${passengerName}.pdf`,
            image: { type: 'jpeg', quality: 0.98 },
            html2canvas: {
                scale: 2,
                useCORS: true,
                logging: false,
                backgroundColor: '#ffffff'
            },
            jsPDF: {
                unit: 'mm',
                format: 'a4',
                orientation: 'portrait'
            }
        };

        await html2pdf().set(opt).from(pdfContent).save();

        // Hide PDF content
        pdfContent.style.display = 'none';

        toast.add({
            severity: 'success',
            summary: 'PDF Generated',
            detail: 'E-Ticket has been downloaded successfully',
            life: 3000
        });

    } catch (error) {
        console.error('PDF generation error:', error);
        toast.add({
            severity: 'error',
            summary: 'PDF Generation Failed',
            detail: 'Failed to generate PDF. Please try printing instead.',
            life: 4000
        });
    } finally {
        isGeneratingPDF.value = false;
    }
}

function returnToBookings() {
    router.visit(route('booking.list'));
}
</script>

<style scoped>
/* Screen View */
.screen-only {
    background: white;
}

/* PDF/Print Styles */
.print-only {
    display: none;
}

#ticket-content {
    background: white;
    color: black;
}

.pdf-container {
    font-family: Arial, Helvetica, sans-serif;
    font-size: 14px;
    line-height: 1.6;
    color: #000;
    padding: 20px;
    max-width: 800px;
}

.pdf-header {
    border-bottom: 2px solid #666;
    padding-bottom: 20px;
    margin-bottom: 20px;
}

.agency-label {
    font-size: 12px;
    color: #666;
    font-weight: bold;
    margin-bottom: 8px;
}

.agency-name {
    font-size: 20px;
    font-weight: bold;
    color: #000;
    margin-bottom: 12px;
}

.agency-address,
.agency-contact {
    font-size: 13px;
    color: #333;
    line-height: 1.5;
}

.agency-address {
    margin-bottom: 12px;
}

.agency-contact div {
    margin-bottom: 2px;
}

.pdf-section {
    margin-bottom: 24px;
}

.section-title {
    font-size: 16px;
    font-weight: bold;
    color: #000;
    margin-bottom: 8px;
}

.trip-info {
    font-size: 13px;
    color: #333;
    margin-bottom: 4px;
}

.traveler-name {
    font-size: 13px;
    font-weight: bold;
    color: #000;
    text-transform: uppercase;
}

.flight-date-header {
    font-size: 16px;
    font-weight: bold;
    color: #000;
    margin-bottom: 12px;
}

.check-in-badge {
    display: inline-block;
    background: #e0e0e0;
    padding: 4px 12px;
    border-radius: 4px;
    font-size: 11px;
    font-weight: bold;
    color: #333;
    margin-bottom: 12px;
}

.flight-details {
    font-size: 13px;
    color: #333;
}

.flight-line {
    margin-bottom: 6px;
    line-height: 1.5;
}

.flight-line strong {
    color: #000;
}

.ml-spacing {
    margin-left: 20px;
}

.general-info {
    font-size: 11px;
    color: #666;
    font-style: italic;
}

.info-line {
    margin-bottom: 12px;
    line-height: 1.6;
}

.pdf-footer {
    text-align: center;
    font-size: 11px;
    color: #999;
    margin-top: 40px;
    padding-top: 20px;
    border-top: 1px solid #ddd;
}

/* Print Media Query */
@media print {
    body * {
        visibility: hidden;
    }

    #ticket-content,
    #ticket-content * {
        visibility: visible;
    }

    #ticket-content {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        display: block !important;
    }

    .screen-only,
    .no-print,
    nav,
    button,
    .material-icons {
        display: none !important;
    }

    * {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
}
</style>
