<script setup>
import { inject, ref, computed, watch, defineProps, onMounted } from "vue";
import { useDialog } from "primevue/usedialog"

import OutlineButton from '@/Components/OutlineButton.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue';
import airlinesData from '@/data/airlines.json'

import Accordion from 'primevue/accordion';
import AccordionPanel from 'primevue/accordionpanel';
import AccordionHeader from 'primevue/accordionheader';
import AccordionContent from 'primevue/accordioncontent';
import Checkbox from 'primevue/checkbox';
import CheckboxGroup from 'primevue/checkboxgroup';
import Slider from 'primevue/slider';
import Image from 'primevue/image';

const dialogRef = inject('dialogRef');
const payment = ref(null);
const originalPayment = ref(null);

const closeModal = () => {
    dialogRef.value.close()
}

onMounted(() => {
    payment.value = dialogRef.value.data.payment;
    originalPayment.value = dialogRef.value.data.payment;
});

// const payment = props.data.payment;

const emit = defineEmits(['cancel', 'save']);

// Reset
function resetFilter() {
    if (originalPayment.value) {
        payment.value = originalPayment.value;
    }
    emit('cancel');
    closeModal();
};

// Apply
function applyFilter(payment) {
    emit("save", {
        payment: payment
    });
    closeModal();

};

const imageSrc = computed(() => {
    if (!payment.value || !payment.value.slip_path) return null;

    return route('image.payment.slip', {
        filePath: payment.value.slip_path
    });
});

const paymentAmount = computed({
    get() {
        return payment.value?.amount || 0
    },
    set(value) {
        if (payment.value) payment.value.amount = value
    }
})
const paymentAdminNote = computed({
    get() {
        return payment.value?.admin_note || '-'
    },
    set(value) {
        if (payment.value) payment.value.admin_note = value
    }
})
</script>


<template>
    <!-- Dialog container -->
    <div class="flex flex-col h-full">
        <!-- Body -->
        <div class="p-2 flex-1">

            <div class="flex flex-col items-center justify-center space-y-4 pb-4">

                <!-- Payment Slip Image -->
                <Image v-if="imageSrc" :src="imageSrc" preview class="border rounded w-full max-w-xs" />

                <!-- Payment Details Card -->
                <div class="w-full bg-white rounded-lg p-4 space-y-2 text-sm">

                    <!-- Row -->
                    <div class="flex justify-between items-center py-2">
                        <span class="text-gray-600 font-medium">Transaction ID</span>
                        <span class="font-semibold">{{ payment?.id }}</span>
                    </div>

                    <div class="flex justify-between items-center border-b py-2">
                        <span class="text-gray-600 font-medium">Payment Date</span>
                        <span class="font-semibold">{{ payment?.payment_date }}</span>
                    </div>

                    <div class="flex justify-between items-center border-b py-2">
                        <span class="text-gray-600 font-medium">Payment Time</span>
                        <span class="font-semibold">{{ payment?.payment_time }}</span>
                    </div>

                    <div class="flex justify-between items-center border-b py-2">
                        <span class="text-gray-600 font-medium">Payment Type</span>
                        <span class="font-semibold">{{ payment?.type }}</span>
                    </div>

                    <div class="flex justify-between items-center border-b py-2">
                        <span class="text-gray-600 font-medium">Amount</span>
                        <span class="font-semibold ">Rs.
                            <!-- {{ payment?.amount }} -->
                            <!-- <input class="rounded p-1 text-center border focus:ring-0 focus:outline-none "
                                v-model="payment?.amount" /> -->
                            <input class="rounded p-1 text-center border focus:ring-0 focus:outline-none "
                                v-model="paymentAmount" />
                        </span>
                    </div>

                    <div class="flex justify-between items-center border-b py-2">
                        <span class="text-gray-600 font-medium">Status</span>
                        <span class="font-semibold"
                            :class="payment?.status == 'pending' ? 'text-orange-600' : 'text-green-600'">
                            {{ payment?.status }}
                        </span>
                    </div>

                    <div class="flex flex-col border-b py-2">
                        <span class="text-gray-600 font-medium">Remark</span>
                        <span>{{ payment?.remarks || '-' }}</span>
                    </div>

                    <div class="flex flex-col border-b py-2">
                        <span class="text-gray-600 font-medium">Admin Note</span>
                        <!-- <span>{{ payment?.admin_note || '-' }}</span> -->
                        <input class="rounded p-1 border focus:ring-0 focus:outline-none "
                                v-model="paymentAdminNote" />
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="flex items-center justify-end border-t p-2 gap-2 filter-footer">
            <OutlineButton @click="resetFilter">
                Close <span class="material-icons">close</span>
            </OutlineButton>
            <PrimaryButton v-if="payment?.status == 'pending'" @click="applyFilter(payment)" type="submit">
                Approve <span class="material-icons">check</span>
            </PrimaryButton>
        </div>
    </div>
</template>
