<script setup lang="ts">
import AuthSplitLayout from '@/Layouts/auth/AuthSplitLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const showPassword = ref(false);
const showConfirmation = ref(false);

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

function submit() {
    form.post('/register', {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
}
</script>

<template>
    <AuthSplitLayout
        mode="register"
        title="Create your vault account"
        description="Start tracking dormant SIMs and bank USSD kill-switches in minutes."
    >
        <Head title="Create account | SIMGuard NG" />

        <form @submit.prevent="submit" class="space-y-4">
            <div>
                <label for="name" class="block text-xs font-semibold text-slate-700">
                    Full name
                </label>
                <input
                    id="name"
                    v-model="form.name"
                    type="text"
                    name="name"
                    autocomplete="name"
                    required
                    autofocus
                    placeholder="Chinedu Okafor"
                    :class="[
                        'mt-1.5 block w-full rounded-lg border bg-white px-3.5 py-2.5 text-sm text-[#0B1220] shadow-xs placeholder:text-slate-400 focus:outline-none focus:ring-2',
                        form.errors.name
                            ? 'border-red-300 focus:border-red-500 focus:ring-red-500/15'
                            : 'border-slate-300 focus:border-[#0B1220] focus:ring-[#0B1220]/10',
                    ]"
                />
                <p v-if="form.errors.name" class="mt-1.5 text-xs font-medium text-red-600">
                    {{ form.errors.name }}
                </p>
            </div>

            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700">
                    Email address
                </label>
                <input
                    id="email"
                    v-model="form.email"
                    type="email"
                    name="email"
                    autocomplete="username"
                    required
                    placeholder="you@example.com"
                    :class="[
                        'mt-1.5 block w-full rounded-lg border bg-white px-3.5 py-2.5 text-sm text-[#0B1220] shadow-xs placeholder:text-slate-400 focus:outline-none focus:ring-2',
                        form.errors.email
                            ? 'border-red-300 focus:border-red-500 focus:ring-red-500/15'
                            : 'border-slate-300 focus:border-[#0B1220] focus:ring-[#0B1220]/10',
                    ]"
                />
                <p v-if="form.errors.email" class="mt-1.5 text-xs font-medium text-red-600">
                    {{ form.errors.email }}
                </p>
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-slate-700">
                    Password
                </label>
                <div class="relative mt-1.5">
                    <input
                        id="password"
                        v-model="form.password"
                        :type="showPassword ? 'text' : 'password'"
                        name="password"
                        autocomplete="new-password"
                        required
                        placeholder="At least 8 characters"
                        :class="[
                            'block w-full rounded-lg border bg-white py-2.5 pr-10 pl-3.5 text-sm text-[#0B1220] shadow-xs placeholder:text-slate-400 focus:outline-none focus:ring-2',
                            form.errors.password
                                ? 'border-red-300 focus:border-red-500 focus:ring-red-500/15'
                                : 'border-slate-300 focus:border-[#0B1220] focus:ring-[#0B1220]/10',
                        ]"
                    />
                    <button
                        type="button"
                        @click="showPassword = !showPassword"
                        :aria-label="showPassword ? 'Hide password' : 'Show password'"
                        class="absolute top-1/2 right-2.5 -translate-y-1/2 rounded p-1 text-slate-400 transition-colors hover:text-slate-700"
                    >
                        <svg v-if="showPassword" viewBox="0 0 20 20" class="h-4 w-4" fill="currentColor">
                            <path
                                fill-rule="evenodd"
                                d="M3.28 2.22a.75.75 0 0 0-1.06 1.06l14.5 14.5a.75.75 0 1 0 1.06-1.06l-1.745-1.745a10.029 10.029 0 0 0 3.3-4.38 1.651 1.651 0 0 0 0-1.185A10.004 10.004 0 0 0 9.999 3a9.956 9.956 0 0 0-4.744 1.194L3.28 2.22ZM7.752 6.69l1.092 1.092a2.5 2.5 0 0 1 3.374 3.373l1.091 1.092a4 4 0 0 0-5.557-5.557Z"
                                clip-rule="evenodd"
                            />
                            <path
                                d="M10.748 13.93l2.523 2.523a9.987 9.987 0 0 1-3.27.547c-4.258 0-7.894-2.66-9.337-6.41a1.651 1.651 0 0 1 0-1.186A10.007 10.007 0 0 1 2.839 6.02L6.07 9.252a4 4 0 0 0 4.678 4.678Z"
                            />
                        </svg>
                        <svg v-else viewBox="0 0 20 20" class="h-4 w-4" fill="currentColor">
                            <path d="M10 12.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z" />
                            <path
                                fill-rule="evenodd"
                                d="M.664 10.59a1.651 1.651 0 0 1 0-1.186A10.004 10.004 0 0 1 10 3c4.257 0 7.893 2.66 9.336 6.41.147.381.146.804 0 1.186A10.004 10.004 0 0 1 10 17c-4.257 0-7.893-2.66-9.336-6.41ZM14 10a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z"
                                clip-rule="evenodd"
                            />
                        </svg>
                    </button>
                </div>
                <p v-if="form.errors.password" class="mt-1.5 text-xs font-medium text-red-600">
                    {{ form.errors.password }}
                </p>
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-semibold text-slate-700">
                    Confirm password
                </label>
                <div class="relative mt-1.5">
                    <input
                        id="password_confirmation"
                        v-model="form.password_confirmation"
                        :type="showConfirmation ? 'text' : 'password'"
                        name="password_confirmation"
                        autocomplete="new-password"
                        required
                        placeholder="Re-enter your password"
                        :class="[
                            'block w-full rounded-lg border bg-white py-2.5 pr-10 pl-3.5 text-sm text-[#0B1220] shadow-xs placeholder:text-slate-400 focus:outline-none focus:ring-2',
                            form.errors.password_confirmation
                                ? 'border-red-300 focus:border-red-500 focus:ring-red-500/15'
                                : 'border-slate-300 focus:border-[#0B1220] focus:ring-[#0B1220]/10',
                        ]"
                    />
                    <button
                        type="button"
                        @click="showConfirmation = !showConfirmation"
                        :aria-label="showConfirmation ? 'Hide password confirmation' : 'Show password confirmation'"
                        class="absolute top-1/2 right-2.5 -translate-y-1/2 rounded p-1 text-slate-400 transition-colors hover:text-slate-700"
                    >
                        <svg v-if="showConfirmation" viewBox="0 0 20 20" class="h-4 w-4" fill="currentColor">
                            <path
                                fill-rule="evenodd"
                                d="M3.28 2.22a.75.75 0 0 0-1.06 1.06l14.5 14.5a.75.75 0 1 0 1.06-1.06l-1.745-1.745a10.029 10.029 0 0 0 3.3-4.38 1.651 1.651 0 0 0 0-1.185A10.004 10.004 0 0 0 9.999 3a9.956 9.956 0 0 0-4.744 1.194L3.28 2.22ZM7.752 6.69l1.092 1.092a2.5 2.5 0 0 1 3.374 3.373l1.091 1.092a4 4 0 0 0-5.557-5.557Z"
                                clip-rule="evenodd"
                            />
                            <path
                                d="M10.748 13.93l2.523 2.523a9.987 9.987 0 0 1-3.27.547c-4.258 0-7.894-2.66-9.337-6.41a1.651 1.651 0 0 1 0-1.186A10.007 10.007 0 0 1 2.839 6.02L6.07 9.252a4 4 0 0 0 4.678 4.678Z"
                            />
                        </svg>
                        <svg v-else viewBox="0 0 20 20" class="h-4 w-4" fill="currentColor">
                            <path d="M10 12.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z" />
                            <path
                                fill-rule="evenodd"
                                d="M.664 10.59a1.651 1.651 0 0 1 0-1.186A10.004 10.004 0 0 1 10 3c4.257 0 7.893 2.66 9.336 6.41.147.381.146.804 0 1.186A10.004 10.004 0 0 1 10 17c-4.257 0-7.893-2.66-9.336-6.41ZM14 10a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z"
                                clip-rule="evenodd"
                            />
                        </svg>
                    </button>
                </div>
                <p v-if="form.errors.password_confirmation" class="mt-1.5 text-xs font-medium text-red-600">
                    {{ form.errors.password_confirmation }}
                </p>
            </div>

            <button
                type="submit"
                :disabled="form.processing"
                class="mt-2 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-[#0B1220] px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition-colors hover:bg-slate-800 disabled:cursor-not-allowed disabled:opacity-65"
            >
                <svg
                    v-if="form.processing"
                    viewBox="0 0 24 24"
                    class="h-4 w-4 animate-spin text-white"
                    fill="none"
                >
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" />
                    <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v3a5 5 0 0 0-5 5H4Z" />
                </svg>
                <span>{{ form.processing ? 'Creating account...' : 'Create account' }}</span>
            </button>

            <p class="text-center text-[11px] text-slate-500">
                No card or wallet deposit is required to create your account.
            </p>
        </form>

        <p class="mt-6 border-t border-slate-200 pt-5 text-center text-xs text-slate-600">
            Already have an account?
            <Link href="/login" class="font-semibold text-[#0B1220] hover:underline">
                Sign in
            </Link>
        </p>
    </AuthSplitLayout>
</template>