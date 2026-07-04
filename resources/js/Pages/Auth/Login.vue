<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: Boolean,
    status: String,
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
        <Head title="Login" />

        <div class="min-h-screen bg-gradient-to-br from-slate-100 via-blue-50 to-indigo-100 flex items-center justify-center p-6">

            <div class="w-full max-w-6xl bg-white rounded-3xl shadow-2xl overflow-hidden grid md:grid-cols-2">

                <!-- LEFT PANEL -->
                <div class="hidden md:flex flex-col justify-between bg-gradient-to-br from-indigo-600 to-blue-500 text-white p-12">

                    <div>
                        <div
                            class="w-16 h-16 rounded-2xl bg-white/20 flex items-center justify-center text-3xl font-bold">
                            GT
                        </div>

                        <h1 class="mt-10 text-5xl font-bold leading-tight">
                            Welcome Back
                        </h1>

                        <p class="mt-5 text-blue-100 text-lg">
                            Sign in to continue to your dashboard and manage your
                            General Tracker.
                        </p>
                    </div>

                    <div>
                        <img
                            src="/images/login.svg"
                            class="w-full opacity-90"
                        />
                    </div>

                </div>

                <!-- RIGHT PANEL -->
                <div class="p-10 md:p-16">

                    <h2 class="text-4xl font-bold text-gray-800">
                        Sign In
                    </h2>

                    <p class="mt-2 text-gray-500">
                        Enter your account credentials below.
                    </p>

                    <div
                        v-if="status"
                        class="mt-6 rounded-lg bg-green-100 p-3 text-green-700">
                        {{ status }}
                    </div>

                    <form
                        class="mt-8 space-y-6"
                        @submit.prevent="submit">

                        <!-- Email -->
                        <div>

                            <label
                                class="text-sm font-semibold text-gray-700">
                                Email Address
                            </label>

                            <input
                                v-model="form.email"
                                type="email"
                                autocomplete="username"
                                placeholder="Enter your email"
                                class="mt-2 w-full rounded-xl border border-gray-300 px-5 py-3 focus:border-indigo-500 focus:ring-indigo-500"/>

                            <InputError
                                class="mt-2"
                                :message="form.errors.email"/>

                        </div>

                        <!-- Password -->
                        <div>

                            <label
                                class="text-sm font-semibold text-gray-700">
                                Password
                            </label>

                            <input
                                v-model="form.password"
                                type="password"
                                autocomplete="current-password"
                                placeholder="Enter your password"
                                class="mt-2 w-full rounded-xl border border-gray-300 px-5 py-3 focus:border-indigo-500 focus:ring-indigo-500"/>

                            <InputError
                                class="mt-2"
                                :message="form.errors.password"/>

                        </div>

                        <!-- Remember -->
                        <div class="flex justify-between items-center">

                            <label class="flex items-center gap-2">

                                <Checkbox
                                    name="remember"
                                    v-model:checked="form.remember"/>

                                <span class="text-sm text-gray-600">
                                    Remember me
                                </span>

                            </label>

                            <Link
                                v-if="canResetPassword"
                                :href="route('password.request')"
                                class="text-sm text-indigo-600 hover:text-indigo-800">

                                Forgot Password?

                            </Link>

                            <Link
                                :href="route('register')"
                                class="text-sm text-indigo-600 hover:text-indigo-800">

                                Register

                            </Link>

                        </div>

                        <!-- Login Button -->
                        <button
                            :disabled="form.processing"
                            class="w-full rounded-xl bg-indigo-600 py-3 font-semibold text-white transition hover:bg-indigo-700 disabled:opacity-50">

                            Sign In

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </GuestLayout>
</template>