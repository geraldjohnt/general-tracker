<script setup>
import { ref } from 'vue';
import Sidebar from '@/Components/Layout/Sidebar.vue';
import Topbar from '@/Components/Layout/Topbar.vue';

const sidebarCollapsed = ref(false)
</script>

<template>
    <div class="min-h-screen bg-slate-100">

        <!-- Mobile Overlay -->
        <Transition
            enter-active-class="transition-opacity duration-300"
            leave-active-class="transition-opacity duration-300"
            enter-from-class="opacity-0"
            leave-to-class="opacity-0"
        >
            <div
                v-if="sidebarOpen"
                class="fixed inset-0 z-40 bg-black/50 lg:hidden"
                @click="sidebarOpen = false"
            />
        </Transition>

        <!-- Sidebar -->
        <Sidebar
            :collapsed="sidebarCollapsed"
        />

        <!-- Content -->
        <div
            :class="[
                'transition-all duration-300',
                sidebarCollapsed
                    ? 'lg:ml-20'
                    : 'lg:ml-72'
            ]"
        >

            <!-- Top Navigation -->
            <Topbar
                @toggle-sidebar="sidebarCollapsed = !sidebarCollapsed"
            />

            <!-- Header -->
            <header
                v-if="$slots.header"
                class="border-b border-gray-200 bg-white"
            >
                <div class="mx-auto max-w-7xl px-6 py-6">
                    <slot name="header" />
                </div>
            </header>

            <!-- Main -->
            <main class="p-6">
                <slot />
            </main>

        </div>

    </div>
</template>