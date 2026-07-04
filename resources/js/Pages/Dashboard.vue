<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>

        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">
                        Dashboard
                    </h2>
                    <p class="text-sm text-gray-500">
                        Welcome back! Here's what's happening today.
                    </p>
                </div>

                <button
                    class="rounded-xl bg-indigo-600 px-5 py-2 text-white hover:bg-indigo-700 transition">
                    + New Project
                </button>
            </div>
        </template>

        <div class="py-8">

            <div class="mx-auto max-w-7xl space-y-6">

                <!-- Statistics -->
                <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-4">

                    <div class="rounded-2xl bg-white p-6 shadow">
                        <p class="text-sm text-gray-500">
                            Total Users
                        </p>

                        <h1 class="mt-3 text-4xl font-bold">
                            2,431
                        </h1>

                        <p class="mt-2 text-green-600 text-sm">
                            ▲ 8.3% this month
                        </p>
                    </div>

                    <div class="rounded-2xl bg-white p-6 shadow">
                        <p class="text-sm text-gray-500">
                            Active Projects
                        </p>

                        <h1 class="mt-3 text-4xl font-bold">
                            52
                        </h1>

                        <p class="mt-2 text-blue-600 text-sm">
                            12 New
                        </p>
                    </div>

                    <div class="rounded-2xl bg-white p-6 shadow">
                        <p class="text-sm text-gray-500">
                            Completed Tasks
                        </p>

                        <h1 class="mt-3 text-4xl font-bold">
                            1,294
                        </h1>

                        <p class="mt-2 text-green-600 text-sm">
                            94% Completion
                        </p>
                    </div>

                    <div class="rounded-2xl bg-white p-6 shadow">
                        <p class="text-sm text-gray-500">
                            Revenue
                        </p>

                        <h1 class="mt-3 text-4xl font-bold">
                            $48,900
                        </h1>

                        <p class="mt-2 text-red-500 text-sm">
                            ▼ 2%
                        </p>
                    </div>

                </div>

                <!-- Charts -->

                <div class="grid gap-6 lg:grid-cols-3">

                    <div class="rounded-2xl bg-white p-6 shadow lg:col-span-2">

                        <div class="flex justify-between mb-6">

                            <h3 class="text-lg font-semibold">
                                Monthly Overview
                            </h3>

                            <button
                                class="text-indigo-600 text-sm">
                                View Report
                            </button>

                        </div>

                        <div
                            class="h-80 rounded-xl border-2 border-dashed border-gray-300 flex items-center justify-center text-gray-400">

                            Monthly Line Chart

                        </div>

                    </div>

                    <div class="rounded-2xl bg-white p-6 shadow">

                        <h3 class="text-lg font-semibold mb-6">
                            Task Status
                        </h3>

                        <div
                            class="h-80 rounded-xl border-2 border-dashed border-gray-300 flex items-center justify-center text-gray-400">

                            Doughnut Chart

                        </div>

                    </div>

                </div>

                <!-- Bottom Section -->

                <div class="grid gap-6 lg:grid-cols-3">

                    <!-- Recent Activity -->

                    <div class="rounded-2xl bg-white shadow p-6 lg:col-span-2">

                        <h3 class="text-lg font-semibold mb-6">
                            Recent Activities
                        </h3>

                        <table class="w-full">

                            <thead>

                                <tr class="border-b">

                                    <th class="text-left py-3">
                                        User
                                    </th>

                                    <th class="text-left">
                                        Action
                                    </th>

                                    <th class="text-left">
                                        Date
                                    </th>

                                </tr>

                            </thead>

                            <tbody>

                                <tr
                                    class="border-b hover:bg-gray-50">

                                    <td class="py-4">
                                        John Doe
                                    </td>

                                    <td>
                                        Created a Project
                                    </td>

                                    <td>
                                        Today
                                    </td>

                                </tr>

                                <tr
                                    class="border-b hover:bg-gray-50">

                                    <td class="py-4">
                                        Jane Smith
                                    </td>

                                    <td>
                                        Updated Task
                                    </td>

                                    <td>
                                        Yesterday
                                    </td>

                                </tr>

                                <tr
                                    class="hover:bg-gray-50">

                                    <td class="py-4">
                                        Mark Lee
                                    </td>

                                    <td>
                                        Completed Project
                                    </td>

                                    <td>
                                        2 days ago
                                    </td>

                                </tr>

                            </tbody>

                        </table>

                    </div>

                    <!-- Quick Stats -->

                    <div class="rounded-2xl bg-white shadow p-6">

                        <h3 class="text-lg font-semibold mb-6">
                            Quick Stats
                        </h3>

                        <div class="space-y-5">

                            <div>

                                <div class="flex justify-between mb-2">

                                    <span>
                                        Storage
                                    </span>

                                    <span>
                                        80%
                                    </span>

                                </div>

                                <div class="h-2 rounded bg-gray-200">

                                    <div
                                        class="h-2 rounded bg-indigo-600 w-4/5">
                                    </div>

                                </div>

                            </div>

                            <div>

                                <div class="flex justify-between mb-2">

                                    <span>
                                        Memory
                                    </span>

                                    <span>
                                        64%
                                    </span>

                                </div>

                                <div class="h-2 rounded bg-gray-200">

                                    <div
                                        class="h-2 rounded bg-green-500 w-2/3">
                                    </div>

                                </div>

                            </div>

                            <div>

                                <div class="flex justify-between mb-2">

                                    <span>
                                        CPU
                                    </span>

                                    <span>
                                        28%
                                    </span>

                                </div>

                                <div class="h-2 rounded bg-gray-200">

                                    <div
                                        class="h-2 rounded bg-red-500 w-1/4">
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </AuthenticatedLayout>

</template>