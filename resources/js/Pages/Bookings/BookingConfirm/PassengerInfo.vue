<template>
    <div class="flex flex-col lg:p-4">
        <div
            class="border-2 border-dashed rounded-lg bg-gray-50 border-gray-300 dark:border-main flex-auto font-medium p-4">
            <!-- Responsive Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Left Column -->
                <div class="w-full">
                    <h2 class="font-bold mb-2 text-xs sm:text-xl">
                        TRIP TO {{ destination?.toUpperCase() || 'UNKNOWN' }}
                    </h2>

                    <!-- Depart -->
                    <section v-for="flight in flightInfo" :key="flight.flightCode"
                        class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-4 shadow mb-4">

                        <header class="flex items-center gap-2 mb-3">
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
                            <span class="bg-main text-white text-xs font-bold uppercase px-2 py-1 rounded">
                                {{ flight.tripType }}
                            </span>
                            <span class="text-sm text-gray-500">{{ formatReceivedDate(flight.departureTime) }}</span>
                            <span class="text-gray-500">|</span>
                            <span class="text-sm text-gray-500">Duration {{ flight.duration }}</span>
                        </header>

                        <div class="grid grid-cols-[4rem,1fr] gap-4 py-2 border-t border-dashed border-gray-300">
                            <div class="text-lg font-bold">{{ formatReceivedTime(flight.departureTime) }}</div>
                            <div>
                                <div class="flex items-center gap-3">
                                    <div>
                                        <div class="font-semibold">
                                            {{ getAirportFullName(flight.departureAirport) }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ getAirLineFullName(flight.airlineCode) }} • {{ flight.flightCode }} •
                                            {{ flight.classType }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-[4rem,1fr] gap-4 py-2 border-t border-dashed border-gray-300">
                            <div class="text-lg font-bold">{{ formatReceivedTime(flight.arrivalTime) }}</div>
                            <div>
                                <div class="font-semibold">{{ getAirportFullName(flight.arrivalAirport) }}</div>
                            </div>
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

                        <div class="border-t border-gray-300 my-3"></div>

                        <!-- Baggage & Fare Rules Section (Parsed) -->
                        <div class="mt-4 border-t border-gray-300 pt-3 space-y-4">
                            <!-- Fare Rules -->
                            <!-- <div v-if="fares.parsedRules?.fareRules" class="space-y-3 bg-white text-sm">
                                <h4 class="font-bold text-gray-800 mb-2 flex items-center gap-1">
                                    <span class="material-icons text-pink-600 text-[18px]">gavel</span>
                                    Fare Rules
                                </h4>
                                <ul class="space-y-2.5 ml-1 text-gray-700">
                                    <li class="flex items-center gap-3">
                                        <span class="material-icons text-gray-600 text-[14px]">currency_exchange</span>
                                        <span class="font-medium min-w-[70px]">Refund:</span>
                                        <span class="text-gray-600">{{ fares.parsedRules.fareRules.refund || 'N/A'
                                            }}</span>
                                    </li>
                                    <li class="flex items-center gap-3">
                                        <span class="material-icons text-gray-600 text-[14px]">edit_calendar</span>
                                        <span class="font-medium min-w-[70px]">Change:</span>
                                        <span class="text-gray-600">{{ fares.parsedRules.fareRules.change || 'N/A'
                                            }}</span>
                                    </li>
                                    <li class="flex items-center gap-3">
                                        <span class="material-icons text-gray-600 text-[14px]">free_cancellation</span>
                                        <span class="font-medium min-w-[70px]">Cancel:</span>
                                        <span class="text-gray-600">{{ fares.parsedRules.fareRules.cancellation || 'N/A'
                                            }}</span>
                                    </li>
                                    <li class="flex items-center gap-3">
                                        <span class="material-icons text-gray-600 text-[14px]">person_off</span>
                                        <span class="font-medium min-w-[70px]">No-show:</span>
                                        <span class="text-gray-600">{{ fares.parsedRules.fareRules.noShow || 'N/A'
                                            }}</span>
                                    </li>
                                </ul>
                            </div> -->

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
                                        <span
                                            class="material-icons text-gray-600 text-[14px] mt-0.5">edit_calendar</span>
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
                                        <span
                                            class="material-icons text-gray-600 text-[14px] mt-0.5">flight_takeoff</span>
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

                            <!-- Baggage Details -->
                            <div v-if="fares.parsedRules?.baggage && fares.parsedRules.baggage.length > 0">
                                <h4 class="font-bold text-sm text-gray-800 mb-2 flex items-center gap-1">
                                    <span class="material-icons text-pink-600 text-[18px]">luggage</span>
                                    Baggage Allowance
                                </h4>
                                <ul class="space-y-2 ml-1 text-gray-700">
                                    <li v-for="(bag, bIdx) in fares.parsedRules.baggage" :key="bIdx"
                                        class="flex items-center gap-3">
                                        <span class="material-icons text-gray-600 text-[14px]">luggage</span>
                                        <div class="flex-1 flex flex-col sm:flex-row sm:justify-between pb-1">
                                            <span class="text-gray-600 text-xs">{{ bag.segment }}</span>
                                            <span class="font-bold text-gray-900 text-sm mt-1 sm:mt-0">{{ bag.allowance
                                            }}</span>
                                        </div>
                                    </li>
                                    <li class="flex items-center gap-3">
                                        <span class="material-icons text-gray-600 text-[14px]">luggage</span>
                                        <div
                                            class="flex-1 flex justify-between pb-1 border-b border-gray-100 last:border-0">
                                            <span class="text-gray-600 text-xs">Carry on baggage</span>
                                            <span class="font-bold text-gray-900 text-sm mt-1 sm:mt-0">7 KG</span>
                                        </div>
                                    </li>
                                </ul>
                            </div>

                            <!-- Fallback for Legacy Baggage and Rules if parsedRules is missing -->
                            <template v-if="!fares.parsedRules">
                                <!-- Legacy Baggage Section -->
                                <div v-if="fares.baggage && (fares.baggage.checked || fares.baggage.carry)"
                                    class="mt-2 pb-2 space-y-1 text-sm">
                                    <div class="w-full flex justify-center sm:justify-start">
                                        <h2 class="text-md font-bold">Baggage</h2>
                                    </div>
                                    <div v-if="fares.baggage.checked"
                                        class="flex flex-col items-center text-center sm:flex-row sm:justify-between sm:items-center">
                                        <span class="text-xs">Checked Baggage</span>
                                        <span class="text-xs text-gray-600">{{ fares.baggage.checked }}</span>
                                    </div>
                                    <div v-if="fares.baggage.carry"
                                        class="flex flex-col items-center text-center sm:flex-row sm:justify-between sm:items-center">
                                        <span class="text-xs">Carry-on Baggage</span>
                                        <span class="text-xs text-gray-600">{{ fares.baggage.carry }}</span>
                                    </div>
                                </div>

                                <!-- Legacy Fare Rules Section -->
                                <div v-if="fares.rules && (fares.rules.changeFee || fares.rules.cancelFee || fares.rules.services)"
                                    class="mt-2 space-y-1 text-sm">
                                    <div class="w-full flex justify-center sm:justify-start">
                                        <h2 class="text-md font-bold">Fare Rules</h2>
                                    </div>

                                    <div v-if="fares.rules.changeFee && isValidChangeFee(fares.rules.changeFee)"
                                        class="flex flex-col items-center text-center sm:flex-row sm:justify-between sm:items-center">
                                        <span class="text-xs">Change Fee</span>
                                        <span class="text-xs text-gray-600">{{ formatChangeFee(fares.rules.changeFee)
                                        }}</span>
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
                                </div>
                            </template>
                        </div>

                        <!-- Total Price -->
                        <div
                            class="flex flex-col items-center text-center sm:flex-row sm:justify-between sm:items-center mt-6 p-3 bg-gray-100 rounded text-base md:text-lg font-bold">
                            <span>Total Price</span>
                            <span class="font-mono mt-1 sm:mt-0">{{ formatCurrency(price.finalPrice) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Duplicate Warning Banner -->
            <div v-if="duplicateWarnings.length > 0" class="mt-6 mb-4">
                <div class="bg-red-50 border-2 border-red-300 rounded-lg p-4">
                    <div class="flex items-start gap-3">
                        <svg class="w-6 h-6 text-red-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                clip-rule="evenodd" />
                        </svg>
                        <div class="flex-1">
                            <h3 class="text-red-800 font-bold text-lg mb-2">Duplicate Passenger Information Detected
                            </h3>
                            <ul class="space-y-1">
                                <li v-for="(warning, index) in duplicateWarnings" :key="index"
                                    class="text-red-700 text-sm">
                                    {{ warning }}
                                </li>
                            </ul>
                            <p class="text-red-600 text-sm mt-2 font-medium">
                                Please ensure each passenger has unique name and passport number combinations.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Passenger & Contact Details Section -->
            <div class="mt-8">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-800">Passenger & Contact Details</h2>
                    <div class="flex items-center gap-3">
                        <div class="text-sm border border-main bg-blue-50 px-3 py-1 rounded-full">
                            {{ allPassengers.length }} Passenger{{ allPassengers.length > 1 ? 's' : '' }}
                        </div>
                        <div v-if="allPassengersValid && !hasDuplicates"
                            class="text-sm text-main border border-main bg-green-50 px-3 py-1 rounded-full flex items-center gap-2">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd" />
                            </svg>
                            All Complete
                        </div>
                        <!-- Reset All Button -->
                        <button @click="resetAllPassengers"
                            class="text-sm text-red-600 border border-red-300 bg-red-50 px-3 py-1 rounded-full flex items-center gap-2 hover:bg-red-100 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            Reset All
                        </button>
                    </div>
                </div>

                <!-- First Passenger (Always Visible) -->
                <div v-if="allPassengers.length > 0" class="mb-4">
                    <div class="bg-white border-2 rounded-md shadow-sm overflow-hidden"
                        :class="isPassengerComplete(0) ? 'border-gray-200' : 'border-gray-200'">
                        <!-- Passenger Header (Clickable to toggle) -->
                        <div class="bg-gradient-to-r from-pink-600 to-pink-700 text-white px-4 py-2 cursor-pointer"
                            @click="primaryPassengerExpanded = !primaryPassengerExpanded">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-6 h-6 bg-white rounded-full flex items-center justify-center">
                                        <span class="text-main font-bold text-lg">1</span>
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-md">Primary Passenger</h3>
                                        <p class="text-blue-100 text-xs">{{ allPassengers[0]?.type }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div v-if="isPassengerComplete(0)"
                                        class="flex items-center gap-2 bg-main border border-main px-3 py-1 rounded-full">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        <span class="text-xs font-semibold">Complete</span>
                                    </div>
                                    <!-- Reset Button -->
                                    <button @click.stop="resetPassenger(0)"
                                        class="px-3 py-1 bg-white/20 hover:bg-white/30 rounded text-xs font-semibold transition-all flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                        </svg>
                                        Reset
                                    </button>
                                    <!-- Minimize/Expand Button -->
                                    <button
                                        class="w-8 h-8 bg-white/20 hover:bg-white/30 rounded flex items-center justify-center transition-all"
                                        @click.stop="primaryPassengerExpanded = !primaryPassengerExpanded">
                                        <svg class="w-5 h-5 transition-transform duration-200"
                                            :class="{ 'rotate-180': primaryPassengerExpanded }" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Passenger Form (Collapsible) -->
                        <div v-show="primaryPassengerExpanded" class="p-6">
                            <!-- Personal Information -->
                            <div class="mb-6">
                                <h4 class="text-sm font-bold text-gray-700 mb-3 uppercase tracking-wide">Personal
                                    Information</h4>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-3">
                                    <div class="flex flex-col">
                                        <label class="text-sm font-semibold mb-2 text-gray-700">Title *</label>
                                        <Select v-model="allPassengers[0].title"
                                            @change="validateName($event, 0, 'title')"
                                            :options="['Ven', 'Mr', 'Mrs', 'Miss', 'Ms', 'Dr']"
                                            placeholder="Select title"
                                            :class="{ 'border-red-300': !allPassengers[0].title && showValidation }"
                                            class="w-full" />
                                        <span v-if="!allPassengers[0].title && showValidation"
                                            class="text-xs text-red-500 mt-1">Required</span>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div class="flex flex-col">
                                        <label class="text-sm font-semibold mb-2 text-gray-700">First Name *</label>
                                        <AutoComplete v-model="allPassengers[0].firstName" @complete="searchPassengers"
                                            @input="validateName($event, 0, 'firstName')"
                                            :suggestions="passengerSuggestions"
                                            @item-select="(e) => onPassengerSelect(e, 0, 'firstName')"
                                            optionLabel="first_name"
                                            :class="{ 'p-invalid': !allPassengers[0].firstName && showValidation }"
                                            placeholder="Enter first name" class="w-full"
                                            inputClass="modern-input w-full">
                                            <template #option="slotProps">
                                                <div class="flex flex-col">
                                                    <span class="font-bold">{{ slotProps.option.first_name }} {{
                                                        slotProps.option.last_name }}</span>
                                                    <span class="text-sm text-gray-500">ID: {{
                                                        slotProps.option.passport_number }} | {{
                                                            slotProps.option.nationality }}</span>
                                                </div>
                                            </template>
                                        </AutoComplete>
                                        <span v-if="!allPassengers[0].firstName && showValidation"
                                            class="text-xs text-red-500 mt-1">Required</span>
                                    </div>
                                    <div class="flex flex-col">
                                        <label class="text-sm font-semibold mb-2 text-gray-700">Surname *</label>
                                        <AutoComplete v-model="allPassengers[0].surname" @complete="searchPassengers"
                                            @input="validateName($event, 0, 'surname')"
                                            :suggestions="passengerSuggestions"
                                            @item-select="(e) => onPassengerSelect(e, 0, 'surname')"
                                            optionLabel="last_name"
                                            :class="{ 'p-invalid': !allPassengers[0].surname && showValidation }"
                                            placeholder="Enter surname" class="w-full" inputClass="modern-input w-full">
                                            <template #option="slotProps">
                                                <div class="flex flex-col">
                                                    <span class="font-bold">{{ slotProps.option.first_name }} {{
                                                        slotProps.option.last_name }}</span>
                                                    <span class="text-sm text-gray-500">ID: {{
                                                        slotProps.option.passport_number }} | {{
                                                            slotProps.option.nationality }}</span>
                                                </div>
                                            </template>
                                        </AutoComplete>
                                        <span v-if="!allPassengers[0].surname && showValidation"
                                            class="text-xs text-red-500 mt-1">Required</span>
                                    </div>
                                    <div class="flex flex-col">
                                        <label class="text-sm font-semibold mb-2 text-gray-700">Gender *</label>
                                        <Select v-model="allPassengers[0].gender" @change="handleFieldChange"
                                            :options="genderOptions" optionLabel="label" optionValue="value"
                                            placeholder="Select gender" class="w-full"
                                            :class="{ 'border-red-300': !allPassengers[0].gender && showValidation }" />
                                        <span v-if="!allPassengers[0].gender && showValidation"
                                            class="text-xs text-red-500 mt-1">Required</span>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                                    <div class="flex flex-col">
                                        <label class="text-sm font-semibold mb-2 text-gray-700">Date of Birth *</label>
                                        <DatePicker
                                            class="w-full rounded-lg  focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all outline-none datePick"
                                            placeholder="Date of birth" v-model="allPassengers[0].dob"
                                            @change="handleFieldChange" :maxDate="maxDate"
                                            :class="{ 'border-red-300': !allPassengers[0].dob && showValidation }" />
                                        <span v-if="!allPassengers[0].dob && showValidation"
                                            class="text-xs text-red-500 mt-1">Required</span>
                                    </div>
                                    <div class="flex flex-col">
                                        <label class="text-sm font-semibold mb-2 text-gray-700">Nationality *</label>
                                        <Select v-model="allPassengers[0].nationality" @change="handleFieldChange"
                                            :options="countryList" optionLabel="name" optionValue="code"
                                            :class="{ 'border-red-300': !allPassengers[0].nationality && showValidation }"
                                            placeholder="Select nationality" class="w-full" filter />
                                        <span v-if="!allPassengers[0].nationality && showValidation"
                                            class="text-xs text-red-500 mt-1">Required</span>
                                    </div>
                                    <div class="flex flex-col">
                                        <label class="text-sm font-semibold mb-2 text-gray-700">Frequent Flyer</label>
                                        <div class="flex gap-2 h-9">
                                            <Select v-model="allPassengers[0].frequentFlyerAirline"
                                                @change="handleFieldChange" :options="airlinesList" optionLabel="label"
                                                optionValue="iata" placeholder="Select Airline" class="w-1/2" filter
                                                showClear />
                                            <input type="text" v-model="allPassengers[0].frequentFlyerNumber"
                                                @input="handleFieldChange" class="modern-input flex-1"
                                                placeholder="Member Number"
                                                :disabled="!allPassengers[0].frequentFlyerAirline" />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Passport Information -->
                            <div class="mb-6">
                                <h4 class="text-sm font-bold text-gray-700 mb-3 uppercase tracking-wide">Passport
                                    Information</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="flex flex-col">
                                        <label class="text-sm font-semibold mb-2 text-gray-700">Passport Number
                                            *</label>
                                        <AutoComplete v-model="allPassengers[0].passportNumber"
                                            @input="validatePassport($event, 0)" @complete="searchPassengers"
                                            :suggestions="passengerSuggestions"
                                            @item-select="(e) => onPassengerSelect(e, 0, 'passport')"
                                            optionLabel="passport_number"
                                            :class="{ 'p-invalid': !allPassengers[0].passportNumber && showValidation }"
                                            placeholder="Enter passport number" class="w-full"
                                            inputClass="modern-input w-full">
                                            <template #option="slotProps">
                                                <div class="flex flex-col">
                                                    <span class="font-bold">{{ slotProps.option.first_name }} {{
                                                        slotProps.option.last_name }}</span>
                                                    <span class="text-sm text-gray-500">ID: {{
                                                        slotProps.option.passport_number }} | {{
                                                            slotProps.option.nationality }}</span>
                                                </div>
                                            </template>
                                        </AutoComplete>
                                        <span v-if="!allPassengers[0].passportNumber && showValidation"
                                            class="text-xs text-red-500 mt-1">Required</span>
                                    </div>
                                    <div class="flex flex-col">
                                        <label class="text-sm font-semibold mb-2 text-gray-700">Passport Expiry Date
                                            *</label>
                                        <DatePicker
                                            class="w-full rounded-lg  focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all outline-none datePick"
                                            placeholder="Passport Expiry Date" v-model="allPassengers[0].passportExpiry"
                                            @change="handleFieldChange"
                                            :class="{ 'border-red-300': !allPassengers[0].passportExpiry && showValidation }" />
                                        <span v-if="!allPassengers[0].passportExpiry && showValidation"
                                            class="text-xs text-red-500 mt-1">Required</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Contact Information -->
                            <div>
                                <h4 class="text-sm font-bold text-gray-700 mb-3 uppercase tracking-wide">Contact
                                    Information</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="flex flex-col">
                                        <label class="text-sm font-semibold mb-2 text-gray-700">Email *</label>
                                        <input type="email" v-model="allPassengers[0].email" @input="handleFieldChange"
                                            :class="{ 'border-red-300': !allPassengers[0].email && showValidation }"
                                            class="modern-input" placeholder="example@email.com" />
                                        <span v-if="!allPassengers[0].email && showValidation"
                                            class="text-xs text-red-500 mt-1">Required</span>
                                    </div>
                                    <div class="flex flex-col">
                                        <label class="text-sm font-semibold mb-2 text-gray-700">Mobile Number *</label>
                                        <div class="flex gap-2">
                                            <Select v-model="allPassengers[0].countryCode" @change="handleFieldChange"
                                                :options="countryCodes" optionLabel="label" optionValue="code"
                                                class="w-32" filter placeholder="+94" />
                                            <input type="tel" v-model="allPassengers[0].phone"
                                                @input="handleFieldChange"
                                                :class="{ 'border-red-300': !allPassengers[0].phone && showValidation }"
                                                class="modern-input flex-1" placeholder="771254687" />
                                        </div>
                                        <span v-if="!allPassengers[0].phone && showValidation"
                                            class="text-xs text-red-500 mt-1">Required</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Additional Passengers -->
                <Accordion multiple class="mb-4">
                    <AccordionPanel v-for="(passenger, index) in allPassengers.slice(1)" :key="index + 1"
                        :value="`passenger-${index + 1}`">
                        <AccordionHeader>
                            <div class="flex items-center justify-between w-full py-2 pr-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 bg-main rounded-full flex items-center justify-center">
                                        <span class="text-white font-bold">{{ index + 2 }}</span>
                                    </div>
                                    <div>
                                        <span class="font-semibold text-main">Passenger {{ index + 2 }}</span>
                                        <span class="text-main text-sm ml-2">({{ passenger.type }})</span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div v-if="isPassengerComplete(index + 1)"
                                        class="flex items-center gap-2 bg-main text-white px-3 py-1 rounded-full">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        <span class="text-xs font-semibold">Complete</span>
                                    </div>
                                    <div v-else class="text-xs text-orange-600 bg-orange-50 px-3 py-1 rounded-full">
                                        Incomplete
                                    </div>
                                    <!-- Reset Button -->
                                    <button @click.stop="resetPassenger(index + 1)"
                                        class="text-xs text-red-600 border border-red-300 bg-red-50 px-2 py-1 rounded hover:bg-red-100 transition-colors flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                        </svg>
                                        Reset
                                    </button>
                                </div>
                            </div>
                        </AccordionHeader>
                        <AccordionContent>
                            <div class="px-6 py-4 bg-gray-50">
                                <div
                                    class="mb-4 flex items-center justify-between bg-white p-3 rounded-lg border border-gray-200">
                                    <div>
                                        <label class="text-sm font-medium text-gray-700 cursor-pointer block mb-1">
                                            Use same contact details as primary passenger
                                        </label>
                                        <p class="text-xs text-gray-500">
                                            Email and phone number will be copied from the primary passenger
                                        </p>
                                    </div>

                                    <!-- Toggle Switch -->
                                    <button type="button" @click="toggleSameAsAbove(index + 1)"
                                        :class="passenger.sameAsAbove ? 'bg-main' : 'bg-gray-300'"
                                        class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full pt-0.5 border-2 border-transparent transition-colors duration-200 ease-in-out "
                                        role="switch" :aria-checked="passenger.sameAsAbove">
                                        <span :class="passenger.sameAsAbove ? 'translate-x-6' : 'translate-x-0'"
                                            class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out" />
                                    </button>
                                </div>

                                <!-- Personal Information -->
                                <div class="mb-6">
                                    <h4 class="text-sm font-bold text-gray-700 mb-3 uppercase tracking-wide">Personal
                                        Information</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-3">
                                        <div class="flex flex-col">
                                            <label class="text-sm font-semibold mb-2 text-gray-700">Title *</label>
                                            <Select v-model="passenger.title"
                                                @change="validateName($event, index + 1, 'title')"
                                                :options="passenger.type === 'Child' ? ['Mstr', 'Miss'] : passenger.type === 'Infant' ? ['Mstr', 'Miss'] : ['Ven', 'Mr', 'Mrs', 'Miss', 'Ms', 'Dr']"
                                                :class="{ 'border-red-300': !passenger.title && showValidation }"
                                                placeholder="Select title" class="w-full" />
                                            <span v-if="!passenger.title && showValidation"
                                                class="text-xs text-red-500 mt-1">Required</span>
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                        <div class="flex flex-col">
                                            <label class="text-sm font-semibold mb-2 text-gray-700">First Name *</label>
                                            <AutoComplete v-model="passenger.firstName" @complete="searchPassengers"
                                                @input="validateName($event, index + 1, 'firstName')"
                                                :suggestions="passengerSuggestions"
                                                @item-select="(e) => onPassengerSelect(e, index + 1, 'firstName')"
                                                optionLabel="first_name"
                                                :class="{ 'p-invalid': !passenger.firstName && showValidation }"
                                                placeholder="Enter first name" class="w-full"
                                                inputClass="modern-input w-full">
                                                <template #option="slotProps">
                                                    <div class="flex flex-col">
                                                        <span class="font-bold">{{ slotProps.option.first_name }} {{
                                                            slotProps.option.last_name }}</span>
                                                        <span class="text-sm text-gray-500">ID: {{
                                                            slotProps.option.passport_number }} | {{
                                                                slotProps.option.nationality }}</span>
                                                    </div>
                                                </template>
                                            </AutoComplete>
                                            <span v-if="!passenger.firstName && showValidation"
                                                class="text-xs text-red-500 mt-1">Required</span>
                                        </div>
                                        <div class="flex flex-col">
                                            <label class="text-sm font-semibold mb-2 text-gray-700">Surname *</label>
                                            <AutoComplete v-model="passenger.surname" @complete="searchPassengers"
                                                @input="validateName($event, index + 1, 'surname')"
                                                :suggestions="passengerSuggestions"
                                                @item-select="(e) => onPassengerSelect(e, index + 1, 'surname')"
                                                optionLabel="last_name"
                                                :class="{ 'p-invalid': !passenger.surname && showValidation }"
                                                placeholder="Enter surname" class="w-full"
                                                inputClass="modern-input w-full">
                                                <template #option="slotProps">
                                                    <div class="flex flex-col">
                                                        <span class="font-bold">{{ slotProps.option.first_name }} {{
                                                            slotProps.option.last_name }}</span>
                                                        <span class="text-sm text-gray-500">ID: {{
                                                            slotProps.option.passport_number }} | {{
                                                                slotProps.option.nationality }}</span>
                                                    </div>
                                                </template>
                                            </AutoComplete>
                                            <span v-if="!passenger.surname && showValidation"
                                                class="text-xs text-red-500 mt-1">Required</span>
                                        </div>
                                        <div class="flex flex-col">
                                            <label class="text-sm font-semibold mb-2 text-gray-700">Gender *</label>
                                            <Select v-model="passenger.gender" @change="handleFieldChange"
                                                :options="genderOptions" optionLabel="label" optionValue="value"
                                                placeholder="Select gender" class="w-full"
                                                :class="{ 'border-red-300': !passenger.gender && showValidation }" />
                                            <span v-if="!passenger.gender && showValidation"
                                                class="text-xs text-red-500 mt-1">Required</span>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                                        <div class="flex flex-col">
                                            <label class="text-sm font-semibold mb-2 text-gray-700">Date of Birth
                                                *</label>
                                            <DatePicker
                                                class="w-full rounded-lg  focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all outline-none datePick"
                                                placeholder="Date of Birth" v-model="passenger.dob"
                                                @change="handleFieldChange" :maxDate="maxDate"
                                                :class="{ 'border-red-300': !passenger.dob && showValidation }" />
                                            <span v-if="!passenger.dob && showValidation"
                                                class="text-xs text-red-500 mt-1">Required</span>
                                        </div>
                                        <div class="flex flex-col">
                                            <label class="text-sm font-semibold mb-2 text-gray-700">Nationality
                                                *</label>
                                            <Select v-model="passenger.nationality" @change="handleFieldChange"
                                                :options="countryList" optionLabel="name" optionValue="code"
                                                :class="{ 'border-red-300': !passenger.nationality && showValidation }"
                                                placeholder="Select nationality" class="w-full" filter />
                                            <span v-if="!passenger.nationality && showValidation"
                                                class="text-xs text-red-500 mt-1">Required</span>
                                        </div>
                                        <div class="flex flex-col">
                                            <label class="text-sm font-semibold mb-2 text-gray-700">Frequent
                                                Flyer</label>
                                            <div class="flex gap-2 h-9">
                                                <Select v-model="passenger.frequentFlyerAirline"
                                                    @change="handleFieldChange" :options="airlinesList"
                                                    optionLabel="label" optionValue="iata" placeholder="Select Airline"
                                                    class="w-1/2" filter showClear />
                                                <input type="text" v-model="passenger.frequentFlyerNumber"
                                                    @input="handleFieldChange" class="modern-input flex-1"
                                                    placeholder="Member Number"
                                                    :disabled="!passenger.frequentFlyerAirline" />
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Passport Information -->
                                <div class="mb-6">
                                    <h4 class="text-sm font-bold text-gray-700 mb-3 uppercase tracking-wide">Passport
                                        Information</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div class="flex flex-col">
                                            <label class="text-sm font-semibold mb-2 text-gray-700">Passport Number
                                                *</label>
                                            <AutoComplete v-model="passenger.passportNumber"
                                                @input="validatePassport($event, index + 1)"
                                                @complete="searchPassengers" :suggestions="passengerSuggestions"
                                                @item-select="(e) => onPassengerSelect(e, index + 1, 'passport')"
                                                optionLabel="passport_number"
                                                :class="{ 'p-invalid': !passenger.passportNumber && showValidation }"
                                                placeholder="Enter passport number" class="w-full"
                                                inputClass="modern-input w-full">
                                                <template #option="slotProps">
                                                    <div class="flex flex-col">
                                                        <span class="font-bold">{{ slotProps.option.first_name }} {{
                                                            slotProps.option.last_name }}</span>
                                                        <span class="text-sm text-gray-500">ID: {{
                                                            slotProps.option.passport_number }} | {{
                                                                slotProps.option.nationality }}</span>
                                                    </div>
                                                </template>
                                            </AutoComplete>
                                            <span v-if="!passenger.passportNumber && showValidation"
                                                class="text-xs text-red-500 mt-1">Required</span>
                                        </div>
                                        <div class="flex flex-col">
                                            <label class="text-sm font-semibold mb-2 text-gray-700">Passport Expiry Date
                                                *</label>
                                            <DatePicker
                                                class="w-full rounded-lg  focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all outline-none datePick"
                                                placeholder="Departure" v-model="passenger.passportExpiry"
                                                @change="handleFieldChange"
                                                :class="{ 'border-red-300': !passenger.passportExpiry && showValidation }" />
                                            <span v-if="!passenger.passportExpiry && showValidation"
                                                class="text-xs text-red-500 mt-1">Required</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Contact Information -->
                                <div>
                                    <h4 class="text-sm font-bold text-gray-700 mb-3 uppercase tracking-wide">Contact
                                        Information</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div class="flex flex-col">
                                            <label class="text-sm font-semibold mb-2 text-gray-700">Email *</label>
                                            <input type="email" v-model="passenger.email" @input="handleFieldChange"
                                                :disabled="passenger.sameAsAbove"
                                                :class="{ 'border-red-300': !passenger.email && showValidation && !passenger.sameAsAbove }"
                                                class="modern-input" placeholder="example@email.com" />
                                            <span v-if="!passenger.email && showValidation && !passenger.sameAsAbove"
                                                class="text-xs text-red-500 mt-1">Required</span>
                                        </div>
                                        <div class="flex flex-col">
                                            <label class="text-sm font-semibold mb-2 text-gray-700">Mobile Number
                                                *</label>
                                            <div class="flex gap-2">
                                                <Select v-model="passenger.countryCode" :options="countryCodes"
                                                    @change="handleFieldChange" :disabled="passenger.sameAsAbove"
                                                    optionLabel="label" optionValue="code" class="w-32" filter
                                                    placeholder="+94" />
                                                <input type="tel" v-model="passenger.phone" @input="handleFieldChange"
                                                    :disabled="passenger.sameAsAbove"
                                                    :class="{ 'border-red-300': !passenger.phone && showValidation && !passenger.sameAsAbove }"
                                                    class="modern-input flex-1" placeholder="712345678" />
                                            </div>
                                            <span v-if="!passenger.phone && showValidation && !passenger.sameAsAbove"
                                                class="text-xs text-red-500 mt-1">Required</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </AccordionContent>
                    </AccordionPanel>
                </Accordion>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, computed, watch } from 'vue';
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

const props = defineProps({
    PNRForm: Object,
    destination: String,
    fares: Object
})

const emit = defineEmits(['update:PNRForm', 'update:validation-state'])

const toast = useToast();
const showValidation = ref(false);
const MAX_COMBINED_NAME_LENGTH = 27;

// Reactive data
const fares = ref({});
const flightInfo = ref({});
const passengerDetails = ref([]);
const price = ref([]);
const pricingRules = ref(null);
const allPassengers = ref([]);
const activeAccordion = ref(['passenger-0']);
const primaryPassengerExpanded = ref(true);
const passengerSuggestions = ref([]);
const maxDate = new Date(); // Current date to prevent future DOB selection

// Duplicate detection
const duplicateWarnings = ref([]);
const hasDuplicates = computed(() => duplicateWarnings.value.length > 0);

// Name validation (Length + Format)
const validateName = (event, passengerIndex, field) => {
    const passenger = allPassengers.value[passengerIndex];
    if (!passenger) return;

    let value = '';
    if (field === 'firstName') value = passenger.firstName;
    if (field === 'surname') value = passenger.surname;
    if (field === 'title') value = passenger.title;

    // 1. Length Check (Combined)
    const title = passenger.title || '';
    const first = passenger.firstName || '';
    const last = passenger.surname || '';
    const totalLength = title.length + first.length + last.length;

    if (totalLength > MAX_COMBINED_NAME_LENGTH) {
        toast.add({
            severity: 'warn',
            summary: 'Name Limit Exceeded',
            detail: `Combined length cannot exceed ${MAX_COMBINED_NAME_LENGTH} characters.`,
            life: 3000
        });

        // Trim logic
        if (field === 'firstName') {
            const allowed = MAX_COMBINED_NAME_LENGTH - (title.length + last.length);
            passenger.firstName = first.substring(0, Math.max(0, allowed));
        } else if (field === 'surname') {
            const allowed = MAX_COMBINED_NAME_LENGTH - (title.length + first.length);
            passenger.surname = last.substring(0, Math.max(0, allowed));
        }
    }

    // 2. Format Check (Letters only for names)
    if (field === 'firstName' || field === 'surname') {
        const nameRegex = /^[a-zA-Z\s]*$/;
        if (!nameRegex.test(value)) {
            toast.add({
                severity: 'error',
                summary: 'Invalid Character',
                detail: 'Names can only contain letters and spaces.',
                life: 3000
            });
            // Remove invalid characters
            if (field === 'firstName') passenger.firstName = value.replace(/[^a-zA-Z\s]/g, '');
            if (field === 'surname') passenger.surname = value.replace(/[^a-zA-Z\s]/g, '');
        }
    }

    handleFieldChange();
};

// Passport Validation
const validatePassport = (event, passengerIndex) => {
    const passenger = allPassengers.value[passengerIndex];
    if (!passenger || !passenger.passportNumber) return;

    // Basic alphanumeric check, 5-15 chars
    // We only warn here, not strip, as passport formats vary wildly globally
    const passportRegex = /^[a-zA-Z0-9]{5,20}$/;
    if (!passportRegex.test(passenger.passportNumber)) {
        // Debounce can be handled by PrimeVue's OnBlur usually, but for @input/change we might show toast
        // To strictly follow "real-time validations", we check on input but maybe throttle toast?
        // For now, simpler: verify if it contains invalid chars
        if (/[^a-zA-Z0-9]/.test(passenger.passportNumber)) {
            toast.add({
                severity: 'warn',
                summary: 'Invalid Character',
                detail: 'Passport number should only contain alphanumeric characters.',
                life: 3000
            });
            // Remove invalid chars
            passenger.passportNumber = passenger.passportNumber.replace(/[^a-zA-Z0-9]/g, '');
        }
    }
    handleFieldChange();
};

// Check for duplicate passengers
const checkForDuplicates = () => {
    const warnings = [];
    const seenNames = new Map();
    const seenPassports = new Map();
    let newDuplicateFound = false;

    allPassengers.value.forEach((passenger, index) => {
        // Check for duplicate names
        if (passenger.firstName && passenger.surname) {
            const fullName = `${passenger.firstName.trim().toLowerCase()} ${passenger.surname.trim().toLowerCase()}`;

            if (seenNames.has(fullName)) {
                const firstIndex = seenNames.get(fullName);
                const msg = `Passenger ${firstIndex + 1} and Passenger ${index + 1} have the same name: ${passenger.firstName} ${passenger.surname}`;
                warnings.push(msg);
                newDuplicateFound = true;
            } else {
                seenNames.set(fullName, index);
            }
        }

        // Check for duplicate passport numbers
        if (passenger.passportNumber) {
            const passportNum = passenger.passportNumber.trim().toLowerCase();

            if (seenPassports.has(passportNum)) {
                const firstIndex = seenPassports.get(passportNum);
                const msg = `Passenger ${firstIndex + 1} and Passenger ${index + 1} have the same passport number: ${passenger.passportNumber}`;
                warnings.push(msg);
                newDuplicateFound = true;
            } else {
                seenPassports.set(passportNum, index);
            }
        }
    });

    // If duplicates exist and distinct from previous, or just trigger every time?
    // To avoid infinite loops or spam, we rely on the user seeing the red banner and specific toasts.
    // We can show a toast if the warning count increased or just show it.
    if (warnings.length > duplicateWarnings.value.length) {
        toast.add({
            severity: 'error',
            summary: 'Duplicate Passenger Detected',
            detail: 'Two or more passengers have identical details.',
            life: 5000
        });
    }

    duplicateWarnings.value = warnings;
    emitValidationState();
};

// Reset individual passenger
const resetPassenger = (passengerIndex) => {
    if (!allPassengers.value[passengerIndex]) return;

    const passengerType = allPassengers.value[passengerIndex].type;

    allPassengers.value[passengerIndex] = {
        type: passengerType,
        title: '',
        firstName: '',
        surname: '',
        frequentFlyerAirline: '',
        frequentFlyerNumber: '',
        gender: '',
        dob: '',
        nationality: '',
        passportNumber: '',
        passportExpiry: '',
        email: '',
        phone: '',
        countryCode: '+94',
        sameAsAbove: false
    };

    handleFieldChange();

    toast.add({
        severity: 'info',
        summary: 'Passenger Reset',
        detail: `Passenger ${passengerIndex + 1} has been reset`,
        life: 2000
    });
};

// Reset all passengers
const resetAllPassengers = () => {
    allPassengers.value.forEach((passenger, index) => {
        const passengerType = passenger.type;
        allPassengers.value[index] = {
            type: passengerType,
            title: '',
            firstName: '',
            surname: '',
            frequentFlyerAirline: '',
            frequentFlyerNumber: '',
            gender: '',
            dob: '',
            nationality: '',
            passportNumber: '',
            passportExpiry: '',
            email: '',
            phone: '',
            countryCode: '+94',
            sameAsAbove: false
        };
    });

    handleFieldChange();

    toast.add({
        severity: 'info',
        summary: 'All Passengers Reset',
        detail: 'All passenger forms have been reset',
        life: 2000
    });
};

const searchPassengers = async (event) => {
    try {
        const response = await axios.get('/passengers/search', {
            params: { query: event.query }
        });
        passengerSuggestions.value = response.data;
    } catch (error) {
        console.error('Failed to search passengers', error);
        passengerSuggestions.value = [];
    }
};

const onPassengerSelect = (event, passengerIndex, fieldMode) => {
    const selectedPassenger = event.value;
    const passenger = allPassengers.value[passengerIndex];

    if (!selectedPassenger || !passenger) return;

    if (fieldMode === 'firstName') passenger.firstName = selectedPassenger.first_name;
    if (selectedPassenger.title) {
        // Dropdown expects titles without dots (e.g., 'Mr', 'Mrs')
        let title = selectedPassenger.title.replace('.', '');
        // Capitalize first letter just in case
        title = title.charAt(0).toUpperCase() + title.slice(1).toLowerCase();

        // Validate against known options
        const validTitles = ['Ven', 'Mr', 'Mrs', 'Miss', 'Ms', 'Dr'];
        if (validTitles.includes(title)) {
            passenger.title = title;
        } else {
            passenger.title = selectedPassenger.title; // Fallback
        }
    }

    if (selectedPassenger.first_name && fieldMode !== 'firstName') passenger.firstName = selectedPassenger.first_name;
    if (selectedPassenger.last_name && fieldMode !== 'surname') passenger.surname = selectedPassenger.last_name;
    if (selectedPassenger.passport_number && fieldMode !== 'passport') passenger.passportNumber = selectedPassenger.passport_number;

    if (selectedPassenger.gender) {
        const genderLower = selectedPassenger.gender.toLowerCase();
        if (genderLower === 'male' || genderLower === 'm') {
            passenger.gender = 'M';
        } else if (genderLower === 'female' || genderLower === 'f') {
            passenger.gender = 'F';
        } else {
            passenger.gender = 'O';
        }
    }

    if (selectedPassenger.date_of_birth) passenger.dob = new Date(selectedPassenger.date_of_birth);
    if (selectedPassenger.nationality) passenger.nationality = selectedPassenger.nationality;
    if (selectedPassenger.passport_expiry) passenger.passportExpiry = new Date(selectedPassenger.passport_expiry);

    if (passengerIndex === 0 || !passenger.sameAsAbove) {
        if (selectedPassenger.email) passenger.email = selectedPassenger.email;
        if (selectedPassenger.phone) passenger.phone = selectedPassenger.phone;
        if (selectedPassenger.country_code) passenger.countryCode = selectedPassenger.country_code;
    } else {
        if (selectedPassenger.email) passenger.email = selectedPassenger.email;
        if (selectedPassenger.phone) passenger.phone = selectedPassenger.phone;
        if (selectedPassenger.country_code) passenger.countryCode = selectedPassenger.country_code;
    }

    if (selectedPassenger.frequent_flyer) {
        // Parse frequent flyer if it contains airline code and number
        const ffMatch = selectedPassenger.frequent_flyer.match(/^([A-Z0-9]{2})\s*[-:]\s*(.+)$/);
        if (ffMatch) {
            passenger.frequentFlyerAirline = ffMatch[1];
            passenger.frequentFlyerNumber = ffMatch[2];
        } else {
            passenger.frequentFlyerNumber = selectedPassenger.frequent_flyer;
        }
    }

    handleFieldChange();
};

// Country codes
const countryCodes = computed(() => {
    return countries
        .filter(country => country.idd.root)
        .map(country => {
            const code = country.idd.root + (country.idd.suffixes?.[0] || '')
            return {
                code: code,
                label: `${country.flag} ${code}`
            }
        })
        .sort((a, b) => a.label.localeCompare(b.label))
})

// Airlines list for frequent flyer dropdown
const airlinesList = computed(() => {
    return airlinesData
        .map(airline => ({
            label: `${airline.iata_designator} - ${airline.airline_name}`,
            iata: airline.iata_designator,
            name: airline.airline_name
        }))
        .sort((a, b) => a.name.localeCompare(b.name))
})

// Country list for nationality dropdown
const countryList = computed(() => {
    return countries
        .map(country => ({
            name: country.name.common,
            code: country.cca2
        }))
        .sort((a, b) => a.name.localeCompare(b.name))
})

const genderOptions = [
    { label: 'Male', value: 'M' },
    { label: 'Female', value: 'F' },
    { label: 'Other', value: 'O' },
];

// Check if a passenger has all required fields filled
const isPassengerComplete = (index) => {
    const passenger = allPassengers.value[index];
    if (!passenger) return false;

    if (passenger.sameAsAbove && index > 0) {
        return !!(
            passenger.title &&
            passenger.firstName &&
            passenger.surname &&
            passenger.gender &&
            passenger.dob &&
            passenger.nationality &&
            passenger.passportNumber &&
            passenger.passportExpiry
        );
    }

    return !!(
        passenger.title &&
        passenger.firstName &&
        passenger.surname &&
        passenger.gender &&
        passenger.dob &&
        passenger.nationality &&
        passenger.passportNumber &&
        passenger.passportExpiry &&
        passenger.email &&
        passenger.phone
    );
};

// Check if all passengers are complete (including no duplicates)
const allPassengersValid = computed(() => {
    if (allPassengers.value.length === 0) return false;
    if (hasDuplicates.value) return false;
    return allPassengers.value.every((_, index) => isPassengerComplete(index));
});

// Emit validation state to parent
const emitValidationState = () => {
    emit('update:validation-state', {
        allPassengersValid: allPassengersValid.value,
        passengerCount: allPassengers.value.length,
        hasDuplicates: hasDuplicates.value,
        duplicateWarnings: duplicateWarnings.value
    });
};

const toggleSameAsAbove = (passengerIndex) => {
    const passenger = allPassengers.value[passengerIndex];
    const newState = !passenger.sameAsAbove;

    passenger.sameAsAbove = newState;

    if (newState && allPassengers.value[0]) {
        passenger.email = allPassengers.value[0].email || '';
        passenger.phone = allPassengers.value[0].phone || '';
        passenger.countryCode = allPassengers.value[0].countryCode || '+94';
    } else {
        passenger.email = '';
        passenger.phone = '';
        passenger.countryCode = '+94';
    }

    allPassengers.value = [...allPassengers.value];
    handleFieldChange();
};

// Handle field changes
const handleFieldChange = () => {
    const passengersCopy = [...allPassengers.value];
    allPassengers.value = passengersCopy;

    checkForDuplicates();
    updatePNRFormWithPassengers(allPassengers.value);
    emitValidationState();

    console.log('Field changed, current passengers:', allPassengers.value);
};

// Handle "same as above" checkbox
const handleSameAsAbove = (passengerIndex) => {
    const passenger = allPassengers.value[passengerIndex];
    if (passenger.sameAsAbove && allPassengers.value[0]) {
        passenger.email = allPassengers.value[0].email;
        passenger.phone = allPassengers.value[0].phone;
        passenger.countryCode = allPassengers.value[0].countryCode;
    }
    handleFieldChange();
};

// Enable validation when user tries to proceed
const validateAll = () => {
    showValidation.value = true;
    checkForDuplicates();
    emitValidationState();
    return allPassengersValid.value;
};

// Expose methods to parent
defineExpose({
    validateAll,
    allPassengersValid,
    allPassengers,
    hasDuplicates
});

// Update PNRForm with passenger details
const updatePNRFormWithPassengers = (passengers) => {
    if (!passengers || passengers.length === 0) return;

    const passengerData = passengers.map((passenger, index) => ({
        passengerId: index + 1,
        type: passenger.type || 'Adult',
        title: passenger.title || '',
        firstName: passenger.firstName || '',
        surname: passenger.surname || '',
        gender: passenger.gender || '',
        dob: passenger.dob || '',
        nationality: passenger.nationality || '',
        frequentFlyerAirline: passenger.frequentFlyerAirline || '',
        frequentFlyerNumber: passenger.frequentFlyerNumber || '',
        passportNumber: passenger.passportNumber || '',
        passportExpiry: passenger.passportExpiry || '',
        email: passenger.email || '',
        phone: passenger.phone || '',
        countryCode: passenger.countryCode || '+94',
        sameAsAbove: passenger.sameAsAbove || false
    }));

    emit('update:PNRForm', {
        ...props.PNRForm,
        passengers: passengerData
    });

    emitValidationState();

    console.log('Emitted passenger data:', passengerData);
};

const getPassengerTypeCode = (type) => {
    switch (type.toLowerCase()) {
        case 'adult': return 'ADT';
        case 'child': return 'CHD';
        case 'infant': return 'INF';
        default: return 'ADT';
    }
};

watch(allPassengers, (newPassengers) => {
    console.log('allPassengers changed:', newPassengers);
    checkForDuplicates();
    updatePNRFormWithPassengers(newPassengers);
    emitValidationState();
}, { deep: true });

// Generate passenger forms from booking data
const generatePassengerForms = () => {
    const passengers = [];

    if (!passengerDetails.value || passengerDetails.value.length === 0) {
        passengers.push({
            type: 'Adult',
            title: '',
            firstName: '',
            surname: '',
            frequentFlyerAirline: '',
            frequentFlyerNumber: '',
            gender: '',
            dob: '',
            nationality: '',
            passportNumber: '',
            passportExpiry: '',
            email: '',
            phone: '',
            countryCode: '+94',
            sameAsAbove: false
        });
    } else {
        passengerDetails.value.forEach((detail) => {
            for (let i = 0; i < detail.qty; i++) {
                passengers.push({
                    type: detail.passengerType || 'Adult',
                    title: '',
                    firstName: '',
                    surname: '',
                    frequentFlyerAirline: '',
                    frequentFlyerNumber: '',
                    gender: '',
                    dob: '',
                    nationality: '',
                    passportNumber: '',
                    passportExpiry: '',
                    email: '',
                    phone: '',
                    countryCode: '+94',
                    sameAsAbove: false
                });
            }
        });
    }

    allPassengers.value = passengers;
    updatePNRFormWithPassengers(passengers);
    emitValidationState();
};

// Initialize
onMounted(() => {
    const tempBookingData = JSON.parse(localStorage.getItem('tempBookingData')) || {};
    fares.value = tempBookingData.fare || {};
    flightInfo.value = tempBookingData.flightInfo || {};
    passengerDetails.value = tempBookingData.passengerDetails || [];
    price.value = tempBookingData.price || [];
    pricingRules.value = tempBookingData.pricingRules || null;

    generatePassengerForms();
});

// Generate a booking reference
const generateBookingReference = () => {
    const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    let result = '';
    for (let i = 0; i < 6; i++) {
        result += chars.charAt(Math.floor(Math.random() * chars.length));
    }
    return result;
};

// Helper functions
function getAirportFullName(code) {
    const airport = airportsData.find(a => a.iata_code === code);
    return airport ? `${airport.iata_code} ${airport.name || ''}`.trim() : code;
}

// Airline Logo Helpers
const getAirlineLogo = (airlineCode) => {
    return `https://images.kiwi.com/airlines/64/${airlineCode}.png`;
}

const handleImageError = (event) => {
    event.target.style.display = 'none';
    event.target.nextElementSibling.style.display = 'flex';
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

const isValidChangeFee = (fee) => {
    if (!fee) return false
    return /\d/.test(fee)
}

function formatReceivedDate(receivedDateTime) {
    const [datePart, timePart] = receivedDateTime.split(",");
    const day = datePart.slice(0, 2);
    const month = datePart.slice(2, 4);
    const year = "20" + datePart.slice(4, 6);
    const date = new Date(`${year}-${month}-${day}T${timePart}:00`);
    const options = { weekday: "short", month: "short", day: "numeric" };
    return date.toLocaleDateString("en-US", options);
}

function formatReceivedTime(receivedDateTime) {
    const [datePart, timePart] = receivedDateTime.split(",");
    return timePart;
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
