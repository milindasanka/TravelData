<template>
    <div class="p-6">
        <form @submit.prevent="submitForm" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <!-- LEFT -->
                <div class="space-y-4">
                    <div>
                        <label class="label">Full Name *</label>
                        <input v-model="form.name" class="input-field" />
                        <p v-if="errors.name" class="error">{{ errors.name }}</p>
                    </div>

                    <div>
                        <label class="label">NIC / Passport</label>
                        <input v-model="form.passport" class="input-field" />
                        <p v-if="errors.passport" class="error">{{ errors.passport }}</p>
                    </div>

                    <div>
                        <label class="label">User Type *</label>
                        <select v-model="form.role_id" class="input-field">
                            <option value="">Select User Type</option>
                            <option v-for="role in roles" :key="role.id" :value="role.id">
                                {{ role.name }}
                            </option>
                        </select>
                        <p v-if="errors.role_id" class="error">{{ errors.role_id }}</p>
                    </div>

                    <div>
                        <label class="label">Password *</label>
                        <input type="password" v-model="form.password" class="input-field" />
                        <p v-if="errors.password" class="error">{{ errors.password }}</p>
                    </div>
                </div>

                <!-- RIGHT -->
                <div class="space-y-4">
                    <div>
                        <label class="label">Email *</label>
                        <input type="email" v-model="form.email" class="input-field" />
                        <p v-if="errors.email" class="error">{{ errors.email }}</p>
                    </div>

                    <div>
                        <label class="label">Phone</label>
                        <input v-model="form.phone" class="input-field" />
                        <p v-if="errors.phone" class="error">{{ errors.phone }}</p>
                    </div>

                    <div>
                        <label class="label">Country *</label>
                        <select v-model="form.country" class="input-field">
                            <option value="">Select Country</option>
                            <option v-for="c in countries" :key="c.code" :value="c.name">
                                {{ c.name }}
                            </option>
                        </select>
                        <p v-if="errors.country" class="error">{{ errors.country }}</p>
                    </div>

                    <div>
                        <label class="label">Confirm Password *</label>
                        <input type="password" v-model="form.password_confirmation" class="input-field" />
                        <p v-if="errors.password_confirmation" class="error">{{ errors.password_confirmation }}</p>
                    </div>
                </div>
            </div>

            <div>
                <label class="label">Address</label>
                <textarea v-model="form.address" placeholder="Address" class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:outline-none" rows="3"></textarea>
                <p v-if="errors.address" class="error">{{ errors.address }}</p>
            </div>

            <div class="flex gap-3 justify-end pt-4">
                <!-- <button type="button" @click="dialogRef.close()" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors" :disabled="processing">
                    Cancel
                </button> -->
                <PrimaryButton type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed" :disabled="processing">
                    <span v-if="processing">Creating...</span>
                    <span v-else>Create User</span>
                </PrimaryButton>
            </div>
        </form>
    </div>
</template>

<script setup>
import { ref, onMounted, inject } from 'vue';
import Axios from 'axios';
import countriesData from '@/data/countries.json';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import OutlineButton from "@/Components/OutlineButton.vue";

// Inject dialogRef to access dialog data and methods
const dialogRef = inject('dialogRef');

// Get data from dialog
const agentId = dialogRef.value.data.agentId;
const roles = dialogRef.value.data.roles || [];

const processing = ref(false);
const countries = ref([]);
const errors = ref({});

const form = ref({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    phone: '',
    role_id: '',
    passport: '',
    country: '',
    address: '',
    agent_id: agentId
});

onMounted(() => {
    countries.value = countriesData;
    console.log('Agent ID:', agentId);
    console.log('Roles:', roles);
});

const submitForm = async () => {
    processing.value = true;
    errors.value = {};
    console.log('Form data:', form.value);

    try {
        await Axios.post('/sub-agent-profile/user/store', form.value);

        // Emit success event through dialogRef
        dialogRef.value.options.emits.onSuccess('User created successfully');

        // Close the dialog
        dialogRef.value.close();
    } catch (error) {
        if (error.response && error.response.status === 422) {
            errors.value = error.response.data.errors || {};
        } else {
            errors.value = { general: 'An error occurred while creating the user' };
        }
    } finally {
        processing.value = false;
    }
};
</script>

<style scoped>
.label {
    @apply block text-sm font-semibold mb-1;
}

.error {
    @apply text-red-500 text-xs mt-1;
}

.input-field {
    @apply w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:outline-none;
}
</style>
