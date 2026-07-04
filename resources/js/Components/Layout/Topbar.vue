<script setup>
import { computed } from 'vue'
import { usePage, Link } from '@inertiajs/vue3'
import { Menu, Search, Bell, ChevronDown } from 'lucide-vue-next'

const emit = defineEmits(['toggle-sidebar'])

const page = usePage()

const user = computed(() => page.props.auth.user)
</script>

<template>

    <header
        class="sticky top-0 z-30 border-b border-gray-200 bg-white">

        <div class="flex h-16 items-center justify-between px-6">

            <!-- Left -->

            <div 
                :class="[
                    'flex rounded-xl px-4 py-3 transition-all',
                    collapsed
                        ? 'justify-center'
                        : 'gap-4'
                ]
            ">

                <button
                    class="rounded-lg p-2 transition hover:bg-gray-100"
                    @click="emit('toggle-sidebar')">

                    <Menu class="h-6 w-6"/>

                </button>

                <div class="relative hidden md:block">

                    <Search
                        class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400"/>

                    <input
                        type="text"
                        placeholder="Search..."
                        class="w-80 rounded-xl border border-gray-300 bg-gray-50 py-2 pl-10 pr-4 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200"/>

                </div>

            </div>

            <!-- Right -->

            <div class="flex items-center gap-5">

                <!-- Notification -->

                <button
                    class="relative rounded-xl p-2 hover:bg-gray-100">

                    <Bell class="h-6 w-6 text-gray-600"/>

                    <span
                        class="absolute right-1 top-1 h-2 w-2 rounded-full bg-red-500"/>

                </button>

                <!-- User Dropdown -->

                <details class="relative">

                    <summary
                        class="flex cursor-pointer list-none items-center gap-3 rounded-xl p-2 hover:bg-gray-100">

                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-full bg-indigo-600 font-bold text-white">

                            {{ user?.last_name?.charAt(0).toUpperCase() }}{{ user?.first_name?.charAt(0).toUpperCase() }}

                        </div>

                        <div class="hidden text-left md:block">

                            <div
                                class="font-semibold text-gray-700">

                                {{ user?.last_name }}, {{ user?.first_name }}

                            </div>

                            <div
                                class="text-xs text-gray-500">

                                {{ user?.email }}

                            </div>

                        </div>

                        <ChevronDown
                            class="hidden h-4 w-4 text-gray-500 md:block"/>

                    </summary>

                    <div
                        class="absolute right-0 mt-3 w-60 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-xl">

                        <div class="border-b p-4">

                            <div class="font-semibold">

                                {{ user?.name }}

                            </div>

                            <div class="text-sm text-gray-500">

                                {{ user?.email }}

                            </div>

                        </div>

                        <Link
                            href="/profile"
                            class="block px-5 py-3 hover:bg-gray-50">

                            My Profile

                        </Link>

                        <Link
                            href="/settings"
                            class="block px-5 py-3 hover:bg-gray-50">

                            Settings

                        </Link>

                        <Link
                            :href="route('logout')"
                            method="post"
                            as="button"
                            class="block w-full px-5 py-3 text-left text-red-600 hover:bg-red-50">

                            Logout

                        </Link>

                    </div>

                </details>

            </div>

        </div>

    </header>

</template>