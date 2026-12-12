<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import { ChevronDown, LogOut, Settings, Shield } from 'lucide-vue-next';
import { computed, ref } from 'vue';

const page = usePage();
const user = computed(() => (page.props.auth as { user?: { name: string; email: string } })?.user);

const menuOpen = ref(false);

const initials = computed(() => {
    const name = user.value?.name || 'U';
    return name
        .split(' ')
        .map((part) => part[0])
        .slice(0, 2)
        .join('')
        .toUpperCase();
});

const logout = () => {
    router.post('/logout');
};
</script>

<template>
    <div class="min-h-screen bg-slate-50 text-slate-900">
        <!-- Full-Width Top Navigation Bar -->
        <header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/95 backdrop-blur-sm">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
                <!-- Brand Identity -->
                <Link href="/dashboard" class="flex items-center gap-3">
                    <div
                        class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-900 text-emerald-400 shadow-xs"
                    >
                        <Shield class="h-5 w-5" />
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-base font-extrabold tracking-tight text-slate-900">
                            SIMGuard
                        </span>
                        <span
                            class="rounded-md bg-emerald-50 px-1.5 py-0.5 text-[10px] font-extrabold tracking-wider text-emerald-700 ring-1 ring-emerald-600/20 uppercase"
                        >
                            NG
                        </span>
                    </div>
                </Link>

                <!-- User Account Dropdown -->
                <div v-if="user" class="relative">
                    <button
                        type="button"
                        class="flex items-center gap-2.5 rounded-xl border border-slate-200/80 bg-slate-50/70 px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-slate-300 hover:bg-slate-100"
                        @click="menuOpen = !menuOpen"
                    >
                        <span
                            class="flex h-7 w-7 items-center justify-center rounded-lg bg-slate-900 text-[11px] font-bold text-white"
                        >
                            {{ initials }}
                        </span>
                        <span class="hidden sm:inline">{{ user.name }}</span>
                        <ChevronDown class="h-3.5 w-3.5 text-slate-400" />
                    </button>

                    <div
                        v-if="menuOpen"
                        class="absolute right-0 mt-2 w-56 overflow-hidden rounded-2xl border border-slate-200 bg-white py-1.5 shadow-xl"
                        @mouseleave="menuOpen = false"
                    >
                        <div class="border-b border-slate-100 px-4 py-2.5">
                            <p class="truncate text-xs font-bold text-slate-900">{{ user.name }}</p>
                            <p class="truncate text-[11px] text-slate-500">{{ user.email }}</p>
                        </div>

                        <Link
                            href="/settings/profile"
                            class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-medium text-slate-700 hover:bg-slate-50"
                        >
                            <Settings class="h-3.5 w-3.5 text-slate-400" />
                            Account Settings
                        </Link>

                        <button
                            type="button"
                            class="flex w-full items-center gap-2.5 px-4 py-2.5 text-left text-xs font-medium text-red-600 hover:bg-red-50"
                            @click="logout"
                        >
                            <LogOut class="h-3.5 w-3.5" />
                            Log Out
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Full-Width Content Container -->
        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <slot />
        </main>
    </div>
</template>