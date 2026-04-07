<template>

    <Head title="Upload Receipt" />
    <Toast />
    <AuthenticatedLayout title="Upload Receipt">
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Upload Receipt
            </h2>
        </template>

        <div class="py-6">
            <div class="mx-auto sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg flex flex-col">
                    <div class="p-6 text-gray-900">
                        <div class="flex flex-col sm:flex-row gap-4 p-4 h-full">
                            <!-- Transaction History -->
                            <div class="flex-1 p-4 min-h-[200px]">
                                <form @submit.prevent="submitForm" class="flex flex-col  gap-4 mb-2 p-0 pt-3">
                                    <!-- Date Fields -->
                                    <!-- <label for="subAgentName">Agent Code</label> -->
                                    <div class="flex flex-col sm:flex-row gap-4 w-full">

                                        <TextInput v-model="subAgentName" type="text" placeholder="Sub agent name"
                                            class="h-11 input w-full" readonly />

                                        <DatePicker id="datepicker-12h" class="h-10 text-sm w-full sm:w-1/2"
                                            placeholder="Payment date/time" :manualInput="false" v-model="paymentDate"
                                            showTime hourFormat="12" fluid />
                                    </div>
                                    <div class="flex flex-col sm:flex-row gap-4 w-full">
                                        <TextInput v-model="amount" type="number" placeholder="Amount"
                                            class="h-11 input w-1/2" />

                                    </div>
                                    <div class="w-full">
                                        <textarea v-model="remark" name="" id="" placeholder="Remark"
                                            class="w-full border border-main "></textarea>
                                    </div>

                                    <!-- File Upload Block -->
                                    <div class="w-full">
                                        <div class="card flex flex-col items-center gap-6 p-3">

                                            <FileUpload ref="fileUploadRef" mode="basic" @select="onFileSelect"
                                                customUpload auto chooseLabel="Choose your slip" severity="primary"
                                                class="p-button-outlined" />

                                            <img v-if="src" :src="src" alt="Image"
                                                class="shadow-md rounded-xl w-full sm:w-80" />

                                        </div>
                                    </div>

                                    <!-- Buttons -->
                                    <div class="w-full flex flex-col sm:flex-row sm:justify-between gap-2">
                                        <OutlineButton
                                            class="px-4 py-2 bg-blue-600 rounded text-sm text-main transition"
                                            @click="resetForm">
                                            Reset
                                        </OutlineButton>

                                        <PrimaryButton
                                            class="px-4 py-2 bg-green-600 text-white rounded text-sm transition"
                                            type="submit">
                                            Upload
                                        </PrimaryButton>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, router } from "@inertiajs/vue3";
import { ref } from "vue";

import PrimaryButton from '@/Components/PrimaryButton.vue';
import OutlineButton from "@/Components/OutlineButton.vue";
import TextInput from '@/Components/TextInput.vue';
import DatePicker from 'primevue/datepicker';
import FileUpload from 'primevue/fileupload';
import { useForm } from "@inertiajs/vue3";
import Toast from 'primevue/toast';
import { useToast } from 'primevue/usetoast';

const props = defineProps({
    agent_code: String
})


// Form fields
const paymentDate = ref(null);
const subAgentName = ref(props.agent_code);
const amount = ref('');
const remark = ref('');
const slipFile = ref(null);
const fileUploadRef = ref(null);
const src = ref(null);

const toast = useToast();



const form = useForm({
    payment_date: '',
    payment_time: '',
    amount: '',
    remarks: '',
    slip: null,
});

const submitForm = () => {

    if (!paymentDate.value || paymentDate.value.length < 2) {
        alert("Please select a valid payment date range.");
        return;
    }
    console.log(paymentDate.value);
    const dateObj = new Date(paymentDate.value);


    // Extract date + time
    const start = paymentDate.value[0];
    const payment_date = dateObj.toISOString().split("T")[0];
    const payment_time = dateObj.toTimeString().split(" ")[0];

    form.payment_date = payment_date;
    form.payment_time = payment_time;
    form.amount = amount.value;
    form.remarks = remark.value;
    form.slip = slipFile.value;

    form.post(route("wallet.store"), {
        forceFormData: true, // REQUIRED for file upload
        onSuccess: () => {
            resetForm();
            if (fileUploadRef.value) {
                fileUploadRef.value.clear();
            }
            toast.add({ severity: 'success', summary: 'Successfully uploaded!', life: 3000 });
            router.visit(route('wallet.transactions'), {
                method: 'get'
            });
        }
    });
};


function onFileSelect(event) {
    const file = event.files[0];
    const reader = new FileReader();
    slipFile.value = event.files[0];
    reader.onload = (e) => {
        src.value = e.target.result;
    };
    reader.readAsDataURL(file);
}


// Reset fields
const resetForm = () => {
    paymentDate.value = null;
    amount.value = '';
    remark.value = '';
    slipFile.value = null;
    // Clear FileUpload component
    if (fileUploadRef.value) {
        fileUploadRef.value.clear();
    }

    // Also reset Inertia form
    form.reset();
};

</script>
