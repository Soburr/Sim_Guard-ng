<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

withDefaults(
    defineProps<{
        title?: string;
        description?: string;
        mode?: 'login' | 'register';
    }>(),
    {
        title: '',
        description: '',
        mode: 'login',
    },
);

const currentYear = new Date().getFullYear();

const setupSteps = [
    {
        label: '1',
        title: 'Create your vault account',
        body: 'Verify your email address to access your private dashboard.',
    },
    {
        label: '2',
        title: 'Add a SIM and linked banks',
        body: 'Tag banks once so USSD block codes are ready inside every alert.',
    },
    {
        label: '3',
        title: 'Set a separate alert line',
        body: 'Route DND-bypass SMS and WhatsApp alerts to a phone you carry.',
    },
];
</script>

<template>
    <div class="min-h-screen bg-[#F6F8FB] text-slate-900 antialiased lg:grid lg:grid-cols-12">
        <aside class="relative hidden flex-col justify-between overflow-hidden bg-[#0B1220] p-10 text-white lg:col-span-5 lg:flex xl:p-12">
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-0 bg-[linear-gradient(to_right,rgba(255,255,255,0.035)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,255,255,0.035)_1px,transparent_1px)] bg-[size:40px_40px] [mask-image:radial-gradient(ellipse_at_top_left,black_45%,transparent_90%)]"
            />

            <div class="relative">
                <Link href="/" class="inline-flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg border border-white/15 bg-white/10">
                        <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none">
                            <path
                                d="M6 3.5h8.2L19 8.3v10.2A2 2 0 0 1 17 20.5H6a2 2 0 0 1-2-2v-13a2 2 0 0 1 2-2Z"
                                stroke="#FFFFFF"
                                stroke-width="1.6"
                                stroke-linejoin="round"
                            />
                            <path
                                d="M8.5 11.5h7v4.5a1 1 0 0 1-1 1h-5a1 1 0 0 1-1-1v-4.5Zm2.3 0v5.5m2.4-5.5v5.5"
                                stroke="#10B981"
                                stroke-width="1.35"
                                stroke-linecap="round"
                            />
                        </svg>
                    </span>
                    <span class="flex flex-col leading-none">
                        <span class="flex items-center gap-1.5">
                            <span class="text-[15px] font-bold tracking-tight text-white">SIMGuard</span>
                            <span class="rounded border border-white/15 bg-white/10 px-1.5 py-0.5 font-mono text-[10px] font-semibold text-slate-300">NG</span>
                        </span>
                        <span class="mt-0.5 text-[11px] font-medium text-slate-400">SIM Vault &amp; Alert</span>
                    </span>
                </Link>

                <div class="mt-14">
                    <h2 class="text-[1.95rem] font-bold leading-[1.15] tracking-[-0.025em] text-white xl:text-[2.15rem]">
                        {{
                            mode === 'register'
                                ? 'Protect spare Nigerian lines before they are recycled.'
                                : 'Keep tabs on every dormant line from one place.'
                        }}
                    </h2>
                    <p class="mt-4 max-w-sm text-[14.5px] leading-relaxed text-slate-300">
                        {{
                            mode === 'register'
                                ? 'Set up automated 120-day Keep-Alive airtime renewals or silent 6-hour Watchdog monitoring across MTN, Airtel, Glo, and 9mobile.'
                                : 'Check countdown timers, wallet renewals, refund records, and USSD bank kill-switches linked to each monitored number.'
                        }}
                    </p>
                </div>

                <div v-if="mode === 'register'" class="mt-10 space-y-5 border-t border-white/10 pt-8">
                    <div v-for="step in setupSteps" :key="step.label" class="flex gap-3.5">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-md border border-white/15 bg-white/5 font-mono text-[11px] font-bold text-emerald-400">
                            {{ step.label }}
                        </span>
                        <div>
                            <p class="text-sm font-semibold text-white">{{ step.title }}</p>
                            <p class="mt-0.5 text-xs leading-relaxed text-slate-400">{{ step.body }}</p>
                        </div>
                    </div>
                </div>

                <div v-else class="mt-10 space-y-3">
                    <div class="rounded-xl border border-white/12 bg-slate-900/80 p-4">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2.5">
                                <svg viewBox="0 0 40 32" class="h-7 w-9 shrink-0">
                                    <path d="M4 0h27l9 9v19a4 4 0 0 1-4 4H4a4 4 0 0 1-4-4V4a4 4 0 0 1 4-4Z" fill="#FFCB05" />
                                    <rect x="7" y="8" width="26" height="16" rx="8" fill="#111827" />
                                    <text x="20" y="19" text-anchor="middle" fill="#FFCB05" font-size="8.5" font-weight="800" font-family="system-ui, sans-serif">MTN</text>
                                </svg>
                                <div>
                                    <p class="font-mono text-[13px] font-bold text-white tabular-nums">0803 000 0194</p>
                                    <p class="text-[11px] text-slate-400">Keep-Alive active</p>
                                </div>
                            </div>
                            <span class="rounded-full border border-emerald-500/30 bg-emerald-500/15 px-2.5 py-0.5 font-mono text-[11px] font-semibold text-emerald-300 tabular-nums">
                                114d left
                            </span>
                        </div>
                        <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-white/10">
                            <div class="h-full w-[94%] rounded-full bg-emerald-500" />
                        </div>
                    </div>

                    <div class="rounded-xl border border-white/12 bg-slate-900/80 p-4">
                        <div class="flex items-center justify-between gap-2 text-[11px]">
                            <span class="font-semibold text-slate-200">Last Watchdog probe</span>
                            <span class="font-mono text-amber-300">Quiet</span>
                        </div>
                        <p class="mt-1.5 text-xs leading-relaxed text-slate-400">
                            Silent checks run every 6 hours. Alerts go to your separate emergency phone and email with Wema (*945*911#) and Zenith (*966*911#) codes.
                        </p>
                    </div>
                </div>
            </div>

            <div class="relative mt-10 flex items-center justify-between border-t border-white/10 pt-6 text-xs text-slate-400">
                <p>No BVN, PIN, OTP, or bank password required.</p>
                <p class="font-mono text-slate-500">{{ currentYear }}</p>
            </div>
        </aside>

        <div class="relative flex min-h-screen flex-col lg:col-span-7">
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-0 bg-[linear-gradient(to_right,rgba(15,23,42,0.035)_1px,transparent_1px),linear-gradient(to_bottom,rgba(15,23,42,0.035)_1px,transparent_1px)] bg-[size:44px_44px] [mask-image:radial-gradient(ellipse_at_top,black_30%,transparent_85%)]"
            />

            <header class="relative flex h-16 items-center justify-between border-b border-slate-200/80 bg-white/85 px-4 backdrop-blur-sm sm:px-8 lg:border-b-0 lg:bg-transparent lg:backdrop-blur-none">
                <Link href="/" class="flex items-center gap-2 lg:hidden">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#0B1220]">
                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none">
                            <path
                                d="M6 3.5h8.2L19 8.3v10.2A2 2 0 0 1 17 20.5H6a2 2 0 0 1-2-2v-13a2 2 0 0 1 2-2Z"
                                stroke="#FFFFFF"
                                stroke-width="1.6"
                                stroke-linejoin="round"
                            />
                            <path
                                d="M8.5 11.5h7v4.5a1 1 0 0 1-1 1h-5a1 1 0 0 1-1-1v-4.5Z"
                                stroke="#10B981"
                                stroke-width="1.35"
                            />
                        </svg>
                    </span>
                    <span class="text-sm font-bold tracking-tight text-[#0B1220]">
                        SIMGuard <span class="font-mono text-[10px] font-semibold text-slate-500">NG</span>
                    </span>
                </Link>

                <Link
                    href="/"
                    class="ml-auto inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 transition-colors hover:text-[#0B1220]"
                >
                    <svg viewBox="0 0 20 20" class="h-3.5 w-3.5" fill="currentColor">
                        <path
                            fill-rule="evenodd"
                            d="M17 10a.75.75 0 0 1-.75.75H5.612l4.158 3.96a.75.75 0 1 1-1.04 1.08l-5.5-5.25a.75.75 0 0 1 0-1.08l5.5-5.25a.75.75 0 1 1 1.04 1.08L5.612 9.25H16.25A.75.75 0 0 1 17 10Z"
                            clip-rule="evenodd"
                        />
                    </svg>
                    <span>Back to home</span>
                </Link>
            </header>

            <main class="relative flex flex-1 items-center justify-center px-4 py-10 sm:px-8">
                <div class="w-full max-w-[430px]">
                    <div class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-[0_16px_40px_-16px_rgba(15,23,42,0.12)]">
                        <div class="h-1 bg-[#0B1220]" />
                        <div class="p-6 sm:p-8">
                            <div v-if="title || description" class="mb-6">
                                <h1 v-if="title" class="text-2xl font-bold tracking-[-0.02em] text-[#0B1220]">
                                    {{ title }}
                                </h1>
                                <p v-if="description" class="mt-1.5 text-sm leading-relaxed text-slate-600">
                                    {{ description }}
                                </p>
                            </div>

                            <slot />
                        </div>
                    </div>

                    <p class="mt-5 text-center text-xs text-slate-500">
                        SIMGuard never asks for your bank login, BVN, ATM PIN, or OTP codes.
                    </p>
                </div>
            </main>
        </div>
    </div>
</template>