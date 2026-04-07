<template>

    <Head title="Add New Role" />

    <AuthenticatedLayout title="Add New Role">
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Add New Role
            </h2>
        </template>

        <div class="py-6">
            <div class="mx-auto sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="space-y-6 max-w-5xl mx-auto">
                            <!-- Role Name -->
                            <div>
                                <label class="block text-sm font-semibold mb-2">User Role</label>
                                <input type="text" v-model="role.name" placeholder="Enter role name"
                                       class="w-full border border-gray-300 rounded-md p-2 focus:ring focus:ring-blue-200" />
                            </div>

                            <!-- Power Level -->
                            <div>
                                <label class="block text-sm font-semibold mb-1">Power Level *</label>
                                <input
                                    v-model="role.power_level"
                                    type="number"
                                    disabled
                                    class="w-full border border-gray-300 rounded-md p-2 focus:ring focus:ring-blue-200"
                                    min="1"
                                />


                            </div>

                            <!-- Permissions Table -->
                            <div class="overflow-x-auto border rounded-lg">
                                <table class="min-w-full border-collapse text-sm">
                                    <thead class="bg-gray-50">
                                    <tr>
                                        <th class="border px-4 py-2 text-left font-semibold">Page</th>
                                        <th class="border px-4 py-2 text-left font-semibold">
                                            Permissions
                                            <label class="inline-flex items-center float-right space-x-1 text-sm">
                                                <Checkbox v-model="selectAll" @change="toggleAll" binary />
                                                <span class="hidden md:inline">Select All</span>
                                            </label>
                                        </th>
                                    </tr>
                                    </thead>

                                    <tbody>
                                    <tr v-for="(page, index) in pages" :key="index"
                                        class="border-t hover:bg-gray-50">
                                        <td class="border px-4 py-2 font-semibold uppercase">
                                            {{ page.name }}
                                        </td>

                                        <td class="border px-2 py-2">
                                            <div class="flex flex-wrap gap-4">
                                                <!-- Loop through permissions -->
                                                <label v-for="(checked, perm) in page.perms" :key="perm">
                                                    <Checkbox v-model="page.perms[perm]" @change="checkSelectAll" binary />
                                                    <span>{{ perm }}</span>
                                                </label>
                                            </div>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Submit Button -->
                            <div class="flex justify-end">
                                <PrimaryButton @click="updateRole" class="px-6 py-2">
                                    Submit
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
import {ref} from 'vue';
import {Head, router} from '@inertiajs/vue3';
import PrimaryButton from "@/Components/PrimaryButton.vue";
import Checkbox from "primevue/checkbox";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";

const props = defineProps({
    role: Object,
    modules: Array,
    allPermissions: Array,
    assignedPermissions: Array
});

// Build pages with prechecked permissions
const pages = ref(
    props.modules.map(module => {
        const modulePerms = props.allPermissions.filter(p => p.module === module);
        const perms = {};

        modulePerms.forEach(p => {
            perms[p.action] = props.assignedPermissions.includes(p.id);
        });

        return {
            name: module.charAt(0).toUpperCase() + module.slice(1),
            module,
            perms
        };
    })
);

const selectAll = ref(false);

const checkSelectAll = () => {
    selectAll.value = pages.value.every(page =>
        Object.values(page.perms).every(v => v)
    );
};

const toggleAll = () => {
    pages.value.forEach(page => {
        Object.keys(page.perms).forEach(key => {
            page.perms[key] = selectAll.value;
        });
    });
};

const updateRole = () => {
    const payload = {
        name: props.role.name,
        permissions: pages.value.map(p => ({
            page: p.module,
            permissions: Object.keys(p.perms).filter(k => p.perms[k])
        }))
    };

    router.put(route('role.update', props.role.id), payload);
};
</script>
