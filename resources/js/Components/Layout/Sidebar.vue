<script setup>
import { computed } from 'vue';
import SidebarItem from '@/Components/Layout/SidebarItem.vue'
import { Link, usePage } from '@inertiajs/vue3'
import * as icons from 'lucide-vue-next'
import {LogOut, X} from 'lucide-vue-next'

const props = defineProps({
    collapsed: Boolean,
})

const emit = defineEmits(['close'])

const page = usePage()

const isActive = (url) => {
    return page.url.startsWith(url)
}

const menus = computed(() => page.props.menus);

// [
//     {
//         title: 'Dashboard',
//         icon: LayoutDashboard,
//         href: '/dashboard',
//     },
//     {
//         title: 'Projects',
//         icon: FolderKanban,
//         href: '/projects',
//     },
//     {
//         title: 'Users',
//         icon: Users,
//         href: '/users',
//     },
//     {
//         title: 'Reports',
//         icon: ChartColumn,
//         href: '/reports',
//     },
//     {
//         title: 'Documents',
//         icon: FileText,
//         href: '/documents',
//     },
//     {
//         title: 'Settings',
//         icon: Settings,
//         href: '/settings',
//     },
// ]
</script>

<template>
    <aside
        :class="[
            'fixed inset-y-0 left-0 z-50 border-r border-gray-200 bg-white shadow-xl transition-all duration-300',
            collapsed
                ? 'w-20'
                : 'w-72'
        ]"
    >

        <!-- Logo -->

        <div
            class="flex items-center justify-between border-b border-gray-200 px-6 py-5">

            <div
                :class="[
                    'flex items-center',
                    collapsed
                        ? 'justify-center'
                        : 'gap-3'
                ]"
            >

                <div
                    class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-600 text-xl font-bold text-white">

                    GT

                </div>

                <div
                    v-if="!collapsed"
                >

                    <h1 class="text-lg font-bold">

                        General Tracker

                    </h1>

                    <p class="text-xs text-gray-500">

                        Management System

                    </p>

                </div>

            </div>

            <button
                class="lg:hidden"
                @click="emit('close')">

                <X class="h-6 w-6"/>

            </button>

        </div>

        <!-- Navigation -->

        <div class="px-4 py-6">

            <p
                :class="[
                    'mb-3 text-xs font-semibold uppercase tracking-widest text-gray-400',
                    collapsed
                        ? 'px-1'
                        : 'px-4'
                ]"    
            >

                <span v-if="!collapsed">MAIN </span>MENU

            </p>

            <nav class="space-y-2">

                <SidebarItem
                    v-for="menu in menus"
                    :key="menu.title"
                    :href="menu.url"
                    :class="[
                        'flex items-center gap-4 rounded-xl px-4 py-3 transition-all',
                        isActive(menu.url)
                            ? 'bg-indigo-600 text-white shadow-lg'
                            : 'text-gray-600 hover:bg-gray-100 hover:text-indigo-600'
                    ]"
                >

                    <component
                        :is="icons[menu.icon]"
                        class="h-5 w-5"/>

                        <span
                            v-if="!collapsed"
                        >

                            {{ menu.title }}

                        </span>

                </SidebarItem>

            </nav>

        </div>

        <!-- Footer -->

        <div
            class="absolute bottom-0 left-0 right-0 border-t border-gray-200 p-4">

            <SidebarItem
                :href="route('logout')"
                method="post"
                as="button"
                :class="[
                    'flex w-full items-center rounded-xl px-4 py-3 text-red-500 transition hover:bg-red-50',
                    collapsed ? 'justify-center' : 'gap-4'
                ]"
            >

                <LogOut class="h-5 w-5 flex-shrink-0" />

                <span v-if="!collapsed">
                    Logout
                </span>

            </SidebarItem>

        </div>

    </aside>
</template>