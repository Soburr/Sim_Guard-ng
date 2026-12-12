<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { AlertCircle, Check, Radio, ShieldCheck, Smartphone, X } from 'lucide-vue-next';
import { computed, ref, watch } from 'vue';
import TelcoLogo from '@/components/TelcoLogo.vue';
import type { BankConfig, TelcoSlug } from '@/types/simguard';

const props = defineProps<{
    open: boolean;
    availableBanks: Record<string, BankConfig> | BankConfig[];
}>();

const emit = defineEmits<{
    (e: 'close'): void;
}>();

const scrollBody = ref<HTMLElement | null>(null);

const telcos: { slug: TelcoSlug; label: string }[] = [
    { slug: 'mtn', label: 'MTN' },
    { slug: 'airtel', label: 'Airtel' },
    { slug: 'glo', label: 'Glo' },
    { slug: '9mobile', label: '9mobile' },
];

const bankList = computed(() =>
    Object.entries(props.availableBanks ?? {}).map(([key, bank]) => ({
        ...bank,
        code: (bank as BankConfig & { code?: string }).code ?? key,
    })),
);

const form = useForm({
    phone_number: '',
    telco: 'mtn' as TelcoSlug,
    label: '',
    mode: 'keep_alive' as 'keep_alive' | 'watchdog',
    bank_codes: [] as string[],
});

const firstError = computed(() => Object.values(form.errors)[0] ?? null);

// Auto-detect Nigerian network from standard prefixes while typing
watch(
    () => form.phone_number,
    (raw) => {
        const digits = raw.replace(/\D/g, '');
        const local = digits.startsWith('234') ? '0' + digits.slice(3) : digits;
        const prefix = local.slice(0, 4);

        if (
            ['0803', '0806', '0703', '0706', '0813', '0816', '0810', '0814', '0903', '0906', '0913', '0916'].includes(
                prefix,
            )
        ) {
            form.telco = 'mtn';
        } else if (
            ['0802', '0808', '0708', '0812', '0701', '0902', '0901', '0904', '0907', '0912'].includes(prefix)
        ) {
            form.telco = 'airtel';
        } else if (['0805', '0807', '0705', '0815', '0811', '0905', '0915'].includes(prefix)) {
            form.telco = 'glo';
        } else if (['0809', '0818', '0817', '0909', '0908'].includes(prefix)) {
            form.telco = '9mobile';
        }
    },
);

const toggleBank = (code: string) => {
    const idx = form.bank_codes.indexOf(code);
    if (idx === -1) {
        form.bank_codes.push(code);
    } else {
        form.bank_codes.splice(idx, 1);
    }
};

const submit = () => {
    form.post('/sims', {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            emit('close');
        },
        onError: () => {
            scrollBody.value?.scrollTo({ top: 0, behavior: 'smooth' });
        },
    });
};
</script>

<template>
    <div
        v-if="open"
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/65 p-4 backdrop-blur-sm"
        @click.self="emit('close')"
    >
        <div
            class="flex max-h-[90vh] w-full max-w-lg flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl"
        >
            <!-- Sticky Header -->
            <div class="flex shrink-0 items-start justify-between border-b border-slate-100 bg-slate-50/80 px-6 py-4">
                <div class="flex items-center gap-3">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-900 text-white">
                        <Smartphone class="h-4 w-4" />
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Register SIM to Vault</h2>
                        <p class="text-xs text-slate-500">
                            Protect an active spare line or monitor a dormant number.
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

            <!-- Scrollable Form Body -->
            <form id="add-sim-form" ref="scrollBody" class="flex-1 space-y-4 overflow-y-auto p-6" @submit.prevent="submit">
                <!-- Phone Number + Label -->
                <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                    <div>
                        <label class="block text-[11px] font-bold tracking-wide text-slate-700 uppercase">
                            Nigerian Phone Number *
                        </label>
                        <input
                            v-model="form.phone_number"
                            type="tel"
                            placeholder="0801 111 1111"
                            required
                            class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2 font-mono text-sm font-semibold text-slate-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 focus:outline-none"
                        />
                        <p v-if="form.errors.phone_number" class="mt-1 text-xs font-medium text-red-600">
                            {{ form.errors.phone_number }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold tracking-wide text-slate-700 uppercase">
                            Nickname (Optional)
                        </label>
                        <input
                            v-model="form.label"
                            type="text"
                            placeholder="e.g., GTBank Alert Line"
                            class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm text-slate-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 focus:outline-none"
                        />
                    </div>
                </div>

                <!-- Network Operator Selector -->
                <div>
                    <label class="block text-[11px] font-bold tracking-wide text-slate-700 uppercase">
                        Mobile Network
                    </label>
                    <div class="mt-1.5 grid grid-cols-4 gap-2">
                        <button
                            v-for="t in telcos"
                            :key="t.slug"
                            type="button"
                            class="flex flex-col items-center justify-center gap-1 rounded-xl border py-2 transition"
                            :class="
                                form.telco === t.slug
                                    ? 'border-slate-900 bg-slate-900/5 ring-2 ring-slate-900'
                                    : 'border-slate-200 bg-white hover:border-slate-300 hover:bg-slate-50'
                            "
                            @click="form.telco = t.slug"
                        >
                            <TelcoLogo :telco="t.slug" size="sm" />
                            <span class="text-[11px] font-bold text-slate-700">{{ t.label }}</span>
                        </button>
                    </div>
                </div>

                <!-- Protection Mode Selector -->
                <div>
                    <label class="block text-[11px] font-bold tracking-wide text-slate-700 uppercase">
                        Protection Mode
                    </label>
                    <div class="mt-1.5 grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                        <button
                            type="button"
                            class="flex items-start gap-2.5 rounded-xl border p-3 text-left transition"
                            :class="
                                form.mode === 'keep_alive'
                                    ? 'border-emerald-600 bg-emerald-50/70 ring-2 ring-emerald-600/20'
                                    : 'border-slate-200 hover:bg-slate-50'
                            "
                            @click="form.mode = 'keep_alive'"
                        >
                            <ShieldCheck
                                class="mt-0.5 h-4 w-4 shrink-0"
                                :class="form.mode === 'keep_alive' ? 'text-emerald-600' : 'text-slate-400'"
                            />
                            <div>
                                <div class="text-xs font-bold text-slate-900">Keep-Alive Mode</div>
                                <p class="mt-0.5 text-[11px] leading-snug text-slate-500">
                                    Sends ₦50 airtime every 120 days so the line never expires.
                                </p>
                            </div>
                        </button>

                        <button
                            type="button"
                            class="flex items-start gap-2.5 rounded-xl border p-3 text-left transition"
                            :class="
                                form.mode === 'watchdog'
                                    ? 'border-amber-500 bg-amber-50/70 ring-2 ring-amber-500/20'
                                    : 'border-slate-200 hover:bg-slate-50'
                            "
                            @click="form.mode = 'watchdog'"
                        >
                            <Radio
                                class="mt-0.5 h-4 w-4 shrink-0"
                                :class="form.mode === 'watchdog' ? 'text-amber-600' : 'text-slate-400'"
                            />
                            <div>
                                <div class="text-xs font-bold text-slate-900">Dormancy Watchdog</div>
                                <p class="mt-0.5 text-[11px] leading-snug text-slate-500">
                                    Alerts you immediately if a lost/dead SIM wakes up on a tower.
                                </p>
                            </div>
                        </button>
                    </div>
                </div>

                <!-- Linked Banks Selector -->
                <div>
                    <div class="flex items-center justify-between">
                        <label class="block text-[11px] font-bold tracking-wide text-slate-700 uppercase">
                            Linked Nigerian Banks *
                        </label>
                        <span class="text-[11px] text-slate-400">Arms USSD kill-switches</span>
                    </div>

                    <div class="mt-1.5 grid max-h-36 grid-cols-2 gap-2 overflow-y-auto pr-1">
                        <button
                            v-for="bank in bankList"
                            :key="bank.code"
                            type="button"
                            class="flex items-center justify-between rounded-xl border px-3 py-2 text-left text-xs transition"
                            :class="
                                form.bank_codes.includes(bank.code)
                                    ? 'border-slate-900 bg-slate-900 font-semibold text-white'
                                    : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50'
                            "
                            @click="toggleBank(bank.code)"
                        >
                            <span class="flex items-center gap-2 truncate">
                                <span
                                    class="h-2 w-2 shrink-0 rounded-full"
                                    :style="{ backgroundColor: bank.brand_hex }"
                                />
                                <span class="truncate">{{ bank.short_name }}</span>
                            </span>
                            <Check
                                v-if="form.bank_codes.includes(bank.code)"
                                class="h-3.5 w-3.5 shrink-0 text-emerald-400"
                            />
                        </button>
                    </div>
                </div>
            </form>

            <!-- Sticky Footer with Inline Error Feedback -->
            <div class="shrink-0 border-t border-slate-100 bg-slate-50/70 px-6 py-3.5">
                <div
                    v-if="firstError"
                    class="mb-2.5 flex items-center gap-1.5 rounded-lg bg-red-50 px-3 py-1.5 text-xs font-medium text-red-700"
                >
                    <AlertCircle class="h-3.5 w-3.5 shrink-0" />
                    <span class="truncate">{{ firstError }}</span>
                </div>

                <div class="flex items-center justify-end gap-2.5">
                    <button
                        type="button"
                        class="rounded-xl px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-200/70"
                        @click="emit('close')"
                    >
                        Cancel
                    </button>
                    <button
                        type="submit"
                        form="add-sim-form"
                        :disabled="form.processing || form.bank_codes.length === 0"
                        class="rounded-xl bg-emerald-600 px-5 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-emerald-700 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        {{ form.processing ? 'Saving...' : 'Save to SIM Vault' }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>