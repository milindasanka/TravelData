<template>

    <Head title="Acknowledge Payment" />

    <AuthenticatedLayout title="Acknowledge Payment">
        <DynamicDialog />
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Acknowledge Payment
            </h2>
        </template>

        <div class="py-6">
            <div class="mx-auto sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg flex flex-col">
                    <div class="p-6 text-gray-900">
                        <div class="flex flex-col sm:flex-row gap-4 p-4 h-full">

                            <!-- Transaction History -->
                            <div class="flex-1 border-2 rounded-lg p-4 min-h-[200px]">
                                <!-- Table (Desktop) -->
                                <div class="hidden md:block overflow-x-auto">
                                    <table class="min-w-full border-collapse text-sm">
                                        <thead class="bg-gray-50 border-b">
                                            <tr class="text-left">
                                                <th class="py-2 px-4 font-semibold"></th>
                                                <th class="py-2 px-4 font-semibold">Paid Amount</th>
                                                <th class="py-2 px-4 font-semibold">Payment Date</th>
                                                <th class="py-2 px-4 font-semibold">Payment method</th>
                                                <th class="py-2 px-4 font-semibold">Payment Status</th>
                                                <!-- <th class="py-2 px-4 font-semibold">Receipt Uploaded</th> -->
                                                <th class="py-2 px-4 font-semibold text-center">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(payment, index) in payments" :key="index"
                                                class="border-b hover:bg-gray-50">
                                                <td class="px-4 py-2 font-bold">{{ index + 1 }}</td>
                                                <td class="px-4 py-2">{{ payment.amount }}</td>
                                                <td class="px-4 py-2">{{ payment.payment_date }} {{ payment.payment_time
                                                }}</td>
                                                <td class="px-4 py-2">{{ payment.type }}</td>
                                                <td class="px-4 py-2">{{ payment.status }}</td>
                                                <!-- <td class="px-4 py-2">{{ payment.receiptStatus }}</td> -->
                                                <td class="px-4 py-2 w-5">
                                                    <PrimaryButton v-if="payment.status == 'pending'"
                                                        @click="openDialog(payment)"
                                                        class="w-full px-4 py-2 bg-green-600 text-white rounded text-sm transition">
                                                        View
                                                    </PrimaryButton>

                                                    <OutlineButton v-else
                                                        class="w-full px-4 py-2 bg-blue-600 rounded text-sm text-main transition"
                                                        @click="openDialog(payment)">
                                                        Completed
                                                    </OutlineButton>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Mobile Cards -->
                                <div class="space-y-3 text-center md:hidden">
                                    <div v-for="(payment, index) in payments" :key="index"
                                        class="border rounded-lg p-3 shadow-sm">

                                        <div class="col mt-2 text-sm space-y-1">
                                            <h3><span class="font-medium">Paid Amount:</span> <br /> {{
                                                payment.amount
                                                }}</h3>
                                            <h3><span class="font-medium">Payment Date:</span> <br /> {{
                                                payment.payment_date
                                                }} {{
                                                    payment.payment_time }}</h3>
                                            <h3><span class="font-medium">Payment Type:</span> <br /> {{
                                                payment.type }}
                                            </h3>
                                            <h3><span class="font-medium">Payment Status:</span> <br /> {{
                                                payment.status }}
                                            </h3>

                                            <h3 class=""><span class="font-medium"></span>

                                                <PrimaryButton v-if="payment.status == 'pending'"
                                                    @click="openDialog(payment)"
                                                    class="px-4 py-2 bg-green-600 text-white rounded text-sm transition">
                                                    Approve
                                                </PrimaryButton>

                                                <OutlineButton v-else
                                                    class="px-4 py-2 bg-blue-600 rounded text-sm text-main transition"
                                                    @click="openDialog(payment)">
                                                    Completed
                                                </OutlineButton>

                                            </h3>
                                        </div>
                                    </div>
                                </div>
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
import { Head, router, useForm } from "@inertiajs/vue3";
import { ref, h, computed,  } from "vue";
import { useDialog } from 'primevue/usedialog';
import DynamicDialog from 'primevue/dynamicdialog';
import { useToast } from 'primevue/usetoast';


import PrimaryButton from '@/Components/PrimaryButton.vue';
import OutlineButton from "@/Components/OutlineButton.vue";
import TextInput from '@/Components/TextInput.vue';
import PaymentApproveDialog from '@/Components/AcknowledgePayment/PaymentApproveDialog.vue';


const props = defineProps({
    payments: Array
})
const toast = useToast();
const dialog = useDialog();
const isDialogOpen = ref(false)

const paymentAmount = computed({
    get() {
        return payment.value?.amount || 0
    },
    set(value) {
        if (payment.value) payment.value.amount = value
    }
})

const openDialog = (payment) => {

    if (isDialogOpen.value) return // block double-open
    isDialogOpen.value = true
    dialog.open(PaymentApproveDialog, {
        props: {
            modal: true,
            style: { width: '30vw', height: '90vh' },
        },
        data: { payment },
        templates: {
            header: () => h('div', { class: 'flex items-center gap-2' }, [
                // h() for the icon element
                h('span', { class: 'material-icons' }, 'receipt'),
                // h() for the header text element
                h('h2', { class: 'font-bold text-lg' }, 'Receipt')
            ])

        },
        emits: {
            onCancel: (e) => {
                paymentAmount.value = '12'
            },
            onSave: (e) => {
                approvePayment(e);
                // <--- Close dialog after save
                isDialogOpen.value = false;

            }
        },
        onClose: () => {
            isDialogOpen.value = false
        }
    });

    function approvePayment(data) {
        const form = useForm({
            id: data.payment.id,
            status: 'approved',
            amount: data.payment.amount,
            admin_note: data.payment.admin_note
        });

        form.post(route("wallet.approve"), {
            forceFormData: true, // REQUIRED for file upload
            onSuccess: () => {
                toast.add({ severity: 'success', summary: 'Successfully uploaded!', life: 3000 });
                router.visit(route('wallet.payments'), {
                    method: 'get'
                });
            }
        });
    }
}
</script>
