<template>

    <Head title="Sub Agent Profile" />

    <AuthenticatedLayout title="Sub Agent Profile">
        <Toast />
        <DynamicDialog />

        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Sub Agent Profile
                </h2>
                <OutlineButton @click="goBack" class="flex items-center gap-2">
                    <span class="material-icons text-sm">arrow_back</span>
                    Back to List
                </OutlineButton>
            </div>
        </template>

        <div class="py-6">
            <div class="mx-auto sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg min-h-screen flex flex-col">
                    <div class="p-4 sm:p-6 text-gray-900">

                        <Tabs v-model:value="tabValue" class="flex flex-col flex-1">
                            <TabList>
                                <Tab value="profileDetails">Profile Details</Tab>
                                <Tab value="users" @click="handleUsersTabClick">Users</Tab>
                            </TabList>
                            <TabPanels>

                                <!-- Profile Details Panel -->
                                <TabPanel value="profileDetails">
                                    <div class="mt-6">
                                        <!-- Profile Details Grid -->
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                                            <!-- Left Column -->
                                            <div class="space-y-6">
                                                <!-- Agent Code -->
                                                <div class="flex flex-col">
                                                    <label class="text-sm text-gray-500 mb-1">Agent Code</label>
                                                    <span class="text-base font-semibold text-gray-900">
                                                        {{ props.agent.agent_code || '-' }}
                                                    </span>
                                                </div>

                                                <!-- Name -->
                                                <div class="flex flex-col">
                                                    <label class="text-sm text-gray-500 mb-1">Name</label>
                                                    <span class="text-base font-semibold text-gray-900">
                                                        {{ props.agent.name }}
                                                    </span>
                                                </div>

                                                <!-- E-Mail -->
                                                <div class="flex flex-col">
                                                    <label class="text-sm text-gray-500 mb-1">E-Mail</label>
                                                    <span class="text-base font-semibold text-gray-900">
                                                        {{ props.agent.email }}
                                                    </span>
                                                </div>

                                                <!-- Status -->
                                                <div class="flex flex-col">
                                                    <label class="text-sm text-gray-500 mb-1">Status</label>
                                                    <div class="inline-flex w-fit">
                                                        <Tag :severity="props.agent.status === 'disable' ? 'danger' : 'success'"
                                                            :value="props.agent.status === 'disable' ? 'Disabled' : 'Enabled'" />
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Right Column -->
                                            <div class="space-y-6">
                                                <!-- Mobile -->
                                                <div class="flex flex-col">
                                                    <label class="text-sm text-gray-500 mb-1">Mobile</label>
                                                    <span class="text-base font-semibold text-gray-900">
                                                        {{ props.agent.phone || '-' }}
                                                    </span>
                                                </div>

                                                <!-- Currency -->
                                                <div class="flex flex-col">
                                                    <label class="text-sm text-gray-500 mb-1">Currency</label>
                                                    <span class="text-base font-semibold text-gray-900">
                                                        {{ props.agent.currency || '-' }}
                                                    </span>
                                                </div>

                                                <div class="flex flex-col">
                                                    <label class="text-sm text-gray-500 mb-1">Markup Value</label>
                                                    <span class="text-base font-semibold text-gray-900">
                                                        {{ props.agent?.markup_type === 'commission'
                                                            ? `${props.agent.markup_value}%`
                                                            : props.agent?.markup_type === 'amount'
                                                                ? `LKR ${formatBalance(props.agent.markup_value)}`
                                                                : '-' }}
                                                    </span>
                                                </div>

                                                <!-- Balance -->
                                                <div class="flex flex-col">
                                                    <label class="text-sm text-gray-500 mb-1">Balance</label>
                                                    <div
                                                        class="inline-flex items-center px-4 py-2 bg-green-50 border-2 border-green-500 rounded-lg w-fit">
                                                        <span class="text-base font-bold text-green-700">
                                                            LKR {{ formatBalance(props.agent.balance) }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

                                        <!-- Action Buttons -->
                                        <div class="mt-8 flex flex-col sm:flex-row gap-3">
                                            <OutlineButton @click="openMarkUpDialog()"
                                                class="justify-center sm:justify-start">
                                                <span class="material-icons text-sm mr-2">price_change</span>
                                                Setting Up Markup
                                            </OutlineButton>
                                        </div>
                                    </div>
                                </TabPanel>

                                <!-- Users Panel -->
                                <TabPanel value="users">
                                    <div class="mt-2">
                                        <div
                                            class="flex flex-col md:flex-row md:items-center md:justify-end gap-3 mb-4">
                                            <PrimaryButton @click="addUser" type="button"
                                                class=" flex items-center justify-center gap-1">
                                                Add User <span class="material-icons">add</span>
                                            </PrimaryButton>
                                        </div>
                                        <!-- Loading State -->
                                        <div v-if="loadingUsers" class="bg-gray-50 rounded-lg p-6 text-center">
                                            <span
                                                class="material-icons animate-spin text-4xl text-gray-400">refresh</span>
                                            <p class="mt-2 text-gray-500">Loading users...</p>
                                        </div>

                                        <!-- Empty State -->
                                        <div v-else-if="users.length === 0"
                                            class="bg-gray-50 rounded-lg p-6 text-center">
                                            <span class="material-icons text-4xl text-gray-400">people_outline</span>
                                            <p class="mt-2 text-gray-500">No users found for this agent</p>
                                        </div>

                                        <!-- Users Table/Content -->
                                        <div v-else class="bg-gray-50 rounded-lg p-2">
                                            <!-- Table (Desktop) -->
                                            <div class="hidden md:block overflow-x-auto">
                                                <table class="min-w-full border-collapse text-sm">
                                                    <thead class="bg-gray-50 border-b">
                                                        <tr class="text-left">
                                                            <th class="py-2 px-4 font-semibold">Full Name</th>
                                                            <th class="py-2 px-4 font-semibold">Email</th>
                                                            <th class="py-2 px-4 font-semibold">Mobile Number</th>
                                                            <th class="py-2 px-4 font-semibold">User Type</th>
                                                            <!-- <th class="py-2 px-4 font-semibold text-center">Actions</th> -->
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="(user, index) in users" :key="index"
                                                            class="border-b hover:bg-gray-50">
                                                            <td class="px-4 py-2">{{ user.name }}</td>
                                                            <td class="px-4 py-2">{{ user.email }}</td>
                                                            <td class="px-4 py-2">{{ user.phone || '-' }}</td>
                                                            <td class="px-4 py-2">{{ user.role?.name || '-' }}</td>
                                                            <!-- <td class="px-4 py-2 text-center">
                                                                <div class="flex justify-center gap-2">
                                                                    <PrimaryButton
                                                                        class="!w-7 !h-7 flex items-center justify-center bg-blue-600 text-white rounded-md"
                                                                        @click="editUser(user)">
                                                                        <span
                                                                            class="material-icons text-[14px]">edit</span>
                                                                    </PrimaryButton>

                                                                    <OutlineButton
                                                                        class="!w-7 !h-7 flex items-center justify-center bg-red-600 text-white rounded-md"
                                                                        @click="deleteUser(user)">
                                                                        <span
                                                                            class="material-icons text-[14px]">close</span>
                                                                    </OutlineButton>
                                                                </div>
                                                            </td> -->
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>

                                            <!-- Mobile Cards -->
                                            <div class="space-y-3 md:hidden">
                                                <div v-for="(user, index) in users" :key="index"
                                                    class="border rounded-lg p-3 shadow-sm bg-white">
                                                    <div class="flex justify-between items-center">
                                                        <h3 class="font-semibold">{{ user.name }}</h3>
                                                        <div class="flex gap-2">
                                                            <PrimaryButton
                                                                class="!w-7 !h-7 flex items-center justify-center bg-blue-600 text-white rounded-md"
                                                                @click="editUser(user)">
                                                                <span class="material-icons text-[14px]">edit</span>
                                                            </PrimaryButton>

                                                            <OutlineButton
                                                                class="!w-7 !h-7 flex items-center justify-center bg-red-600 text-white rounded-md"
                                                                @click="deleteUser(user)">
                                                                <span class="material-icons text-[14px]">close</span>
                                                            </OutlineButton>
                                                        </div>
                                                    </div>

                                                    <div class="mt-2 text-sm space-y-1">
                                                        <h3><span class="font-medium">Email:</span> {{ user.email }}
                                                        </h3>
                                                        <h3><span class="font-medium">Mobile:</span> {{ user.phone ||
                                                            '-' }}
                                                        </h3>
                                                        <h3><span class="font-medium">User Type:</span> {{
                                                            user.role?.name ||
                                                            '-' }}</h3>

                                                        <h3><span class="font-medium">User Type:</span> {{
                                                            props.agent?.markup_type === 'commission'
                                                                ? `${props.agent.markup_value}%`
                                                                : props.agent?.markup_type === 'amount'
                                                                    ? `LKR ${formatBalance(props.agent.markup_value)}`
                                                            : '-' }}</h3>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </TabPanel>
                            </TabPanels>
                        </Tabs>

                    </div>
                </div>
            </div>
        </div>

    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { ref, h } from "vue";
import { Head, router } from '@inertiajs/vue3'
import Toast from 'primevue/toast';
import { useToast } from 'primevue/usetoast';
import DynamicDialog from 'primevue/dynamicdialog'
import { useDialog } from 'primevue/usedialog';
import Axios from 'axios';

import PrimaryButton from '@/Components/PrimaryButton.vue';
import OutlineButton from "@/Components/OutlineButton.vue";
import Tag from 'primevue/tag';
import MarkUpDialog from './MarkUpDialog.vue'
import AddUserDialog from './AddUserDialog.vue';

import Tabs from 'primevue/tabs';
import TabList from 'primevue/tablist';
import Tab from 'primevue/tab';
import TabPanels from 'primevue/tabpanels';
import TabPanel from 'primevue/tabpanel';

const props = defineProps({
    agent: Object,
    markup: Object,
    can_edit: Boolean
})

// Tab state
const tabValue = ref("profileDetails");

// Users state
const users = ref([]);
const subAgentRoles = ref([]);
const loadingUsers = ref(false);
const usersLoaded = ref(false);

const dialog = useDialog();
const toast = useToast();
const isDialogOpen = ref(false);

// Format balance with commas
const formatBalance = (balance) => {
    const numBalance = parseFloat(balance) || 0;
    return numBalance.toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
};

// Go back to agents list
const goBack = () => {
    router.visit(route('agents.index'));
};

// Fetch users from the API
const fetchUsers = async () => {
    if (usersLoaded.value) return; // Don't fetch if already loaded

    loadingUsers.value = true;
    try {
        const response = await Axios.get(`/sub-agents/${props.agent.id}/users`);
        users.value = response.data.users || [];
        subAgentRoles.value = response.data.roles || [];
        usersLoaded.value = true;
    } catch (error) {
        console.error('Error fetching users:', error);
        toast.add({
            severity: 'error',
            summary: 'Error',
            detail: 'Failed to load users',
            life: 3000
        });
    } finally {
        loadingUsers.value = false;
    }
};

// Handle Users tab click
const handleUsersTabClick = () => {
    fetchUsers();
};

const addUser = () => {
    if (isDialogOpen.value) return;
    isDialogOpen.value = true;

    const screenWidth = window.innerWidth;
    let width = '60vw';

    if (screenWidth <= 768) {
        width = '95vw';
    }

    dialog.open(AddUserDialog, {
        props: {
            modal: true,
            style: { width },
        },
        data: {
            agentId: props.agent.id,
            roles: subAgentRoles.value || []
        },
        templates: {
            header: () => h('div', { class: 'flex items-center gap-2' }, [
                h('span', { class: 'material-icons' }, 'person_add'),
                h('h2', { class: 'font-bold text-lg' }, 'Add New User')
            ])
        },
        emits: {
            onCancel: () => {
                // Dialog will close automatically
            },
            onSuccess: (message) => {
                toast.add({
                    severity: 'success',
                    summary: 'Success',
                    detail: message,
                    life: 3000
                });

                // Refresh the users list
                usersLoaded.value = false;
                fetchUsers();
            }
        },
        onClose: () => {
            isDialogOpen.value = false;
        }
    });
};

// Edit user function
const editUser = (user) => {
    console.log('Edit user:', user);
    // Implement edit functionality
    toast.add({
        severity: 'info',
        summary: 'Edit User',
        detail: `Editing user: ${user.name}`,
        life: 3000
    });
};

// Delete user function
const deleteUser = (user) => {
    console.log('Delete user:', user);
    // Implement delete functionality with confirmation
    toast.add({
        severity: 'warn',
        summary: 'Delete User',
        detail: `Delete user: ${user.name}`,
        life: 3000
    });
};

// Open Setting Up Dialog
const openMarkUpDialog = (markup = { markup_type: props.agent.markup_type, markup_value: props.agent.markup_value }) => {

    if (isDialogOpen.value) return;
    isDialogOpen.value = true;

    const screenWidth = window.innerWidth;
    let width = '30vw';

    if (screenWidth <= 768) {
        width = '90vw';
    }

    dialog.open(MarkUpDialog, {
        props: {
            modal: true,
            style: { width },
        },
        data: { markup },
        templates: {
            header: () => h('div', { class: 'flex items-center gap-2' }, [
                h('span', { class: 'material-icons' }, 'price_change'),
                h('h2', { class: 'font-bold text-lg' }, 'Setting Up Your Markup')
            ])
        },
        emits: {
            onCancel: (e) => {
                // Handle cancel
            },
            onSave: async ({ markup: formMarkup }) => {
                try {
                    const formData = new FormData();
                    formData.append('markup_type', formMarkup.markup_type);
                    formData.append('markup_value', formMarkup.markup_value);
                    formData.append('agent_id', props.agent.id);

                    await Axios.post(`/sub-agent-profile/markup`, formData);

                    toast.add({
                        severity: 'success',
                        summary: 'Updated',
                        detail: 'Markup updated successfully',
                        life: 3000
                    });

                    // window.location.reload();
                    router.visit(route('agents.index'));


                } catch (error) {
                    console.error(error);
                    if (error.response && error.response.status === 422) {
                        const errors = error.response.data.errors;
                        for (const key in errors) {
                            toast.add({
                                severity: 'error',
                                summary: key,
                                detail: errors[key][0],
                                life: 4000
                            });
                        }
                    } else {
                        toast.add({
                            severity: 'error',
                            summary: 'Error',
                            detail: 'Something went wrong',
                            life: 4000
                        });
                    }
                }
            }
        },
        onClose: () => {
            isDialogOpen.value = false;
        }
    });
};

</script>

<style scoped>
/* Optional: Add any custom styles if needed */
</style>
