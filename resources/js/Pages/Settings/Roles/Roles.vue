<template>

    <Head title="User Roles" />

    <AuthenticatedLayout title="User Roles">
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Dashboard
            </h2>
        </template>

        <div class="py-6">
            <div class="mx-auto sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="p-4 md:p-8">
                            <!-- Header Row -->
                            <div class="flex flex-col md:flex-row md:items-center md:justify-end gap-3">
                                <PrimaryButton @click="addRole" type="button"
                                    class=" flex items-center justify-center gap-1">
                                    Add Role <span class="material-icons">add</span>
                                </PrimaryButton>
                            </div>

                            <!-- Roles List -->
                            <div class="bg-white rounded-lg shadow-sm  md:p-4 lg:p-3 max-w-2xl pt-3">
                                <ul class="divide-y divide-gray-200">
                                    <li v-for="(role, index) in roles" :key="index"
                                        class="flex flex-row sm:items-center justify-between py-2">
                                        <div class="flex items-center gap-2">
                                            <span class="font-medium">{{ role.power_level }}.</span>
                                            <span class="font-semibold text-gray-800">{{ role.name }}</span>
                                        </div>

                                        <!-- Action Buttons -->
                                        <div class="flex gap-2">
                                            <PrimaryButton
                                                class="!w-7 !h-7 flex items-center justify-center bg-blue-600 text-white rounded-md"
                                                @click="editRole(role)">
                                                <span class="material-icons text-[14px]">edit</span>
                                            </PrimaryButton>

                                            <OutlineButton
                                                class="!w-7 !h-7 flex items-center justify-center bg-green-600 text-main rounded-md"
                                                @click="deleteRole(role)">
                                                <span class="material-icons text-[14px]">close</span>
                                            </OutlineButton>
                                        </div>
                                    </li>
                                </ul>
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

// const roles = ref([
//     { name: "TD Admin" },
//     { name: "Sub Agent Admin" },
//     { name: "Sub Agent Users" },
// ]);

defineProps({
  roles: Array, // receive data from Laravel
});

const editRole = (role) => {
    router.visit(route('role.edit', role.id));
};

const deleteRole = (role) => {
    if (confirm(`Delete role: ${role.name}?`)) {
        router.visit(route('role.delete', role.id), {
            method: 'delete',
            preserveScroll: true,
        });
    }
};

function addRole() {
    router.visit(route('role.create'), {
        method: 'get'
    });
}

</script>
