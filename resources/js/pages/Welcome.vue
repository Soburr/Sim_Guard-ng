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

const alertTriggered = ref(false);
const bankQuery = ref('');
const copiedKey = ref<string | null>(null);
const openFaq = ref<number | null>(0);
const currentYear = new Date().getFullYear();

const fallbackBanks: BankEntry[] = [
    {
        key: 'wema',
        short_name: 'Wema / ALAT',
        name: 'Wema Bank / ALAT',
        ussd_block_code: '*945*911#',
        color: '#7C3AED',
    },
    {
        key: 'zenith',
        short_name: 'Zenith',
        name: 'Zenith Bank',
        ussd_block_code: '*966*911#',
        color: '#DC2626',
    },
];

const allBanks = computed(() =>
    props.banks.length > 0 ? props.banks : fallbackBanks,
);

const filteredBanks = computed(() => {
    const q = bankQuery.value.trim().toLowerCase();
    if (!q) return allBanks.value;

    return allBanks.value.filter((bank) => {
        const name = (bank.name || '').toLowerCase();
        const shortName = (bank.short_name || '').toLowerCase();
        const code = (bank.ussd_block_code || '').toLowerCase();
        return name.includes(q) || shortName.includes(q) || code.includes(q);
    });
});

const carriers = [
    { name: 'MTN', short: 'MTN', fill: '#FFCB05', text: '#111827' },
    { name: 'Airtel', short: 'airtel', fill: '#E40000', text: '#FFFFFF' },
    { name: 'Glo', short: 'glo', fill: '#00A859', text: '#FFFFFF' },
    { name: '9mobile', short: '9m', fill: '#006B3F', text: '#FFFFFF' },
];

const sampleLedger = [
    {
        title: 'Keep-Alive renewal (0803 000 0194)',
        meta: 'MTN Airtime VTU, ₦50 airtime + ₦50 fee',
        status: 'Success',
        amount: '-₦100.00',
        tone: 'success',
    },
    {
        title: 'Keep-Alive refund (0803 000 0194)',
        meta: 'Automatic reversal after carrier rejection',
        status: 'Refunded',
        amount: '+₦100.00',
        tone: 'refund',
    },
    {
        title: 'Keep-Alive hold (0803 000 0194)',
        meta: 'Held inside locked transaction',
        status: 'Reversed',
        amount: '-₦100.00',
        tone: 'muted',
    },
    {
        title: 'Wallet deposit via Paystack',
        meta: 'Ref: SG_2026_DEMO_01',
        status: 'Settled',
        amount: '+₦2,500.00',
        tone: 'credit',
    },
];

const faqs = [
    {
        q: 'Do you require my BVN, ATM PIN, OTP, or bank login?',
        a: 'No. SIMGuard stores only the phone number you want tracked, the banks you link to it, and the separate email or phone line that should receive emergency alerts.',
    },
    {
        q: 'What happens if a scheduled ₦50 airtime top-up fails?',
        a: 'Each renewal runs inside a database transaction with row locking. Pending requests are re-checked with the vending provider before finalizing. If delivery fails, the full ₦100.00 returns to your wallet automatically.',
    },
    {
        q: 'Can I freeze a bank USSD profile without having the dormant SIM?',
        a: 'Yes. Bank emergency restriction codes such as *945*911# and *966*911# can be dialled from any working Nigerian phone line.',
    },
    {
        q: 'What if my emergency phone number has DND enabled?',
        a: 'Emergency SMS messages are dispatched over the DND-bypass transactional route, paired with WhatsApp and HTML email alerts for redundancy.',
    },
    {
        q: 'Can I switch a SIM between Keep-Alive and Watchdog later?',
        a: 'Yes. You can switch modes from the dashboard card footer at any time. Remaining days on the Keep-Alive countdown are preserved.',
    },
];

function bankId(bank: BankEntry, idx: number): string {
    return String(bank.code ?? bank.key ?? bank.short_name ?? idx);
}

function telHref(code?: string): string {
    return code ? `tel:${code.replace(/#/g, '%23')}` : '#';
}

async function copyCode(code: string | undefined, key: string) {
    if (!code) return;
    try {
        await navigator.clipboard.writeText(code);
    } catch {
        const input = document.createElement('input');
        input.value = code;
        document.body.appendChild(input);
        input.select();
        document.execCommand('copy');
        document.body.removeChild(input);
    }
    copiedKey.value = key;
    window.setTimeout(() => {
        if (copiedKey.value === key) copiedKey.value = null;
    }, 1800);
}

function toggleFaq(idx: number) {
    openFaq.value = openFaq.value === idx ? null : idx;
}
</script>

<template>
    <Head title="SIMGuard NG | SIM Vault and Emergency Alert Platform" />

    <div class="min-h-screen bg-white text-slate-900 antialiased">
        <header class="sticky top-0 z-40 border-b border-slate-200/90 bg-white/95 backdrop-blur-md">
            <div class="mx-auto flex h-[68px] max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
                <Link href="/" class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#0B1220] shadow-sm">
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
                            <span class="text-[15px] font-bold tracking-tight text-[#0B1220]">SIMGuard</span>
                            <span class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[10px] font-semibold text-slate-600">NG</span>
                        </span>
                        <span class="mt-0.5 text-[11px] font-medium text-slate-500">SIM Vault &amp; Alert</span>
                    </span>
                </Link>

                <nav class="hidden items-center gap-7 text-[13.5px] font-medium text-slate-600 md:flex">
                    <a href="#how-it-works" class="transition-colors hover:text-[#0B1220]">How it works</a>
                    <a href="#alerts" class="transition-colors hover:text-[#0B1220]">Emergency alerts</a>
                    <a href="#ussd-directory" class="transition-colors hover:text-[#0B1220]">USSD directory</a>
                    <a href="#pricing" class="transition-colors hover:text-[#0B1220]">Pricing</a>
                </nav>

                <div class="flex items-center gap-2.5">
                    <template v-if="isAuthenticated">
                        <Link
                            href="/dashboard"
                            class="inline-flex items-center gap-1.5 rounded-lg bg-[#0B1220] px-4 py-2 text-[13.5px] font-semibold text-white shadow-sm transition-colors hover:bg-slate-800"
                        >
                            <span>Open vault</span>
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
                            class="rounded-lg px-3.5 py-2 text-[13.5px] font-semibold text-slate-700 transition-colors hover:bg-slate-100 hover:text-[#0B1220]"
                        >
                            Sign in
                        </Link>
                        <Link
                            href="/register"
                            class="inline-flex items-center rounded-lg bg-[#0B1220] px-4 py-2 text-[13.5px] font-semibold text-white shadow-sm transition-colors hover:bg-slate-800"
                        >
                            Create account
                        </Link>
                    </template>
                </div>
            </div>
        </header>

        <main>
            <section class="relative overflow-hidden border-b border-slate-200 bg-[#F6F8FB]">
                <div
                    aria-hidden="true"
                    class="pointer-events-none absolute inset-0 bg-[linear-gradient(to_right,rgba(15,23,42,0.045)_1px,transparent_1px),linear-gradient(to_bottom,rgba(15,23,42,0.045)_1px,transparent_1px)] bg-[size:44px_44px] [mask-image:radial-gradient(ellipse_at_top_center,black_40%,transparent_90%)]"
                />

                <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-4 py-14 sm:px-6 sm:py-20 lg:grid-cols-12 lg:gap-10 lg:px-8 lg:py-24">
                    <div class="lg:col-span-5">
                        <h1 class="text-[2.25rem] font-bold tracking-[-0.03em] text-[#0B1220] sm:text-[2.95rem] sm:leading-[1.07]">
                            Protect bank accounts tied to dormant Nigerian SIMs.
                        </h1>

                        <p class="mt-5 max-w-[46ch] text-[15.5px] leading-[1.65] text-slate-600 sm:text-base">
                            When a mobile line sits inactive, telcos can disconnect and recycle it to someone else. SIMGuard keeps spare numbers alive with scheduled airtime and alerts a separate phone if a parked SIM ever reconnects to a tower.
                        </p>

                        <div class="mt-8 flex flex-wrap items-center gap-3">
                            <Link
                                :href="isAuthenticated ? '/dashboard' : '/register'"
                                class="inline-flex items-center gap-2 rounded-lg bg-[#0B1220] px-5 py-3 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-slate-800"
                            >
                                <span>{{ isAuthenticated ? 'Go to dashboard' : 'Open free vault' }}</span>
                                <svg viewBox="0 0 20 20" class="h-4 w-4" fill="currentColor">
                                    <path
                                        fill-rule="evenodd"
                                        d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z"
                                        clip-rule="evenodd"
                                    />
                                </svg>
                            </Link>
                            <a
                                href="#ussd-directory"
                                class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm transition-colors hover:border-slate-400 hover:text-[#0B1220]"
                            >
                                Bank USSD codes
                            </a>
                        </div>

                        <div class="mt-9 border-t border-slate-200/90 pt-6">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                Works across Nigerian carriers
                            </p>
                            <div class="mt-3 flex flex-wrap items-center gap-4">
                                <div v-for="c in carriers" :key="c.name" class="flex items-center gap-2">
                                    <svg viewBox="0 0 40 32" class="h-6 w-7 shrink-0 shadow-sm">
                                        <path
                                            d="M4 0h27l9 9v19a4 4 0 0 1-4 4H4a4 4 0 0 1-4-4V4a4 4 0 0 1 4-4Z"
                                            :fill="c.fill"
                                        />
                                        <text
                                            x="20"
                                            y="20"
                                            text-anchor="middle"
                                            :fill="c.text"
                                            :font-size="c.short.length > 4 ? '8.5' : '10.5'"
                                            font-weight="800"
                                            font-family="system-ui, sans-serif"
                                        >
                                            {{ c.short }}
                                        </text>
                                    </svg>
                                    <span class="text-xs font-semibold text-slate-700">{{ c.name }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-7">
                        <div class="overflow-hidden rounded-2xl border border-slate-300/80 bg-white shadow-[0_20px_50px_-12px_rgba(15,23,42,0.16)]">
                            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 bg-slate-100/90 px-4 py-2.5">
                                <div class="flex items-center gap-3">
                                    <div class="flex items-center gap-1.5">
                                        <span class="h-2.5 w-2.5 rounded-full bg-slate-300" />
                                        <span class="h-2.5 w-2.5 rounded-full bg-slate-300" />
                                        <span class="h-2.5 w-2.5 rounded-full bg-slate-300" />
                                    </div>
                                    <span class="rounded border border-slate-200 bg-white px-2.5 py-0.5 font-mono text-[11px] text-slate-500">
                                        simguard.ng/dashboard
                                    </span>
                                </div>

                                <button
                                    type="button"
                                    @click="alertTriggered = !alertTriggered"
                                    :class="[
                                        'inline-flex items-center gap-1.5 rounded-md border px-2.5 py-1 text-[11px] font-semibold transition-colors',
                                        alertTriggered
                                            ? 'border-emerald-300 bg-emerald-50 text-emerald-800 hover:bg-emerald-100'
                                            : 'border-amber-300 bg-amber-50 text-amber-800 hover:bg-amber-100',
                                    ]"
                                >
                                    <span
                                        :class="[
                                            'h-1.5 w-1.5 rounded-full',
                                            alertTriggered ? 'bg-emerald-600' : 'bg-amber-500',
                                        ]"
                                    />
                                    {{ alertTriggered ? 'Reset demo alert' : 'Simulate wake-up' }}
                                </button>
                            </div>

                            <div class="space-y-4 bg-[#F8FAFC] p-4 sm:p-5">
                                <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl bg-[#0B1220] px-4 py-3.5 text-white">
                                    <div>
                                        <p class="text-[11px] font-medium text-slate-400">Vault wallet balance</p>
                                        <p class="mt-0.5 font-mono text-xl font-bold tracking-tight tabular-nums">₦2,500.00</p>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-2 text-[11px]">
                                        <span class="rounded-md border border-white/15 bg-white/10 px-2.5 py-1 font-mono text-slate-200">
                                            Alerts: 0809 000 0000
                                        </span>
                                        <span class="rounded-md bg-emerald-600 px-2.5 py-1 font-semibold text-white">
                                            Fund wallet
                                        </span>
                                    </div>
                                </div>

                                <div class="grid grid-cols-3 gap-2.5">
                                    <div class="rounded-lg border border-slate-200 bg-white px-3 py-2.5">
                                        <p class="text-[10.5px] font-medium text-slate-500">Monitored Lines</p>
                                        <p class="mt-0.5 font-mono text-base font-bold text-[#0B1220] tabular-nums">2</p>
                                    </div>
                                    <div class="rounded-lg border border-slate-200 bg-white px-3 py-2.5">
                                        <p class="text-[10.5px] font-medium text-slate-500">Keep-Alive Active</p>
                                        <p class="mt-0.5 font-mono text-base font-bold text-emerald-700 tabular-nums">1</p>
                                    </div>
                                    <div
                                        :class="[
                                            'rounded-lg border px-3 py-2.5 transition-colors',
                                            alertTriggered
                                                ? 'border-red-300 bg-red-50'
                                                : 'border-slate-200 bg-white',
                                        ]"
                                    >
                                        <p :class="['text-[10.5px] font-medium', alertTriggered ? 'text-red-700' : 'text-slate-500']">
                                            Wake-Up Alerts
                                        </p>
                                        <p
                                            :class="[
                                                'mt-0.5 font-mono text-base font-bold tabular-nums',
                                                alertTriggered ? 'text-red-700' : 'text-[#0B1220]',
                                            ]"
                                        >
                                            {{ alertTriggered ? '1' : '0' }}
                                        </p>
                                    </div>
                                </div>

                                <div class="grid gap-3 sm:grid-cols-2">
                                    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                                        <div class="h-1 bg-emerald-600" />
                                        <div class="p-3.5">
                                            <div class="flex items-start justify-between gap-2">
                                                <div class="flex items-center gap-2.5">
                                                    <svg viewBox="0 0 40 32" class="h-8 w-9 shrink-0">
                                                        <path d="M4 0h27l9 9v19a4 4 0 0 1-4 4H4a4 4 0 0 1-4-4V4a4 4 0 0 1 4-4Z" fill="#FFCB05" />
                                                        <rect x="7" y="8" width="26" height="16" rx="8" fill="#111827" />
                                                        <text x="20" y="19" text-anchor="middle" fill="#FFCB05" font-size="8.5" font-weight="800" font-family="system-ui, sans-serif">MTN</text>
                                                    </svg>
                                                    <div>
                                                        <p class="font-mono text-[13px] font-bold text-[#0B1220] tabular-nums">0803 000 0194</p>
                                                        <p class="text-[11px] text-slate-500">Reserve account</p>
                                                    </div>
                                                </div>
                                                <span class="rounded-full border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-700">
                                                    Keep-Alive
                                                </span>
                                            </div>

                                            <div class="mt-3 rounded-lg border border-slate-200 bg-slate-50 p-2.5">
                                                <div class="flex items-center justify-between text-[11px]">
                                                    <span class="text-slate-600">Next renewal</span>
                                                    <span class="font-mono font-semibold text-[#0B1220] tabular-nums">114d left</span>
                                                </div>
                                                <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-slate-200">
                                                    <div class="h-full w-[94%] rounded-full bg-emerald-600" />
                                                </div>
                                            </div>

                                            <div class="mt-3 space-y-1.5 text-[11px]">
                                                <div class="flex items-center justify-between rounded-md border border-slate-200 px-2.5 py-1.5">
                                                    <span class="font-medium text-slate-700">Wema / ALAT</span>
                                                    <span class="font-mono font-semibold text-[#0B1220]">*945*911#</span>
                                                </div>
                                                <div class="flex items-center justify-between rounded-md border border-slate-200 px-2.5 py-1.5">
                                                    <span class="font-medium text-slate-700">Zenith</span>
                                                    <span class="font-mono font-semibold text-[#0B1220]">*966*911#</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div
                                        :class="[
                                            'overflow-hidden rounded-xl border bg-white shadow-sm transition-colors',
                                            alertTriggered ? 'border-red-400 ring-1 ring-red-200' : 'border-slate-200',
                                        ]"
                                    >
                                        <div :class="['h-1 transition-colors', alertTriggered ? 'bg-red-600' : 'bg-amber-500']" />
                                        <div class="p-3.5">
                                            <div class="flex items-start justify-between gap-2">
                                                <div class="flex items-center gap-2.5">
                                                    <svg viewBox="0 0 40 32" class="h-8 w-9 shrink-0">
                                                        <path d="M4 0h27l9 9v19a4 4 0 0 1-4 4H4a4 4 0 0 1-4-4V4a4 4 0 0 1 4-4Z" fill="#00A859" />
                                                        <circle cx="20" cy="16" r="9.5" fill="#4ADE80" fill-opacity="0.32" />
                                                        <text x="20" y="19.5" text-anchor="middle" fill="#FFFFFF" font-size="10.5" font-weight="800" font-family="system-ui, sans-serif">glo</text>
                                                    </svg>
                                                    <div>
                                                        <p class="font-mono text-[13px] font-bold text-[#0B1220] tabular-nums">0805 000 0288</p>
                                                        <p class="text-[11px] text-slate-500">Old salary line</p>
                                                    </div>
                                                </div>
                                                <span
                                                    :class="[
                                                        'rounded-full border px-2 py-0.5 text-[10px] font-semibold',
                                                        alertTriggered
                                                            ? 'border-red-200 bg-red-50 text-red-700'
                                                            : 'border-amber-200 bg-amber-50 text-amber-800',
                                                    ]"
                                                >
                                                    {{ alertTriggered ? 'Woken up' : 'Watchdog' }}
                                                </span>
                                            </div>

                                            <div
                                                v-if="alertTriggered"
                                                class="mt-3 rounded-lg border border-red-200 bg-red-50 p-2.5 text-[11px]"
                                            >
                                                <p class="font-semibold text-red-900">Network signal detected</p>
                                                <p class="mt-0.5 text-red-700">SMS, WhatsApp, and email dispatched.</p>
                                            </div>
                                            <div
                                                v-else
                                                class="mt-3 rounded-lg border border-slate-200 bg-slate-50 p-2.5 text-[11px]"
                                            >
                                                <div class="flex items-center justify-between">
                                                    <span class="font-medium text-slate-700">Silent HLR Probe</span>
                                                    <span class="font-mono font-semibold text-amber-700">Quiet</span>
                                                </div>
                                                <p class="mt-1 text-slate-500">Checked every 6 hours.</p>
                                            </div>

                                            <div class="mt-3 space-y-1.5 text-[11px]">
                                                <div
                                                    :class="[
                                                        'flex items-center justify-between rounded-md border px-2.5 py-1.5',
                                                        alertTriggered
                                                            ? 'border-red-200 bg-red-50/70'
                                                            : 'border-slate-200',
                                                    ]"
                                                >
                                                    <span class="font-medium text-slate-700">Wema / ALAT</span>
                                                    <span :class="['font-mono font-semibold', alertTriggered ? 'text-red-700' : 'text-[#0B1220]']">
                                                        *945*911#
                                                    </span>
                                                </div>
                                                <div
                                                    :class="[
                                                        'flex items-center justify-between rounded-md border px-2.5 py-1.5',
                                                        alertTriggered
                                                            ? 'border-red-200 bg-red-50/70'
                                                            : 'border-slate-200',
                                                    ]"
                                                >
                                                    <span class="font-medium text-slate-700">Zenith</span>
                                                    <span :class="['font-mono font-semibold', alertTriggered ? 'text-red-700' : 'text-[#0B1220]']">
                                                        *966*911#
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="rounded-lg border border-slate-200 bg-white px-3.5 py-2.5 text-[11px]">
                                    <div v-if="alertTriggered" class="flex flex-wrap items-center justify-between gap-2 text-red-700">
                                        <span class="font-semibold">Alert sent to 0809 000 0000 via SMS (DND), WhatsApp, and email</span>
                                        <span class="font-mono text-[10.5px]">Just now</span>
                                    </div>
                                    <div v-else class="flex flex-wrap items-center justify-between gap-2 text-slate-600">
                                        <span>
                                            <span class="font-semibold text-[#0B1220]">Last ledger event:</span>
                                            Keep-Alive renewal for 0803 000 0194
                                        </span>
                                        <span class="font-mono font-semibold text-emerald-700">Success, -₦100.00</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <p class="mt-2.5 text-right text-[11px] text-slate-500">
                            Interactive preview using sample numbers.
                        </p>
                    </div>
                </div>
            </section>

            <section class="border-b border-slate-200 bg-white">
                <div class="mx-auto grid max-w-7xl divide-y divide-slate-200 px-4 sm:grid-cols-2 sm:divide-x sm:divide-y-0 sm:px-6 lg:grid-cols-4 lg:px-8">
                    <div class="py-6 sm:pr-6">
                        <p class="font-mono text-xl font-bold text-[#0B1220]">4 carriers</p>
                        <p class="mt-1 text-xs text-slate-500">MTN, Airtel, Glo, and 9mobile</p>
                    </div>
                    <div class="py-6 sm:px-6">
                        <p class="font-mono text-xl font-bold text-[#0B1220]">120 days</p>
                        <p class="mt-1 text-xs text-slate-500">Automated Keep-Alive renewal cycle</p>
                    </div>
                    <div class="py-6 sm:px-6">
                        <p class="font-mono text-xl font-bold text-[#0B1220]">6 hours</p>
                        <p class="mt-1 text-xs text-slate-500">Silent Watchdog probe interval</p>
                    </div>
                    <div class="py-6 sm:pl-6">
                        <p class="font-mono text-xl font-bold text-[#0B1220]">Zero logins</p>
                        <p class="mt-1 text-xs text-slate-500">No BVN, PIN, OTP, or bank access</p>
                    </div>
                </div>
            </section>

            <section id="how-it-works" class="bg-white py-20">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="max-w-2xl">
                        <p class="text-xs font-bold uppercase tracking-wider text-emerald-700">How it works</p>
                        <h2 class="mt-2 text-3xl font-bold tracking-[-0.025em] text-[#0B1220] sm:text-[2.1rem]">
                            Two lines of defence against SIM recycling.
                        </h2>
                        <p class="mt-3 text-[15.5px] leading-relaxed text-slate-600">
                            Leaving a bank-linked number switched off for months creates a window where carriers reclaim the number and reassign it. Choose prevention for lines you still own, or detection for lines you no longer use.
                        </p>
                    </div>

                    <div class="mt-10 rounded-xl border border-slate-200 bg-[#F8FAFC] p-5 sm:p-6">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                            Typical timeline without protection
                        </p>
                        <div class="mt-4 grid gap-4 md:grid-cols-3">
                            <div class="relative rounded-lg border border-slate-200 bg-white p-4">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="font-mono font-semibold text-slate-500">Stage 1</span>
                                    <span class="rounded bg-slate-100 px-2 py-0.5 text-[10.5px] font-medium text-slate-600">Dormant</span>
                                </div>
                                <p class="mt-2 text-sm font-semibold text-[#0B1220]">Line sits unused in a drawer</p>
                                <p class="mt-1 text-xs leading-relaxed text-slate-600">
                                    No calls, SMS, or airtime top-ups happen for months, while old bank accounts stay tied to the number.
                                </p>
                            </div>
                            <div class="relative rounded-lg border border-amber-200 bg-white p-4">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="font-mono font-semibold text-amber-700">Stage 2</span>
                                    <span class="rounded bg-amber-50 px-2 py-0.5 text-[10.5px] font-medium text-amber-800">Recycled</span>
                                </div>
                                <p class="mt-2 text-sm font-semibold text-[#0B1220]">Carrier deactivates and resells</p>
                                <p class="mt-1 text-xs leading-relaxed text-slate-600">
                                    The telco marks the line inactive, removes it from your profile, and returns the digits to the open retail pool.
                                </p>
                            </div>
                            <div class="relative rounded-lg border border-red-200 bg-white p-4">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="font-mono font-semibold text-red-700">Stage 3</span>
                                    <span class="rounded bg-red-50 px-2 py-0.5 text-[10.5px] font-medium text-red-700">Exposed</span>
                                </div>
                                <p class="mt-2 text-sm font-semibold text-[#0B1220]">New holder receives bank traffic</p>
                                <p class="mt-1 text-xs leading-relaxed text-slate-600">
                                    SMS OTPs, debit alerts, and USSD access linked to your forgotten number now route to an unknown handset.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 grid gap-6 lg:grid-cols-2">
                        <article class="flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                            <div class="h-1.5 bg-emerald-600" />
                            <div class="flex flex-1 flex-col p-6 sm:p-7">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-800">
                                        Keep-Alive Mode
                                    </span>
                                    <span class="font-mono text-xs font-semibold text-slate-500">Every 120 days</span>
                                </div>

                                <h3 class="mt-4 text-xl font-bold tracking-tight text-[#0B1220]">
                                    Prevent disconnection with automatic airtime.
                                </h3>
                                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                    Built for spare, backup, or diaspora lines you want to keep registered in your name. SIMGuard sends ₦50 airtime on schedule so the carrier sees genuine paid activity.
                                </p>

                                <ul class="mt-5 space-y-2.5 text-sm text-slate-700">
                                    <li class="flex items-start gap-2.5">
                                        <svg viewBox="0 0 20 20" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600" fill="currentColor">
                                            <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" />
                                        </svg>
                                        <span>Live countdown timer and one-click manual renewal</span>
                                    </li>
                                    <li class="flex items-start gap-2.5">
                                        <svg viewBox="0 0 20 20" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600" fill="currentColor">
                                            <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" />
                                        </svg>
                                        <span>Automatic status requery when carrier responses time out</span>
                                    </li>
                                    <li class="flex items-start gap-2.5">
                                        <svg viewBox="0 0 20 20" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600" fill="currentColor">
                                            <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" />
                                        </svg>
                                        <span>Full ₦100.00 atomic wallet refund on failed deliveries</span>
                                    </li>
                                </ul>

                                <div class="mt-6 rounded-lg border border-slate-200 bg-slate-50 p-3.5">
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="font-medium text-slate-700">Cycle window</span>
                                        <span class="font-mono font-semibold text-emerald-700">Day 6 of 120</span>
                                    </div>
                                    <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-200">
                                        <div class="h-full w-[95%] rounded-full bg-emerald-600" />
                                    </div>
                                </div>
                            </div>
                        </article>

                        <article class="flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                            <div class="h-1.5 bg-amber-500" />
                            <div class="flex flex-1 flex-col p-6 sm:p-7">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="rounded-full border border-amber-200 bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-800">
                                        Watchdog Mode
                                    </span>
                                    <span class="font-mono text-xs font-semibold text-slate-500">Every 6 hours</span>
                                </div>

                                <h3 class="mt-4 text-xl font-bold tracking-tight text-[#0B1220]">
                                    Catch unexpected reactivation on parked lines.
                                </h3>
                                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                    Built for lost, damaged, or abandoned phone lines. Silent checks watch tower status in the background and alert your active emergency phone the moment activity appears.
                                </p>

                                <ul class="mt-5 space-y-2.5 text-sm text-slate-700">
                                    <li class="flex items-start gap-2.5">
                                        <svg viewBox="0 0 20 20" class="mt-0.5 h-4 w-4 shrink-0 text-amber-600" fill="currentColor">
                                            <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" />
                                        </svg>
                                        <span>Sends no SMS or missed calls to the parked SIM</span>
                                    </li>
                                    <li class="flex items-start gap-2.5">
                                        <svg viewBox="0 0 20 20" class="mt-0.5 h-4 w-4 shrink-0 text-amber-600" fill="currentColor">
                                            <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" />
                                        </svg>
                                        <span>Triggers DND-bypass SMS, WhatsApp, and email together</span>
                                    </li>
                                    <li class="flex items-start gap-2.5">
                                        <svg viewBox="0 0 20 20" class="mt-0.5 h-4 w-4 shrink-0 text-amber-600" fill="currentColor">
                                            <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" />
                                        </svg>
                                        <span>Includes exact USSD block codes for every tagged bank</span>
                                    </li>
                                </ul>

                                <div class="mt-6 flex items-center justify-between rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-3 text-xs">
                                    <span class="flex items-center gap-2 font-medium text-slate-700">
                                        <span class="h-2 w-2 rounded-full bg-amber-500" />
                                        Silent HLR Probe
                                    </span>
                                    <span class="font-mono text-slate-500">Next check: 5h 42m</span>
                                </div>
                            </div>
                        </article>
                    </div>
                </div>
            </section>

            <section id="alerts" class="bg-[#0B1220] py-20 text-white">
                <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
                    <div class="lg:col-span-5">
                        <p class="text-xs font-bold uppercase tracking-wider text-emerald-400">Emergency dispatch</p>
                        <h2 class="mt-2 text-3xl font-bold tracking-[-0.025em] text-white sm:text-[2.1rem]">
                            Actionable alerts routed to a phone you actually carry.
                        </h2>
                        <p class="mt-3 text-[15.5px] leading-relaxed text-slate-300">
                            When a Watchdog line wakes up, the notification does not just warn you. It puts the bank restriction codes right in your hand so you can freeze USSD from any phone line immediately.
                        </p>

                        <dl class="mt-8 space-y-5 border-t border-white/10 pt-7">
                            <div class="flex gap-3.5">
                                <dt class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-md border border-white/15 bg-white/5 font-mono text-[11px] font-bold text-emerald-400">
                                    01
                                </dt>
                                <dd>
                                    <p class="text-sm font-semibold text-white">DND-bypass SMS</p>
                                    <p class="mt-0.5 text-xs leading-relaxed text-slate-400">
                                        Sent via transactional DND routing so Nigerian carrier marketing blocks do not silence urgent alerts.
                                    </p>
                                </dd>
                            </div>
                            <div class="flex gap-3.5">
                                <dt class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-md border border-white/15 bg-white/5 font-mono text-[11px] font-bold text-emerald-400">
                                    02
                                </dt>
                                <dd>
                                    <p class="text-sm font-semibold text-white">WhatsApp notification</p>
                                    <p class="mt-0.5 text-xs leading-relaxed text-slate-400">
                                        Delivered straight to your active WhatsApp line when mobile SMS signal is weak or while travelling abroad.
                                    </p>
                                </dd>
                            </div>
                            <div class="flex gap-3.5">
                                <dt class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-md border border-white/15 bg-white/5 font-mono text-[11px] font-bold text-emerald-400">
                                    03
                                </dt>
                                <dd>
                                    <p class="text-sm font-semibold text-white">HTML email with dial buttons</p>
                                    <p class="mt-0.5 text-xs leading-relaxed text-slate-400">
                                        Lists each linked bank alongside a tappable phone link and step-by-step restriction instructions.
                                    </p>
                                </dd>
                            </div>
                        </dl>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2 lg:col-span-7">
                        <div class="rounded-2xl border border-white/15 bg-slate-900/90 p-4 shadow-2xl">
                            <div class="flex items-center justify-between border-b border-white/10 pb-3 text-[11px]">
                                <div class="flex items-center gap-2">
                                    <span class="flex h-6 w-6 items-center justify-center rounded-full bg-emerald-600 text-[10px] font-bold text-white">
                                        SG
                                    </span>
                                    <span class="font-semibold text-white">SIMGuard</span>
                                </div>
                                <span class="rounded border border-white/15 bg-white/5 px-2 py-0.5 font-mono text-[10px] text-slate-300">
                                    DND SMS
                                </span>
                            </div>

                            <div class="mt-4 rounded-xl rounded-tl-sm bg-slate-800 p-3.5 text-xs leading-relaxed text-slate-100">
                                <p class="font-semibold text-amber-300">SIMGUARD ALERT:</p>
                                <p class="mt-1">
                                    Your dormant SIM <span class="font-mono font-semibold text-white">0805 000 0288</span> just reconnected to the network! Block USSD immediately from any phone:
                                </p>
                                <p class="mt-2 font-mono text-[11.5px] font-semibold text-emerald-300">
                                    Wema / ALAT: *945*911#
                                    <br />
                                    Zenith: *966*911#
                                </p>
                            </div>
                            <p class="mt-2.5 text-[10.5px] text-slate-400">Delivered to 0809 000 0000</p>
                        </div>

                        <div class="rounded-2xl border border-slate-200 bg-white p-4 text-slate-900 shadow-2xl">
                            <div class="border-b border-slate-200 pb-2.5">
                                <p class="text-[10.5px] font-semibold uppercase tracking-wide text-red-600">Urgent Action Email</p>
                                <p class="mt-0.5 text-xs font-bold text-[#0B1220]">Dormant line 0805 000 0288 woke up</p>
                            </div>

                            <div class="mt-3 space-y-2.5">
                                <div class="rounded-lg border border-red-200 bg-red-50 p-3">
                                    <p class="text-xs font-bold text-[#0B1220]">Wema Bank / ALAT</p>
                                    <span class="mt-2 inline-block rounded-md bg-red-600 px-3 py-1.5 font-mono text-xs font-bold text-white">
                                        Dial *945*911#
                                    </span>
                                    <p class="mt-1.5 text-[11px] leading-snug text-slate-600">
                                        Dial from any phone and follow prompts to restrict access.
                                    </p>
                                </div>

                                <div class="rounded-lg border border-red-200 bg-red-50 p-3">
                                    <p class="text-xs font-bold text-[#0B1220]">Zenith Bank</p>
                                    <span class="mt-2 inline-block rounded-md bg-red-600 px-3 py-1.5 font-mono text-xs font-bold text-white">
                                        Dial *966*911#
                                    </span>
                                    <p class="mt-1.5 text-[11px] leading-snug text-slate-600">
                                        Enter account number and affected line to deactivate USSD.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="ussd-directory" class="border-b border-slate-200 bg-[#F6F8FB] py-20">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                        <div class="max-w-xl">
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">USSD directory</p>
                            <h2 class="mt-2 text-3xl font-bold tracking-[-0.025em] text-[#0B1220]">
                                Nigerian bank block codes
                            </h2>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                Every code configured in your vault registry. Bookmark this directory or copy a code straight to your dialler.
                            </p>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="relative w-full sm:w-72">
                                <svg
                                    viewBox="0 0 20 20"
                                    class="pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-slate-400"
                                    fill="currentColor"
                                >
                                    <path
                                        fill-rule="evenodd"
                                        d="M9 3.5a5.5 5.5 0 1 0 3.473 9.766l3.63 3.63a.75.75 0 1 0 1.061-1.06l-3.63-3.63A5.5 5.5 0 0 0 9 3.5ZM5 9a4 4 0 1 1 8 0 4 4 0 0 1-8 0Z"
                                        clip-rule="evenodd"
                                    />
                                </svg>
                                <label for="ussd-search" class="sr-only">Search banks</label>
                                <input
                                    id="ussd-search"
                                    v-model="bankQuery"
                                    type="search"
                                    placeholder="Search bank or USSD code"
                                    class="w-full rounded-lg border border-slate-300 bg-white py-2.5 pr-3 pl-9 text-sm text-[#0B1220] shadow-sm placeholder:text-slate-400 focus:border-[#0B1220] focus:outline-none"
                                />
                            </div>
                            <span class="hidden rounded-lg border border-slate-200 bg-white px-3 py-2.5 font-mono text-xs font-semibold text-slate-600 sm:inline-block">
                                {{ filteredBanks.length }}
                            </span>
                        </div>
                    </div>

                    <div class="mt-8 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        <div
                            v-for="(bank, idx) in filteredBanks"
                            :key="bankId(bank, idx)"
                            class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm"
                        >
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span
                                        class="h-2.5 w-2.5 shrink-0 rounded-full"
                                        :style="{ backgroundColor: bank.color || '#0B1220' }"
                                    />
                                    <p class="truncate text-sm font-semibold text-[#0B1220]">
                                        {{ bank.name || bank.short_name }}
                                    </p>
                                </div>
                                <p class="mt-1.5 font-mono text-base font-bold tracking-tight text-slate-900">
                                    {{ bank.ussd_block_code || 'Unavailable' }}
                                </p>
                            </div>

                            <div v-if="bank.ussd_block_code" class="flex shrink-0 items-center gap-1.5">
                                <button
                                    type="button"
                                    @click="copyCode(bank.ussd_block_code, bankId(bank, idx))"
                                    class="rounded-md border border-slate-200 bg-slate-50 px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition-colors hover:border-slate-300 hover:bg-slate-100"
                                >
                                    {{ copiedKey === bankId(bank, idx) ? 'Copied' : 'Copy' }}
                                </button>
                                <a
                                    :href="telHref(bank.ussd_block_code)"
                                    class="rounded-md bg-[#0B1220] px-2.5 py-1.5 text-xs font-semibold text-white transition-colors hover:bg-slate-800"
                                >
                                    Dial
                                </a>
                            </div>
                        </div>
                    </div>

                    <div
                        v-if="filteredBanks.length === 0"
                        class="mt-6 rounded-xl border border-slate-200 bg-white p-8 text-center text-sm text-slate-500"
                    >
                        No bank matched "{{ bankQuery }}".
                    </div>

                    <p class="mt-4 text-xs text-slate-500">
                        Confirm emergency restriction codes and prompts directly with your bank.
                    </p>
                </div>
            </section>

            <section id="pricing" class="border-b border-slate-200 bg-white py-20">
                <div class="mx-auto grid max-w-7xl items-start gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
                    <div class="lg:col-span-5">
                        <p class="text-xs font-bold uppercase tracking-wider text-emerald-700">Pricing and ledger</p>
                        <h2 class="mt-2 text-3xl font-bold tracking-[-0.025em] text-[#0B1220]">
                            Pay per renewal, with every kobo accounted for.
                        </h2>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-[15px]">
                            No monthly subscription. Fund your wallet via Paystack whenever you choose and inspect every debit, hold, and refund directly on your dashboard.
                        </p>

                        <div class="mt-6 rounded-xl border border-slate-200 bg-[#F8FAFC] p-5">
                            <div class="flex items-baseline justify-between border-b border-slate-200 pb-4">
                                <div>
                                    <p class="text-sm font-bold text-[#0B1220]">Keep-Alive renewal</p>
                                    <p class="text-xs text-slate-500">Per 120-day cycle</p>
                                </div>
                                <p class="font-mono text-2xl font-bold text-[#0B1220] tabular-nums">₦100.00</p>
                            </div>

                            <dl class="mt-4 space-y-2.5 text-sm">
                                <div class="flex justify-between text-slate-600">
                                    <dt>Airtime sent to SIM</dt>
                                    <dd class="font-mono font-semibold text-[#0B1220] tabular-nums">₦50.00</dd>
                                </div>
                                <div class="flex justify-between text-slate-600">
                                    <dt>Service fee</dt>
                                    <dd class="font-mono font-semibold text-[#0B1220] tabular-nums">₦50.00</dd>
                                </div>
                                <div class="flex justify-between text-slate-600">
                                    <dt>Refund on failed delivery</dt>
                                    <dd class="font-mono font-semibold text-emerald-700 tabular-nums">₦100.00</dd>
                                </div>
                                <div class="flex justify-between border-t border-slate-200 pt-2.5 text-slate-600">
                                    <dt>Monthly subscription</dt>
                                    <dd class="font-mono font-semibold text-[#0B1220] tabular-nums">₦0.00</dd>
                                </div>
                            </dl>

                            <Link
                                :href="isAuthenticated ? '/dashboard' : '/register'"
                                class="mt-6 inline-flex w-full items-center justify-center rounded-lg bg-[#0B1220] px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-slate-800"
                            >
                                {{ isAuthenticated ? 'Fund wallet' : 'Create free account' }}
                            </Link>
                        </div>
                    </div>

                    <div class="lg:col-span-7">
                        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                            <div class="flex items-center justify-between border-b border-slate-200 bg-slate-50 px-5 py-3.5">
                                <p class="text-sm font-bold text-[#0B1220]">Sample wallet ledger</p>
                                <span class="font-mono text-[11px] font-semibold text-slate-500">NGN (integer kobo)</span>
                            </div>

                            <div class="divide-y divide-slate-200">
                                <div
                                    v-for="row in sampleLedger"
                                    :key="row.title + row.status"
                                    class="flex flex-wrap items-center justify-between gap-3 px-5 py-4"
                                >
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-[#0B1220]">{{ row.title }}</p>
                                        <p class="mt-0.5 text-xs text-slate-500">{{ row.meta }}</p>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span
                                            :class="[
                                                'rounded-full px-2.5 py-0.5 text-[11px] font-semibold',
                                                row.tone === 'success' || row.tone === 'credit'
                                                    ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200'
                                                    : row.tone === 'refund'
                                                      ? 'bg-sky-50 text-sky-700 ring-1 ring-sky-200'
                                                      : 'bg-slate-100 text-slate-600 ring-1 ring-slate-200',
                                            ]"
                                        >
                                            {{ row.status }}
                                        </span>
                                        <span
                                            :class="[
                                                'w-24 text-right font-mono text-sm font-bold tabular-nums',
                                                row.tone === 'credit' || row.tone === 'refund'
                                                    ? 'text-emerald-700'
                                                    : row.tone === 'muted'
                                                      ? 'text-slate-400 line-through'
                                                      : 'text-[#0B1220]',
                                            ]"
                                        >
                                            {{ row.amount }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <p class="mt-3 text-xs text-slate-500">
                            Transactions run atomically so balances cannot go negative or lose funds on failed vending attempts.
                        </p>
                    </div>
                </div>
            </section>

            <section class="border-b border-slate-200 bg-[#F6F8FB] py-20">
                <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
                    <h2 class="text-2xl font-bold tracking-[-0.02em] text-[#0B1220] sm:text-3xl">
                        Frequently asked questions
                    </h2>

                    <div class="mt-8 overflow-hidden rounded-xl border border-slate-200 bg-white divide-y divide-slate-200">
                        <div v-for="(item, idx) in faqs" :key="item.q">
                            <button
                                type="button"
                                @click="toggleFaq(idx)"
                                class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-sm font-semibold text-[#0B1220] transition-colors hover:bg-slate-50"
                            >
                                <span>{{ item.q }}</span>
                                <svg
                                    viewBox="0 0 20 20"
                                    :class="[
                                        'h-4 w-4 shrink-0 text-slate-400 transition-transform',
                                        openFaq === idx ? 'rotate-180 text-[#0B1220]' : '',
                                    ]"
                                    fill="currentColor"
                                >
                                    <path
                                        fill-rule="evenodd"
                                        d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z"
                                        clip-rule="evenodd"
                                    />
                                </svg>
                            </button>
                            <p
                                v-if="openFaq === idx"
                                class="border-t border-slate-100 px-5 py-4 text-sm leading-relaxed text-slate-600"
                            >
                                {{ item.a }}
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="bg-white py-16">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-col items-start justify-between gap-6 rounded-2xl bg-[#0B1220] px-7 py-10 text-white sm:flex-row sm:items-center sm:px-10">
                        <div class="max-w-xl">
                            <h2 class="text-2xl font-bold tracking-tight sm:text-[1.75rem]">
                                Put your spare SIMs under protection.
                            </h2>
                            <p class="mt-2 text-sm text-slate-300">
                                Register your numbers, tag linked banks, and set an active emergency contact line.
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center gap-3">
                            <Link
                                v-if="!isAuthenticated"
                                href="/login"
                                class="rounded-lg border border-white/20 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:border-white/40 hover:bg-white/5"
                            >
                                Sign in
                            </Link>
                            <Link
                                :href="isAuthenticated ? '/dashboard' : '/register'"
                                class="rounded-lg bg-emerald-500 px-5 py-2.5 text-sm font-bold text-[#0B1220] transition-colors hover:bg-emerald-400"
                            >
                                {{ isAuthenticated ? 'Open dashboard' : 'Create account' }}
                            </Link>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <footer class="border-t border-slate-800 bg-[#0B1220] text-slate-400">
            <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
                <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="lg:col-span-2">
                        <div class="flex items-center gap-2.5">
                            <span class="flex h-8 w-8 items-center justify-center rounded-md bg-white/10">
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
                            <span class="text-sm font-bold text-white">SIMGuard NG</span>
                        </div>
                        <p class="mt-3 max-w-sm text-xs leading-relaxed text-slate-400">
                            Automated airtime keep-alive scheduling and silent network monitoring for Nigerian bank-linked phone lines. SIMGuard never requests BVNs, card details, ATM PINs, or OTP codes.
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-300">Platform</p>
                        <ul class="mt-3 space-y-2 text-xs">
                            <li><a href="#how-it-works" class="hover:text-white">How it works</a></li>
                            <li><a href="#alerts" class="hover:text-white">Emergency alerts</a></li>
                            <li><a href="#ussd-directory" class="hover:text-white">USSD directory</a></li>
                            <li><a href="#pricing" class="hover:text-white">Pricing</a></li>
                        </ul>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-300">Account</p>
                        <ul class="mt-3 space-y-2 text-xs">
                            <li><Link href="/login" class="hover:text-white">Sign in</Link></li>
                            <li><Link href="/register" class="hover:text-white">Create account</Link></li>
                            <li><Link href="/dashboard" class="hover:text-white">Dashboard</Link></li>
                        </ul>
                    </div>
                </div>

                <div class="mt-10 flex flex-col items-start justify-between gap-2 border-t border-white/10 pt-6 text-xs text-slate-500 sm:flex-row sm:items-center">
                    <p>SIMGuard NG, {{ currentYear }}.</p>
                    <p>Built for MTN, Airtel, Glo, and 9mobile lines.</p>
                </div>
            </div>
        </footer>
    </div>
</template>