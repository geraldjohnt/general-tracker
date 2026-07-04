<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { Eye, EyeOff } from 'lucide-vue-next';

const form = useForm({
    first_name: '',
    last_name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const showPassword = ref(false);
const showConfirmPassword = ref(false);

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Register" />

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
                            Welcome
                        </h1>

                        <p class="mt-5 text-blue-100 text-lg">
                            Register to continue to your dashboard and manage your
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
                        Register
                    </h2>

                    <p class="mt-2 text-gray-500">
                        Enter your account details below.
                    </p>

                    <div
                        v-if="status"
                        class="mt-6 rounded-lg bg-green-100 p-3 text-green-700">
                        {{ status }}
                    </div>

                    <form
                        class="mt-8 space-y-6"
                        @submit.prevent="submit">

                        <!-- Name -->
                         <div class="grid grid-cols-2 gap-4">
                             <div>
     
                                 <label
                                     class="text-sm font-semibold text-gray-700">
                                     First Name
                                 </label>
     
                                 <input
                                     v-model="form.first_name"
                                     type="text"
                                     autocomplete="first_name"
                                     placeholder="First Name"
                                     class="mt-2 w-full rounded-xl border border-gray-300 px-5 py-3 focus:border-indigo-500 focus:ring-indigo-500"/>
     
                                 <InputError
                                     class="mt-2"
                                     :message="form.errors.first_name"/>
     
                             </div>

                             <div>
     
                                 <label
                                     class="text-sm font-semibold text-gray-700">
                                     Last Name
                                 </label>
     
                                 <input
                                     v-model="form.last_name"
                                     type="text"
                                     autocomplete="last_name"
                                     placeholder="Last Name"
                                     class="mt-2 w-full rounded-xl border border-gray-300 px-5 py-3 focus:border-indigo-500 focus:ring-indigo-500"/>
     
                                 <InputError
                                     class="mt-2"
                                     :message="form.errors.last_name"/>
     
                             </div>
                         </div>

                        <!-- Email -->
                        <div>

                            <label
                                class="text-sm font-semibold text-gray-700">
                                Email
                            </label>

                            <input
                                v-model="form.email"
                                type="email"
                                autocomplete="email"
                                placeholder="Email"
                                class="mt-2 w-full rounded-xl border border-gray-300 px-5 py-3 focus:border-indigo-500 focus:ring-indigo-500"/>

                            <InputError
                                class="mt-2"
                                :message="form.errors.email"/>

                        </div>

                        <!-- Password -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700">
                                Password
                            </label>

                            <div class="relative mt-2">

                                <TextInput
                                    :type="showPassword ? 'text' : 'password'"
                                    class="block w-full rounded-xl border-gray-300 pr-12"
                                    v-model="form.password"
                                />

                                <button
                                    type="button"
                                    @click="showPassword = !showPassword"
                                    class="absolute inset-y-0 right-3 flex items-center text-gray-400 hover:text-indigo-600"
                                >
                                    <Eye v-if="!showPassword" class="h-5 w-5" />
                                    <EyeOff v-else class="h-5 w-5" />
                                </button>
                                
                            </div>
                            
                            <InputError
                                class="mt-2"
                                :message="form.errors.password"/>
                        </div>

                        <!-- Password -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700">
                                Confirm Password
                            </label>

                            <div class="relative mt-2">

                                <TextInput
                                    :type="showConfirmPassword ? 'text' : 'password'"
                                    class="block w-full rounded-xl border-gray-300 pr-12"
                                    v-model="form.password_confirmation"
                                />

                                <button
                                    type="button"
                                    @click="showConfirmPassword = !showConfirmPassword"
                                    class="absolute inset-y-0 right-3 flex items-center text-gray-400 hover:text-indigo-600"
                                >
                                    <Eye v-if="!showConfirmPassword" class="h-5 w-5" />
                                    <EyeOff v-else class="h-5 w-5" />
                                </button>
                                
                            </div>
                            
                            <InputError
                                class="mt-2"
                                :message="form.errors.password_confirmation"/>
                        </div>

                        <!-- Remember -->
                        <div class="flex justify-between items-center">

                            <Link
                                :href="route('login')"
                                class="text-sm text-indigo-600 hover:text-indigo-800">

                                Already have an account?

                            </Link>

                        </div>

                        <!-- Login Button -->
                        <button
                            :disabled="form.processing"
                            class="w-full rounded-xl bg-indigo-600 py-3 font-semibold text-white transition hover:bg-indigo-700 disabled:opacity-50">

                            Register

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </GuestLayout>
</template>