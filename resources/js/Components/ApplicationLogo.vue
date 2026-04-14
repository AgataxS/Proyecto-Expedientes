<script setup>
defineOptions({ inheritAttrs: false })

defineProps({
    src: { type: String, default: null },
    alt: { type: String, default: 'Logo' },
})
</script>

<template>
    <img
        v-if="src"
        :src="src"
        :alt="alt"
        v-bind="$attrs"
    />

    <svg
        v-else
        v-bind="$attrs"
        viewBox="0 0 48 48"
        fill="none"
        aria-hidden="true"
    >
        <path
            d="M14 8h14.5c1 0 2 .4 2.7 1.1l4.6 4.2c.8.8 1.2 1.8 1.2 2.9V36c0 2.8-2.2 5-5 5H14c-2.8 0-5-2.2-5-5V13c0-2.8 2.2-5 5-5Z"
            stroke="currentColor"
            stroke-width="2.2"
            stroke-linejoin="round"
        />
        <path
            d="M28.5 8.2V14c0 1.1.9 2 2 2h6"
            stroke="currentColor"
            stroke-width="2.2"
            stroke-linecap="round"
            stroke-linejoin="round"
        />
        <path
            d="M16 23h16M16 29h12"
            stroke="currentColor"
            stroke-width="2.2"
            stroke-linecap="round"
            opacity=".55"
        />
    </svg>
</template>
