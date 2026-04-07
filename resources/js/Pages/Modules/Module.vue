<template>

    <Head title="Modules" />

    <AuthenticatedLayout title="Modules">
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Modules
            </h2>
        </template>

        <div class="py-6">
            <div class="mx-auto sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg p-6 flex col-md-6">
                    <table class="w-full">
                        <thead class="border-b">
                            <tr>
                                <th class="py-2 px-4 font-semibold">Logo</th>
                                <th class="py-2 px-4 font-semibold text-left">Name</th>
                                <th class="py-2 px-4 font-semibold text-center">Status</th>
                            </tr>
                        </thead>
                         <tbody>
                                <tr v-for="m in modules" :key="m.id" class="border-b hover:bg-gray-50">
                                    <td class="px-4 py-2 text-center">
                                        <div class="w-6 h-6 bg-gray-200 rounded"></div>
                                    </td>

                                    <td class="px-4 py-2">{{ m.name }}</td>

                                    <td class="px-4 py-2 text-center">
                                        <ToggleSwitch v-model="m.status" />
                                    </td>
                                </tr>
                            </tbody>


                        <!-- Scrollable modules -->
                        <div class="max-h-48 overflow-y-auto custom-scroll">


                        </div>
                    </table>
                </div>

            </div>

        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head } from "@inertiajs/vue3";
import ToggleSwitch from "primevue/toggleswitch";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import OutlineButton from "@/Components/OutlineButton.vue";

// Sample static data
const subAgent = { id: 1, name: "ABC Travels" };

const users = [
    { id: 1, name: "User 1", agent_code: "SUB001", mobile: "0766556855", type: "ADMIN" },
    { id: 2, name: "User 2", agent_code: "SUB001", mobile: "0766556855", type: "USER" },
];

const airlines = [
    { id: 1, name: "Srilankan", status: true, commission_yr: "5%", commission_yq: "2%" },
    { id: 2, name: "FlyDubai", status: true, commission_yr: "1%", commission_yq: "1%" },
    { id: 3, name: "Cathay", status: false, commission_yr: "2%", commission_yq: "2%" },
    { id: 4, name: "Malasian", status: true, commission_yr: "1%", commission_yq: "1%" },

];

const modules = [
    { id: 1, name: "Amadeus", status: true },
    { id: 2, name: "Gallileo", status: false },
    { id: 3, name: "Saber", status: true },
];
</script>

<style>
/* Smooth flat scrollbar */
.custom-scroll::-webkit-scrollbar {
    width: 6px;
}

.custom-scroll::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 4px;
}
</style>
