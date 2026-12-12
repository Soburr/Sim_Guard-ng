<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import {
    AlertOctagon,
    ArrowLeftRight,
    PhoneCall,
    Radio,
    RefreshCw,
    ShieldCheck,
    Trash2,
    Zap,
} from 'lucide-vue-next';
import { computed, ref } from 'vue';
import TelcoLogo from '@/components/TelcoLogo.vue';
import type { MonitoredSim, TelcoSlug } from '@/types/simguard';

const props = withDefaults(
    defineProps<{
        sim: MonitoredSim;
        walletBalanceKobo?: number;
        isMockWatchdog?: boolean;
    }>(),
    {
        walletBalanceKobo: 0,
        isMockWatchdog: false,
    },
);

const processing = ref(false);

const telcoNames: Record<TelcoSlug, string> = {
    mtn: 'MTN Nigeria',
    airtel: 'Airtel Nigeria',
    glo: 'Globacom',
    '9mobile': '9mobile',
};

const isCompromised = computed(() => props.sim.status === 'compromised_woken_up');
const canAffordRenewal = computed(() => props.walletBalanceKobo >= 10000);

const progressPercent = computed(() => {
    if (props.sim.mode !== 'keep_alive' || props.sim.days_remaining === null) return 0;
    return Math.min(100, Math.max(6, Math.round((props.sim.days_remaining / 120) * 100)));
});

const renewNow = () => {
    if (!canAffordRenewal.value || processing.value) return;

    processing.value = true;
    router.post(
        `/sims/${props.sim.id}/renew`,
        {},
        {
            preserveScroll: true,
            onFinish: () => {
                processing.value = false;
            },
        },
    );
};

const simulateWakeup = () => {
    if (processing.value) return;

    processing.value = true;
    router.post(
        `/sims/${props.sim.id}/simulate-wakeup`,
        {},
        {
            preserveScroll: true,
            onFinish: () => {
                processing.value = false;
            },
        },
    );
};

const resetAlert = () => {
    if (processing.value) return;

    processing.value = true;
    router.patch(
        `/sims/${props.sim.id}/reset-alert`,
        {},
        {
            preserveScroll: true,
            onFinish: () => {
                processing.value = false;
            },
        },
    );
};

const switchMode = () => {
    const nextMode = props.sim.mode === 'keep_alive' ? 'watchdog' : 'keep_alive';
    processing.value = true;

    router.patch(
        `/sims/${props.sim.id}/mode`,
        { mode: nextMode },
        {
            preserveScroll: true,
            onFinish: () => {
                processing.value = false;
            },
        },
    );
};

const removeSim = () => {
    if (!confirm(`Remove ${props.sim.local_number} from your SIM Vault?`)) return;

    processing.value = true;
    router.delete(`/sims/${props.sim.id}`, {
        preserveScroll: true,
        onFinish: () => {
            processing.value = false;
        },
    });
};
</script>

<template>
    <div
        class="group flex flex-col justify-between overflow-hidden rounded-2xl border bg-white shadow-sm transition-all duration-200"
        :class="
            isCompromised
                ? 'border-red-500 ring-4 ring-red-500/15'
                : 'border-slate-200/90 hover:-translate-y-0.5 hover:border-slate-300 hover:shadow-md'
        "
    >
        <!-- Top Status Accent Strip -->
        <div
            class="h-1.5 w-full"
            :class="
                isCompromised
                    ? 'bg-red-600'
                    : sim.mode === 'keep_alive'
                      ? 'bg-emerald-500'
                      : 'bg-amber-500'
            "
        />

        <div class="p-5">
            <!-- Header: SIM Logo, Phone Number & Status Badge -->
            <div class="flex items-start justify-between gap-3">
                <div class="flex items-center gap-3">
                    <TelcoLogo :telco="sim.telco" />

                    <div>
                        <h3 class="font-mono text-base font-extrabold tracking-tight text-slate-900 tabular-nums">
                            {{ sim.local_number }}
                        </h3>
                        <p class="mt-0.5 text-xs font-medium text-slate-500">
                            {{ sim.label || telcoNames[sim.telco] }}
                        </p>
                    </div>
                </div>

                <span
                    v-if="isCompromised"
                    class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-red-600 px-2.5 py-1 text-[11px] font-bold text-white shadow-xs"
                >
                    <span class="h-1.5 w-1.5 animate-ping rounded-full bg-white" />
                    Woken Up!
                </span>
                <span
                    v-else-if="sim.mode === 'keep_alive'"
                    class="inline-flex shrink-0 items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700 ring-1 ring-emerald-600/20"
                >
                    <ShieldCheck class="h-3.5 w-3.5" />
                    Keep-Alive
                </span>
                <span
                    v-else
                    class="inline-flex shrink-0 items-center gap-1 rounded-full bg-amber-50 px-2.5 py-1 text-[11px] font-semibold text-amber-800 ring-1 ring-amber-600/20"
                >
                    <Radio class="h-3.5 w-3.5" />
                    Watchdog
                </span>
            </div>

            <!-- Critical Wake-Up Alert Banner -->
            <div
                v-if="isCompromised"
                class="mt-4 rounded-xl border border-red-200 bg-red-50 p-3.5 text-xs text-red-950"
            >
                <div class="flex items-start gap-2.5">
                    <AlertOctagon class="mt-0.5 h-4 w-4 shrink-0 text-red-600" />
                    <div class="flex-1">
                        <p class="font-bold text-red-900">Unauthorized Network Activity Detected</p>
                        <p class="mt-0.5 leading-relaxed text-red-800">
                            This line just connected to a mobile tower. Tap a bank kill-switch below from any phone to freeze USSD access.
                        </p>
                        <button
                            type="button"
                            :disabled="processing"
                            class="mt-2.5 inline-flex items-center rounded-lg border border-red-300 bg-white px-2.5 py-1 text-[11px] font-bold text-red-800 transition hover:bg-red-100"
                            @click="resetAlert"
                        >
                            Mark Resolved &amp; Clear Alert
                        </button>
                    </div>
                </div>
            </div>

            <!-- Telemetry Box: Countdown or Watchdog Radar -->
            <div class="mt-4 rounded-xl border border-slate-100 bg-slate-50/90 p-3.5">
                <template v-if="sim.mode === 'keep_alive'">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-medium text-slate-500">Next ₦50 airtime</span>
                        <span class="font-bold text-slate-900 tabular-nums">
                            {{ sim.days_remaining }} days left
                        </span>
                    </div>

                    <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-slate-200/80">
                        <div
                            class="h-full rounded-full bg-emerald-500 transition-all duration-500"
                            :style="{ width: `${progressPercent}%` }"
                        />
                    </div>

                    <div class="mt-3 flex items-center justify-between gap-2">
                        <span class="text-[11px] text-slate-500">
                            Due {{ sim.next_rga_due_at }}
                        </span>

                        <button
                            type="button"
                            :disabled="processing || !canAffordRenewal"
                            :title="
                                canAffordRenewal
                                    ? 'Send ₦50 airtime now and reset 120-day timer'
                                    : 'Fund at least ₦100 in your wallet first'
                            "
                            class="inline-flex shrink-0 items-center gap-1 rounded-lg bg-slate-900 px-2.5 py-1.5 text-[11px] font-bold text-white transition hover:bg-emerald-600 disabled:cursor-not-allowed disabled:bg-slate-200 disabled:text-slate-400"
                            @click="renewNow"
                        >
                            <RefreshCw class="h-3 w-3" :class="{ 'animate-spin': processing }" />
                            Renew · ₦100
                        </button>
                    </div>
                </template>

                <template v-else>
                    <div class="flex items-center justify-between text-xs">
                        <span class="flex items-center gap-1.5 font-medium text-slate-600">
                            <span
                                class="h-2 w-2 rounded-full"
                                :class="isCompromised ? 'bg-red-600' : 'bg-amber-500'"
                            />
                            Silent HLR Probe
                        </span>
                        <span class="font-semibold text-slate-800">
                            {{ sim.last_probe_at ? sim.last_probe_at : 'Queued' }}
                        </span>
                    </div>

                    <div class="mt-2.5 flex items-center justify-between gap-2">
                        <p class="text-[11px] text-slate-500">
                            Checks tower silence every 6 hrs.
                        </p>

                        <button
                            v-if="isMockWatchdog && !isCompromised"
                            type="button"
                            :disabled="processing"
                            class="inline-flex shrink-0 items-center gap-1 rounded-lg bg-amber-600 px-2.5 py-1.5 text-[11px] font-bold text-white transition hover:bg-amber-700 disabled:opacity-50"
                            @click="simulateWakeup"
                        >
                            <Zap class="h-3 w-3" />
                            Simulate Wake-Up
                        </button>
                    </div>
                </template>
            </div>

            <!-- Linked Banks & One-Tap USSD Kill-Switches -->
            <div class="mt-4">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold tracking-wider text-slate-400 uppercase">
                        USSD Kill-Switches ({{ sim.bank_links.length }})
                    </span>
                    <span class="text-[10px] font-medium text-slate-400">Tap to dial</span>
                </div>

                <div class="mt-2 space-y-1.5">
                    <a
                        v-for="link in sim.bank_links"
                        :key="link.id"
                        :href="link.bank_details.dial_uri"
                        :title="link.bank_details.instructions"
                        class="flex items-center justify-between rounded-xl border px-3 py-2 text-xs transition"
                        :class="
                            isCompromised
                                ? 'border-red-600 bg-red-600 text-white shadow-xs hover:bg-red-700'
                                : 'border-slate-200/80 bg-white text-slate-800 hover:border-slate-300 hover:bg-slate-50'
                        "
                    >
                        <div class="flex items-center gap-2">
                            <span
                                class="h-2.5 w-2.5 shrink-0 rounded-full"
                                :style="{
                                    backgroundColor: isCompromised
                                        ? '#ffffff'
                                        : link.bank_details.brand_hex,
                                }"
                            />
                            <span class="font-semibold">{{ link.bank_details.short_name }}</span>
                        </div>

                        <div class="flex items-center gap-1.5 font-mono font-bold">
                            <span>{{ link.bank_details.ussd_block_code }}</span>
                            <PhoneCall
                                class="h-3.5 w-3.5"
                                :class="isCompromised ? 'text-white' : 'text-slate-400'"
                            />
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Card Footer Controls -->
        <div
            class="flex items-center justify-between border-t border-slate-100 bg-slate-50/50 px-5 py-3 text-xs"
        >
            <button
                type="button"
                :disabled="processing"
                class="inline-flex items-center gap-1.5 font-semibold text-slate-600 transition hover:text-slate-900 disabled:opacity-50"
                @click="switchMode"
            >
                <ArrowLeftRight class="h-3.5 w-3.5 text-slate-400" />
                Switch to {{ sim.mode === 'keep_alive' ? 'Watchdog' : 'Keep-Alive' }}
            </button>

            <button
                type="button"
                :disabled="processing"
                title="Remove SIM from vault"
                class="inline-flex items-center gap-1 rounded-lg p-1.5 text-slate-400 transition hover:bg-red-50 hover:text-red-600 disabled:opacity-50"
                @click="removeSim"
            >
                <Trash2 class="h-3.5 w-3.5" />
            </button>
        </div>
    </div>
</template>