<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <GuestLayout>

        <Head title="Log in" />

        <div v-if="status" class="mb-4 text-sm font-medium text-green-600">
            {{ status }}
        </div>

        <div class="login100-pic js-tilt" data-tilt>
            <img src="/images/Login_v1/images/img-02.png" style="width:75%;margin-left:auto;margin-right:auto;">
        </div>

        <div class="login100-form validate-form"
            style="background-color:#FFF;padding:20px 20px 20px 20px;border-radius:12px;">
            <div class="row" style="width:100%;text-align: center !important;padding:10px;margin:0;" align="center">
                <img src="/images/travel-data-logo-cropped.png" style="width:75%;margin-left:auto;margin-right:auto;">
            </div>
            <form @submit.prevent="submit">
                <div class="wrap-input100 validate-input" data-validate="Valid email is required: ex@abc.xyz">
                    <TextInput
                        id="email"
                        type="email"
                        class="input100 mt-1 block w-full"
                        v-model="form.email"
                        placeholder="User Email"
                        required
                        autofocus
                        autocomplete="username"
                    />
                    <span class="focus-input100"></span>
                    <!-- <span class="symbol-input100 float-right">
                        <i class="fa fa-envelope" aria-hidden="true"></i>
                    </span> -->
                </div>
                <InputError class="mt-2" :message="form.errors.email" />
                <div class="wrap-input100 validate-input" data-validate="Password is required">
                    <TextInput
                        id="password"
                        type="password"
                        class="input100 mt-1 block w-full"
                        v-model="form.password"
                        placeholder="Password"
                        required
                        autocomplete="current-password"
                    />
                    <span class="focus-input100"></span>
                    <!-- <span class="symbol-input100">
                        <i class="fa fa-lock" aria-hidden="true"></i>
                    </span> -->
                    <InputError class="mt-2" :message="form.errors.password" />
                </div>
                <div class="container-login100-form-btn">
                <PrimaryButton
                        id="signInBtn"
                        class="login100-form-btn"
                        :class="{ 'opacity-25': form.processing }"
                        :disabled="form.processing"
                        type="submit"
                    >
                        Login
                    </PrimaryButton>
                </div>

            </form>

        </div>
    </GuestLayout>
</template>
