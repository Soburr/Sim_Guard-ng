<script setup lang="ts">
import AuthSplitLayout from '@/Layouts/auth/AuthSplitLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

withDefaults(
    defineProps<{
        status?: string;
        canResetPassword?: boolean;
    }>(),
    {
        canResetPassword: true,
    },
);

const showPassword = ref(false);

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

function submit() {
    form.post('/login', {
        onFinish: () => form.reset('password'),
    });
}
</script>

<template>
    <AuthSplitLayout
        mode="login"
        title="Sign in to your vault"
        description="Enter your email and password to manage your monitored SIM lines."
    >
        <Head title="Sign in | SIMGuard NG" />

        <div
            v-if="status"
            class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-3.5 py-2.5 text-xs font-medium text-emerald-800"
        >
            {{ status }}
        </div>

        <form @submit.prevent="submit" class="space-y-4">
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
                    autofocus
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
                <div class="flex items-center justify-between gap-2">
                    <label for="password" class="block text-xs font-semibold text-slate-700">
                        Password
                    </label>
                    <Link
                        v-if="canResetPassword"
                        href="/forgot-password"
                        class="text-xs font-semibold text-slate-600 hover:text-[#0B1220] hover:underline"
                    >
                        Forgot password?
                    </Link>
                </div>

                <div class="relative mt-1.5">
                    <input
                        id="password"
                        v-model="form.password"
                        :type="showPassword ? 'text' : 'password'"
                        name="password"
                        autocomplete="current-password"
                        required
                        placeholder="Enter your password"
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

            <label class="flex cursor-pointer items-center gap-2.5 pt-0.5 select-none">
                <input
                    v-model="form.remember"
                    type="checkbox"
                    name="remember"
                    class="h-4 w-4 rounded border-slate-300 text-[#0B1220] accent-[#0B1220] focus:ring-[#0B1220]/20"
                />
                <span class="text-xs font-medium text-slate-600">Keep me signed in on this device</span>
            </label>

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
                <span>{{ form.processing ? 'Signing in...' : 'Sign in' }}</span>
            </button>
        </form>

        <p class="mt-6 border-t border-slate-200 pt-5 text-center text-xs text-slate-600">
            New to SIMGuard?
            <Link href="/register" class="font-semibold text-[#0B1220] hover:underline">
                Create an account
            </Link>
        </p>
    </AuthSplitLayout>
</template>