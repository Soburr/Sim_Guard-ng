<script setup lang="ts">
import {
    AlertTriangle,
    ArrowDownLeft,
    ArrowUpRight,
    ChevronDown,
    ChevronUp,
    History,
    Plus,
    ShieldCheck,
    Wallet,
} from 'lucide-vue-next';
import { computed, ref } from 'vue';
import type { WalletSummary, WalletTransactionItem } from '@/types/simguard';

const props = defineProps<{
    wallet: WalletSummary;
    transactions: WalletTransactionItem[];
    keepAliveCount: number;
}>();

const emit = defineEmits<{
    (e: 'fund'): void;
}>();

const showLedger = ref(false);

const formatNaira = (kobo: number): string =>
    new Intl.NumberFormat('en-NG', {
        style: 'currency',
        currency: 'NGN',
        minimumFractionDigits: 2,
    }).format(kobo / 100);

const requiredNextCycleKobo = computed(() => props.keepAliveCount * props.wallet.topup_cost_kobo);

const isLowBalance = computed(
    () => props.keepAliveCount > 0 && props.wallet.balance_kobo < requiredNextCycleKobo.value,
);

const cyclesAvailable = computed(() =>
    Math.floor(props.wallet.balance_kobo / (props.wallet.topup_cost_kobo || 10000)),
);
</script>

<template>
    <div class="overflow-hidden rounded-2xl border border-slate-800 bg-slate-900 text-white shadow-lg">
        <!-- Main Dark Vault Surface -->
        <div
            class="relative bg-gradient-to-br from-slate-900 via-slate-900 to-emerald-950/70 p-6 sm:p-7"
        >
            <!-- Subtle Ambient Glow -->
            <div
                class="pointer-events-none absolute -top-20 -right-20 h-56 w-56 rounded-full bg-emerald-500/10 blur-3xl"
            />

            <div class="relative flex flex-col justify-between gap-6 lg:flex-row lg:items-center">
                <div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span
                            class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 text-[11px] font-semibold tracking-wider text-emerald-300 uppercase"
                        >
                            <Wallet class="h-3.5 w-3.5" />
                            Keep-Alive Vault Balance
                        </span>

                        <span
                            v-if="isLowBalance"
                            class="inline-flex items-center gap-1 rounded-full bg-amber-500/20 px-2.5 py-1 text-[11px] font-semibold text-amber-300 ring-1 ring-amber-400/30"
                        >
                            <AlertTriangle class="h-3 w-3" />
                            Top-Up Recommended
                        </span>
                        <span
                            v-else-if="cyclesAvailable > 0"
                            class="inline-flex items-center gap-1 rounded-full bg-emerald-500/15 px-2.5 py-1 text-[11px] font-medium text-emerald-300"
                        >
                            <ShieldCheck class="h-3.5 w-3.5" />
                            {{ cyclesAvailable }} {{ cyclesAvailable === 1 ? 'Cycle' : 'Cycles' }} Funded
                        </span>
                    </div>

                    <div class="mt-3 flex items-baseline gap-3">
                        <span class="font-mono text-3xl font-extrabold tracking-tight tabular-nums sm:text-4xl">
                            {{ formatNaira(wallet.balance_kobo) }}
                        </span>
                    </div>

                    <p v-if="isLowBalance" class="mt-2 text-xs text-amber-200/90">
                        You have {{ keepAliveCount }} active Keep-Alive SIM(s) needing
                        <strong class="font-semibold text-white">{{ formatNaira(requiredNextCycleKobo) }}</strong>
                        for the next renewal cycle.
                    </p>
                    <p v-else class="mt-2 text-xs text-slate-400">
                        Auto-debits <span class="font-medium text-slate-200">₦100.00</span> (₦50 airtime + ₦50 service fee) every 120 days per active SIM.
                    </p>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-wrap items-center gap-3">
                    <button
                        v-if="transactions.length > 0"
                        type="button"
                        class="inline-flex items-center gap-2 rounded-xl border border-white/15 bg-white/5 px-4 py-2.5 text-xs font-semibold text-slate-200 transition hover:bg-white/10"
                        @click="showLedger = !showLedger"
                    >
                        <History class="h-3.5 w-3.5 text-slate-400" />
                        <span>Ledger ({{ transactions.length }})</span>
                        <ChevronUp v-if="showLedger" class="h-3.5 w-3.5 text-slate-400" />
                        <ChevronDown v-else class="h-3.5 w-3.5 text-slate-400" />
                    </button>

                    <button
                        type="button"
                        class="inline-flex items-center gap-2 rounded-xl bg-emerald-500 px-5 py-2.5 text-xs font-bold text-slate-950 shadow-sm transition hover:bg-emerald-400"
                        @click="emit('fund')"
                    >
                        <Plus class="h-4 w-4 stroke-[2.5]" />
                        Fund Wallet
                    </button>
                </div>
            </div>
        </div>

        <!-- Expandable Transaction Ledger -->
        <div v-if="showLedger && transactions.length > 0" class="border-t border-slate-800 bg-slate-950/60 px-6 py-4">
            <div class="flex items-center justify-between">
                <h4 class="text-[11px] font-bold tracking-wider text-slate-400 uppercase">
                    Recent Vault Transactions
                </h4>
                <span class="text-[11px] text-slate-500">Latest {{ transactions.length }} entries</span>
            </div>

            <div class="mt-3 divide-y divide-slate-800/80">
                <div
                    v-for="tx in transactions"
                    :key="tx.id"
                    class="flex items-center justify-between gap-4 py-3 text-xs"
                >
                    <div class="flex min-w-0 items-center gap-3">
                        <div
                            class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg"
                            :class="
                                tx.type === 'credit'
                                    ? 'bg-emerald-500/15 text-emerald-400'
                                    : 'bg-slate-800 text-slate-300'
                            "
                        >
                            <ArrowDownLeft v-if="tx.type === 'credit'" class="h-4 w-4" />
                            <ArrowUpRight v-else class="h-4 w-4" />
                        </div>
                        <div class="min-w-0">
                            <p class="truncate font-medium text-slate-200">{{ tx.description }}</p>
                            <p class="mt-0.5 truncate font-mono text-[11px] text-slate-500">
                                {{ tx.created_at }} · {{ tx.reference }}
                            </p>
                        </div>
                    </div>

                    <div class="flex shrink-0 items-center gap-3">
                        <span
                            class="rounded-full px-2 py-0.5 text-[10px] font-bold tracking-wide uppercase"
                            :class="{
                                'bg-emerald-500/15 text-emerald-300': tx.status === 'success',
                                'bg-amber-500/15 text-amber-300': tx.status === 'pending',
                                'bg-red-500/15 text-red-300': tx.status === 'failed',
                            }"
                        >
                            {{ tx.status }}
                        </span>

                        <span
                            class="font-mono text-sm font-bold tabular-nums"
                            :class="tx.type === 'credit' ? 'text-emerald-400' : 'text-slate-200'"
                        >
                            {{ tx.type === 'credit' ? '+' : '-' }}{{ formatNaira(tx.amount_kobo) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>