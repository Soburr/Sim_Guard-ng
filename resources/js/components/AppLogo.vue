<script setup lang="ts">
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { computed } from 'vue';

interface Props {
    theme?: 'auto' | 'light' | 'dark';
    size?: 'sm' | 'md';
    subtitle?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    theme: 'auto',
    size: 'md',
    subtitle: false,
});

const iconClasses = computed(() => [
    props.size === 'sm' ? 'h-8 w-8' : 'h-9 w-9',
    props.theme === 'dark' ? 'ring-1 ring-white/15' : '',
]);

const titleClasses = computed(() => [
    props.size === 'sm' ? 'text-sm' : 'text-[15px]',
    'font-bold tracking-tight',
    props.theme === 'dark'
        ? 'text-white'
        : props.theme === 'light'
          ? 'text-[#0B1220]'
          : 'text-[#0B1220] dark:text-white',
]);

const badgeClasses = computed(() => [
    'rounded px-1.5 py-0.5 font-mono text-[10px] font-semibold',
    props.theme === 'dark'
        ? 'border border-white/15 bg-white/10 text-slate-300'
        : props.theme === 'light'
          ? 'bg-slate-100 text-slate-600'
          : 'bg-slate-100 text-slate-600 dark:border dark:border-white/15 dark:bg-white/10 dark:text-slate-300',
]);

const subtitleClasses = computed(() => [
    'mt-0.5 text-[11px] font-medium',
    props.theme === 'dark'
        ? 'text-slate-400'
        : props.theme === 'light'
          ? 'text-slate-500'
          : 'text-slate-500 dark:text-slate-400',
]);
</script>

<template>
    <div class="inline-flex items-center gap-2.5">
        <AppLogoIcon :class="iconClasses" />
        <div class="flex flex-col leading-none group-data-[collapsible=icon]:hidden">
            <span class="flex items-center gap-1.5">
                <span :class="titleClasses">SIMGuard</span>
                <span :class="badgeClasses">NG</span>
            </span>
            <span v-if="subtitle" :class="subtitleClasses">SIM Vault &amp; Alert</span>
        </div>
    </div>
</template>