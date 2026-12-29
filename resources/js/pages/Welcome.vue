<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

interface BankEntry {
    code?: string;
    key?: string;
    name?: string;
    short_name?: string;
    ussd_block_code?: string;
    color?: string;
    instructions?: string;
}

const props = withDefaults(
    defineProps<{
        banks?: BankEntry[];
    }>(),
    {
        banks: () => [],
    },
);

const page = usePage();
const isAuthenticated = computed(() =>
    Boolean((page.props as Record<string, any>).auth?.user),
);

const previewMode = ref<'keep_alive' | 'watchdog'>('keep_alive');
const openFaq = ref<number | null>(0);
const currentYear = new Date().getFullYear();

const carriers = [
    { name: 'MTN', label: 'MTN', bg: '#FFCB05', fg: '#111827', ring: '#F59E0B' },
    { name: 'Airtel', label: 'airtel', bg: '#E40000', fg: '#FFFFFF', ring: '#DC2626' },
    { name: 'Glo', label: 'glo', bg: '#00A859', fg: '#FFFFFF', ring: '#16A34A' },
    { name: '9mobile', label: '9m', bg: '#006B3F', fg: '#FFFFFF', ring: '#15803D' },
];

const fallbackBanks: BankEntry[] = [
    {
        short_name: 'Wema / ALAT',
        name: 'Wema Bank / ALAT',
        ussd_block_code: '*945*911#',
        color: '#7C3AED',
    },
    {
        short_name: 'Zenith',
        name: 'Zenith Bank',
        ussd_block_code: '*966*911#',
        color: '#DC2626',
    },
];

const displayBanks = computed(() =>
    props.banks.length > 0 ? props.banks : fallbackBanks,
);

const steps = [
    {
        num: '01',
        title: 'Vault your dormant lines',
        body: 'Add any inactive Nigerian SIM linked to a bank account and tag the banks attached to it. No BVN, PIN, or OTP required.',
    },
    {
        num: '02',
        title: 'Pick Keep-Alive or Watchdog',
        body: 'Automatically vend ₦50 airtime every 120 days to prevent deactivation, or probe the line silently every 6 hours for unexpected activity.',
    },
    {
        num: '03',
        title: 'Block USSD from any phone',
        body: 'If a dormant line suddenly wakes up on a tower, you get an instant alert on a separate emergency phone with one-tap bank kill-switch codes.',
    },
];

const faqs = [
    {
        q: 'Do you ever ask for my BVN, ATM PIN, or bank login?',
        a: 'Never. SIMGuard only stores the phone number you want protected, the banks linked to it, and the separate email/phone where you want emergency alerts sent.',
    },
    {
        q: 'What happens if a ₦50 airtime recharge fails?',
        a: 'Every Keep-Alive charge is protected by an atomic wallet refund. If a carrier times out or rejects delivery, the full ₦100 is returned to your wallet automatically.',
    },
    {
        q: 'Do I need the dormant SIM to freeze my bank account?',
        a: 'No. Every bank USSD kill-switch shown in your vault and emergency alerts can be dialled from any working Nigerian phone line.',
    },
    {
        q: 'Can I switch a SIM between Keep-Alive and Watchdog later?',
        a: 'Yes. Toggle modes anytime directly from your vault card—your remaining Keep-Alive countdown days stay preserved.',
    },
];

function toggleFaq(index: number) {
    openFaq.value = openFaq.value === index ? null : index;
}
</script>

<template>
    <Head title="SIMGuard NG — Protect Your Bank Accounts from Recycled SIMs" />

    <div class="min-h-screen bg-slate-50 text-slate-900 antialiased selection:bg-emerald-200 selection:text-slate-950">
        <!-- Navigation -->
        <header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/90 backdrop-blur-md">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3.5 sm:px-6 lg:px-8">
                <Link href="/" class="flex items-center gap-2.5">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-950 shadow-sm ring-1 ring-slate-800">
                        <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none">
                            <path
                                d="M6 3.5h8.2L19 8.3v10.2A2 2 0 0 1 17 20.5H6a2 2 0 0 1-2-2v-13a2 2 0 0 1 2-2Z"
                                fill="#10B981"
                                fill-opacity="0.18"
                                stroke="#10B981"
                                stroke-width="1.6"
                                stroke-linejoin="round"
                            />
                            <path
                                d="M8.5 11.5h7v4.5a1 1 0 0 1-1 1h-5a1 1 0 0 1-1-1v-4.5Zm2.3 0v5.5m2.4-5.5v5.5"
                                stroke="#34D399"
                                stroke-width="1.2"
                                stroke-linecap="round"
                            />
                        </svg>
                    </div>
                    <div class="leading-tight">
                        <div class="flex items-center gap-1.5">
                            <span class="text-base font-bold tracking-tight text-slate-950">SIMGuard</span>
                            <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[10px] font-semibold tracking-wide text-slate-600">NG</span>
                        </div>
                        <p class="hidden text-[11px] font-medium text-slate-500 sm:block">SIM Vault &amp; Alert</p>
                    </div>
                </Link>

                <nav class="hidden items-center gap-7 text-sm font-medium text-slate-600 md:flex">
                    <a href="#how-it-works" class="transition hover:text-slate-950">How it works</a>
                    <a href="#modes" class="transition hover:text-slate-950">Protection modes</a>
                    <a href="#kill-switches" class="transition hover:text-slate-950">USSD codes</a>
                    <a href="#pricing" class="transition hover:text-slate-950">Pricing</a>
                </nav>

                <div class="flex items-center gap-2.5">
                    <template v-if="isAuthenticated">
                        <Link
                            href="/dashboard"
                            class="inline-flex items-center gap-1.5 rounded-xl bg-slate-950 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800"
                        >
                            Open Vault
                            <svg viewBox="0 0 20 20" class="h-4 w-4" fill="currentColor">
                                <path
                                    fill-rule="evenodd"
                                    d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z"
                                    clip-rule="evenodd"
                                />
                            </svg>
                        </Link>
                    </template>
                    <template v-else>
                        <Link
                            href="/login"
                            class="rounded-xl px-3.5 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 hover:text-slate-950"
                        >
                            Sign in
                        </Link>
                        <Link
                            href="/register"
                            class="inline-flex items-center rounded-xl bg-slate-950 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800"
                        >
                            Protect a SIM
                        </Link>
                    </template>
                </div>
            </div>
        </header>

        <!-- Obsidian Hero -->
        <section class="relative overflow-hidden bg-slate-950 text-white">
            <!-- Ambient vault glow -->
            <div class="pointer-events-none absolute -top-24 left-1/4 h-96 w-96 rounded-full bg-emerald-500/15 blur-3xl" />
            <div class="pointer-events-none absolute right-0 bottom-0 h-80 w-80 rounded-full bg-amber-500/10 blur-3xl" />

            <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-4 py-16 sm:px-6 sm:py-20 lg:grid-cols-12 lg:gap-10 lg:px-8 lg:py-24">
                <!-- Left copy -->
                <div class="lg:col-span-7">
                    <div class="inline-flex items-center gap-2 rounded-full border border-emerald-500/30 bg-emerald-500/10 px-3 py-1 text-xs font-semibold text-emerald-300">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400" />
                        Built for Nigerian SIM &amp; USSD bank security
                    </div>

                    <h1 class="mt-5 text-4xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-[3.35rem] lg:leading-[1.08]">
                        Stop inactive SIMs from becoming someone else’s bank key.
                    </h1>

                    <p class="mt-5 max-w-2xl text-base leading-relaxed text-slate-300 sm:text-lg">
                        When a forgotten phone line stays dormant for months, telcos can recycle it—exposing every bank USSD profile still linked to that number.
                        <strong class="font-semibold text-white">SIMGuard NG</strong> keeps your lines alive automatically and alerts you the moment a parked SIM wakes up.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3.5">
                        <Link
                            :href="isAuthenticated ? '/dashboard' : '/register'"
                            class="inline-flex items-center gap-2 rounded-xl bg-emerald-500 px-6 py-3.5 text-sm font-bold text-slate-950 shadow-lg shadow-emerald-500/20 transition hover:bg-emerald-400"
                        >
                            {{ isAuthenticated ? 'Go to My Vault' : 'Create Free Vault' }}
                            <svg viewBox="0 0 20 20" class="h-4 w-4" fill="currentColor">
                                <path
                                    fill-rule="evenodd"
                                    d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z"
                                    clip-rule="evenodd"
                                />
                            </svg>
                        </Link>
                        <a
                            href="#how-it-works"
                            class="inline-flex items-center rounded-xl border border-slate-700 bg-slate-900/70 px-5 py-3.5 text-sm font-semibold text-slate-200 transition hover:border-slate-500 hover:text-white"
                        >
                            See how it works
                        </a>
                    </div>

                    <div class="mt-8 grid max-w-xl grid-cols-1 gap-3 border-t border-slate-800 pt-6 text-xs text-slate-400 sm:grid-cols-3">
                        <div class="flex items-center gap-2">
                            <svg viewBox="0 0 20 20" class="h-4 w-4 shrink-0 text-emerald-400" fill="currentColor">
                                <path
                                    fill-rule="evenodd"
                                    d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z"
                                    clip-rule="evenodd"
                                />
                            </svg>
                            <span>Zero bank passwords or BVN</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg viewBox="0 0 20 20" class="h-4 w-4 shrink-0 text-emerald-400" fill="currentColor">
                                <path
                                    fill-rule="evenodd"
                                    d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z"
                                    clip-rule="evenodd"
                                />
                            </svg>
                            <span>₦100 / 120-day Keep-Alive</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg viewBox="0 0 20 20" class="h-4 w-4 shrink-0 text-emerald-400" fill="currentColor">
                                <path
                                    fill-rule="evenodd"
                                    d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z"
                                    clip-rule="evenodd"
                                />
                            </svg>
                            <span>Auto-refund on failed top-ups</span>
                        </div>
                    </div>
                </div>

                <!-- Right interactive vault preview -->
                <div class="lg:col-span-5">
                    <div class="rounded-3xl border border-slate-800 bg-slate-900/90 p-4 shadow-2xl sm:p-5">
                        <!-- Mode switch tabs -->
                        <div class="mb-4 flex rounded-xl bg-slate-950 p-1 ring-1 ring-slate-800">
                            <button
                                type="button"
                                @click="previewMode = 'keep_alive'"
                                :class="[
                                    'flex-1 rounded-lg px-3 py-2 text-xs font-semibold transition',
                                    previewMode === 'keep_alive'
                                        ? 'bg-emerald-500/15 text-emerald-300 ring-1 ring-emerald-500/30'
                                        : 'text-slate-400 hover:text-slate-200',
                                ]"
                            >
                                Keep-Alive View
                            </button>
                            <button
                                type="button"
                                @click="previewMode = 'watchdog'"
                                :class="[
                                    'flex-1 rounded-lg px-3 py-2 text-xs font-semibold transition',
                                    previewMode === 'watchdog'
                                        ? 'bg-red-500/15 text-red-300 ring-1 ring-red-500/30'
                                        : 'text-slate-400 hover:text-slate-200',
                                ]"
                            >
                                Wake-Up Alert View
                            </button>
                        </div>

                        <!-- Card preview: Keep-Alive -->
                        <div
                            v-if="previewMode === 'keep_alive'"
                            class="overflow-hidden rounded-2xl bg-white text-slate-900 shadow-lg"
                        >
                            <div class="h-1.5 bg-emerald-500" />
                            <div class="p-5">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        <svg viewBox="0 0 44 36" class="h-10 w-12 shrink-0">
                                            <path
                                                d="M5 0h29l10 10v21a5 5 0 0 1-5 5H5a5 5 0 0 1-5-5V5a5 5 0 0 1 5-5Z"
                                                fill="#FFCB05"
                                            />
                                            <rect x="9" y="9" width="26" height="18" rx="9" fill="#111827" />
                                            <text
                                                x="22"
                                                y="21.5"
                                                text-anchor="middle"
                                                fill="#FFCB05"
                                                font-size="9.5"
                                                font-weight="800"
                                                font-family="system-ui, sans-serif"
                                            >
                                                MTN
                                            </text>
                                        </svg>
                                        <div>
                                            <p class="font-mono text-base font-bold tracking-tight text-slate-950">0801 111 1111</p>
                                            <p class="text-xs font-medium text-slate-500">Primary Reserve SIM</p>
                                        </div>
                                    </div>
                                    <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700 ring-1 ring-emerald-200">
                                        Keep-Alive
                                    </span>
                                </div>

                                <div class="mt-4 rounded-xl border border-slate-200 bg-slate-50 p-3.5">
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="font-semibold text-slate-700">Next Auto-Renewal</span>
                                        <span class="font-mono font-bold text-emerald-700">120 days left</span>
                                    </div>
                                    <div class="mt-2.5 h-2 overflow-hidden rounded-full bg-slate-200">
                                        <div class="h-full w-full rounded-full bg-emerald-500" />
                                    </div>
                                    <p class="mt-2 text-[11px] text-slate-500">
                                        Auto-vends ₦50 airtime · ₦100 total wallet charge
                                    </p>
                                </div>

                                <div class="mt-4">
                                    <div class="mb-2 flex items-center justify-between text-[11px] font-semibold tracking-wider text-slate-400 uppercase">
                                        <span>USSD Kill-Switches (2)</span>
                                        <span class="font-normal normal-case">Tap to dial</span>
                                    </div>
                                    <div class="space-y-2">
                                        <div class="flex items-center justify-between rounded-xl border border-slate-200 px-3 py-2 text-xs">
                                            <span class="flex items-center gap-2 font-semibold text-slate-800">
                                                <span class="h-2.5 w-2.5 rounded-full bg-purple-600" />
                                                Wema / ALAT
                                            </span>
                                            <span class="font-mono font-bold text-slate-900">*945*911#</span>
                                        </div>
                                        <div class="flex items-center justify-between rounded-xl border border-slate-200 px-3 py-2 text-xs">
                                            <span class="flex items-center gap-2 font-semibold text-slate-800">
                                                <span class="h-2.5 w-2.5 rounded-full bg-red-600" />
                                                Zenith
                                            </span>
                                            <span class="font-mono font-bold text-slate-900">*966*911#</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card preview: Watchdog Alert -->
                        <div
                            v-else
                            class="overflow-hidden rounded-2xl bg-white text-slate-900 shadow-lg ring-2 ring-red-500/70"
                        >
                            <div class="h-1.5 bg-red-500" />
                            <div class="p-5">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        <svg viewBox="0 0 44 36" class="h-10 w-12 shrink-0">
                                            <path
                                                d="M5 0h29l10 10v21a5 5 0 0 1-5 5H5a5 5 0 0 1-5-5V5a5 5 0 0 1 5-5Z"
                                                fill="#00A859"
                                            />
                                            <circle cx="22" cy="18" r="10.5" fill="#4ADE80" fill-opacity="0.35" />
                                            <text
                                                x="22"
                                                y="21.5"
                                                text-anchor="middle"
                                                fill="#FFFFFF"
                                                font-size="11"
                                                font-weight="800"
                                                font-family="system-ui, sans-serif"
                                            >
                                                glo
                                            </text>
                                        </svg>
                                        <div>
                                            <p class="font-mono text-base font-bold tracking-tight text-slate-950">0811 111 1111</p>
                                            <p class="text-xs font-medium text-slate-500">Parked Bank Line</p>
                                        </div>
                                    </div>
                                    <span class="inline-flex items-center gap-1 rounded-full bg-red-50 px-2.5 py-1 text-[11px] font-bold text-red-700 ring-1 ring-red-200">
                                        <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-red-600" />
                                        Woken Up!
                                    </span>
                                </div>

                                <div class="mt-4 rounded-xl border border-red-200 bg-red-50 p-3.5">
                                    <p class="text-xs font-bold text-red-800">Unauthorized Network Activity Detected</p>
                                    <p class="mt-1 text-[11px] leading-relaxed text-red-700">
                                        Alert dispatched via DND-bypass SMS, WhatsApp &amp; Email to your emergency phone. Dial a kill-switch immediately from any phone:
                                    </p>
                                </div>

                                <div class="mt-4 space-y-2">
                                    <div class="flex items-center justify-between rounded-xl border border-red-200 bg-red-50/50 px-3 py-2 text-xs">
                                        <span class="font-semibold text-slate-900">Wema / ALAT</span>
                                        <span class="rounded-lg bg-red-600 px-2.5 py-1 font-mono font-bold text-white">*945*911#</span>
                                    </div>
                                    <div class="flex items-center justify-between rounded-xl border border-red-200 bg-red-50/50 px-3 py-2 text-xs">
                                        <span class="font-semibold text-slate-900">Zenith</span>
                                        <span class="rounded-lg bg-red-600 px-2.5 py-1 font-mono font-bold text-white">*966*911#</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <p class="mt-3 text-center text-[11px] text-slate-400">
                            Live preview of the two SIM Vault modes · Sample numbers shown
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Carrier Coverage Strip -->
        <section class="border-b border-slate-200 bg-white">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-6 px-4 py-6 sm:px-6 lg:px-8">
                <p class="text-xs font-semibold tracking-wider text-slate-500 uppercase">
                    Works across all 4 major Nigerian networks
                </p>
                <div class="flex flex-wrap items-center gap-5 sm:gap-7">
                    <div v-for="carrier in carriers" :key="carrier.name" class="flex items-center gap-2">
                        <svg viewBox="0 0 44 36" class="h-6 w-7 shrink-0">
                            <path
                                d="M5 0h29l10 10v21a5 5 0 0 1-5 5H5a5 5 0 0 1-5-5V5a5 5 0 0 1 5-5Z"
                                :fill="carrier.bg"
                            />
                            <text
                                x="22"
                                y="22"
                                text-anchor="middle"
                                :fill="carrier.fg"
                                :font-size="carrier.label.length > 4 ? '9.5' : '11.5'"
                                font-weight="800"
                                font-family="system-ui, sans-serif"
                            >
                                {{ carrier.label }}
                            </text>
                        </svg>
                        <span class="text-sm font-semibold text-slate-700">{{ carrier.name }}</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- How It Works -->
        <section id="how-it-works" class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <p class="text-xs font-bold tracking-wider text-emerald-700 uppercase">How SIMGuard works</p>
                <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl">
                    Three steps to lock down your forgotten phone lines.
                </h2>
                <p class="mt-3 text-base text-slate-600">
                    Whether a SIM sits in a drawer at home or is already lost, you control what happens before an attacker can receive a single bank OTP.
                </p>
            </div>

            <div class="mt-12 grid gap-6 md:grid-cols-3">
                <article
                    v-for="step in steps"
                    :key="step.num"
                    class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs transition hover:-translate-y-0.5 hover:shadow-md"
                >
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-slate-950 font-mono text-sm font-bold text-emerald-400">
                        {{ step.num }}
                    </span>
                    <h3 class="mt-5 text-lg font-bold text-slate-950">{{ step.title }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ step.body }}</p>
                </article>
            </div>
        </section>

        <!-- Dual Protection Modes -->
        <section id="modes" class="border-y border-slate-200 bg-white py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="max-w-2xl">
                    <p class="text-xs font-bold tracking-wider text-slate-500 uppercase">Dual Protection Architecture</p>
                    <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl">
                        Choose prevention, detection—or both across different lines.
                    </h2>
                </div>

                <div class="mt-12 grid gap-6 lg:grid-cols-2">
                    <!-- Keep-Alive -->
                    <div class="overflow-hidden rounded-3xl border border-slate-800 bg-slate-950 p-8 text-white shadow-xl">
                        <div class="inline-flex items-center gap-2 rounded-full bg-emerald-500/15 px-3 py-1 text-xs font-semibold text-emerald-300 ring-1 ring-emerald-500/30">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-400" />
                            Mode 1 · Keep-Alive
                        </div>
                        <h3 class="mt-5 text-2xl font-bold">Keep your line active automatically.</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-300">
                            Best for spare or diaspora SIMs you still own. SIMGuard automatically vends ₦50 airtime every 120 days so your line logs activity with the telco and never gets recycled.
                        </p>
                        <ul class="mt-6 space-y-3 text-sm text-slate-200">
                            <li class="flex items-start gap-2.5">
                                <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-emerald-400" />
                                <span>120-day live countdown on every vault card</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-emerald-400" />
                                <span>Instant manual <strong class="font-semibold text-white">Renew · ₦100</strong> button anytime</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-emerald-400" />
                                <span>Full ₦100 atomic refund if the telco rejects delivery</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Watchdog -->
                    <div class="overflow-hidden rounded-3xl border border-amber-200 bg-amber-50/50 p-8 text-slate-900 shadow-sm">
                        <div class="inline-flex items-center gap-2 rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800 ring-1 ring-amber-300">
                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500" />
                            Mode 2 · Watchdog
                        </div>
                        <h3 class="mt-5 text-2xl font-bold text-slate-950">Get alerted the moment a parked SIM wakes up.</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">
                            Best for lost, damaged, or already deactivated numbers you can't use. Silent network probes watch for sudden tower reconnection without sending texts to the line.
                        </p>
                        <ul class="mt-6 space-y-3 text-sm text-slate-700">
                            <li class="flex items-start gap-2.5">
                                <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-amber-500" />
                                <span>Checks tower silence every 6 hours automatically</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-amber-500" />
                                <span>Multi-channel alert: DND-bypass SMS, WhatsApp &amp; HTML Email</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-amber-500" />
                                <span>One-tap <code class="rounded bg-white px-1.5 py-0.5 font-mono text-xs font-semibold text-red-700 ring-1 ring-amber-200">tel:</code> bank USSD kill-switches sent inside the alert</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- USSD Bank Kill-Switches -->
        <section id="kill-switches" class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
                <div class="max-w-2xl">
                    <p class="text-xs font-bold tracking-wider text-red-600 uppercase">Emergency USSD Registry</p>
                    <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl">
                        Bank kill-switches armed and ready inside every alert.
                    </h2>
                    <p class="mt-3 text-base text-slate-600">
                        Tag the banks linked to each SIM once. When an incident happens, you don't waste minutes searching Google for the block code.
                    </p>
                </div>
                <span class="font-mono text-xs font-semibold text-slate-500">
                    {{ displayBanks.length }} {{ displayBanks.length === 1 ? 'bank' : 'banks' }} configured
                </span>
            </div>

            <div class="mt-10 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div
                    v-for="(bank, idx) in displayBanks"
                    :key="bank.code ?? bank.key ?? bank.short_name ?? idx"
                    class="flex items-center justify-between rounded-2xl border border-slate-200 bg-white px-4 py-3.5 shadow-xs"
                >
                    <div class="flex min-w-0 items-center gap-2.5">
                        <span
                            class="h-2.5 w-2.5 shrink-0 rounded-full"
                            :style="{ backgroundColor: bank.color || '#0F172A' }"
                        />
                        <span class="truncate text-sm font-semibold text-slate-900">
                            {{ bank.short_name || bank.name }}
                        </span>
                    </div>
                    <span
                        v-if="bank.ussd_block_code"
                        class="ml-2 shrink-0 rounded-lg bg-slate-100 px-2 py-1 font-mono text-xs font-bold text-slate-900"
                    >
                        {{ bank.ussd_block_code }}
                    </span>
                </div>
            </div>
        </section>

        <!-- Transparent Pricing -->
        <section id="pricing" class="border-t border-slate-200 bg-white py-20">
            <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
                <div class="rounded-3xl border border-slate-200 bg-slate-50 p-8 shadow-sm sm:p-10">
                    <div class="grid items-center gap-8 md:grid-cols-12">
                        <div class="md:col-span-7">
                            <p class="text-xs font-bold tracking-wider text-emerald-700 uppercase">Simple pay-as-you-go wallet</p>
                            <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-950">
                                No surprise monthly subscriptions.
                            </h2>
                            <p class="mt-3 text-sm leading-relaxed text-slate-600">
                                Fund your SIMGuard wallet via Paystack whenever you want. Only pay when a Keep-Alive renewal actually runs—and keep full ledger visibility down to the kobo.
                            </p>
                        </div>
                        <div class="rounded-2xl border border-slate-800 bg-slate-950 p-6 text-white md:col-span-5">
                            <p class="text-xs font-semibold tracking-wider text-slate-400 uppercase">Keep-Alive Renewal</p>
                            <div class="mt-2 flex items-baseline gap-1.5">
                                <span class="font-mono text-4xl font-extrabold text-white">₦100</span>
                                <span class="text-sm text-slate-400">/ 120 days</span>
                            </div>
                            <p class="mt-3 text-xs leading-relaxed text-slate-300">
                                Includes <strong class="text-emerald-400">₦50 airtime</strong> delivered directly to your SIM + <strong class="text-white">₦50 service fee</strong>. Automatically refunded if the network fails to deliver.
                            </p>
                            <Link
                                :href="isAuthenticated ? '/dashboard' : '/register'"
                                class="mt-5 inline-flex w-full items-center justify-center rounded-xl bg-emerald-500 px-4 py-2.5 text-sm font-bold text-slate-950 transition hover:bg-emerald-400"
                            >
                                {{ isAuthenticated ? 'Fund Wallet' : 'Start Protecting' }}
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ -->
        <section class="mx-auto max-w-3xl px-4 py-20 sm:px-6 lg:px-8">
            <h2 class="text-center text-3xl font-extrabold tracking-tight text-slate-950">
                Common questions
            </h2>
            <div class="mt-8 space-y-3">
                <div
                    v-for="(item, idx) in faqs"
                    :key="item.q"
                    class="overflow-hidden rounded-2xl border border-slate-200 bg-white"
                >
                    <button
                        type="button"
                        @click="toggleFaq(idx)"
                        class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-sm font-semibold text-slate-950 transition hover:bg-slate-50"
                    >
                        <span>{{ item.q }}</span>
                        <span class="shrink-0 font-mono text-lg text-slate-400">
                            {{ openFaq === idx ? '−' : '+' }}
                        </span>
                    </button>
                    <div
                        v-if="openFaq === idx"
                        class="border-t border-slate-100 px-5 py-4 text-sm leading-relaxed text-slate-600"
                    >
                        {{ item.a }}
                    </div>
                </div>
            </div>
        </section>

        <!-- Bottom CTA -->
        <section class="mx-auto max-w-7xl px-4 pb-20 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-3xl bg-slate-950 px-6 py-14 text-center text-white shadow-xl sm:px-12">
                <h2 class="mx-auto max-w-2xl text-3xl font-extrabold tracking-tight sm:text-4xl">
                    Park your spare lines with peace of mind.
                </h2>
                <p class="mx-auto mt-3 max-w-xl text-sm text-slate-300 sm:text-base">
                    Set up your first SIM card and arm your bank USSD kill-switches in under two minutes.
                </p>
                <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
                    <Link
                        :href="isAuthenticated ? '/dashboard' : '/register'"
                        class="rounded-xl bg-emerald-500 px-6 py-3 text-sm font-bold text-slate-950 transition hover:bg-emerald-400"
                    >
                        {{ isAuthenticated ? 'Open Vault Dashboard' : 'Create Free Account' }}
                    </Link>
                    <Link
                        v-if="!isAuthenticated"
                        href="/login"
                        class="rounded-xl border border-slate-700 px-6 py-3 text-sm font-semibold text-slate-200 transition hover:border-slate-500 hover:text-white"
                    >
                        Sign in
                    </Link>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="border-t border-slate-200 bg-white">
            <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-3 px-4 py-8 text-xs text-slate-500 sm:flex-row sm:px-6 lg:px-8">
                <p>© {{ currentYear }} SIMGuard NG. Built to protect Nigerian bank-linked phone lines.</p>
                <p>SIMGuard never requests bank PINs, BVNs, card numbers, or OTP codes.</p>
            </div>
        </footer>
    </div>
</template>