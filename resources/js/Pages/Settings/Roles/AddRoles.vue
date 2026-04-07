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
                                <input type="text"
                                       v-model="form.name"
                                       placeholder="Enter role name"
                                       class="w-full border border-gray-300 rounded-md p-2 focus:ring focus:ring-blue-200" />

                                <p v-if="form.errors.name" class="text-red-500 text-xs mt-1">
                                    {{ form.errors.name }}
                                </p>
                            </div>

                            <!-- Power Level -->
                            <div>
                                <label class="block text-sm font-semibold mb-1">Power Level *</label>
                                <input
                                    v-model="form.power_level"
                                    type="number"
                                    class="w-full border border-gray-300 rounded-md p-2 focus:ring focus:ring-blue-200"
                                    min="1"
                                />

                                <p v-if="form.errors.power_level" class="text-red-500 text-xs mt-1">
                                    {{ form.errors.power_level }}
                                </p>

                                <p class="text-xs text-gray-500">
                                    Next suggested: {{ nextPowerLevel }}
                                </p>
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
                                                <label
                                                    v-for="(checked, perm) in page.perms"
                                                    :key="perm"
                                                    class="flex gap-2 items-center border p-2 rounded-md"
                                                >
                                                    <Checkbox
                                                        v-model="page.perms[perm]"
                                                        @change="checkSelectAll"
                                                        binary
                                                    />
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
                                <PrimaryButton @click="submitForm" class="px-6 py-2">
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
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, router, useForm } from "@inertiajs/vue3";
import { ref } from "vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import Checkbox from "primevue/checkbox";

const props = defineProps({
    permissions: Array,
    nextPowerLevel: Number,
});

// Initialize form
const form = useForm({
    name: "",
    power_level: props.nextPowerLevel ?? 1,
    permissions: [],
});

// Extract permission modules
const modules = [...new Set(props.permissions.map(p => p.module))];

// Build pages
const pages = ref(
    modules.map(module => {
        const modulePerms = props.permissions.filter(p => p.module === module);

        const perms = {};
        modulePerms.forEach(p => {
            perms[p.action] = false;
        });

        return {
            name: module.charAt(0).toUpperCase() + module.slice(1),
            module,
            perms,
        };
    })
);

// "Select All"
const selectAll = ref(false);

const toggleAll = () => {
    pages.value.forEach(page => {
        Object.keys(page.perms).forEach(key => {
            page.perms[key] = selectAll.value;
        });
    });
};

const checkSelectAll = () => {
    selectAll.value = pages.value.every(page =>
        Object.values(page.perms).every(v => v)
    );
};

// Submit
const submitForm = () => {
    // Build permission payload
    form.permissions = pages.value.map(page => ({
        page: page.module, // lowercase to match database
        permissions: Object.entries(page.perms)
            .filter(([_, checked]) => checked)
            .map(([perm]) => perm),
    }));

    form.post("/roles/store", {
        onSuccess: () => {
            form.reset();
        },
    });
};
</script>
