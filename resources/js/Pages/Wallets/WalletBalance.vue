<template>

    <Head title="Wallet Balance" />

    <AuthenticatedLayout title="Wallet Balance">
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Wallet Balance
            </h2>
        </template>

        <div class="py-6">
            <div class="mx-auto sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg flex flex-col">
                    <div class="p-6 text-gray-900">
                        <div class="flex flex-col sm:flex-row gap-4 p-4 h-full">

                            <!-- Transaction History -->
                            <div class="flex-1 border-2 rounded-lg p-4 min-h-[200px]">
                                <h2 class="text-sm mb-2 text-text-dark">Transaction History</h2>
                                <!-- Table (Desktop) -->
                                <div class="hidden md:block overflow-x-auto">
                                    <table class="min-w-full border-collapse text-sm">
                                        <thead class="bg-gray-50 border-b">
                                            <tr class="text-left">
                                                <th class="py-2 px-4 font-semibold">ID</th>
                                                <th class="py-2 px-4 font-semibold">Date</th>
                                                <th class="py-2 px-4 font-semibold">Amount</th>
                                                <th class="py-2 px-4 font-semibold">Status</th>
                                                <th class="py-2 px-4 font-semibold">Method</th>
                                                <th class="py-2 px-4 font-semibold">Admin Note</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(transfer, index) in topups" :key="index"
                                                class="border-b hover:bg-gray-50">
                                                <td class="px-4 py-2">{{ transfer.id }}</td>
                                                <td class="px-4 py-2">{{ transfer.payment_date }}</td>
                                                <td class="px-4 py-2">{{ transfer.amount }}</td>
                                                <td class="px-4 py-2">{{ transfer.status }}</td>
                                                <td class="px-4 py-2">{{ transfer.type }}</td>
                                                <td class="px-4 py-2">{{ transfer.admin_note }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Mobile Cards -->
                                <div class="space-y-3 md:hidden">
                                    <div v-for="(transfer, index) in topups" :key="index"
                                        class="border rounded-lg p-3 shadow-sm">
                                        <div class="flex justify-between items-center">
                                            <h3 class="font-semibold">{{ transfer.id }}</h3>
                                        </div>
                                        <div class="mt-2 text-sm space-y-1">
                                            <h3><span class="font-medium">Date:</span> {{ transfer.payment_date }} </h3>
                                            <h3><span class="font-medium">Amount:</span> {{ transfer.amount }}</h3>
                                            <h3><span class="font-medium">Status:</span> {{ transfer.status }}</h3>
                                            <h3><span class="font-medium">Method:</span> {{ transfer.type }}
                                            </h3>
                                            <h3><span class="font-medium">Admin Note:</span> {{ transfer.admin_note }}
                                            </h3>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Top-up Balance -->
                            <div class="w-full border-2 sm:w-64 flex flex-col items-center p-4 rounded-lg">
                                <h2 class="text-sm mb-2 text-text-dark">Top up Balance</h2>
                                <div
                                    class="w-24 h-24 flex flex-col items-center justify-center text-lg text-main mb-4 text-center">
                                    <span>{{ wallet.currency }}</span>
                                    <span>{{ wallet.balance }}</span>
                                </div>

                                <PrimaryButton @click="uploadReceipt"
                                    class="px-4 py-2 bg-green-600 text-white rounded text-sm transition" type="submit">
                                    Upload Receipt
                                </PrimaryButton>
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

const props = defineProps({
    topups: Array,
    wallet: Object
})


// const transfers = ref([
//     {
//         transaction_id: "TXN001",
//         transaction_type: "credit",
//         amount: "500000.00",
//         status: "completed",
//         payment_method: "bank transfer",
//         description: "Payment for flight booking",
//     },
//     {
//         transaction_id: "TXN002",
//         transaction_type: "debit",
//         amount: "120000.00",
//         status: "completed",
//         payment_method: "cheque",
//         description: "Ticket cancellation/refund",
//     },
//     {
//         transaction_id: "TXN003",
//         transaction_type: "debit",
//         amount: "200000.00",
//         status: "pending",
//         payment_method: "bank transfer",
//         description: "Seat upgrade",
//     },
//     {
//         transaction_id: "TXN004",
//         transaction_type: "credit",
//         amount: "100000.00",
//         status: "completed",
//         payment_method: "bank transfer",
//         description: "Partial payment / deposit",
//     },
//     {
//         transaction_id: "TXN005",
//         transaction_type: "refund",
//         amount: "300000.00",
//         status: "completed",
//         payment_method: "bank transfer",
//         description: "Refund adjustment",
//     },

// ]);

function uploadReceipt() {
    router.visit(route('wallet.create'), {
        method: 'get'
    });
}


</script>
