<template>

    <Head title="Airlines" />

    <AuthenticatedLayout title="Airlines">
        <Toast />
        <!-- Dynamic Dialog root -->
        <DynamicDialog />


        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Airlines
            </h2>
        </template>

        <div class="py-6">
            <div class="mx-auto sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg p-6">
                    <!-- <div class="mb-3 flex gap-2">
                        <input v-model="searchQuery" type="text" placeholder="Search by code or name..."
                            class="border rounded p-2 w-full" />
                    </div> -->
                    <!-- Add New Button -->
                    <div class="flex justify-between pb-3">
                        <TextInput v-model="searchQuery" type="text" placeholder="Search by code or name..."
                            class="border rounded p-2" />
                        <div class="flex gap-3">
                            <PrimaryButton @click="openAirlineDialog()"
                                class="px-4 py-2 text-white rounded text-sm transition">
                                Add New
                            </PrimaryButton>
                            <!-- <PrimaryButton @click="openSettingUpDialog()"
                                class="px-4 py-2 text-white rounded text-sm transition">
                                Setting Up Markup
                            </PrimaryButton> -->

                        </div>

                    </div>

                    <!-- Airlines Table -->
                    <div class="overflow-hidden">
                        <!-- DESKTOP TABLE -->
                        <div class="hidden sm:block">
                            <table class="w-full text-sm">
                                <thead class="border-b">
                                    <tr>
                                        <th class="py-2 px-4 font-semibold">#</th>
                                        <th class="py-2 px-4 font-semibold">Logo</th>
                                        <th class="py-2 px-4 font-semibold text-left">Code</th>
                                        <th class="py-2 px-4 font-semibold text-left">Name</th>
                                        <th class="py-2 px-4 font-semibold text-center">Status</th>
                                        <th class="py-2 px-4 font-semibold text-center">Commission</th>
                                        <!-- <th class="py-2 px-4 font-semibold text-center">Value</th> -->
                                        <th class="py-2 px-4 font-semibold text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(air, index) in props.airlines.data" :key="air.id"
                                        class="border-b hover:bg-gray-50">
                                        <td class="px-4 py-2 text-left">
                                            {{ index + 1 + ((props.airlines.current_page - 1) * props.airlines.per_page)
                                            }}
                                        </td>

                                        <td class="px-4 py-2">
                                            <img :src="air.logo" class="w-12 h-12 rounded object-cover" />
                                        </td>

                                        <td class="px-4 py-2 text-gray-500">{{ air.code }}</td>
                                        <td class="px-4 py-2 text-gray-500">{{ air.name }}</td>

                                        <td class="px-4 py-2 text-center">
                                            <Tag :severity="air.status === 'enable' ? 'success' : 'danger'"
                                                :value="air.status === 'enable' ? 'Enabled' : 'Disabled'" />
                                        </td>

                                        <td class="px-4 py-2 text-center text-gray-500">{{ air.commission }}</td>

                                        <!-- <td class="px-4 py-2 text-center">
                                            <input
                                                class="rounded p-1 w-16 text-center border-0 focus:ring-0 focus:outline-none"
                                                v-model="air.value" disabled />
                                        </td> -->
                                        <td class="px-4 py-2">
                                            <div class="flex justify-center gap-2">
                                                <PrimaryButton @click="openAirlineDialog(air)"
                                                    class="!w-7 !h-7 flex items-center justify-center bg-blue-600 text-white rounded-md">
                                                    <span class="material-icons text-[14px]">edit</span>
                                                </PrimaryButton>

                                                <OutlineButton @click="deleteAirline(air)"
                                                    class="!w-7 !h-7 flex items-center justify-center bg-red-600 rounded-md">
                                                    <span class="material-icons text-[14px]">delete</span>
                                                </OutlineButton>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- MOBILE CARDS -->
                        <div class="block sm:hidden space-y-4">
                            <div v-for="air in props.airlines.data" :key="air.id"
                                class="airline-card bg-gray-50 shadow rounded-lg p-4 border">

                                <div class="flex items-center gap-3 mb-2">
                                    <img :src="air.logo" class="w-10 h-10 rounded object-cover bg-gray-200" />
                                    <div>
                                        <h3 class="font-bold text-lg">{{ air.name }}</h3>
                                        <p class="text-xs text-gray-500">Code: {{ air.code }}</p>
                                    </div>
                                </div>

                                <div class="space-y-1 text-sm">
                                    <div class="flex justify-between">
                                        <span>Status</span>
                                        <Tag :severity="air.status === 'enable' ? 'success' : 'danger'"
                                            :value="air.status === 'enable' ? 'Enabled' : 'Disabled'" />
                                    </div>

                                    <div class="flex justify-between">
                                        <span>Commission</span>
                                        <span class="text-gray-500">{{ air.commission }}</span>
                                    </div>

                                    <div class="flex justify-between items-center">
                                        <!-- <span>Value</span> -->
                                        <input
                                            class="rounded p-1 w-16 text-center border-0 focus:ring-0 focus:outline-none"
                                            v-model="air.value" disabled />
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <div class="flex justify-end gap-2">
                                        <OutlineButton @click="deleteAirline(air)"
                                            class="!w-7 !h-7 flex items-center justify-center bg-red-600 rounded-md">
                                            <span class="material-icons text-[14px]">delete</span>
                                        </OutlineButton>
                                        <PrimaryButton @click="openAirlineDialog(air)"
                                            class="!w-7 !h-7 flex items-center justify-center bg-blue-600 text-white rounded-md">
                                            <span class="material-icons text-[14px]">edit</span>
                                        </PrimaryButton>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <Paginator :rows="props.airlines.per_page" :totalRecords="props.airlines.total"
                            :first="(props.airlines.current_page - 1) * props.airlines.per_page"
                            :rowsPerPageOptions="[10, 20, 50, 100]" :pageLinkSize="5" @page="onPageChange" />
                    </div>

                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref, h, watch } from "vue";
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


import AirlinesDialog from '@/Components/Airlines/AirlinesDialog.vue'
import SettingUpDialog from '@/Components/Airlines/SettingUpDialog.vue'

const dialog = useDialog();
const toast = useToast();
const confirm = useConfirm();

const props = defineProps({
    airlines: Array, // paginated response
    markup: Object,
    search: String,
    can_edit: Boolean
})


const searchQuery = ref(props.search || '')
// Debounce the search input to prevent too many requests
watch(searchQuery, _.debounce((val) => {
    router.get(route('airlines.list'), { search: val }, { preserveState: true, replace: true })
}, 500))


let nextId = 3

const onPageChange = (event) => {
    const page = event.page + 1; // PrimeVue uses zero-based pages
    const perPage = event.rows;
    router.get(route('airlines.list'), {
        search: searchQuery.value,
        page: page,
        per_page: perPage
    }, {
        preserveState: true,
        replace: true
    });
};


// Open Add/Edit Airline Dialog
const isDialogOpen = ref(false)

const openAirlineDialog = (airline = null) => {

    if (isDialogOpen.value) return // block double-open
    isDialogOpen.value = true

    // Responsive width/height
    const screenWidth = window.innerWidth;
    const screenHeight = window.innerHeight;
    let width = '30vw';
    let height = '90vh';

    if (screenWidth <= 768) { // mobile/tablet breakpoint
        width = '90vw';
        height = '95vh';
    }

    dialog.open(AirlinesDialog, {
        props: {
            modal: true,
            style: { width, height },
        },
        data: { airline },
        templates: {
            header: () => h('div', { class: 'flex items-center gap-2' }, [
                // h() for the icon element
                h('span', { class: 'material-icons' }, 'airlines'),
                // h() for the header text element
                h('h2', { class: 'font-bold text-lg' }, airline ? 'Edit Airline' : 'Add New Airline')
            ])
        },
        emits: {
            onCancel: (e) => {

            },
            onSave: async ({ airline: formAirline, isEdit }) => {
                try {
                    if (isEdit) {
                        // Update existing airline
                        const formData = new FormData();
                        formData.append('name', formAirline.name);
                        formData.append('code', formAirline.code);
                        formData.append('status', formAirline.status);
                        formData.append('commission', formAirline.commission);
                        if (formAirline.logo instanceof File) {
                            formData.append('logo', formAirline.logo);
                        }

                        const response = await Axios.post(`/airlines/${formAirline.id}?_method=PUT`, formData, {
                            headers: { 'Content-Type': 'multipart/form-data' }
                        });

                        // Update local table
                        const idx = props.airlines.data.findIndex(a => a.id === formAirline.id);
                        if (idx !== -1) props.airlines.data[idx] = response.data.airline;

                        toast.add({ severity: 'success', summary: 'Updated', detail: 'Airline updated successfully', life: 3000 });


                    } else {
                        // Create new airline
                        const formData = new FormData();
                        formData.append('name', formAirline.name);
                        formData.append('code', formAirline.code);
                        formData.append('status', formAirline.status);
                        // formData.append('type', formAirline.type);
                        formData.append('commission', formAirline.commission);
                        if (formAirline.logo instanceof File) {
                            formData.append('logo', formAirline.logo);
                        }

                        const response = await Axios.post(`/airlines`, formData, {
                            headers: { 'Content-Type': 'multipart/form-data' }
                        });

                        // Push to local table
                        props.airlines.data.push(response.data.airline);
                        props.airlines.data.sort((a, b) => {
                            if (!a.name) return -1;
                            if (!b.name) return 1;
                            return a.name.localeCompare(b.name);
                        });


                        toast.add({ severity: 'success', summary: 'Added', detail: 'Airline added successfully', life: 3000 });
                    }
                } catch (error) {
                    console.log(error);
                    // Show validation errors
                    if (error.response && error.response.status === 422) {
                        const errors = error.response.data.errors;
                        for (const key in errors) {
                            toast.add({ severity: 'error', summary: key, detail: errors[key][0], life: 4000 });
                        }
                    } else {
                        toast.add({ severity: 'error', summary: 'Error', detail: 'Something went wrong', life: 4000 });
                    }
                }
            }
        },
        onClose: () => {
            isDialogOpen.value = false
        }
    });
}

const openSettingUpDialog = (markup = props.markup) => {

    if (isDialogOpen.value) return // block double-open
    isDialogOpen.value = true

    // Responsive width/height
    const screenWidth = window.innerWidth;
    const screenHeight = window.innerHeight;
    let width = '30vw';

    if (screenWidth <= 768) { // mobile/tablet breakpoint
        width = '90vw';

    }

    dialog.open(SettingUpDialog, {
        props: {
            modal: true,
            style: { width },
        },
        data: { markup },
        templates: {
            header: () => h('div', { class: 'flex items-center gap-2' }, [
                // h() for the icon element
                h('span', { class: 'material-icons' }, 'price_change'),
                // h() for the header text element
                h('h2', { class: 'font-bold text-lg' }, 'Setting Up Your Markup')
            ])
        },
        emits: {
            onCancel: (e) => {

            },
            onSave: async ({ markup: formMarkup }) => {
                try {
                    // Update existing airline
                    const formData = new FormData();
                    formData.append('type', formMarkup.markup_type);
                    formData.append('value', formMarkup.markup_value);

                    await Axios.post(`/update-agent-markup`, formData);

                    toast.add({ severity: 'success', summary: 'Updated', detail: 'Your markup updated successfully', life: 3000 });
                    window.location.reload();


                } catch (error) {
                    console.log(error);
                    // Show validation errors
                    if (error.response && error.response.status === 422) {
                        const errors = error.response.data.errors;
                        for (const key in errors) {
                            toast.add({ severity: 'error', summary: key, detail: errors[key][0], life: 4000 });
                        }
                    } else {
                        toast.add({ severity: 'error', summary: 'Error', detail: 'Something went wrong', life: 4000 });
                    }
                }
            }
        },
        onClose: () => {
            isDialogOpen.value = false
        }
    });
}

const deleteAirline = (airline) => {
    confirm.require({
        message: `Are you sure you want to delete ${airline.name}?`,
        header: "Confirm Delete",
        rejectLabel: "No",
        acceptLabel: "Yes, Delete",
        rejectClass: "p-button-outlined p-button-secondary",
        acceptClass: "p-button delete-confirm text-xs",
        accept: async () => {
            try {
                // Example delete request
                await Axios.delete(`/airlines/${airline.id}`);
                // Remove deleted item from local table
                props.airlines.data = props.airlines.data.filter(a => a.id !== airline.id);

                toast.add({
                    severity: "success",
                    summary: "Deleted",
                    detail: `${airline.name} deleted successfully`,
                    life: 3000,
                });
            } catch (error) {
                console.log(error);
                toast.add({
                    severity: "error",
                    summary: "Error",
                    detail: "Something went wrong!",
                    life: 3000,
                });
            }
        },
        reject: () => {
            toast.add({
                severity: "warn",
                summary: "Cancelled",
                detail: "Deletion cancelled",
                life: 2000
            });
        }
    });
};

</script>

<style>
.custom-scroll::-webkit-scrollbar {
    width: 6px;
}

.custom-scroll::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 4px;
}

/* MOBILE HIDE TABLE */
@media (max-width: 640px) {
    table {
        display: none;
    }
}

/* DESKTOP HIDE CARDS */
@media (min-width: 641px) {
    .airline-card {
        display: none;
    }
}
</style>
