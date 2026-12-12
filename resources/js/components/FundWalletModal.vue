<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { Lock, ShieldCheck, Wallet, X } from 'lucide-vue-next';
import { computed } from 'vue';

defineProps<{
    open: boolean;
}>();

const emit = defineEmits<{
    (e: 'close'): void;
}>();

const presets = [
    { amount: 500, label: '₦500', note: '5 renewal cycles' },
    { amount: 1000, label: '₦1,000', note: '10 cycles (~3 yrs / SIM)' },
    { amount: 2500, label: '₦2,500', note: '25 renewal cycles' },
    { amount: 5000, label: '₦5,000', note: '50 cycles (Multi-SIM)' },
];

const form = useForm({
    amount_naira: 1000,
});

const estimatedCycles = computed(() => Math.floor((form.amount_naira || 0) / 100));

const submit = () => {
    form.post('/wallet/fund');
};
</script>

<template>
    <div
        v-if="open"
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/65 p-4 backdrop-blur-sm"
        @click.self="emit('close')"
    >
        <div class="w-full max-w-md overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl">
            <!-- Modal Header -->
            <div class="flex items-start justify-between border-b border-slate-100 bg-slate-50/70 px-6 py-4">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-600 text-white">
                        <Wallet class="h-5 w-5" />
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Fund Keep-Alive Wallet</h2>
                        <p class="text-xs text-slate-500">
                            Instant deposit via Paystack Card, Transfer, or USSD.
                        </p>
                    </div>
                </div>
                <button
                    type="button"
                    class="rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-200/70 hover:text-slate-700"
                    @click="emit('close')"
                >
                    <X class="h-4 w-4" />
                </button>
            </div>

            <form class="space-y-5 p-6" @submit.prevent="submit">
                <!-- Quick Preset Grid -->
                <div>
                    <label class="block text-xs font-bold tracking-wide text-slate-700 uppercase">
                        Select Amount
                    </label>
                    <div class="mt-2.5 grid grid-cols-2 gap-2.5">
                        <button
                            v-for="preset in presets"
                            :key="preset.amount"
                            type="button"
                            class="rounded-xl border p-3.5 text-left transition"
                            :class="
                                form.amount_naira === preset.amount
                                    ? 'border-emerald-600 bg-emerald-50/80 ring-2 ring-emerald-600/20'
                                    : 'border-slate-200 hover:border-slate-300 hover:bg-slate-50'
                            "
                            @click="form.amount_naira = preset.amount"
                        >
                            <div class="font-mono text-base font-extrabold text-slate-900 tabular-nums">
                                {{ preset.label }}
                            </div>
                            <div class="mt-0.5 text-[11px] font-medium text-slate-500">
                                {{ preset.note }}
                            </div>
                        </button>
                    </div>
                </div>

                <!-- Custom Amount Input -->
                <div>
                    <label class="block text-xs font-bold tracking-wide text-slate-700 uppercase">
                        Or Enter Custom Naira Amount
                    </label>
                    <div class="relative mt-2">
                        <span
                            class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center font-mono text-sm font-bold text-slate-400"
                        >
                            ₦
                        </span>
                        <input
                            v-model.number="form.amount_naira"
                            type="number"
                            min="500"
                            max="500000"
                            step="100"
                            required
                            class="w-full rounded-xl border border-slate-300 py-2.5 pr-4 pl-8 font-mono text-sm font-bold text-slate-900 tabular-nums focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 focus:outline-none"
                        />
                    </div>
                    <p v-if="form.errors.amount_naira" class="mt-1.5 text-xs font-medium text-red-600">
                        {{ form.errors.amount_naira }}
                    </p>

                    <div
                        class="mt-3 flex items-center gap-2 rounded-xl bg-slate-50 px-3.5 py-2.5 text-xs text-slate-600"
                    >
                        <ShieldCheck class="h-4 w-4 shrink-0 text-emerald-600" />
                        <span>
                            Covers <strong class="text-slate-900">{{ estimatedCycles }} automated top-ups</strong>
                            (₦50 airtime + ₦50 fee each).
                        </span>
                    </div>
                </div>

                <!-- Footer Actions -->
                <div class="flex items-center justify-between border-t border-slate-100 pt-4">
                    <span class="inline-flex items-center gap-1 text-[11px] font-medium text-slate-400">
                        <Lock class="h-3 w-3" />
                        Secured by Paystack
                    </span>

                    <div class="flex items-center gap-2.5">
                        <button
                            type="button"
                            class="rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-600 hover:bg-slate-100"
                            @click="emit('close')"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="rounded-xl bg-emerald-600 px-5 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-emerald-700 disabled:opacity-50"
                        >
                            {{ form.processing ? 'Redirecting...' : 'Pay with Paystack' }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</template>