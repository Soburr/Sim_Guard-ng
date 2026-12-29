<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

defineOptions({
    inheritAttrs: false,
});

interface Props {
    className?: HTMLAttributes['class'];
}

defineProps<Props>();
</script>

<template>
    <svg
        xmlns="http://www.w3.org/2000/svg"
        viewBox="0 0 100 100"
        fill="none"
        aria-hidden="true"
        :class="['shrink-0 rounded-[24%] dark:ring-1 dark:ring-white/15', className]"
        v-bind="$attrs"
    >
        <rect width="100" height="100" rx="24" fill="#0B1220" />
        <path
            d="M50 18Q56.4 22.6 63.1 25.3L73 35.2V46C73 64 62 74 50 82C38 74 27 64 27 46V28Q39 26 50 18Z"
            stroke="#34D399"
            stroke-width="4.4"
            stroke-linecap="round"
            stroke-linejoin="round"
        />
        <circle cx="50" cy="33.5" r="3.2" stroke="#34D399" stroke-width="2.8" />
        <path
            d="M50 37V44.5M42.5 44.5H57.5"
            stroke="#34D399"
            stroke-width="3.2"
            stroke-linecap="round"
        />
        <path
            d="M46.8 45V62.5L50 69L53.2 62.5V45"
            stroke="#34D399"
            stroke-width="2.6"
            stroke-linejoin="round"
        />
    </svg>
</template>