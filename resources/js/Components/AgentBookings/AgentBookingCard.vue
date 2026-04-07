<template>
    <div class="bg-gray-100 sm:rounded-lg shadow-md p-4 mb-4">
        <!-- Desktop layout - Single line with buttons at bottom right -->
        <div class="hidden md:block">
            <div class="flex items-center justify-between w-full gap-4 pb-2">
                <!-- Booking fields in one line -->
                <div class="flex flex-col text-center whitespace-nowrap">
                    <h4 class="font-medium text-xs">Booking ID</h4>
                    <p class="text-sm text-gray-600">{{ props.booking.bookingId }}</p>
                </div>
                <div class="flex flex-col text-center whitespace-nowrap">
                    <h4 class="font-medium text-xs">Booking Date</h4>
                    <p class="text-sm text-gray-600">{{ props.booking.bookingDate }}</p>
                </div>
                <div class="flex flex-col text-center whitespace-nowrap">
                    <h4 class="font-medium text-xs">Sub Agent</h4>
                    <p class="text-sm text-gray-600">{{ props.booking.subAgent }}</p>
                </div>
                <div class="flex flex-col text-center whitespace-nowrap">
                    <h4 class="font-medium text-xs">Passenger Name</h4>
                    <p class="text-sm text-gray-600">{{ props.booking.paxName }}</p>
                </div>
                <div class="flex flex-col text-center whitespace-nowrap">
                    <h4 class="font-medium text-xs">Airline</h4>
                    <p class="text-sm text-gray-600">{{ props.booking.airline }}</p>
                </div>
                <div class="flex flex-col text-center whitespace-nowrap">
                    <h4 class="font-medium text-xs">Booking Status</h4>
                    <p class="text-sm text-gray-600">{{ props.booking.bookingStatus }}</p>
                </div>
                <div class="flex flex-col text-center whitespace-nowrap">
                    <h4 class="font-medium text-xs">Payment Status</h4>
                    <p class="text-sm text-gray-600">{{ props.booking.paymentStatus }}</p>
                </div>
                <div class="flex flex-col text-center whitespace-nowrap">
                    <h4 class="font-medium text-xs">Total Amount</h4>
                    <p class="text-sm text-gray-600">LKR {{ props.booking.totalAmount }}</p>
                </div>
            </div>

            <!-- Action buttons at bottom right -->
            <div class="flex justify-end gap-2 mt-3">
                <OutlineButton class="px-4 py-2 bg-blue-600 rounded text-sm text-main transition"
                    @click="onDelete(props.booking)">
                    X
                </OutlineButton>
                <OutlineButton class="px-4 py-2 bg-blue-600 rounded text-sm text-main transition"
                    @click="onView(props.booking)">
                    View
                </OutlineButton>
                <PrimaryButton class="px-4 py-2 bg-green-600 text-white rounded text-sm transition" @click="onDownload">
                    Download
                </PrimaryButton>
            </div>
        </div>

        <!-- Mobile layout -->
        <div class="block md:hidden">
            <div class="flex flex-row gap-2 mb-2 justify-between">
                <h4 class="font-medium">Booking ID</h4>
                <p class="text-sm text-gray-600">{{ props.booking.bookingId }}</p>
            </div>
            <div class="flex flex-row gap-2 mb-2 justify-between">
                <h4 class="font-medium">Booking Date</h4>
                <p class="text-sm text-gray-600">{{ props.booking.bookingDate }}</p>
            </div>
            <div class="flex flex-row gap-2 mb-2 justify-between">
                <h4 class="font-medium">Sub Agent</h4>
                <p class="text-sm text-gray-600">{{ props.booking.subAgent }}</p>
            </div>
            <div class="flex flex-row gap-2 mb-2 justify-between">
                <h4 class="font-medium">Passenger Name</h4>
                <p class="text-sm text-gray-600">{{ props.booking.paxName }}</p>
            </div>
            <div class="flex flex-row gap-2 mb-2 justify-between">
                <h4 class="font-medium">Airline</h4>
                <p class="text-sm text-gray-600">{{ props.booking.airline }}</p>
            </div>
            <div class="flex flex-row gap-2 mb-2 justify-between">
                <h4 class="font-medium">Booking Status</h4>
                <p class="text-sm text-gray-600">{{ props.booking.bookingStatus }}</p>
            </div>
            <div class="flex flex-row gap-2 mb-2 justify-between">
                <h4 class="font-medium">Payment Status</h4>
                <p class="text-sm text-gray-600">{{ props.booking.paymentStatus }}</p>
            </div>
            <div class="flex flex-row gap-2 mb-2 justify-between">
                <h4 class="font-medium">Total Amount</h4>
                <p class="text-sm text-gray-600">LKR {{ props.booking.totalAmount }}</p>
            </div>

            <!-- Mobile Buttons Row -->
            <div class="flex justify-between gap-2 pt-2 border-t border-main md:border-0">
                <OutlineButton class="px-4 py-2 bg-blue-600 rounded text-sm text-main transition"
                    @click="onDelete(props.booking)">
                    X
                </OutlineButton>
                <OutlineButton class="px-4 py-2 bg-blue-600 rounded text-sm w-1/2 text-main transition"
                    @click="onView(props.booking)">
                    View
                </OutlineButton>
                <PrimaryButton class="px-4 py-2 bg-green-600 text-white rounded text-sm w-1/2 transition"
                    @click="onDownload">
                    Download
                </PrimaryButton>
            </div>
        </div>
    </div>
</template>

<script setup>
import OutlineButton from "@/Components/OutlineButton.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import { router } from '@inertiajs/vue3'

const props = defineProps({
    booking: {
        type: Object,
        required: true,
    },
});

// --- Handlers
function onView(bookingData) {
    router.visit(route('booking.view'), {
        method: 'post',
        data: bookingData,
    });
}

function onDelete(bookingData) {
    let storedBookings = JSON.parse(localStorage.getItem("myBookingsTemp") || "[]");
    storedBookings = storedBookings.filter(b => b.bookingId !== bookingData.bookingId);
    localStorage.setItem("myBookingsTemp", JSON.stringify(storedBookings));

    router.visit(route('booking.list'));
}

function onDownload() {
    console.log("Downloading booking:", props.booking.bookingId);
}
</script>
