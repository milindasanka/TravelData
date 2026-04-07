<template>

    <Head title="Users" />

    <AuthenticatedLayout title="Users">
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Users
            </h2>
        </template>

        <div class="py-6">
            <div class="mx-auto sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <!-- Header -->
                        <div class="flex flex-col md:flex-row md:items-center md:justify-end gap-3 mb-4">
                            <PrimaryButton @click="addUser" type="button"
                                class=" flex items-center justify-center gap-1">
                                Add User <span class="material-icons">add</span>
                            </PrimaryButton>
                        </div>

                        <!-- Table (Desktop) -->
                        <div class="hidden md:block overflow-x-auto">
                            <table class="min-w-full border-collapse text-sm">
                                <thead class="bg-gray-50 border-b">
                                    <tr class="text-left">
                                        <th class="py-2 px-4 font-semibold">Full Name</th>
                                        <th class="py-2 px-4 font-semibold">Email</th>
                                        <th class="py-2 px-4 font-semibold">Mobile Number</th>
                                        <th class="py-2 px-4 font-semibold">User Type</th>
                                        <!-- <th class="py-2 px-4 font-semibold">Currency</th> -->
                                        <!-- <th class="py-2 px-4 font-semibold">Balance</th> -->
                                        <th class="py-2 px-4 font-semibold text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(user, index) in users" :key="index" class="border-b hover:bg-gray-50">
                                        <td class="px-4 py-2">{{ user.name }}</td>
                                        <td class="px-4 py-2">{{ user.email }}</td>
                                        <td class="px-4 py-2">{{ user.phone }}</td>
                                        <td class="px-4 py-2">{{ user.role.name }}</td>
                                        <!-- <td class="px-4 py-2">{{ user.business?.wallet?.currency?.value || 'N/A' }}</td>
                                        <td class="px-4 py-2">{{ user.business?.wallet?.balance || '0.00' }}</td> -->
                                        <td class="px-4 py-2 text-center">
                                            <div class="flex justify-center gap-2">
                                                <PrimaryButton
                                                    class="!w-7 !h-7 flex items-center justify-center bg-blue-600 text-white rounded-md"
                                                    @click="editUser(user)">
                                                    <span class="material-icons text-[14px]">edit</span>
                                                </PrimaryButton>

                                                <OutlineButton
                                                    class="!w-7 !h-7 flex items-center justify-center bg-green-600 text-main rounded-md"
                                                    @click="deleteUser(user)">
                                                    <span class="material-icons text-[14px]">close</span>
                                                </OutlineButton>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Mobile Cards -->
                        <div class="space-y-3 md:hidden">
                            <div v-for="(user, index) in users" :key="index" class="border rounded-lg p-3 shadow-sm">
                                <div class="flex justify-between items-center">
                                    <h3 class="font-semibold">{{ user.name }}</h3>
                                    <div class="flex gap-2">
                                        <PrimaryButton
                                            class="!w-7 !h-7 flex items-center justify-center bg-blue-600 text-white rounded-md"
                                            @click="editUser(user)">
                                            <span class="material-icons text-[14px]">edit</span>
                                        </PrimaryButton>

                                        <OutlineButton
                                            class="!w-7 !h-7 flex items-center justify-center bg-green-600 text-main rounded-md"
                                            @click="deleteUser(user)">
                                            <span class="material-icons text-[14px]">close</span>
                                        </OutlineButton>
                                    </div>
                                </div>

                                <div class="mt-2 text-sm space-y-1">
                                    <h3><span class="font-medium">Email:</span> {{ user.email }}</h3>
                                    <h3><span class="font-medium">Mobile:</span> {{ user.phone }}</h3>
                                   <h3><span class="font-medium">User Type:</span> {{ user.role.name }}</h3>
                                     <!-- <h3><span class="font-medium">Currency:</span> {{
                                        user.business?.wallet?.currency?.value ||
                                        'N/A' }}</h3>
                                    <h3><span class="font-medium">Balance:</span> {{ user.business?.wallet?.balance ||
                                        '0.00' }}
                                    </h3>-->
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
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref } from "vue";
import OutlineButton from '@/Components/OutlineButton.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue';

defineProps({
    users: Array, // receive data from Laravel
});

const editUser = (user) => {
    alert(`Edit user: ${user.name}`);
};

const deleteUser = (user) => {
    if (confirm(`Delete ${user.name}?`)) {
        // You might want to make an API call to delete the user
        // For now, we'll just show the alert
        alert(`Would delete user: ${user.name}`);
    }
};

function addUser() {
    router.visit(route('user.create'), {
        method: 'get'
    });
}
</script>

<style scoped>
.material-icons {
    font-size: 18px;
}
</style>
