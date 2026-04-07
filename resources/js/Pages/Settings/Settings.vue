<template>

    <Head title="Settings" />

    <AuthenticatedLayout title="Settings">
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Add New User
            </h2>
        </template>

        <div class="py-6">
            <div class="mx-auto sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg h-screen flex flex-col">
                    <div class="p-6 text-gray-900">

                        <Tabs v-model:value="tabValue" class="flex flex-col flex-1">
                            <TabList>
                                <Tab value="promoBanner">Promo Banner</Tab>
                                <Tab value="emailSettings">Email Settings</Tab>
                            </TabList>
                            <TabPanels>

                                <!-- Promo Banner Panel -->
                                <TabPanel value="promoBanner">

                                    <form @submit.prevent="submitForm"
                                        class="flex flex-col sm:w-1/2 gap-4 mb-2 p-0 pt-3">

                                        <!-- Promo Name -->
                                        <div class="w-full">
                                            <TextInput v-model="promoName" type="text"
                                                placeholder="Enter promotion name or title" class="h-11 input w-full" />
                                        </div>

                                        <!-- Date Fields -->
                                        <!-- <div class="flex flex-col sm:flex-row gap-4 w-full">
                                            <DatePicker v-model="dateRange"
                                                class="h-10 text-sm w-full sm:w-1/2 datePick" selectionMode="range"
                                                :manualInput="false" placeholder="Select date range" />
                                        </div> -->

                                        <!-- Date Fields -->
                                        <div class="flex flex-col sm:flex-row gap-4 w-full">
                                            <DatePicker class="h-10 text-sm w-full sm:w-1/2 datePick"
                                                v-model="startDate" selectionMode="range" :manualInput="false"
                                                placeholder="Start date" />
                                            <DatePicker class="h-10 text-sm w-full sm:w-1/2 datePick" v-model="endDate"
                                                selectionMode="range" :manualInput="false" placeholder="End date" />
                                        </div>

                                        <!-- File Upload Block -->
                                        <div class="w-full">
                                            <div class="card flex flex-col items-center gap-6 p-3">

                                                <FileUpload ref="fileUploadRef" mode="basic" @select="onFileSelect"
                                                    customUpload auto chooseLabel="Choose banner image"
                                                    severity="primary" class="p-button-outlined" />

                                                <img v-if="src" :src="src" alt="Image"
                                                    class="shadow-md rounded-xl w-full sm:w-80" />

                                            </div>
                                        </div>

                                        <!-- Buttons -->
                                        <div class="w-full flex flex-col sm:flex-row sm:justify-between gap-2">
                                            <OutlineButton
                                                class="px-4 py-2 bg-blue-600 rounded text-sm text-main transition"
                                                @click="resetForm">
                                                Reset
                                            </OutlineButton>

                                            <PrimaryButton
                                                class="px-4 py-2 bg-green-600 text-white rounded text-sm transition"
                                                type="submit">
                                                Upload
                                            </PrimaryButton>
                                        </div>

                                    </form>

                                </TabPanel>

                                <!-- Email Panel -->
                                <TabPanel value="emailSettings">
                                    <div class="flex flex-col sm:flex-row h-full gap-4 pt-2">
                                        <!-- Desktop Tab List -->
                                        <div
                                            class="hidden sm:flex sm:flex-col w-full sm:w-1/4 border-b sm:border-b-0  border-gray-200 gap-2">
                                            <OutlineButton
                                                :class="['px-4 py-2 text-left w-full transition', emailTabValue === 'bookingConfirmation' ? 'primary-btn' : '']"
                                                @click="emailTabValue = 'bookingConfirmation'">
                                                Booking confirmation
                                            </OutlineButton>
                                            <OutlineButton
                                                :class="['px-4 text-left w-full transition', emailTabValue === 'changeEmail' ? 'primary-btn' : '']"
                                                @click="emailTabValue = 'changeEmail'">
                                                Change email request
                                            </OutlineButton>
                                        </div>

                                        <!-- Tab Panels / Content -->
                                        <div class="flex-1 bg-white shadow-sm rounded-lg">
                                            <!-- Mobile Accordion -->
                                            <div class="sm:hidden flex flex-col gap-2">

                                                <!-- Promo Banner -->
                                                <div>
                                                    <button
                                                        class="w-full text-left px-4 py-2 bg-gray-100 rounded font-semibold flex justify-between items-center"
                                                        @click="toggleAccordion('bookingConfirmation')">
                                                        Promo Banner
                                                        <span>{{ mobileAccordion === 'bookingConfirmation' ? '-' : '+'
                                                            }}</span>
                                                    </button>
                                                    <div v-show="mobileAccordion === 'bookingConfirmation'"
                                                        class="p-2 border border-gray-200 rounded mt-1">
                                                        <Editor v-model="value"  editorStyle="{height: '320px', backgroundColor: '#be185d', color: '#000'}" />
                                                    </div>
                                                </div>

                                                <!-- Email Settings -->
                                                <div>
                                                    <button
                                                        class="w-full text-left px-4 py-2 bg-gray-100 rounded font-semibold flex justify-between items-center"
                                                        @click="toggleAccordion('changeEmail')">
                                                        Email Settings
                                                        <span>{{ mobileAccordion === 'changeEmail' ? '-' : '+' }}</span>
                                                    </button>
                                                    <div v-show="mobileAccordion === 'changeEmail'"
                                                        class="p-2 border border-gray-200 rounded mt-1">
                                                        <Editor v-model="value" editorStyle="height: 320px" />
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Desktop Panels -->
                                            <div class="hidden sm:block">
                                                <div v-if="emailTabValue === 'bookingConfirmation'">
                                                    <Editor v-model="value" editorStyle="height: 320px" />
                                                </div>
                                                <div v-if="emailTabValue === 'changeEmail'">
                                                    <Editor v-model="value" editorStyle="height: 320px" />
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
import { Head } from "@inertiajs/vue3";
import { ref } from "vue";

import PrimaryButton from '@/Components/PrimaryButton.vue';
import OutlineButton from "@/Components/OutlineButton.vue";
import TextInput from '@/Components/TextInput.vue';

import Tabs from 'primevue/tabs';
import TabList from 'primevue/tablist';
import Tab from 'primevue/tab';
import TabPanels from 'primevue/tabpanels';
import TabPanel from 'primevue/tabpanel';
import DatePicker from 'primevue/datepicker';
import FileUpload from 'primevue/fileupload';
import Editor from 'primevue/editor';

// Reactive form fields
const promoName = ref("");
const startDate = ref("");
const endDate = ref("");
const dateRange = ref(null);
const src = ref(null);
const tabValue = ref("promoBanner");
const emailTabValue = ref("bookingConfirmation");
const fileUploadRef = ref(null);

// Single mobile accordion state
const mobileAccordion = ref(null);

function toggleAccordion(tab) {
  mobileAccordion.value = mobileAccordion.value === tab ? null : tab;
}
// Handle file selection
function onFileSelect(event) {
    const file = event.files[0];
    const reader = new FileReader();
    reader.onload = (e) => {
        src.value = e.target.result;
    };
    reader.readAsDataURL(file);
}

// Reset the form
function resetForm() {
    promoName.value = "";
    startDate.value = "";
    endDate.value = "";
    src.value = null;

    // Clear FileUpload component
    if (fileUploadRef.value) {
        fileUploadRef.value.clear();
    }
}

// Props for roles and currencies if needed
defineProps({
    roles: Array,
    currencies: Array
});

// Dummy submit handler
function submitForm() {
    console.log("Promo Name:", promoName.value);
    console.log("Date Range:", dateRange.value);
    console.log("Selected Image:", src.value);
}
</script>
