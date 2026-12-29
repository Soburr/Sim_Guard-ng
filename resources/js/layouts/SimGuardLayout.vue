<script setup lang="ts">
import AppLogo from '@/components/AppLogo.vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { ChevronDown, LogOut } from 'lucide-vue-next';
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
        <header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/95 backdrop-blur-sm">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">

                <Link href="/dashboard" class="flex items-center">
                    <AppLogo theme="light" />
                </Link>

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

        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <slot />
        </main>
    </div>
</template>