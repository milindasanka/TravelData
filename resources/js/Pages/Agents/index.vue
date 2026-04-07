<template>

    <Head title="Sub Agents" />

    <AuthenticatedLayout title="Sub Agents">
        <Toast />
        <!-- Dynamic Dialog root -->
        <DynamicDialog />


        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Sub Agents
            </h2>
        </template>

        <div class="py-6">
            <div class="mx-auto sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg p-6">
                    <!-- Add New Button -->
                    <div class="flex flex-col sm:flex-row justify-between gap-3 pb-3">
                        <TextInput v-model="searchQuery" type="text" placeholder="Search by code or name..."
                            class="border rounded p-2 flex-1 sm:max-w-md" />
                        <PrimaryButton @click="addAgent"
                            class="px-4 py-2 text-white rounded text-sm transition whitespace-nowrap">
                            <span class="material-icons text-sm mr-1">add</span>
                            Add New
                        </PrimaryButton>
                    </div>

                    <!-- Airlines Table -->
                    <div class="overflow-hidden">
                        <!-- DESKTOP TABLE -->
                        <div class="hidden sm:block overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="border-b bg-gray-50">
                                    <tr>
                                        <th class="py-3 px-4 font-semibold text-gray-700">#</th>
                                        <th class="py-3 px-4 font-semibold text-gray-700">Agent Code</th>
                                        <th class="py-3 px-4 font-semibold text-left text-gray-700">Name</th>
                                        <th class="py-3 px-4 font-semibold text-left text-gray-700">E-Mail</th>
                                        <th class="py-3 px-4 font-semibold text-center text-gray-700">Status</th>
                                        <th class="py-3 px-4 font-semibold text-center text-gray-700">Mobile</th>
                                        <th class="py-3 px-4 font-semibold text-center text-gray-700">Currency</th>
                                        <th class="py-3 px-4 font-semibold text-center text-gray-700">Balance</th>
                                        <th class="py-3 px-4 font-semibold text-center text-gray-700">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(agent, index) in props.agents.data" :key="agent.id"
                                        class="border-b hover:bg-gray-50 transition">
                                        <td class="px-4 py-3 text-left text-gray-700">
                                            {{ index + 1 + ((props.agents.current_page - 1) * props.agents.per_page) }}
                                        </td>

                                        <td class="px-4 py-3 text-gray-600 font-medium">{{ agent.agent_code ?? '-' }}
                                        </td>
                                        <td class="px-4 py-3 text-gray-600">{{ agent.name }}</td>
                                        <td class="px-4 py-3 text-gray-600">{{ agent.email }}</td>

                                        <td class="px-4 py-3 text-center">
                                            <Tag :severity="agent.status === 'enable' ? 'success' : 'danger'"
                                                :value="agent.status === 'enable' ? 'Enabled' : 'Disabled'" />
                                        </td>

                                        <td class="px-4 py-3 text-center text-gray-600">{{ agent.phone }}</td>
                                        <td class="px-4 py-3 text-center text-gray-600">{{ agent.currency ?? '-' }}</td>
                                        <td class="px-4 py-3 text-center text-gray-600 font-medium">
                                            {{ formatBalance(agent.business?.wallet?.balance ?? 0) }}
                                        </td>

                                        <td class="px-4 py-3">
                                            <div class="flex justify-center gap-2">
                                                <PrimaryButton @click="editAgent(agent)"
                                                    class="!w-8 !h-8 flex items-center justify-center bg-blue-600 text-white rounded-md transition">
                                                    <span class="material-icons text-[16px]">visibility</span>
                                                </PrimaryButton>

                                                <!-- <OutlineButton @click="deleteAgent(agent)"
                                                    class="!w-8 !h-8 flex items-center justify-center bg-red-600 text-white rounded-md hover:bg-red-700 transition">
                                                    <span class="material-icons text-[16px]">delete</span>
                                                </OutlineButton> -->
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- MOBILE CARDS -->
                        <div class="block sm:hidden space-y-4">
                            <div v-for="(agent, index) in props.agents.data" :key="agent.id"
                                class="agent-card bg-white shadow-md rounded-lg p-4 border border-gray-200">

                                <div class="flex items-start justify-between mb-3">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2 mb-1">
                                            <span class="material-icons text-blue-600 text-lg">business</span>
                                            <h3 class="font-bold text-base text-gray-800">{{ agent.name }}</h3>
                                        </div>
                                        <p class="text-xs text-gray-500">Code: {{ agent.agent_code ?? '-' }}</p>
                                    </div>
                                    <Tag :severity="agent.status === 'enable' ? 'danger' : 'success'"
                                        :value="agent.status === 'enable' ? 'Disabled' : 'Enabled'" />
                                </div>

                                <div class="space-y-2 text-sm">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">
                                            <span class="material-icons text-xs align-middle">email</span>
                                            Email
                                        </span>
                                        <span class="text-gray-800 font-medium">{{ agent.email }}</span>
                                    </div>

                                    <div class="flex justify-between">
                                        <span class="text-gray-600">
                                            <span class="material-icons text-xs align-middle">phone</span>
                                            Mobile
                                        </span>
                                        <span class="text-gray-800 font-medium">{{ agent.phone }}</span>
                                    </div>

                                    <div class="flex justify-between">
                                        <span class="text-gray-600">
                                            <span class="material-icons text-xs align-middle">attach_money</span>
                                            Currency
                                        </span>
                                        <span class="text-gray-800 font-medium">{{ agent.currency ?? '-' }}</span>
                                    </div>

                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-600">
                                            <span
                                                class="material-icons text-xs align-middle">account_balance_wallet</span>
                                            Balance
                                        </span>
                                        <span class="text-green-700 font-bold">
                                            {{ agent.currency ?? 'LKR' }} {{
                                                formatBalance(agent.business?.wallet?.balance ?? 0)
                                            }}
                                        </span>
                                    </div>
                                </div>

                                <div class="mt-4 pt-3 border-t border-gray-200">
                                    <div class="flex justify-end gap-2">
                                        <!-- <OutlineButton @click="deleteAgent(agent)"
                                            class="!w-9 !h-9 flex items-center justify-center bg-red-600 text-white rounded-md hover:bg-red-700 transition">
                                            <span class="material-icons text-[16px]">delete</span>
                                        </OutlineButton> -->
                                        <PrimaryButton @click="editAgent(agent)"
                                            class="!w-9 !h-9 flex items-center justify-center bg-blue-600 text-white rounded-md transition">
                                            <span class="material-icons text-[16px]">visibility</span>
                                        </PrimaryButton>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pagination -->
                        <div class="mt-4">
                            <Paginator :rows="props.agents.per_page" :totalRecords="props.agents.total"
                                :first="(props.agents.current_page - 1) * props.agents.per_page"
                                :rowsPerPageOptions="[10, 20, 50, 100]" :pageLinkSize="5" @page="onPageChange" />
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref, watch } from "vue";
import { Head, router } from '@inertiajs/vue3'
import { useDialog } from 'primevue/usedialog';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import OutlineButton from "@/Components/OutlineButton.vue";
import Tag from 'primevue/tag'
import DynamicDialog from 'primevue/dynamicdialog'
import TextInput from '@/Components/TextInput.vue';
import Toast from 'primevue/toast';
import { useToast } from 'primevue/usetoast';
import Axios from 'axios';
import _ from 'lodash';
import Paginator from "primevue/paginator";
import { useConfirm } from "primevue/useconfirm";

const dialog = useDialog();
const toast = useToast();
const confirm = useConfirm();

const props = defineProps({
    agents: Object, // paginated response
    search: String
})

const searchQuery = ref(props.search || '')

// Debounce the search input to prevent too many requests
watch(searchQuery, _.debounce((val) => {
    router.get(route('agents.index'), { search: val }, { preserveState: true, replace: true })
}, 500))

// Format balance with commas
const formatBalance = (balance) => {
    const numBalance = parseFloat(balance) || 0;
    return numBalance.toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
};

function addAgent() {
    router.visit(route('sub-agent.create'), {
        method: 'get'
    });
}

function editAgent(agent) {
    // Pass the agent ID to the profile view route
    router.visit(route('sub-agent.profile.view'), {
        method: 'post',
        data: {
            agent: JSON.stringify(agent) // Serialize the object
        }
    });

}

function deleteAgent(agent) {
    confirm.require({
        message: `Are you sure you want to delete ${agent.name}?`,
        header: 'Confirm Deletion',
        icon: 'pi pi-exclamation-triangle',
        acceptClass: 'p-button-danger',
        accept: async () => {
            try {
                await Axios.delete(route('agents.destroy', { id: agent.id }));
                toast.add({
                    severity: 'success',
                    summary: 'Deleted',
                    detail: 'Agent deleted successfully',
                    life: 3000
                });
                // Reload the page or refetch data
                router.reload({ only: ['agents'] });
            } catch (error) {
                console.error(error);
                toast.add({
                    severity: 'error',
                    summary: 'Error',
                    detail: 'Failed to delete agent',
                    life: 3000
                });
            }
        }
    });
}

const onPageChange = (event) => {
    const page = event.page + 1; // PrimeVue uses zero-based pages
    const perPage = event.rows;
    router.get(route('agents.index'), {
        search: searchQuery.value,
        page: page,
        per_page: perPage
    }, {
        preserveState: true,
        replace: true
    });
};

</script>

<style scoped>
/* MOBILE HIDE TABLE */
@media (max-width: 640px) {
    table {
        display: none;
    }
}

/* DESKTOP HIDE CARDS */
@media (min-width: 641px) {
    .agent-card {
        display: none;
    }
}
</style>
