<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3'
import { ref, onMounted } from 'vue'
import axios from 'axios'
import {
    Eye,
    Plus,
    Pencil,
    Trash2,
} from 'lucide-vue-next'

const page = usePage()
const menus = computed(() => page.props.menus);

// const roles = [
//     { id: 1, name: 'Super Admin' },
//     { id: 2, name: 'Admin' },
//     { id: 3, name: 'Manager' },
//     { id: 4, name: 'Staff' },
// ]
const roles = ref([])

const loadRoles = async () => {
    try {
        const { data } = await axios.get(route('roles.get'))

        roles.value = data
    } catch (error) {
        console.error(error)
    }
}

onMounted(() => {
    loadRoles()
})

console.log("Roles: ", roles);

const actions = [
    { key: 'view', icon: Eye, title: 'View' },
    { key: 'create', icon: Plus, title: 'Create' },
    { key: 'update', icon: Pencil, title: 'Update' },
    { key: 'delete', icon: Trash2, title: 'Delete' },
]

// const menus = [
//     {
//         id: 1,
//         title: 'Dashboard',
//     },
//     {
//         id: 2,
//         title: 'Projects',
//     },
//     {
//         id: 3,
//         title: 'Users',
//     },
//     {
//         id: 4,
//         title: 'Reports',
//     },
//     {
//         id: 5,
//         title: 'Documents',
//     },
//     {
//         id: 6,
//         title: 'Settings',
//     },
// ]
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <div class="space-y-6">
    
            <div>
    
                <h1 class="text-2xl font-bold">
                    Role Permissions
                </h1>
    
                <p class="mt-1 text-sm text-gray-500">
                    Configure which roles can access each menu and what actions are allowed.
                </p>
    
            </div>
    
            <div class="overflow-x-auto rounded-xl border bg-white shadow-sm">
    
                <table class="min-w-max w-full">
    
                    <thead class="bg-gray-100">
    
                        <tr>
    
                            <th
                                class="sticky left-0 z-20 min-w-64 bg-gray-100 px-6 py-4 text-left">
    
                                Menu
    
                            </th>
    
                            <th
                                v-for="role in roles"
                                :key="role.id"
                                class="min-w-44 px-6 py-4 text-center font-semibold">
    
                                {{ role.name }}
    
                            </th>
    
                        </tr>
    
                    </thead>
    
                    <tbody>
    
                        <tr
                            v-for="menu in menus"
                            :key="menu.id"
                            class="border-t hover:bg-gray-50">
    
                            <td
                                class="sticky left-0 bg-white px-6 py-5 font-medium">
    
                                {{ menu.title }}
    
                            </td>
    
                            <td
                                v-for="role in roles"
                                :key="role.id"
                                class="px-6 py-4">
    
                                <div class="flex justify-center gap-3">
    
                                    <label
                                        v-for="action in actions"
                                        :key="action.key"
                                        :title="action.title"
                                        class="flex flex-col items-center gap-2 cursor-pointer">
    
                                        <input
                                            type="checkbox"
                                            class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
    
                                        <component
                                            :is="action.icon"
                                            class="h-4 w-4 text-gray-500"
                                        />
    
                                    </label>
    
                                </div>
    
                            </td>
    
                        </tr>
    
                    </tbody>
    
                </table>
    
            </div>
    
            <div class="flex justify-end">
    
                <button
                    class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-indigo-700">
    
                    Save Changes
    
                </button>
    
            </div>
    
        </div>
    </AuthenticatedLayout>
</template>