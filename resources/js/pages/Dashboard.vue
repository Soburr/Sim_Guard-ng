<script setup lang="ts">
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import AddSimModal from '@/components/AddSimModal.vue';
import FundWalletModal from '@/components/FundWalletModal.vue';
import SimVaultCard from '@/components/SimVaultCard.vue';
import WalletOverviewCard from '@/components/WalletOverviewCard.vue';
import AppLayout from '@/layouts/AppLayout.vue';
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
</script>

<template>
    <Head title="SIM Vault Dashboard" />

    <AppLayout>
        <div class="mx-auto max-w-6xl space-y-6 px-4 py-8 sm:px-6">
            <!-- Flash Notifications -->
            <div
                v-if="flash.success"
                class="rounded-2xl border border-emerald-300 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-900"
            >
                {{ flash.success }}
            </div>
            <div
                v-if="flash.error"
                class="rounded-2xl border border-red-300 bg-red-50 px-4 py-3 text-xs font-semibold text-red-900"
            >
                {{ flash.error }}
            </div>

            <!-- Emergency Alert Contact Banner / Inline Setup -->
            <div
                class="rounded-2xl border p-4"
                :class="
                    hasEmergencyPhone
                        ? 'border-slate-200 bg-white'
                        : 'border-amber-300 bg-amber-50'
                "
            >
                <div
                    v-if="hasEmergencyPhone && !editingContact"
                    class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center"
                >
                    <div class="text-xs text-slate-700">
                        <span class="font-bold text-slate-900">Emergency Alert Line:</span>
                        <span class="ml-1.5 font-mono font-semibold">{{ emergencyContact.phone }}</span>
                        <span class="ml-2 text-slate-500">
                            (Email{{ emergencyContact.whatsapp ? ' + WhatsApp/SMS' : ' + SMS' }})
                        </span>
                    </div>
                    <button
                        type="button"
                        class="self-start text-xs font-semibold text-emerald-700 hover:text-emerald-800 sm:self-auto"
                        @click="editingContact = true"
                    >
                        Change Alert Number
                    </button>
                </div>

                <form v-else class="space-y-3" @submit.prevent="saveEmergencyContact">
                    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                        <div class="flex-1">
                            <label class="block text-xs font-bold text-slate-900">
                                Active Emergency WhatsApp / SMS Number *
                            </label>
                            <p class="text-[11px] text-slate-600">
                                Enter your daily working line (not a dormant SIM) so we can alert you if a monitored SIM wakes up.
                            </p>
                            <input
                                v-model="contactForm.emergency_phone"
                                type="tel"
                                placeholder="0803 123 4567"
                                required
                                class="mt-1.5 w-full max-w-xs rounded-xl border border-slate-300 bg-white px-3.5 py-2 font-mono text-xs focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 focus:outline-none"
                            />
                            <p v-if="contactForm.errors.emergency_phone" class="mt-1 text-xs text-red-600">
                                {{ contactForm.errors.emergency_phone }}
                            </p>
                        </div>

                        <div class="flex items-center gap-4">
                            <label class="flex items-center gap-1.5 text-xs font-medium text-slate-700">
                                <input
                                    v-model="contactForm.alert_via_whatsapp"
                                    type="checkbox"
                                    class="rounded border-slate-300 text-emerald-600"
                                />
                                WhatsApp
                            </label>
                            <label class="flex items-center gap-1.5 text-xs font-medium text-slate-700">
                                <input
                                    v-model="contactForm.alert_via_email"
                                    type="checkbox"
                                    class="rounded border-slate-300 text-emerald-600"
                                />
                                Email
                            </label>
                            <button
                                type="submit"
                                :disabled="contactForm.processing"
                                class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-bold text-white hover:bg-slate-800 disabled:opacity-50"
                            >
                                {{ contactForm.processing ? 'Saving...' : 'Save Alert Line' }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Page Header -->
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">SIM Vault</h1>
                    <p class="mt-1 text-sm text-slate-500">
                        Keep spare Nigerian SIMs alive and arm one-tap USSD kill-switches for linked banks.
                    </p>
                </div>

                <button
                    type="button"
                    class="inline-flex items-center justify-center rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-700"
                    @click="showAddModal = true"
                >
                    + Add SIM Card
                </button>
            </div>

            <!-- Wallet Overview & Ledger -->
            <WalletOverviewCard
                :wallet="wallet"
                :transactions="transactions"
                :keep-alive-count="keepAliveCount"
                @fund="showFundModal = true"
            />

            <!-- KPI Summary Strip -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="rounded-2xl border border-slate-200 bg-white p-4">
                    <p class="text-xs font-medium text-slate-500">Keep-Alive Protected</p>
                    <p class="mt-1 text-2xl font-extrabold text-slate-900">{{ keepAliveCount }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4">
                    <p class="text-xs font-medium text-slate-500">Dormancy Watchdogs</p>
                    <p class="mt-1 text-2xl font-extrabold text-slate-900">{{ watchdogCount }}</p>
                </div>
                <div
                    class="rounded-2xl border p-4"
                    :class="
                        compromisedCount > 0
                            ? 'border-red-300 bg-red-50'
                            : 'border-slate-200 bg-white'
                    "
                >
                    <p
                        class="text-xs font-medium"
                        :class="compromisedCount > 0 ? 'text-red-700' : 'text-slate-500'"
                    >
                        Wake-Up Alerts
                    </p>
                    <p
                        class="mt-1 text-2xl font-extrabold"
                        :class="compromisedCount > 0 ? 'text-red-700' : 'text-slate-900'"
                    >
                        {{ compromisedCount }}
                    </p>
                </div>
            </div>

            <!-- SIM Grid or Empty State -->
            <div v-if="sims.length > 0" class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                <SimVaultCard
                    v-for="sim in sims"
                    :key="sim.id"
                    :sim="sim"
                    :wallet-balance-kobo="wallet.balance_kobo"
                    :is-mock-watchdog="isMockWatchdog"
                />
            </div>

            <div
                v-else
                class="rounded-2xl border-2 border-dashed border-slate-200 bg-white p-12 text-center"
            >
                <h3 class="text-base font-bold text-slate-900">No SIMs in your vault yet</h3>
                <p class="mx-auto mt-1 max-w-md text-xs leading-relaxed text-slate-500">
                    Add any spare MTN, Airtel, Glo, or 9mobile line tied to your bank accounts. We will
                    keep it from expiring or watch it for unauthorized reactivation.
                </p>
                <button
                    type="button"
                    class="mt-5 rounded-xl bg-slate-900 px-5 py-2.5 text-xs font-bold text-white hover:bg-slate-800"
                    @click="showAddModal = true"
                >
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
    </AppLayout>
</template>