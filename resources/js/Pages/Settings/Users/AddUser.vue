<template>

    <Head title="Add New User" />

    <AuthenticatedLayout title="Add New User">
        <Toast />

        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Add New User
            </h2>
        </template>

        <div class="py-6">
            <div class="mx-auto sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">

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
                                    </div>

                                    <div>
                                        <label class="label">User Type *</label>
                                        <select v-model="form.role_id" class="input-field">
                                            <option value="">Select User Type</option>
                                            <option v-for="role in roles" :key="role.id" :value="role.id">
                                                {{ role.name }}
                                            </option>
                                        </select>
                                    </div>

                                    <div>
                                        <label class="label">Password *</label>
                                        <input type="password" v-model="form.password" class="input-field" />
                                    </div>


                                </div>

                                <!-- RIGHT -->
                                <div class="space-y-4">
                                    <div>
                                        <label class="label">Email *</label>
                                        <input type="email" v-model="form.email" class="input-field" />
                                    </div>

                                    <div>
                                        <label class="label">Phone</label>
                                        <input v-model="form.phone" class="input-field" />
                                    </div>

                                    <div>
                                        <label class="label">Country *</label>
                                        <select v-model="form.country" class="input-field">
                                            <option value="">Select Country</option>
                                            <option v-for="c in countries" :key="c.code" :value="c.name">
                                                {{ c.name }}
                                            </option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="label">Confirm Password *</label>
                                        <input type="password" v-model="form.password_confirmation"
                                            class="input-field" />
                                    </div>
                                    <!-- <div v-if="currencies.length">
                                        <label class="label">Currency</label>
                                        <select v-model="form.currency_id" class="input-field">
                                            <option value="">Select Currency</option>
                                            <option v-for="currency in currencies" :key="currency.id"
                                                :value="currency.id">
                                                {{ currency.value }} - {{ currency.key }}
                                            </option>
                                        </select>
                                    </div> -->


                                </div>
                            </div>

                            <!-- <PrimaryButton :disabled="processing">
                                {{ processing ? 'Creating...' : '+ Create User' }}
                            </PrimaryButton> -->

                            <div>
                                <label class="label">Address</label>

                                <textarea v-model="form.address" name="" id="" placeholder="Remark"
                                    class="w-full border border-main "></textarea>
                            </div>
                            <div class="grid place-items-center pt-4">
                                <PrimaryButton type="submit"
                                    class="w-full flex col-sm-4 px-8 py-2 text-white rounded-lg" :disabled="processing">
                                    <span v-if="processing">Creating...</span>
                                    <span v-else>+ Create User</span>
                                </PrimaryButton>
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
import { Head, useForm, router, usePage } from "@inertiajs/vue3";
import { ref, computed, onMounted } from "vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import Toast from "primevue/toast";
import { useToast } from "primevue/usetoast";
import countriesData from "@/data/countries.json";

const toast = useToast();
const page = usePage();

const roles = computed(() => page.props.roles ?? []);
const currencies = computed(() => page.props.currencies ?? []);

const processing = ref(false);
const countries = ref([]);

onMounted(() => {
    countries.value = countriesData;
});

const form = useForm({
    name: "",
    email: "",
    password: "",
    password_confirmation: "",
    phone: "",
    role_id: "",
    currency_id: "",
    passport: "",
    country: "",
    address: ""
});

const errors = ref({});

const submitForm = () => {
    processing.value = true;

    router.post("/users/store", form, {
        onSuccess: () => {
            toast.add({
                severity: "success",
                summary: "Success",
                detail: "User created successfully",
                life: 4000
            });
            router.visit("/users");
        },
        onError: err => errors.value = err,
        onFinish: () => processing.value = false
    });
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
