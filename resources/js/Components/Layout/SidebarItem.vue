<script setup>
import { Link, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'

const props = defineProps({
    key: {
        type: String,
        required: true,
    },

    href: {
        type: String,
        required: true,
    },

    exact: {
        type: Boolean,
        default: false,
    },
})

const page = usePage()

const active = computed(() => {
    if (props.exact) {
        return page.url.starts === props.href
    }

    return page.url.startsWith(props.href)
})

console.log("Active: ", active)
console.log("props.href: ", props.href)
</script>

<template>

    <Link
        :href="href"
        :class="[
            'group flex items-center gap-4 rounded-xl px-4 py-3 transition-all duration-200',
            active
                ? 'bg-indigo-600 text-white shadow-lg'
                : 'text-gray-600 hover:bg-indigo-50 hover:text-indigo-600'
        ]"
    >

        <slot />

        <!-- <component
            :is="icon"
            :class="[
                'h-5 w-5 transition-colors',
                active
                    ? 'text-white'
                    : 'text-gray-400 group-hover:text-indigo-600'
            ]"
        />

        <span class="font-medium">

            {{ title }}

        </span> -->

    </Link>

</template>