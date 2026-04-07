<script setup>
import { inject, ref, computed, watch } from "vue";
import { useDialog } from "primevue/usedialog"



import OutlineButton from '@/Components/OutlineButton.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SeatMap from "@/Pages/Bookings/BookingConfirm/surpport/SeatMap.vue";
import PassengerDetails from "@/Pages/Bookings/BookingConfirm/surpport/PassengerDetails.vue";


const seatData = ref([
    // Example seat row
    [
        { id: "20A", label: "A", status: "available", price: 19.3 },
        { id: "20C", label: "C", status: "unavailable", price: 19.3 },
        { id: "20D", label: "D", status: "available", price: 19.3 },

        // etc...
    ],
    // add more rows...
]);

const passenger = ref({
    name: "RATHIK/SHEROZE"
});


const selectedSeat = ref(null);

const handleSeatSelection = (seat) => {
    selectedSeat.value = seat;
};

const confirmBooking = (seat) => {
    console.log("Confirmed seat:", seat);
    // Send via Inertia to Laravel backend
};

const dialogRef2 = inject('dialogRef');

const dialogRef = useDialog()
const closeModal = () => {
    dialogRef2.value.close()
}

const props = defineProps({

});

const emit = defineEmits(['cancel', 'save']);


</script>
<style scoped>
.booking-page {
    display: flex;
    gap: 20px;
    justify-content: center;
}
</style>


<template>
    <!-- Dialog container -->
    <div class="flex flex-col h-full">
        <!-- Body -->
        <div class="">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-2">
                <div class="flex flex-wrap gap-2 w-full">
                    <span
                        class="inline-flex items-center gap-1 border-[1px] border-main text-main text-xs px-2 py-1 rounded">
                        About Pricing
                        <span class="material-icons text-sm">
                            help
                        </span>
                    </span>
                    <span
                        class="inline-flex items-center gap-1 border-[1px] border-main text-main text-xs px-2 py-1 rounded">
                        Not Available
                    </span>
                    <span
                        class="inline-flex items-center gap-1 border-[1px] border-main text-main text-xs px-2 py-1 rounded">
                        $1.80
                    </span>
                    <span
                        class="inline-flex items-center gap-1 border-[1px] border-main text-main text-xs px-2 py-1 rounded">
                        $19.30
                    </span>
                    <span
                        class="inline-flex items-center gap-1 border-[1px] border-main text-main text-xs px-2 py-1 rounded">
                        $38.60
                    </span>
                </div>
                <div class="flex flex-col">
                    <div class="flex items-center gap-2">
                        <span class="text-sm font-bold text-gray-600">Colombo</span>
                        <span class="material-icons text-gray-400 text-xs">
                            keyboard_double_arrow_right
                        </span>
                        <span class="text-sm font-bold text-gray-600">Singapore</span>
                    </div>
                    <span class="text-sm text-gray-600 mt-1 whitespace-nowrap overflow-hidden text-ellipsis max-w-full">
                        2025-05-27 20:10:00 | UL309
                    </span>
                </div>

            </div>

        </div>

        <div class="booking-page mb-4">
            <!-- Scrollable SeatMap -->
            <div
                style="max-height: 400px; overflow-y: auto; overflow-x: hidden; border: 1px solid #ddd; border-radius: 6px; padding: 8px;">
                <SeatMap :seats="seatData" :selectedSeat="selectedSeat?.id" @seatSelected="handleSeatSelection" />
            </div>

            <!-- Passenger Details -->
            <PassengerDetails :passenger="passenger" :selectedSeat="selectedSeat" @confirm="confirmBooking" />
        </div>

        <!-- Footer -->
        <div class="border-t pt-4 pb-4 filter-footer flex flex-col gap-2">
            <!-- Row 1 -->
            <div class="flex items-center justify-content-end">
                <span class="text-text-color text-sm">*Paid seats cannot be cancelled</span>
            </div>

            <!-- Row 2 -->
            <div class="flex items-center justify-content-end">
                <span class="dark-color pr-4 font-bold">Total: $19.30</span>
                <PrimaryButton type="submit">
                    Confirm <span class="material-icons">check</span>
                </PrimaryButton>
            </div>
        </div>
    </div>
</template>
