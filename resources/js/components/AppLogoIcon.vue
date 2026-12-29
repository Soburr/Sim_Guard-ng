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
        :class="['rounded-[24%] dark:ring-1 dark:ring-white/15', className]"
        v-bind="$attrs"
    >
        <rect width="100" height="100" rx="24" fill="#0B1220" />
        <path
            d="M50 20C54.5 24.5 58 26.8 63 27.4L71 35.4V47C71 62.5 61.5 72.5 50 79C38.5 72.5 29 62.5 29 47V28.5C37 27.5 44 25 50 20Z"
            stroke="#34D399"
            stroke-width="3.8"
            stroke-linecap="round"
            stroke-linejoin="round"
        />
        <circle cx="50" cy="34.2" r="3.1" stroke="#34D399" stroke-width="2.8" />
        <path
            d="M50 37.3V44.2M42 44.2H58"
            stroke="#34D399"
            stroke-width="3.2"
            stroke-linecap="round"
        />
        <path
            d="M46.2 44.6V62.5L50 69.5L53.8 62.5V44.6"
            stroke="#34D399"
            stroke-width="2.6"
            stroke-linejoin="round"
        />
    </svg>
</template>