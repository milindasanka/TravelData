<template>

    <Head title="Add New User" />

    <AuthenticatedLayout title="Add New Sub Agent">
        <Toast />
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Add New Sub Agent
            </h2>
        </template>

        <div class="py-6">
            <div class="mx-auto sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <form @submit.prevent="submitForm" class="grid grid-cols-1 lg:grid-cols-[1fr_auto_1fr] gap-8">
                            <!-- LEFT SIDE -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-semibold mb-1">Full Name *</label>
                                    <input v-model="form.name" type="text" placeholder="User Name"
                                        class="input-field" />
                                    <p v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold mb-1">NIC</label>
                                    <input v-model="form.nic" type="text" class="input-field" />
                                    <p v-if="form.errors.nic" class="text-red-500 text-xs mt-1">{{ form.errors.nic }}</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold mb-1">Email *</label>
                                    <input v-model="form.email" type="email" class="input-field" />
                                    <p v-if="form.errors.email" class="text-red-500 text-xs mt-1">{{ form.errors.email }}</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold mb-1">Passport#</label>
                                    <input v-model="form.passport" type="text" class="input-field" />
                                    <p v-if="form.errors.passport" class="text-red-500 text-xs mt-1">{{ form.errors.passport }}</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold mb-1">Password *</label>
                                    <input v-model="form.password" type="password" class="input-field" />
                                    <p v-if="form.errors.password" class="text-red-500 text-xs mt-1">{{ form.errors.password }}</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold mb-1">Confirm Password *</label>
                                    <input v-model="form.password_confirmation" type="password" class="input-field" />
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold mb-1">Country</label>
                                    <select v-model="form.country" class="input-field">
                                        <option value="">Select Country</option>
                                        <option v-for="country in countries" :key="country.code" :value="country.name">
                                            {{ country.name }}
                                        </option>
                                    </select>
                                    <p v-if="form.errors.country" class="text-red-500 text-xs mt-1">{{ form.errors.country }}</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold mb-1">Phone #</label>
                                    <input v-model="form.phone" type="text" class="input-field" />
                                    <p v-if="form.errors.phone" class="text-red-500 text-xs mt-1">{{ form.errors.phone }}</p>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-semibold mb-1">User Type *</label>
                                    <select v-model="form.role_id" class="input-field">
                                        <option value="">Select User Type</option>
                                        <option v-for="role in roles" :key="role.id" :value="role.id">
                                            {{ role.name }}
                                        </option>
                                    </select>
                                    <p v-if="form.errors.role_id" class="text-red-500 text-xs mt-1">{{ form.errors.role_id }}</p>
                                </div>


                                <div class="md:col-span-2">
                                    <label class="block text-sm font-semibold mb-1">Address</label>
                                    <textarea v-model="form.address" name="" id="" placeholder="Remark"
                                        class="w-full border border-main "></textarea>
                                    <p v-if="form.errors.address" class="text-red-500 text-xs mt-1">{{ form.errors.address }}</p>
                                </div>

                                <div class="md:col-span-2">
                                    <PrimaryButton type="submit" class="w-full mt-4 text-white py-2 rounded-lg"
                                        :disabled="form.processing"
                                        :class="{ 'opacity-50 cursor-not-allowed': form.processing }">
                                        <span v-if="form.processing">Creating...</span>
                                        <span v-else>+ Create User</span>
                                    </PrimaryButton>
                                </div>
                            </div>

                            <!-- DIVIDER -->
                            <div class="border-gray-300 mx-4 lg:border-l lg:h-auto lg:block border-t lg:border-t-0"
                                aria-hidden="true"></div>

                            <!-- RIGHT SIDE -->
                            <div class="space-y-6">
                                <div>
                                    <label class="block text-sm font-semibold mb-1">Profile Image</label>
                                    <input type="file" @change="handleFileUpload" class="file-input"
                                        accept="image/jpg,image/jpeg,image/png" />
                                    <p class="text-xs text-gray-500 mt-1">Accepted: JPG, JPEG, PNG (Max: 2MB)</p>
                                    <p v-if="form.errors.avatar" class="text-red-500 text-xs mt-1">{{ form.errors.avatar }}</p>
                                </div>

                                <div class="flex flex-col gap-2">
                                    <label class="flex items-center gap-2 cursor-pointer">
                                        <Checkbox v-model="form.sms_notification" :binary="true" />
                                        <span>Enable SMS Notification</span>
                                    </label>

                                    <label class="flex items-center gap-2 cursor-pointer">
                                        <Checkbox v-model="form.email_notification" :binary="true" />
                                        <span>Enable Email Notifications</span>
                                    </label>
                                </div>

                                <div class="border-t pt-4">
                                    <h2 class="text-lg font-semibold mb-3">Add Wallet</h2>

                                    <div class="space-y-3">
                                        <div>
                                            <label class="block text-sm font-semibold mb-1">Currency *</label>
                                            <select v-model="form.currency_id" class="input-field">
                                                <option value="">Select Currency</option>
                                                <option v-for="currency in currencies" :key="currency.id"
                                                    :value="currency.id">
                                                    {{ currency.key }} - {{ currency.value }}
                                                </option>
                                            </select>
                                            <p v-if="form.errors.currency_id" class="text-red-500 text-xs mt-1">{{ form.errors.currency_id }}</p>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-semibold mb-1">Topup Balance</label>
                                            <input v-model="form.balance" type="number" step="0.01" min="0"
                                                class="input-field" placeholder="0.00" />
                                            <p v-if="form.errors.balance" class="text-red-500 text-xs mt-1">{{ form.errors.balance }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, useForm, router } from "@inertiajs/vue3";
import { ref, onMounted, computed } from "vue";
import Checkbox from "primevue/checkbox";
import PrimaryButton from '@/Components/PrimaryButton.vue';
import countries from '@/data/countries.json'
import Toast from 'primevue/toast';
import { useToast } from 'primevue/usetoast';


const toast = useToast();
// Define props to receive roles and currencies from backend
const props = defineProps({
    roles: {
        type: Array,
        default: () => []
    },
    currencies: {
        type: Array,
        default: () => []
    }
});

// Load countries from JSON file
const loadCountries = async () => {
    try {
        const response = await fetch(countries);
        if (response.ok) {
            countries.value = await response.json();
        }
    } catch (error) {
        console.error('Error loading countries:', error);
        // Fallback countries
        countries.value = [
            { name: 'Sri Lanka', code: 'LK' },
            { name: 'United Arab Emirates', code: 'AE' },
            { name: 'India', code: 'IN' }
        ];
    }
};

// Use Inertia's useForm for better form handling
const form = useForm({
    name: "",
    email: "",
    avatar: null,
    password: "",
    password_confirmation: "",
    phone: "",
    role_id: "",
    currency_id: "",
    balance: "",
    nic: "",
    passport: "",
    country: "",
    address: "",
    sms_notification: false,
    email_notification: false,
    credit_amount: "",
});



const handleFileUpload = (event) => {
    const file = event.target.files[0];
    if (file) {
        // Validate file size (2MB max)
        if (file.size > 2 * 1024 * 1024) {
            toast.add({ 
                severity: 'error', 
                summary: 'File Too Large', 
                detail: 'Profile image must be less than 2MB', 
                life: 5000 
            });
            event.target.value = null; // Clear input
            form.avatar = null;
            return;
        }
        form.avatar = file;
    }
};

// Frontend validation
const validateForm = () => {
    form.clearErrors();
    let isValid = true;
    const errors = {};

    // Required field validations
    if (!form.name || form.name.trim() === '') {
        errors.name = 'Full name is required';
        isValid = false;
    }

    if (!form.email || form.email.trim() === '') {
        errors.email = 'Email is required';
        isValid = false;
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email)) {
        errors.email = 'Please enter a valid email address';
        isValid = false;
    }

    if (!form.password || form.password.trim() === '') {
        errors.password = 'Password is required';
        isValid = false;
    } else if (form.password.length < 8) {
        errors.password = 'Password must be at least 8 characters';
        isValid = false;
    }

    if (form.password !== form.password_confirmation) {
        errors.password = 'Passwords do not match';
        isValid = false;
    }

    if (!form.role_id) {
        errors.role_id = 'Please select a user type';
        isValid = false;
    }

    if (!form.currency_id) {
        errors.currency_id = 'Please select a currency';
        isValid = false;
    }

    // Set errors to form.errors for display
    if (!isValid) {
        Object.keys(errors).forEach(key => {
            form.setError(key, errors[key]);
        });

        // Show first error in toast
        const firstError = Object.values(errors)[0];
        toast.add({ 
            severity: 'error', 
            summary: 'Validation Error', 
            detail: firstError, 
            life: 5000 
        });
    }

    return isValid;
};

const submitForm = () => {
    // Run frontend validation first
    if (!validateForm()) {
        return;
    }

    form.post("/sub-agent/store", {
        onSuccess: () => {
            toast.add({ severity: 'success', summary: 'Success', detail: 'Agent created successfully!', life: 4000 })
            form.reset();
        },
        onError: (errors) => {
            // Show first validation error in toast
            const errorMessages = Object.values(errors);
            if (errorMessages.length > 0) {
                toast.add({ 
                    severity: 'error', 
                    summary: 'Validation Error', 
                    detail: errorMessages[0], 
                    life: 5000 
                });
            }
        }
    });
};

// Load countries when component mounts
onMounted(() => {
    loadCountries();
});
</script>

<style scoped>
.input-field {
    @apply w-full border border-gray-300 rounded-lg p-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:outline-none;
}

.file-input {
    @apply w-full text-sm border border-gray-300 rounded-lg p-2;
}

/* Responsive behavior */
@media (max-width: 1024px) {
    form {
        @apply grid-cols-1;
    }

    .divider {
        @apply hidden;
    }
}
</style>
