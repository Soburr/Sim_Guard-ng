<script setup lang="ts">
import { Head, useForm, usePage } from '@inertiajs/vue3';
import {
    AlertTriangle,
    BellRing,
    CheckCircle2,
    Plus,
    Radio,
    ShieldAlert,
    ShieldCheck,
    Smartphone,
} from 'lucide-vue-next';
import { computed, ref } from 'vue';
import AddSimModal from '@/components/AddSimModal.vue';
import FundWalletModal from '@/components/FundWalletModal.vue';
import SimVaultCard from '@/components/SimVaultCard.vue';
import WalletOverviewCard from '@/components/WalletOverviewCard.vue';
import SimGuardLayout from '@/layouts/SimGuardLayout.vue';
import type {
    BankConfig,
    MonitoredSim,
    WalletSummary,
    WalletTransactionItem,
} from '@/types/simguard';

const props = withDefaults(
    defineProps<{
        sims?: MonitoredSim[];
        availableBanks?: Record<string, BankConfig>;
        hasEmergencyPhone?: boolean;
        emergencyContact?: {
            phone: string;
            whatsapp: boolean;
            email: boolean;
        };
        isMockWatchdog?: boolean;
        wallet?: WalletSummary;
        transactions?: WalletTransactionItem[];
    }>(),
    {
        sims: () => [],
        availableBanks: () => ({}),
        hasEmergencyPhone: false,
        emergencyContact: () => ({ phone: '', whatsapp: true, email: true }),
        isMockWatchdog: false,
        wallet: () => ({ balance_kobo: 0, topup_cost_kobo: 10000 }),
        transactions: () => [],
    },
);

const page = usePage();
const flash = computed(
    () => (page.props.flash as { success?: string; error?: string } | undefined) ?? {},
);

const showAddModal = ref(false);
const showFundModal = ref(false);
const editingContact = ref(!props.hasEmergencyPhone);
const activeFilter = ref<'all' | 'keep_alive' | 'watchdog' | 'alerts'>('all');

const contactForm = useForm({
    emergency_phone: props.emergencyContact.phone,
    alert_via_whatsapp: props.emergencyContact.whatsapp,
    alert_via_email: props.emergencyContact.email,
});

const saveEmergencyContact = () => {
    contactForm.patch('/emergency-contact', {
        preserveScroll: true,
        onSuccess: () => {
            editingContact.value = false;
        },
    });
};

const keepAliveCount = computed(() => props.sims.filter((s) => s.mode === 'keep_alive').length);
const watchdogCount = computed(() => props.sims.filter((s) => s.mode === 'watchdog').length);
const compromisedCount = computed(
    () => props.sims.filter((s) => s.status === 'compromised_woken_up').length,
);

const filteredSims = computed(() => {
    if (activeFilter.value === 'keep_alive') {
        return props.sims.filter((s) => s.mode === 'keep_alive');
    }
    if (activeFilter.value === 'watchdog') {
        return props.sims.filter((s) => s.mode === 'watchdog');
    }
    if (activeFilter.value === 'alerts') {
        return props.sims.filter((s) => s.status === 'compromised_woken_up');
    }
    return props.sims;
});
</script>

<template>
    <Head title="SIM Vault Command Center" />

    <SimGuardLayout>
        <div class="space-y-6">
            <!-- Flash Notifications -->
            <div
                v-if="flash.success"
                class="flex items-center gap-2.5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-900 shadow-xs"
            >
                <CheckCircle2 class="h-4 w-4 shrink-0 text-emerald-600" />
                <span>{{ flash.success }}</span>
            </div>
            <div
                v-if="flash.error"
                class="flex items-center gap-2.5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-semibold text-red-900 shadow-xs"
            >
                <AlertTriangle class="h-4 w-4 shrink-0 text-red-600" />
                <span>{{ flash.error }}</span>
            </div>

            <!-- Top Command Header -->
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <div class="flex items-center gap-2.5">
                        <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">
                            SIM Vault
                        </h1>
                        <span
                            class="rounded-full bg-slate-900 px-2.5 py-0.5 text-[10px] font-bold tracking-wider text-emerald-400 uppercase"
                        >
                            NG Security
                        </span>
                    </div>
                    <p class="mt-1 text-xs text-slate-500 sm:text-sm">
                        Automated airtime keep-alive and silent tower watchdogs for Nigerian bank lines.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <!-- Compact Emergency Line Status Pill -->
                    <button
                        v-if="hasEmergencyPhone && !editingContact"
                        type="button"
                        class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-xs font-semibold text-slate-700 shadow-xs transition hover:border-slate-300 hover:bg-slate-50"
                        @click="editingContact = true"
                    >
                        <BellRing class="h-3.5 w-3.5 text-emerald-600" />
                        <span>Alerts:</span>
                        <span class="font-mono font-bold text-slate-900">
                            {{ emergencyContact.phone }}
                        </span>
                    </button>

                    <button
                        type="button"
                        class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-emerald-600"
                        @click="showAddModal = true"
                    >
                        <Plus class="h-4 w-4 stroke-[2.5]" />
                        Add SIM Card
                    </button>
                </div>
            </div>

            <!-- Emergency Alert Contact Form (Shown only when unset or editing) -->
            <div
                v-if="!hasEmergencyPhone || editingContact"
                class="rounded-2xl border p-5 shadow-xs"
                :class="
                    hasEmergencyPhone
                        ? 'border-slate-200 bg-white'
                        : 'border-amber-300 bg-amber-50/90'
                "
            >
                <form class="space-y-4" @submit.prevent="saveEmergencyContact">
                    <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
                        <div class="flex-1">
                            <div class="flex items-center gap-2">
                                <BellRing
                                    class="h-4 w-4"
                                    :class="hasEmergencyPhone ? 'text-slate-700' : 'text-amber-700'"
                                />
                                <label class="text-xs font-bold text-slate-900">
                                    Active Emergency WhatsApp / SMS Number *
                                </label>
                            </div>
                            <p class="mt-1 text-xs text-slate-600">
                                Enter your everyday working line (not a dormant SIM) to receive instant USSD kill-switch alerts.
                            </p>
                            <input
                                v-model="contactForm.emergency_phone"
                                type="tel"
                                placeholder="0803 123 4567"
                                required
                                class="mt-2 w-full max-w-xs rounded-xl border border-slate-300 bg-white px-3.5 py-2 font-mono text-xs font-semibold text-slate-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 focus:outline-none"
                            />
                            <p v-if="contactForm.errors.emergency_phone" class="mt-1 text-xs text-red-600">
                                {{ contactForm.errors.emergency_phone }}
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-4">
                            <label class="flex items-center gap-2 text-xs font-semibold text-slate-700">
                                <input
                                    v-model="contactForm.alert_via_whatsapp"
                                    type="checkbox"
                                    class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500"
                                />
                                WhatsApp + SMS
                            </label>
                            <label class="flex items-center gap-2 text-xs font-semibold text-slate-700">
                                <input
                                    v-model="contactForm.alert_via_email"
                                    type="checkbox"
                                    class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500"
                                />
                                Email
                            </label>

                            <div class="flex items-center gap-2">
                                <button
                                    v-if="hasEmergencyPhone"
                                    type="button"
                                    class="rounded-xl px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100"
                                    @click="editingContact = false"
                                >
                                    Cancel
                                </button>
                                <button
                                    type="submit"
                                    :disabled="contactForm.processing"
                                    class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-bold text-white transition hover:bg-emerald-600 disabled:opacity-50"
                                >
                                    {{ contactForm.processing ? 'Saving...' : 'Save Alert Line' }}
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Dark Obsidian Wallet Card -->
            <WalletOverviewCard
                :wallet="wallet"
                :transactions="transactions"
                :keep-alive-count="keepAliveCount"
                @fund="showFundModal = true"
            />

            <!-- Security Telemetry Strip -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="flex items-center gap-4 rounded-2xl border border-slate-200/90 bg-white p-4 shadow-xs">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <ShieldCheck class="h-5 w-5" />
                    </div>
                    <div>
                        <p class="text-xs font-medium text-slate-500">Keep-Alive Active</p>
                        <p class="mt-0.5 text-2xl font-extrabold text-slate-900 tabular-nums">
                            {{ keepAliveCount }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-4 rounded-2xl border border-slate-200/90 bg-white p-4 shadow-xs">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                        <Radio class="h-5 w-5" />
                    </div>
                    <div>
                        <p class="text-xs font-medium text-slate-500">Dormancy Watchdogs</p>
                        <p class="mt-0.5 text-2xl font-extrabold text-slate-900 tabular-nums">
                            {{ watchdogCount }}
                        </p>
                    </div>
                </div>

                <div
                    class="flex items-center gap-4 rounded-2xl border p-4 shadow-xs"
                    :class="
                        compromisedCount > 0
                            ? 'border-red-300 bg-red-50'
                            : 'border-slate-200/90 bg-white'
                    "
                >
                    <div
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl"
                        :class="
                            compromisedCount > 0
                                ? 'bg-red-600 text-white'
                                : 'bg-slate-100 text-slate-500'
                        "
                    >
                        <ShieldAlert class="h-5 w-5" />
                    </div>
                    <div>
                        <p
                            class="text-xs font-medium"
                            :class="compromisedCount > 0 ? 'text-red-700' : 'text-slate-500'"
                        >
                            Wake-Up Alerts
                        </p>
                        <p
                            class="mt-0.5 text-2xl font-extrabold tabular-nums"
                            :class="compromisedCount > 0 ? 'text-red-700' : 'text-slate-900'"
                        >
                            {{ compromisedCount }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- SIM Vault Section Header & Filter Tabs -->
            <div v-if="sims.length > 0" class="space-y-4 pt-2">
                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                    <h2 class="text-sm font-bold tracking-wide text-slate-800 uppercase">
                        Monitored Lines ({{ filteredSims.length }})
                    </h2>

                    <div class="inline-flex rounded-xl border border-slate-200 bg-white p-1 shadow-2xs">
                        <button
                            type="button"
                            class="rounded-lg px-3 py-1.5 text-xs font-semibold transition"
                            :class="
                                activeFilter === 'all'
                                    ? 'bg-slate-900 text-white'
                                    : 'text-slate-600 hover:text-slate-900'
                            "
                            @click="activeFilter = 'all'"
                        >
                            All ({{ sims.length }})
                        </button>
                        <button
                            type="button"
                            class="rounded-lg px-3 py-1.5 text-xs font-semibold transition"
                            :class="
                                activeFilter === 'keep_alive'
                                    ? 'bg-slate-900 text-white'
                                    : 'text-slate-600 hover:text-slate-900'
                            "
                            @click="activeFilter = 'keep_alive'"
                        >
                            Keep-Alive ({{ keepAliveCount }})
                        </button>
                        <button
                            type="button"
                            class="rounded-lg px-3 py-1.5 text-xs font-semibold transition"
                            :class="
                                activeFilter === 'watchdog'
                                    ? 'bg-slate-900 text-white'
                                    : 'text-slate-600 hover:text-slate-900'
                            "
                            @click="activeFilter = 'watchdog'"
                        >
                            Watchdog ({{ watchdogCount }})
                        </button>
                        <button
                            v-if="compromisedCount > 0"
                            type="button"
                            class="rounded-lg px-3 py-1.5 text-xs font-bold transition"
                            :class="
                                activeFilter === 'alerts'
                                    ? 'bg-red-600 text-white'
                                    : 'text-red-600 hover:bg-red-50'
                            "
                            @click="activeFilter = 'alerts'"
                        >
                            Alerts ({{ compromisedCount }})
                        </button>
                    </div>
                </div>

                <!-- SIM Cards Grid -->
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                    <SimVaultCard
                        v-for="sim in filteredSims"
                        :key="sim.id"
                        :sim="sim"
                        :wallet-balance-kobo="wallet.balance_kobo"
                        :is-mock-watchdog="isMockWatchdog"
                    />
                </div>
            </div>

            <!-- Empty State -->
            <div
                v-else
                class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center shadow-2xs"
            >
                <div
                    class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600"
                >
                    <Smartphone class="h-6 w-6" />
                </div>
                <h3 class="mt-4 text-base font-bold text-slate-900">Your SIM Vault is empty</h3>
                <p class="mx-auto mt-1.5 max-w-md text-xs leading-relaxed text-slate-500">
                    Add any spare MTN, Airtel, Glo, or 9mobile line tied to your Nigerian bank accounts. Keep it alive automatically or monitor it for unauthorized reactivation.
                </p>
                <button
                    type="button"
                    class="mt-6 inline-flex items-center gap-2 rounded-xl bg-slate-900 px-5 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-emerald-600"
                    @click="showAddModal = true"
                >
                    <Plus class="h-4 w-4" />
                    Add Your First SIM
                </button>
            </div>
        </div>

        <AddSimModal
            :open="showAddModal"
            :available-banks="availableBanks"
            @close="showAddModal = false"
        />

        <FundWalletModal :open="showFundModal" @close="showFundModal = false" />
    </SimGuardLayout>
</template>