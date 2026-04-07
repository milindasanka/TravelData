<template>

    <Head title="Sub Agent Bookings" />
    <ConfirmDialog />
    <Toast />

    <AuthenticatedLayout title="Bookings">
        <div class="search-screen">
            <!-- 🔍 Search / Filter Section -->
            <div class="py-2 px-2 sm:px-6 lg:px-8">
                <div class="overflow-visible bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <form @submit.prevent="onSearch">
                            <div class="flight-book-radio-form space-y-6">
                                <div class="form-section">
                                    <div class="flex flex-col sm:flex-row flex-wrap gap-2 mb-2 justify-center">
                                        <TextInput type="text" v-model="filters.bookingId" placeholder="Booking ID"
                                            class="input min-w-[15rem]" />
                                        <Select :options="bookingStatus" optionLabel="name"
                                            v-model="filters.bookingStatus" placeholder="Booking Status"
                                            class="px-1 text-xs min-w-[15rem]" />
                                        <Select :options="paymentStatus" optionLabel="name"
                                            v-model="filters.paymentStatus" placeholder="Payment Status"
                                            class="px-1 text-xs min-w-[15rem]" />
                                        <DatePicker v-model="filters.bookingDateRange"
                                            class="h-8 text-xs min-w-[15rem] datePick" selectionMode="range"
                                            :manualInput="false" placeholder="Booking Date" />
                                        <OutlineButton class="flex items-center justify-center gap-1 min-w-[8rem]"
                                            @click="onReset">
                                            Reset <span class="material-icons">close</span>
                                        </OutlineButton>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- 🧾 Bookings Table -->
            <div class="px-2 sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <template v-if="filteredBookings.length > 0">
                            <!-- DESKTOP TABLE -->
                            <div class="hidden md:block overflow-x-auto">
                                <table class="w-full text-sm">
                                    <thead class="border-b">
                                        <tr>
                                            <th class="py-2 px-2 font-semibold text-left">#</th>
                                            <th class="py-2 px-4 font-semibold text-center">Booking ID</th>
                                            <th class="py-2 px-12 font-semibold text-left">Booked Date</th>
                                            <th class="py-2 px-4 font-semibold text-left">Sub Agent</th>
                                            <th class="py-2 px-4 font-semibold text-left">Passenger Name</th>
                                            <th class="py-2 px-4 font-semibold text-left">Airline</th>
                                            <th class="py-2 px-4 font-semibold text-center">Status</th>
                                            <th class="py-2 px-4 font-semibold text-center">Payment</th>
                                            <th class="py-2 px-10 font-semibold text-center">Total Amount</th>
                                            <th class="py-2 px-4 font-semibold text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(booking, index) in filteredBookings" :key="booking.bookingId"
                                            class="border-b hover:bg-gray-50 cursor-pointer" @click="onView(booking)">
                                            <td class="px-2 py-2 text-left">{{ index + 1 + ((props.bookings.current_page
                                                - 1) * props.bookings.per_page) }}</td>

                                            <td class="px-4 py-2 text-gray-600 text-center">{{ booking.bookingId }}</td>

                                            <td class="px-12 py-2 text-gray-600">{{ booking.bookingDate }}</td>

                                            <td class="px-4 py-2 text-gray-600">{{ booking.subAgent }}</td>

                                            <td class="px-4 py-2 text-gray-600">{{ booking.paxName }}</td>

                                            <td class="px-4 py-2 text-gray-600">
                                                <div class="flex items-center gap-2">
                                                    <div class="relative w-8 h-8 flex-shrink-0">
                                                        <img :src="getAirlineLogo(booking.airlineLogo, booking._original?.airline_code)"
                                                            :alt="booking.airline"
                                                            class="w-8 h-8 rounded object-contain bg-white border border-gray-100 shadow-sm"
                                                            @error="handleImageError" />
                                                        <div
                                                            class="absolute inset-0 w-8 h-8 rounded bg-gray-50 border border-gray-100 items-center justify-center hidden">
                                                            <span
                                                                class="material-icons text-xs text-gray-400">flight</span>
                                                        </div>
                                                    </div>
                                                    <span>{{ booking.airline }}</span>
                                                </div>
                                            </td>

                                            <td class="px-4 py-2 text-center">
                                                <Tag :severity="getBookingStatusSeverity(booking.bookingStatus)"
                                                    :value="formatStatus(booking.bookingStatus)" />
                                            </td>

                                            <td class="px-4 py-2 text-center">
                                                <Tag :severity="getPaymentStatusSeverity(booking.paymentStatus)"
                                                    :value="formatStatus(booking.paymentStatus)" />
                                            </td>

                                            <td class="px-4 py-2 text-right text-gray-600">
                                                LKR {{ booking.totalAmount }}
                                            </td>

                                            <td class="px-4 py-2">
                                                <div class="flex justify-center gap-2" @click.stop>
                                                    <OutlineButton @click="onDelete(booking)"
                                                        class="!w-7 !h-7 flex items-center justify-center bg-red-600 rounded-md">
                                                        <span class="material-icons text-[14px]">close</span>
                                                    </OutlineButton>

                                                    <PrimaryButton @click.stop="onView(booking)"
                                                        class="!w-7 !h-7 flex items-center justify-center bg-blue-600 text-white rounded-md">
                                                        <span class="material-icons text-[14px]">visibility</span>
                                                    </PrimaryButton>

                                                    <PrimaryButton @click.stop="onRetrievePNR(booking)"
                                                        class="!w-7 !h-7 flex items-center justify-center bg-purple-600 text-white rounded-md"
                                                        :loading="pnrLoading && selectedBooking?.bookingId === booking.bookingId">
                                                        <span class="material-icons text-[14px]">sync</span>
                                                    </PrimaryButton>

                                                    <PrimaryButton @click.stop="onDownload(booking)"
                                                        class="!w-7 !h-7 flex items-center justify-center bg-green-600 text-white rounded-md">
                                                        <span class="material-icons text-[14px]">download</span>
                                                    </PrimaryButton>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- MOBILE CARDS -->
                            <div class="block md:hidden space-y-4">
                                <div v-for="(booking, index) in filteredBookings" :key="booking.bookingId"
                                    class="bg-gray-50 shadow rounded-lg p-4 border cursor-pointer"
                                    @click="onView(booking)">

                                    <div class="flex justify-between items-start mb-3">
                                        <div>
                                            <h3 class="font-bold text-lg">{{ booking.bookingId }}</h3>
                                            <p class="text-xs text-gray-500">{{ booking.bookingDate }}</p>
                                        </div>
                                        <span class="text-sm font-semibold text-gray-600">#{{ index + 1 +
                                            ((props.bookings.current_page - 1) * props.bookings.per_page) }}</span>
                                    </div>

                                    <div class="space-y-1 text-sm">
                                        <div class="flex justify-between">
                                            <span>Sub Agent</span>
                                            <span class="text-gray-600">{{ booking.subAgent }}</span>
                                        </div>

                                        <div class="flex justify-between">
                                            <span>Passenger Name</span>
                                            <span class="text-gray-600">{{ booking.paxName }}</span>
                                        </div>

                                        <div class="flex justify-between items-center">
                                            <span>Airline</span>
                                            <div class="flex items-center gap-2">
                                                <div class="relative w-6 h-6 flex-shrink-0">
                                                    <img :src="getAirlineLogo(booking.airlineLogo, booking._original?.airline_code)"
                                                        :alt="booking.airline"
                                                        class="w-6 h-6 rounded object-contain bg-white border border-gray-100 shadow-sm"
                                                        @error="handleImageError" />
                                                    <div
                                                        class="absolute inset-0 w-6 h-6 rounded bg-gray-50 border border-gray-100 items-center justify-center hidden">
                                                        <span
                                                            class="material-icons text-[10px] text-gray-400">flight</span>
                                                    </div>
                                                </div>
                                                <span class="text-gray-600">{{ booking.airline }}</span>
                                            </div>
                                        </div>

                                        <div class="flex justify-between">
                                            <span>Booking Status</span>
                                            <Tag :severity="getBookingStatusSeverity(booking.bookingStatus)"
                                                :value="formatStatus(booking.bookingStatus)" />
                                        </div>

                                        <div class="flex justify-between">
                                            <span>Payment Status</span>
                                            <Tag :severity="getPaymentStatusSeverity(booking.paymentStatus)"
                                                :value="formatStatus(booking.paymentStatus)" />
                                        </div>

                                        <div class="flex justify-between font-semibold">
                                            <span>Total Amount</span>
                                            <span class="text-gray-600">LKR {{ booking.totalAmount }}</span>
                                        </div>
                                    </div>

                                    <div class="mt-3">
                                        <div class="flex justify-end gap-2">
                                            <OutlineButton @click.stop="onDelete(booking)"
                                                class="!w-7 !h-7 flex items-center justify-center bg-red-600 rounded-md">
                                                <span class="material-icons text-[14px]">close</span>
                                            </OutlineButton>

                                            <PrimaryButton @click.stop="onView(booking)"
                                                class="!w-7 !h-7 flex items-center justify-center bg-blue-600 text-white rounded-md">
                                                <span class="material-icons text-[14px]">visibility</span>
                                            </PrimaryButton>

                                            <PrimaryButton @click.stop="onRetrievePNR(booking)"
                                                class="!w-7 !h-7 flex items-center justify-center bg-purple-600 text-white rounded-md"
                                                :loading="pnrLoading && selectedBooking?.bookingId === booking.bookingId">
                                                <span class="material-icons text-[14px]">sync</span>
                                            </PrimaryButton>

                                            <PrimaryButton @click.stop="onDownload(booking)"
                                                class="!w-7 !h-7 flex items-center justify-center bg-green-600 text-white rounded-md">
                                                <span class="material-icons text-[14px]">download</span>
                                            </PrimaryButton>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>

                        <div v-else class="text-center p-6 text-gray-500">
                            No bookings found for the selected filters.
                        </div>
                    </div>
                </div>
                <Paginator :rows="props.bookings.per_page" :totalRecords="props.bookings.total"
                    :first="(props.bookings.current_page - 1) * props.bookings.per_page"
                    :rowsPerPageOptions="[10, 20, 50, 100]" :pageLinkSize="5" @page="onPageChange" />
            </div>
        </div>

        <!-- 📋 Booking Details Dialog -->
        <Dialog v-model:visible="showDialog" modal :header="'Booking: ' + selectedBooking?.bookingId"
            :style="{ width: '50vw', height: '50vw' }" :breakpoints="{ '960px': '90vw', '640px': '95vw' }"
            :draggable="false">

            <Tabs :value="activeTab" @update:value="v => activeTab = v" class="booking-tabs">
                <TabList>
                    <Tab value="0">
                        <span class="material-icons text-sm mr-1">info</span>
                        Booking Details
                    </Tab>
                    <Tab value="1">
                        <span class="material-icons text-sm mr-1">people</span>
                        Passengers
                    </Tab>
                    <Tab value="2">
                        <span class="material-icons text-sm mr-1">flight</span>
                        Flight Details
                    </Tab>
                    <Tab value="3">
                        <span class="material-icons text-sm mr-1">cloud_sync</span>
                        Amadeus Data
                    </Tab>
                </TabList>

                <TabPanels>
                    <!-- Tab 1: Booking Details -->
                    <TabPanel value="0">
                        <div class="space-y-4">
                            <!-- Header Info -->
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 p-4 bg-gray-50 rounded-lg">
                                <div>
                                    <p class="text-xs text-gray-500 uppercase">Booking ID</p>
                                    <p class="font-semibold text-gray-800">{{ selectedBooking?.bookingId }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase">Booking Date & Time</p>
                                    <p class="font-semibold text-gray-800">{{ selectedBooking?.bookingDate }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase">Traveling Date & Time</p>
                                    <p class="font-semibold text-gray-800">
                                        {{ selectedBooking?.departureDate }}
                                        <span v-if="selectedBooking?.departureTime"> {{ selectedBooking?.departureTime
                                            }}</span>
                                    </p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase">Sub Agent</p>
                                    <p class="font-semibold text-gray-800">{{ selectedBooking?.subAgent }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase">Booking Status</p>
                                    <Tag :severity="getBookingStatusSeverity(selectedBooking?.bookingStatus)"
                                        :value="formatStatus(selectedBooking?.bookingStatus)" />
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase">Payment Status</p>
                                    <Tag :severity="getPaymentStatusSeverity(selectedBooking?.paymentStatus)"
                                        :value="formatStatus(selectedBooking?.paymentStatus)" />
                                </div>
                            </div>

                            <!-- Fare Details -->
                            <div class="border rounded-lg p-4">
                                <h3 class="font-bold text-lg mb-3 flex items-center gap-2">
                                    <span class="material-icons text-main">receipt</span>
                                    Fare Details
                                </h3>

                                <div v-if="priceBreakdown.length > 0" class="overflow-x-auto">
                                    <table class="w-full text-sm border rounded">
                                        <thead class="bg-gray-100">
                                            <tr>
                                                <th class="px-3 py-2 text-left">Type</th>
                                                <th class="px-3 py-2 text-right">Base Fare</th>
                                                <th class="px-3 py-2 text-right">Tax</th>
                                                <th class="px-3 py-2 text-right">Others</th>
                                                <th class="px-3 py-2 text-right">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(item, index) in priceBreakdown" :key="index" class="border-t">
                                                <td class="px-3 py-2">
                                                    {{ item.type }} <span class="text-xs text-gray-500">(x{{ item.count
                                                    }})</span>
                                                </td>
                                                <td class="px-3 py-2 text-right">
                                                    {{ formatCurrency(item.baseFare || 0) }}
                                                    <span v-if="item.baseFare && item.count > 1"> x {{ item.count
                                                    }}</span>
                                                </td>
                                                <td class="px-3 py-2 text-right">
                                                    {{ formatCurrency(item.tax || 0) }}
                                                    <span v-if="item.tax && item.count > 1"> x {{ item.count }}</span>
                                                </td>
                                                <td class="px-3 py-2 text-right">
                                                    {{ formatCurrency(item.other || 0) }}
                                                    <span v-if="item.other && item.count > 1"> x {{ item.count }}</span>
                                                </td>
                                                <td class="px-3 py-2 text-right font-semibold">
                                                    {{ formatCurrency(item.total || 0) }}
                                                    <span v-if="item.total && item.count > 1"> x {{ item.count }}</span>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <div class="mt-4 pt-4 border-t space-y-2">
                                    <div class="flex justify-between items-center text-gray-600">
                                        <span class="text-sm font-medium">Base Fare</span>
                                        <span class="text-base font-semibold">LKR {{ formatCurrency(totalBaseFare)
                                        }}</span>
                                    </div>
                                    <div class="flex justify-between items-center text-gray-600">
                                        <span class="text-sm font-medium">Tax</span>
                                        <span class="text-base font-semibold">LKR {{ formatCurrency(totalTax) }}</span>
                                    </div>
                                    <div v-if="totalOther > 0" class="flex justify-between items-center text-gray-600">
                                        <span class="text-sm font-medium">Others (Markup/Fees)</span>
                                        <span class="text-base font-semibold">LKR {{ formatCurrency(totalOther)
                                        }}</span>
                                    </div>
                                    <div class="flex justify-between items-center pt-2 border-t">
                                        <span class="text-lg font-bold">Total Amount</span>
                                        <span class="text-2xl font-bold text-main">LKR {{
                                            formatCurrency(selectedBooking?._original?.raw?.total_amount || 0)
                                        }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </TabPanel>

                    <!-- Tab 2: Passenger Details -->
                    <TabPanel value="1">
                        <div class="space-y-4">
                            <div class="flex items-center gap-2 mb-4">
                                <span class="material-icons text-main">group</span>
                                <span class="font-semibold text-gray-800">{{ passengers.length }} Passenger{{
                                    passengers.length
                                        > 1 ? 's' : '' }}</span>
                            </div>

                            <div v-if="passengers.length === 0" class="text-center p-8 bg-gray-50 rounded-lg">
                                <span class="material-icons text-4xl text-gray-400 mb-2">person_off</span>
                                <p class="text-gray-500">No passenger information available</p>
                            </div>

                            <div v-for="(passenger, index) in passengers" :key="index"
                                class="border border-gray-200 rounded-lg p-4">

                                <div class="flex items-center gap-2 mb-3 pb-2 border-b border-gray-300">
                                    <div class="w-8 h-8 bg-main rounded-full flex items-center justify-center">
                                        <span class="text-white font-bold text-sm">{{ index + 1 }}</span>
                                    </div>
                                    <span class="font-semibold text-gray-800">
                                        {{ index === 0 ? 'Primary Passenger' : 'Passenger ' + (index + 1) }}
                                    </span>
                                    <span class="text-xs px-2 py-1 border border-main text-main rounded-full">{{
                                        passenger.type
                                        || 'Adult' }}</span>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 text-sm">
                                    <div>
                                        <p class="text-xs text-gray-500 uppercase mb-1 font-medium">Full Name</p>
                                        <p class="font-medium text-gray-800">{{
                                            passenger.surname }} {{
                                                passenger.firstName }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500 uppercase mb-1 font-medium">Date of Birth</p>
                                        <p class="font-medium text-gray-800">{{ formatDate(passenger.dob) }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500 uppercase mb-1 font-medium">Gender</p>
                                        <p class="font-medium text-gray-800">{{ passenger.gender || '-' }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500 uppercase mb-1 font-medium">Nationality</p>
                                        <p class="font-medium text-gray-800">{{ passenger.nationality || '-' }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500 uppercase mb-1 font-medium">Passport Number</p>
                                        <p class="font-medium text-gray-800">{{ passenger.passportNumber || '-' }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500 uppercase mb-1 font-medium">Passport Expiry</p>
                                        <p class="font-medium text-gray-800">{{ formatDate(passenger.passportExpiry) }}
                                        </p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500 uppercase mb-1 font-medium">Email</p>
                                        <p class="font-medium text-blue-600 break-all">{{ passenger.email || '-' }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500 uppercase mb-1 font-medium">Phone</p>
                                        <p class="font-medium text-gray-800">{{ passenger.countryCode }}{{
                                            passenger.phone ||
                                            '-' }}</p>
                                    </div>
                                    <div v-if="getPassengerBaggage(passenger.type)">
                                        <p class="text-xs text-gray-500 uppercase mb-1 font-medium">Baggage Allowance
                                        </p>
                                        <p class="font-medium text-green-600">{{ getPassengerBaggage(passenger.type) }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </TabPanel>

                    <!-- Tab 3: Flight Details -->
                    <TabPanel value="2">
                        <div class="space-y-4">
                            <!-- Flight Info -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 p-4 bg-gray-50 rounded-lg">
                                <div>
                                    <p class="text-xs text-gray-500 uppercase mb-1 font-medium">Airline</p>
                                    <div class="flex items-center gap-2">
                                        <div class="relative w-8 h-8 flex-shrink-0">
                                            <img :src="getAirlineLogo(selectedBooking?.airlineLogo, selectedBooking?._original?.airline_code)"
                                                :alt="selectedBooking?.airline"
                                                class="w-8 h-8 rounded object-contain bg-white border border-gray-100"
                                                @error="handleImageError" />
                                            <div
                                                class="absolute inset-0 w-8 h-8 rounded bg-gray-50 border border-gray-100 items-center justify-center hidden">
                                                <span class="material-icons text-xs text-gray-400">flight</span>
                                            </div>
                                        </div>
                                        <p class="font-semibold text-gray-800">{{ selectedBooking?.airline }} ({{
                                            selectedBooking?._original?.airline_code }})</p>
                                    </div>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase mb-1 font-medium">Flight Number</p>
                                    <p class="font-semibold text-gray-800">{{ selectedBooking?._original?.flight_code
                                        }}{{
                                            selectedBooking?._original?.flight_number }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase mb-1 font-medium">Passengers</p>
                                    <p class="font-semibold text-gray-800">{{ passengerTypeSummary }}</p>
                                </div>
                            </div>

                            <!-- Journey Details -->
                            <div class="border border-gray-200 rounded-lg p-4">
                                <h3 class="font-bold text-lg mb-4 flex items-center gap-2 text-gray-800">
                                    <span class="material-icons text-main">flight_takeoff</span>
                                    Journey Details
                                </h3>

                                <!-- Departure -->
                                <div class="mb-4 pb-4 border-b border-gray-200">
                                    <div class="flex items-start gap-3">
                                        <div
                                            class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                                            <span class="material-icons text-main">flight_takeoff</span>
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-xs text-gray-500 uppercase mb-1 font-medium">Departure</p>
                                            <p class="font-bold text-lg text-gray-800">{{ selectedBooking?.departFrom }}
                                            </p>
                                            <div class="flex flex-wrap gap-4 mt-2 text-sm text-gray-600">
                                                <span class="flex items-center gap-1">
                                                    <span class="material-icons text-xs">calendar_today</span>
                                                    {{ selectedBooking?.departureDate }}
                                                </span>
                                                <span class="flex items-center gap-1">
                                                    <span class="material-icons text-xs">schedule</span>
                                                    {{ selectedBooking?.departureTime }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Arrival -->
                                <div>
                                    <div class="flex items-start gap-3">
                                        <div
                                            class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                                            <span class="material-icons text-main">flight_land</span>
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-xs text-gray-500 uppercase mb-1 font-medium">Arrival</p>
                                            <p class="font-bold text-lg text-gray-800">{{ selectedBooking?.arriveTo }}
                                            </p>
                                            <div class="flex flex-wrap gap-4 mt-2 text-sm text-gray-600">
                                                <span class="flex items-center gap-1">
                                                    <span class="material-icons text-xs">calendar_today</span>
                                                    {{ selectedBooking?.arrivalDate }}
                                                </span>
                                                <span class="flex items-center gap-1">
                                                    <span class="material-icons text-xs">schedule</span>
                                                    {{ selectedBooking?.arrivalTime }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Baggage & Rules -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <!-- Baggage -->
                                <div class="border border-blue-200 rounded-lg p-4">
                                    <h4 class="font-semibold mb-3 flex items-center gap-2 text-gray-800">
                                        <span class="material-icons text-sm text-main">luggage</span>
                                        Baggage Information
                                    </h4>
                                    <div v-if="baggageInfo.parsedRules?.baggage && baggageInfo.parsedRules.baggage.length > 0"
                                        class="space-y-2 text-sm">
                                        <div v-for="(bag, bIdx) in baggageInfo.parsedRules.baggage" :key="bIdx"
                                            class="flex justify-between">
                                            <span class="text-gray-600 font-medium">{{ bag.segment }}:</span>
                                            <span class="font-semibold text-gray-800">{{ bag.allowance }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600 font-medium">Carry on baggage:</span>
                                            <span class="font-semibold text-gray-800">7 KG</span>
                                        </div>
                                    </div>
                                    <div v-else class="space-y-2 text-sm">
                                        <div class="flex justify-between">
                                            <span class="text-gray-600 font-medium">Checked:</span>
                                            <span class="font-semibold text-gray-800">{{ baggageInfo.checked }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600 font-medium">Carry-On:</span>
                                            <span class="font-semibold text-gray-800">{{ baggageInfo.carryOn }}</span>
                                        </div>
                                        <div v-if="baggageInfo.cabinStatus" class="flex justify-between">
                                            <span class="text-gray-600 font-medium">Status:</span>
                                            <span class="font-semibold text-gray-800">{{ baggageInfo.cabinStatus
                                                }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Fare Rules -->
                                <!-- <div v-if="fareRules.parsedRules?.fareRules || (fareRules.changeFee !== '-' || fareRules.cancelFee !== '-')"
                                    class="border border-amber-200 rounded-lg p-4 ">
                                    <h4 class="font-semibold mb-3 flex items-center gap-2 text-gray-800">
                                        <span class="material-icons text-sm text-main">policy</span>
                                        Fare Rules
                                    </h4>
                                    <div v-if="fareRules.parsedRules?.fareRules" class="space-y-2 text-sm">
                                        <div class="flex justify-between">
                                            <span class="text-gray-600 font-medium">Refund:</span>
                                            <span class="font-semibold text-gray-800">{{
                                                fareRules.parsedRules.fareRules.refund
                                                || 'N/A' }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600 font-medium">Change:</span>
                                            <span class="font-semibold text-gray-800">{{
                                                fareRules.parsedRules.fareRules.change
                                                || 'N/A' }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600 font-medium">Cancel:</span>
                                            <span class="font-semibold text-gray-800">{{
                                                fareRules.parsedRules.fareRules.cancellation || 'N/A' }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600 font-medium">No-show:</span>
                                            <span class="font-semibold text-gray-800">{{
                                                fareRules.parsedRules.fareRules.noShow
                                                || 'N/A' }}</span>
                                        </div>
                                    </div>
                                    <div v-else class="space-y-2 text-sm">
                                        <div class="flex justify-between">
                                            <span class="text-gray-600 font-medium">Change Fee:</span>
                                            <span class="font-semibold text-gray-800">{{ fareRules.changeFee }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600 font-medium">Cancel Fee:</span>
                                            <span class="font-semibold text-gray-800">{{ fareRules.cancelFee }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600 font-medium">Services:</span>
                                            <span class="font-semibold text-gray-800">{{ fareRules.services }}</span>
                                        </div>
                                    </div>
                                </div> -->

                                <div v-if="fareRules.parsedRules?.fareRules"
                                    class="space-y-4 bg-white text-sm border border-amber-200 rounded-lg p-4 ">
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
                                                formatRefundText(fareRules.parsedRules.fareRules.cancellation) || 'N/A'
                                            }}</span>
                                        </li>
                                        <li class="flex items-start gap-3">
                                            <span
                                                class="material-icons text-gray-600 text-[14px] mt-0.5">edit_calendar</span>
                                            <span class="font-medium min-w-[80px]">Change:</span>
                                            <span class="text-gray-600 flex-1 leading-snug">{{
                                                formatRefundText(fareRules.parsedRules.fareRules.change) || 'N/A'
                                            }}</span>
                                        </li>
                                        <li class="flex items-start gap-3">
                                            <span
                                                class="material-icons text-gray-600 text-[14px] mt-0.5">person_off</span>
                                            <span class="font-medium min-w-[80px]">No-show:</span>
                                            <span class="text-gray-600 flex-1 leading-snug">{{
                                                formatRefundText(fareRules.parsedRules.fareRules.noShow) || 'N/A'
                                            }}</span>
                                        </li>

                                        <!-- <li v-if="fareRules.parsedRules.fareRules.stopovers && fareRules.parsedRules.fareRules.stopovers !== 'Not specified'"
                                            class="flex items-start gap-3">
                                            <span
                                                class="material-icons text-gray-600 text-[14px] mt-0.5">transfer_within_a_station</span>
                                            <span class="font-medium min-w-[80px]">Stopovers:</span>
                                            <span class="text-gray-600 flex-1 leading-snug">{{
                                                fareRules.parsedRules.fareRules.stopovers }}</span>
                                        </li> -->

                                        <li v-if="fareRules.parsedRules.fareRules.maxStay && fareRules.parsedRules.fareRules.maxStay !== 'Not specified'"
                                            class="flex items-start gap-3">
                                            <span
                                                class="material-icons text-gray-600 text-[14px] mt-0.5">schedule</span>
                                            <span class="font-medium min-w-[80px]">Max Stay:</span>
                                            <span class="text-gray-600 flex-1 leading-snug">{{
                                                fareRules.parsedRules.fareRules.maxStay }}</span>
                                        </li>

                                        <li v-if="fareRules.parsedRules.fareRules.travelRestrictions && fareRules.parsedRules.fareRules.travelRestrictions !== 'Not specified'"
                                            class="flex items-start gap-3">
                                            <span
                                                class="material-icons text-gray-600 text-[14px] mt-0.5">flight_takeoff</span>
                                            <span class="font-medium min-w-[80px]">Travel Rest.:</span>
                                            <span class="text-gray-600 flex-1 leading-snug text-xs">{{
                                                fareRules.parsedRules.fareRules.travelRestrictions }}</span>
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
                            </div>
                        </div>
                    </TabPanel>

                    <!-- Tab 4: Amadeus Live Data -->
                    <TabPanel value="3">
                        <div class="space-y-4">
                            <!-- Loading State -->
                            <div v-if="pnrLoading" class="flex flex-col items-center justify-center py-12">
                                <span class="material-icons text-5xl text-purple-500 animate-spin">sync</span>
                                <p class="mt-3 text-gray-500 font-medium">Retrieving PNR data from Amadeus...</p>
                            </div>

                            <!-- No Data State -->
                            <div v-else-if="!pnrData" class="text-center py-12">
                                <span class="material-icons text-5xl text-gray-300">cloud_off</span>
                                <p class="mt-3 text-gray-500">No Amadeus data loaded yet.</p>
                                <p class="text-sm text-gray-400 mt-1">Click the <strong>sync</strong> button on a
                                    booking to retrieve live PNR data.</p>
                            </div>

                            <!-- PNR Data Display -->
                            <template v-else>
                                <!-- PNR Header -->
                                <div class="bg-purple-50 rounded-lg p-4 border border-purple-200">
                                    <div class="flex items-center gap-2 mb-3">
                                        <span class="material-icons text-purple-600">confirmation_number</span>
                                        <h3 class="font-bold text-lg text-purple-800">PNR: {{
                                            pnrData.controlNumber || selectedBooking?.bookingId }}</h3>
                                        <Tag severity="success" value="Live" />
                                    </div>
                                    <div v-if="pnrData.officeId" class="text-sm text-gray-600">
                                        <span class="font-medium">Office:</span> {{ pnrData.officeId }}
                                    </div>
                                </div>

                                <!-- Flight Segments -->
                                <div v-if="pnrData.segments?.length > 0" class="border rounded-lg p-4">
                                    <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                                        <span class="material-icons text-main">connecting_airports</span>
                                        Flight Segments ({{ pnrData.segments.length }})
                                    </h3>

                                    <div v-for="(segment, index) in pnrData.segments" :key="index"
                                        class="border rounded-lg p-4 mb-3 bg-gray-50 last:mb-0">
                                        <div class="flex items-center gap-2 mb-3 pb-2 border-b">
                                            <div class="w-7 h-7 bg-main rounded-full flex items-center justify-center">
                                                <span class="text-white font-bold text-xs">{{ index + 1 }}</span>
                                            </div>
                                            <span class="font-semibold text-gray-800">
                                                {{ segment.airline }}{{ segment.flightNumber }}
                                            </span>
                                            <span class="text-xs px-2 py-0.5 border rounded-full"
                                                :class="['HK', 'RR', 'KK'].includes(segment.status) ? 'border-green-500 text-green-700 bg-green-50' : 'border-gray-400 text-gray-600'">
                                                {{ segment.statusText }}
                                            </span>
                                            <span v-if="segment.bookingClass"
                                                class="text-xs px-2 py-0.5 border border-blue-400 text-blue-700 bg-blue-50 rounded-full">
                                                Class: {{ segment.bookingClass }}
                                            </span>
                                            <span v-if="segment.seats" class="text-xs text-gray-500">{{
                                                segment.seats }} seat(s)</span>
                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <!-- Departure -->
                                            <div class="flex items-start gap-3">
                                                <div
                                                    class="w-9 h-9 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                                                    <span
                                                        class="material-icons text-sm text-green-700">flight_takeoff</span>
                                                </div>
                                                <div>
                                                    <p class="text-xs text-gray-500 uppercase font-medium">Departure</p>
                                                    <p class="font-bold text-gray-800">{{ segment.origin }}</p>
                                                    <p class="text-sm text-gray-600">{{ segment.depDate }} <span
                                                            v-if="segment.depTime">at {{ segment.depTime }}</span></p>
                                                </div>
                                            </div>
                                            <!-- Arrival -->
                                            <div class="flex items-start gap-3">
                                                <div
                                                    class="w-9 h-9 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                                                    <span
                                                        class="material-icons text-sm text-blue-700">flight_land</span>
                                                </div>
                                                <div>
                                                    <p class="text-xs text-gray-500 uppercase font-medium">Arrival</p>
                                                    <p class="font-bold text-gray-800">{{ segment.destination }}</p>
                                                    <p class="text-sm text-gray-600">{{ segment.arrDate }} <span
                                                            v-if="segment.arrTime">at {{ segment.arrTime }}</span></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Passengers from PNR -->
                                <div v-if="pnrData.passengers?.length > 0" class="border rounded-lg p-4">
                                    <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                                        <span class="material-icons text-main">group</span>
                                        Passengers ({{ pnrData.passengers.length }})
                                    </h3>

                                    <div v-for="(pax, index) in pnrData.passengers" :key="index"
                                        class="border rounded-lg p-4 mb-3 last:mb-0 bg-gray-50">
                                        <!-- Passenger Header -->
                                        <div class="flex items-center gap-2 mb-3 pb-2 border-b">
                                            <div class="w-7 h-7 bg-main rounded-full flex items-center justify-center">
                                                <span class="text-white font-bold text-xs">{{ index + 1 }}</span>
                                            </div>
                                            <span class="font-semibold text-gray-800 text-base">{{ pax.surname }} / {{
                                                pax.firstName }}</span>
                                            <span class="text-xs px-2 py-0.5 rounded-full font-medium" :class="{
                                                'bg-blue-100 text-blue-800 border border-blue-300': pax.typeName === 'Adult',
                                                'bg-orange-100 text-orange-800 border border-orange-300': pax.typeName === 'Child',
                                                'bg-pink-100 text-pink-800 border border-pink-300': pax.typeName === 'Infant',
                                                'bg-gray-100 text-gray-800 border border-gray-300': !['Adult', 'Child', 'Infant'].includes(pax.typeName)
                                            }">
                                                {{ pax.typeName || pax.type || 'Adult' }}
                                                <span v-if="pax.type && pax.typeName !== pax.type"
                                                    class="text-[10px] opacity-70">({{ pax.type }})</span>
                                            </span>
                                        </div>

                                        <!-- Passenger Details Grid -->
                                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-sm">
                                            <div v-if="pax.gender">
                                                <span class="text-xs text-gray-400 uppercase block">Gender</span>
                                                <p class="font-medium text-gray-700">{{ pax.gender }}</p>
                                            </div>
                                            <div v-if="pax.dateOfBirth">
                                                <span class="text-xs text-gray-400 uppercase block">Date of Birth</span>
                                                <p class="font-medium text-gray-700">{{ pax.dateOfBirth }}</p>
                                            </div>
                                            <div v-if="pax.nationality">
                                                <span class="text-xs text-gray-400 uppercase block">Nationality</span>
                                                <p class="font-medium text-gray-700">{{ pax.nationality }}</p>
                                            </div>
                                            <div v-if="pax.passportNumber">
                                                <span class="text-xs text-gray-400 uppercase block">Passport No.</span>
                                                <p class="font-medium text-gray-700">{{ pax.passportNumber }}</p>
                                            </div>
                                            <div v-if="pax.passportExpiry">
                                                <span class="text-xs text-gray-400 uppercase block">Passport
                                                    Expiry</span>
                                                <p class="font-medium text-gray-700">{{ pax.passportExpiry }}</p>
                                            </div>
                                            <div v-if="pax.passportCountry">
                                                <span class="text-xs text-gray-400 uppercase block">Passport
                                                    Country</span>
                                                <p class="font-medium text-gray-700">{{ pax.passportCountry }}</p>
                                            </div>
                                        </div>
                                        <div v-if="!pax.gender && !pax.dateOfBirth && !pax.nationality && !pax.passportNumber"
                                            class="text-xs text-gray-400 italic">
                                            No additional details available from PNR
                                        </div>
                                    </div>
                                </div>

                                <!-- Contact Info -->
                                <div v-if="pnrData.contacts?.length > 0" class="border rounded-lg p-4">
                                    <h3 class="font-bold text-lg mb-3 flex items-center gap-2">
                                        <span class="material-icons text-main">contact_mail</span>
                                        Contact Information
                                    </h3>
                                    <div class="space-y-2 text-sm">
                                        <div v-for="(contact, index) in pnrData.contacts" :key="index"
                                            class="flex items-center gap-2">
                                            <span class="material-icons text-sm text-gray-400">
                                                {{ contact.type === 'email' ? 'email' : (contact.type === 'phone' ?
                                                    'phone' : 'info') }}
                                            </span>
                                            <span class="text-gray-700">{{ contact.value }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Ticket Time Limit -->
                                <div v-if="pnrData.ticketTimeLimit"
                                    class="bg-amber-50 border border-amber-200 rounded-lg p-4">
                                    <div class="flex items-center gap-2">
                                        <span class="material-icons text-amber-600">timer</span>
                                        <span class="font-semibold text-amber-800">Ticket Time Limit:</span>
                                        <span class="text-amber-700">{{ pnrData.ticketTimeLimit }}</span>
                                    </div>
                                </div>

                                <!-- Fare Price Data (Per Passenger Breakdown) -->
                                <div v-if="farePriceData?.fares?.length > 0" class="border rounded-lg p-4">
                                    <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                                        <span class="material-icons text-main">payments</span>
                                        Fare Pricing — Per Passenger Breakdown
                                    </h3>

                                    <div class="overflow-x-auto">
                                        <table class="w-full text-sm border rounded">
                                            <thead class="bg-gray-100">
                                                <tr>
                                                    <th class="px-3 py-2 text-left">#</th>
                                                    <th class="px-3 py-2 text-left">Pax Type</th>
                                                    <th class="px-3 py-2 text-left">Pax Ref</th>
                                                    <th class="px-3 py-2 text-right">Base Fare</th>
                                                    <th class="px-3 py-2 text-right">Tax</th>
                                                    <th class="px-3 py-2 text-right">Total Fare</th>
                                                    <th class="px-3 py-2 text-left">Currency</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(fare, index) in farePriceData.fares" :key="index"
                                                    class="border-t hover:bg-gray-50">
                                                    <td class="px-3 py-2 text-gray-400">{{ index + 1 }}</td>
                                                    <td class="px-3 py-2">
                                                        <span class="font-medium">{{ fare.paxTypeName }}</span>
                                                        <span v-if="fare.paxType" class="text-xs text-gray-400 ml-1">({{
                                                            fare.paxType }})</span>
                                                    </td>
                                                    <td class="px-3 py-2 text-gray-500">{{ fare.paxRef || '-' }}</td>
                                                    <td class="px-3 py-2 text-right font-mono">{{
                                                        formatCurrency(fare.baseFare) }}</td>
                                                    <td class="px-3 py-2 text-right font-mono text-red-600">{{
                                                        formatCurrency(fare.totalTax) }}</td>
                                                    <td class="px-3 py-2 text-right font-mono font-semibold">{{
                                                        formatCurrency(fare.totalFare) }}</td>
                                                    <td class="px-3 py-2 text-gray-500">{{ fare.currency }}</td>
                                                </tr>
                                            </tbody>
                                            <tfoot class="bg-gray-50 border-t-2 border-gray-300">
                                                <tr>
                                                    <td colspan="3" class="px-3 py-3 font-bold text-base">Grand Total
                                                    </td>
                                                    <td class="px-3 py-3 text-right font-mono font-bold text-base">
                                                        {{formatCurrency(farePriceData.fares.reduce((sum, f) => sum +
                                                            f.baseFare, 0))}}
                                                    </td>
                                                    <td
                                                        class="px-3 py-3 text-right font-mono font-bold text-base text-red-600">
                                                        {{formatCurrency(farePriceData.fares.reduce((sum, f) => sum +
                                                            f.totalTax, 0))}}
                                                    </td>
                                                    <td
                                                        class="px-3 py-3 text-right font-mono font-bold text-xl text-main">
                                                        {{ formatCurrency(farePriceData.grandTotal) }}
                                                    </td>
                                                    <td class="px-3 py-3 font-bold text-gray-700">{{
                                                        farePriceData.currency }}</td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>

                                <!-- Raw Data Toggle -->
                                <div class="border rounded-lg p-4">
                                    <button @click="showRawJson = !showRawJson"
                                        class="flex items-center gap-2 text-sm text-gray-500 hover:text-gray-700 transition-colors">
                                        <span class="material-icons text-sm">{{ showRawJson ? 'expand_less' :
                                            'expand_more' }}</span>
                                        {{ showRawJson ? 'Hide' : 'Show' }} Raw JSON Response
                                    </button>
                                    <div v-if="showRawJson" class="mt-3 space-y-3">
                                        <div v-if="pnrData?.rawPnr">
                                            <p class="text-xs text-gray-500 uppercase font-semibold mb-1">PNR Retrieve
                                                Response</p>
                                            <pre
                                                class="bg-gray-900 text-green-400 text-xs p-3 rounded-lg overflow-x-auto max-h-64 overflow-y-auto">{{ JSON.stringify(pnrData.rawPnr, null, 2) }}</pre>
                                        </div>
                                        <div v-if="pnrData?.rawFare">
                                            <p class="text-xs text-gray-500 uppercase font-semibold mb-1">Fare Price
                                                Response</p>
                                            <pre
                                                class="bg-gray-900 text-green-400 text-xs p-3 rounded-lg overflow-x-auto max-h-64 overflow-y-auto">{{ JSON.stringify(pnrData.rawFare, null, 2) }}</pre>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </TabPanel>
                </TabPanels>
            </Tabs>

            <!-- Dialog Footer -->
            <template #footer>
                <div class="flex flex-col sm:flex-row justify-end gap-2">
                    <OutlineButton @click="showDialog = false" class="px-4 py-2 text-gray-700 border-gray-300">
                        Close
                    </OutlineButton>
                    <OutlineButton class="px-4 py-2 ">
                        Cancel Booking
                    </OutlineButton>
                    <PrimaryButton v-if="selectedBooking?.bookingStatus?.toUpperCase() !== 'TICKETED'"
                        @click="processToPayment" class="px-4 py-2 text-white" :loading="processing">
                        Process Payment
                    </PrimaryButton>
                </div>
            </template>
        </Dialog>

    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router, } from '@inertiajs/vue3';
import axios from 'axios';
import { useToast } from 'primevue/usetoast';
import { ref, computed, onMounted, watch } from 'vue';
import TextInput from '@/Components/TextInput.vue';
import OutlineButton from '@/Components/OutlineButton.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import Select from 'primevue/select';
import DatePicker from 'primevue/datepicker';
import Tag from 'primevue/tag';
import Dialog from 'primevue/dialog';
import Tabs from 'primevue/tabs';
import TabList from 'primevue/tablist';
import Tab from 'primevue/tab';
import TabPanels from 'primevue/tabpanels';
import TabPanel from 'primevue/tabpanel';
import ConfirmDialog from 'primevue/confirmdialog';
import Toast from 'primevue/toast';
import { useConfirm } from "primevue/useconfirm";
import Paginator from "primevue/paginator";

// Define props to receive data from Laravel
const props = defineProps({
    bookings: {
        type: Object,
        required: true
    },
    filters: Object,
    bookingStatusOptions: Array,
    paymentStatusOptions: Array
});

// const bookingsDataTest = ref([]);
const showDialog = ref(false);
const selectedBooking = ref(null);
const processing = ref(false);
const pnrLoading = ref(false);
const pnrData = ref(null);
const farePriceData = ref(null);
const showRawJson = ref(false);
const activeTab = ref('0');
const toast = useToast();
const confirm = useConfirm();

// onMounted(() => {
//     // Logic moved to computed property 'filteredBookings' to support reactivity with server-side pagination
// });

// Airline Logo Helpers
const getAirlineLogo = (dbLogo, airlineCode) => {
    if (dbLogo && dbLogo.trim() !== '') return dbLogo;
    return `https://images.kiwi.com/airlines/64/${airlineCode}.png`;
}

const handleImageError = (event) => {
    event.target.style.display = 'none';
    event.target.nextElementSibling.style.display = 'flex';
}

// --- Dropdown options
const bookingStatus = [
    { id: 'NEW', name: 'New Booking / Initiated' },
    { id: 'ON_HOLD', name: 'Pending Confirmation' },
    { id: 'CONFIRMED', name: 'Confirmed / Booked' },
    { id: 'TICKETED', name: 'Ticket Issued' },
    { id: 'PARTIALLY_TICKETED', name: 'Partially Ticketed' },
    { id: 'CANCELLED', name: 'Cancelled' },
    { id: 'REFUNDED', name: 'Refunded' },
    { id: 'NO_SHOW', name: 'No Show' },
    { id: 'CHECKED_IN', name: 'Checked-In' },
    { id: 'BOARDING', name: 'Boarding' },
    { id: 'COMPLETED', name: 'Completed / Flown' },
    { id: 'FAILED', name: 'Failed' },
    { id: 'EXPIRED', name: 'Expired' },
    { id: 'pending', name: 'Pending' },
];

const paymentStatus = [
    { id: 'UNPAID', name: 'Not Paid' },
    { id: 'PENDING', name: 'Payment Pending' },
    { id: 'PROCESSING', name: 'Processing Payment' },
    { id: 'PAID', name: 'Paid / Successful' },
    { id: 'PARTIALLY_PAID', name: 'Partially Paid' },
    { id: 'FAILED', name: 'Payment Failed' },
    { id: 'DECLINED', name: 'Declined by Bank' },
    { id: 'REFUNDED', name: 'Refunded' },
    { id: 'CHARGEBACK', name: 'Chargeback' },
    { id: 'EXPIRED', name: 'Expired' },
    { id: 'CANCELLED', name: 'Cancelled Payment' },
    { id: 'unpaid', name: 'Unpaid' },
];

import _ from 'lodash';

// --- Filters definition
const filters = ref({
    bookingId: props.filters?.bookingId || '',
    bookingStatus: props.bookingStatusOptions?.find(opt => opt === props.filters?.bookingStatus) || null,
    paymentStatus: props.paymentStatusOptions?.find(opt => opt === props.filters?.paymentStatus) || null,
    bookingDateRange: props.filters?.bookingDateRange ? props.filters.bookingDateRange.split(',') : null,
});

// Watch inputs for debounced search
watch(() => filters.value.bookingId, _.debounce(() => {
    onSearch();
}, 500));

watch(() => [filters.value.bookingStatus, filters.value.paymentStatus, filters.value.bookingDateRange], () => {
    onSearch();
}, { deep: true });

const onPageChange = (event) => {
    const page = event.page + 1;
    const perPage = event.rows;
    router.visit(route('booking.list'), {
        data: {
            ...filters.value,
            page: page,
            per_page: perPage
        },
        preserveState: true,
        preserveScroll: true,
        only: ['bookings']
    });
};

// --- Computed filtered bookings (Directly mapping props.data)
const filteredBookings = computed(() => {
    if (!props.bookings || !props.bookings.data) return [];

    return props.bookings.data.map((element) => ({
        bookingId: element.pnr,
        bookingDate: element.booking_date
            ? new Date(element.booking_date).toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'short',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            })
            : new Date().toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'short',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            }),
        bookingDateRaw: element.booking_date ? new Date(element.booking_date) : new Date(),
        module: element.module || "Amadeus",
        subAgent: element.subagent_name || "Unknown Agent",
        airline: element.airline || "N/A",
        airlineLogo: element.airline_logo,
        paxName: element.name,
        bookingStatus: element.booking_status || "pending",
        paymentStatus: element.payment_status || "unpaid",
        cost: element.total_cost || 0,
        totalAmount: element.total_amount || 0,
        departureDate: element.depart_date ? new Date(element.depart_date).toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        }) : null,
        arrivalDate: element.arrival_date ? new Date(element.arrival_date).toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        }) : null,
        departureTime: formatTime(element.depart_time),
        arrivalTime: formatTime(element.arrival_time),
        departFrom: element.depart_airport_name + " (" + element.depart_airport_code + ")",
        arriveTo: element.arrival_airport_name + " (" + element.arrival_airport_code + ")",
        _original: element
    }));
});

// Computed properties for dialog
const passengers = computed(() => {
    if (!selectedBooking.value) return [];

    const booking = selectedBooking.value;

    if (booking._original?.passengers && Array.isArray(booking._original.passengers)) {
        return booking._original.passengers.map(p => ({
            ...p,
            type: p.type || p.passenger_type || p.paxType || p.pax_type || 'Adult'
        }));
    }

    if (booking._original?.raw?.passengers && Array.isArray(booking._original.raw.passengers)) {
        return booking._original.raw.passengers.map(p => ({
            ...p,
            type: p.type || p.passenger_type || p.paxType || p.pax_type || 'Adult'
        }));
    }

    if (booking._original?.booking_passengers && Array.isArray(booking._original.booking_passengers)) {
        return booking._original.booking_passengers.map(bp => ({
            ...(bp.passenger || {}),
            type: bp.passenger_type || bp.type || (bp.passenger ? (bp.passenger.type || bp.passenger.passenger_type) : null) || 'Adult'
        }));
    }

    if (booking._original?.raw?.passenger_details) {
        const pd = booking._original.raw.passenger_details;
        return [{
            title: pd.title || '',
            firstName: pd.firstName || pd.first_name || '',
            surname: pd.surname || pd.last_name || '',
            gender: pd.gender || '',
            dob: pd.dob || pd.date_of_birth || '',
            nationality: pd.nationality || '',
            passportNumber: pd.passportNumber || pd.passport_number || '',
            passportExpiry: pd.passportExpiry || pd.passport_expiry || '',
            email: booking._original?.email || '',
            phone: booking._original?.phone || '',
            countryCode: '',
            type: 'Adult'
        }];
    }

    if (booking._original?.name || booking.paxName) {
        const nameParts = (booking._original?.name || booking.paxName || '').split(' ');
        return [{
            title: '',
            firstName: nameParts[0] || '',
            surname: nameParts.slice(1).join(' ') || '',
            gender: '',
            dob: booking._original?.date_of_birth || '',
            nationality: '',
            passportNumber: booking._original?.passport_no || '',
            passportExpiry: booking._original?.passport_expiry || '',
            email: booking._original?.email || '',
            phone: booking._original?.phone || '',
            countryCode: '',
            type: 'Adult'
        }];
    }

    return [];
});

const passengerTypeSummary = computed(() => {
    if (!passengers.value || passengers.value.length === 0) return '-';

    const counts = {};
    passengers.value.forEach(p => {
        const type = (p.type || 'Adult').toLowerCase();
        let label = 'Adult';
        if (type.includes('child') || type === 'chd' || type === 'cnn') label = 'Child';
        else if (type.includes('infant') || type === 'inf' || type === 'ins') label = 'Infant';
        counts[label] = (counts[label] || 0) + 1;
    });

    const parts = [];
    if (counts['Adult']) parts.push(`${counts['Adult']} ${counts['Adult'] > 1 ? 'Adults' : 'Adult'}`);
    if (counts['Child']) parts.push(`${counts['Child']} ${counts['Child'] > 1 ? 'Children' : 'Child'}`);
    if (counts['Infant']) parts.push(`${counts['Infant']} ${counts['Infant'] > 1 ? 'Infants' : 'Infant'}`);

    return parts.join(', ') || '-';
});

const baggageInfo = computed(() => {
    if (!selectedBooking.value) return { checked: '-', carryOn: '-', cabinStatus: '' };

    const orig = selectedBooking.value._original || {};

    return {
        parsedRules: orig.fare_rules?.parsedRules,
        checked: orig.baggage_size || orig.baggage?.checked || '-',
        carryOn: orig.carry_on_baggage || orig.baggage?.carry_on || '-',
        cabinStatus: orig.cabin_baggage_status || ''
    };
});

const fareRules = computed(() => {
    if (!selectedBooking.value) return { changeFee: '-', cancelFee: '-', services: '-' };

    const orig = selectedBooking.value._original || {};
    const rules = orig.fare_rules || orig.raw?.fare_rules || {};

    return {
        parsedRules: rules.parsedRules,
        changeFee: rules.change_fee || rules.changeFee || '-',
        cancelFee: rules.cancel_fee || rules.cancelFee || '-',
        services: rules.services || '-'
    };
});

const priceBreakdown = computed(() => {
    if (!selectedBooking.value) return [];

    let rawData = [];
    if (selectedBooking.value._original?.price_breakdown && Array.isArray(selectedBooking.value._original.price_breakdown)) {
        rawData = selectedBooking.value._original.price_breakdown;
    } else if (selectedBooking.value._original?.raw?.price_breakdown) {
        rawData = selectedBooking.value._original.raw.price_breakdown;
    }

    if (!rawData || rawData.length === 0) return [];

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

// --- Helper functions for Tag severity
function getBookingStatusSeverity(status) {
    const statusMap = {
        'CONFIRMED': 'success',
        'TICKETED': 'success',
        'COMPLETED': 'success',
        'ON_HOLD': 'warn',
        'PENDING': 'warn',
        'pending': 'warn',
        'CANCELLED': 'danger',
        'FAILED': 'danger',
        'EXPIRED': 'danger',
        'NO_SHOW': 'danger'
    };
    return statusMap[status?.toUpperCase()] || 'info';
}

function getPaymentStatusSeverity(status) {
    const statusMap = {
        'PAID': 'success',
        'PENDING': 'warn',
        'PROCESSING': 'warn',
        'UNPAID': 'warn',
        'unpaid': 'warn',
        'FAILED': 'danger',
        'DECLINED': 'danger',
        'CANCELLED': 'danger'
    };
    return statusMap[status?.toUpperCase()] || 'info';
}

function formatStatus(status) {
    if (!status) return '';
    return status.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
}

function formatDate(dateValue) {
    if (!dateValue) return '-';

    try {
        if (dateValue instanceof Date) {
            return dateValue.toLocaleDateString('en-GB', {
                day: '2-digit',
                month: 'short',
                year: 'numeric'
            });
        }

        const date = new Date(dateValue);
        if (!isNaN(date.getTime())) {
            return date.toLocaleDateString('en-GB', {
                day: '2-digit',
                month: 'short',
                year: 'numeric'
            });
        }

        return dateValue;
    } catch (e) {
        return dateValue || '-';
    }
}

function formatTime(time) {
    if (!time) return '';
    const [hourString, minute] = time.split(':');
    const hour = parseInt(hourString, 10);
    const ampm = hour >= 12 ? 'PM' : 'AM';
    const formattedHour = hour % 12 || 12;
    return `${formattedHour}:${minute} ${ampm}`;
}

function formatCurrency(value) {
    return value.toLocaleString('en-LK', { minimumFractionDigits: 0 });
}

function getPassengerBaggage(type) {
    if (!type || !selectedBooking.value) return null;

    const baggage = selectedBooking.value._original?.baggage_details || selectedBooking.value._original?.baggage;

    if (!baggage || typeof baggage === 'string') return null;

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

// --- Action Handlers
function onView(bookingData) {
    selectedBooking.value = bookingData;
    activeTab.value = '0';
    showDialog.value = true;
}

function onDelete(bookingData) {
    console.log("Delete triggered for:", bookingData.bookingId);
    confirm.require({
        message: 'Are you sure you want to delete this booking?',
        header: 'Confirmation',
        icon: 'pi pi-exclamation-triangle',
        accept: () => {
            // let storedBookings = JSON.parse(localStorage.getItem("myBookingsTemp") || "[]");
            // storedBookings = storedBookings.filter(b => b.bookingId !== bookingData.bookingId);
            // localStorage.setItem("myBookingsTemp", JSON.stringify(storedBookings));

            // router.visit(route('booking.list'));
            router.delete(route('flight.booking.delete', bookingData.bookingId), {
                onSuccess: () => {
                    // Start/End global spinner or toast if needed (Inertia handles page reload)
                    // The page will reload and the list will update automatically
                    router.visit(route('booking.list'));
                },
                onError: (errors) => {
                    console.error("Delete failed:", errors);
                    // potentially show a toast here
                }
            });
        },
        reject: () => {
            // Optional: Handle rejection
        }
    });
}

function onDownload(booking) {
    console.log("Downloading booking:", booking.bookingId);
}

async function onRetrievePNR(booking) {
    selectedBooking.value = booking;
    pnrLoading.value = true;
    pnrData.value = null;
    farePriceData.value = null;
    showRawJson.value = false;
    activeTab.value = '3';
    showDialog.value = true;

    const pnrNumber = booking.bookingId;

    try {
        const response = await axios.post('/api/flights/pnr_details', { pnrNumber });
        pnrData.value = response.data;
        farePriceData.value = response.data?.fareBreakdown || null;

        // Show any backend errors as toasts
        if (response.data?.errors?.length) {
            response.data.errors.forEach(err => {
                toast.add({ severity: 'warn', summary: 'API Warning', detail: err, life: 5000 });
            });
        }
    } catch (err) {
        console.error('PNR Details error:', err);
        toast.add({ severity: 'error', summary: 'Error', detail: err?.response?.data?.error || 'Failed to retrieve PNR data', life: 5000 });
    } finally {
        pnrLoading.value = false;
    }
}

function onSearch() {
    router.visit(route('booking.list'), {
        data: {
            ...filters.value,
            page: 1, // Reset to page 1 on search
        },
        preserveState: true,
        preserveScroll: true,
        only: ['bookings']
    });
}

function onReset() {
    filters.value = {
        bookingId: '',
        bookingStatus: null,
        paymentStatus: null,
        bookingDateRange: null,
    };
    onSearch();
}

const processToPayment = () => {

    processing.value = true;

    router.get("/bookings/process/payment/" + selectedBooking.value._original.id, {}, {
        onFinish: () => {
            processing.value = false;
            showDialog.value = false;
        }
    });


};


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
