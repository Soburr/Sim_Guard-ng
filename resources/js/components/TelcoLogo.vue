<script setup lang="ts">
import type { TelcoSlug } from '@/types/simguard';

withDefaults(
    defineProps<{
        telco: TelcoSlug;
        size?: 'sm' | 'md';
    }>(),
    {
        size: 'md',
    },
);
</script>

<template>
    <div
        class="relative inline-flex shrink-0 items-center justify-center overflow-hidden shadow-xs select-none"
        :class="size === 'sm' ? 'h-9 w-11' : 'h-11 w-14'"
        :title="telco.toUpperCase()"
    >
        <!-- MTN SIM Emblem -->
        <svg
            v-if="telco === 'mtn'"
            viewBox="0 0 64 50"
            class="h-full w-full"
            aria-label="MTN"
        >
            <path
                d="M6 2 H48 L60 14 V44 A4 4 0 0 1 56 48 H6 A4 4 0 0 1 2 44 V6 A4 4 0 0 1 6 2 Z"
                fill="#FFCB05"
                stroke="#E5B500"
                stroke-width="1.5"
            />
            <ellipse
                cx="31"
                cy="26"
                rx="22"
                ry="12.5"
                fill="none"
                stroke="#003865"
                stroke-width="2.4"
            />
            <text
                x="31"
                y="30.5"
                text-anchor="middle"
                fill="#003865"
                font-family="Arial Black, Impact, sans-serif"
                font-weight="900"
                font-size="13"
                letter-spacing="0.5"
            >
                MTN
            </text>
        </svg>

        <!-- Airtel SIM Emblem -->
        <svg
            v-else-if="telco === 'airtel'"
            viewBox="0 0 64 50"
            class="h-full w-full"
            aria-label="Airtel"
        >
            <path
                d="M6 2 H48 L60 14 V44 A4 4 0 0 1 56 48 H6 A4 4 0 0 1 2 44 V6 A4 4 0 0 1 6 2 Z"
                fill="#E40000"
                stroke="#C20000"
                stroke-width="1.5"
            />
            <!-- Airtel Wave Mark -->
            <path
                d="M23 19 C23 11, 38 9, 41 16 C43 21, 35 24, 30 22 C27 21, 29 16, 33 16"
                fill="none"
                stroke="#FFFFFF"
                stroke-width="2.6"
                stroke-linecap="round"
            />
            <text
                x="31"
                y="38"
                text-anchor="middle"
                fill="#FFFFFF"
                font-family="system-ui, -apple-system, sans-serif"
                font-weight="800"
                font-size="12.5"
                letter-spacing="-0.3"
            >
                airtel
            </text>
        </svg>

        <!-- Glo SIM Emblem -->
        <svg
            v-else-if="telco === 'glo'"
            viewBox="0 0 64 50"
            class="h-full w-full"
            aria-label="Glo"
        >
            <path
                d="M6 2 H48 L60 14 V44 A4 4 0 0 1 56 48 H6 A4 4 0 0 1 2 44 V6 A4 4 0 0 1 6 2 Z"
                fill="#008751"
                stroke="#006E41"
                stroke-width="1.5"
            />
            <circle cx="31" cy="25" r="15.5" fill="#50B651" />
            <text
                x="31"
                y="30"
                text-anchor="middle"
                fill="#FFFFFF"
                font-family="system-ui, -apple-system, sans-serif"
                font-weight="900"
                font-size="14"
                letter-spacing="-0.5"
            >
                glo
            </text>
        </svg>

        <!-- 9mobile SIM Emblem -->
        <svg
            v-else
            viewBox="0 0 64 50"
            class="h-full w-full"
            aria-label="9mobile"
        >
            <path
                d="M6 2 H48 L60 14 V44 A4 4 0 0 1 56 48 H6 A4 4 0 0 1 2 44 V6 A4 4 0 0 1 6 2 Z"
                fill="#005A32"
                stroke="#004425"
                stroke-width="1.5"
            />
            <circle cx="29" cy="18" r="6" fill="none" stroke="#A6CE39" stroke-width="3" />
            <path
                d="M35 18 V27 C35 32, 29 34, 24 31"
                fill="none"
                stroke="#A6CE39"
                stroke-width="3"
                stroke-linecap="round"
            />
            <text
                x="31"
                y="43"
                text-anchor="middle"
                fill="#FFFFFF"
                font-family="system-ui, -apple-system, sans-serif"
                font-weight="700"
                font-size="9.5"
                letter-spacing="0.2"
            >
                9mobile
            </text>
        </svg>
    </div>
</template>