
<template>
    <GuestLayout>
        <Head title="Create Account" />

        <div class="register-page min-h-screen flex items-center justify-center p-4 md:p-8">
            <div class="register-card w-full max-w-5xl flex flex-col md:flex-row overflow-hidden">

                <!-- LEFT: AVIATION IMAGE -->
                <div class="register-visual hidden md:flex md:w-1/2 relative flex-col justify-between">
                    <div class="visual-overlay"></div>

                    <div class="relative z-10 p-10">
                        <img
                            src="/assets/aaib.png"
                            alt="Troy Aviation"
                            class="h-20 w-auto object-contain"
                        />
                    </div>

                    <div class="relative z-10 p-10">
                        <div class="gold-line mb-5"></div>

                        <p class="text-sm font-semibold tracking-[0.3em] text-gold uppercase">
                            TROY AVIATION
                        </p>

                        <h2 class="text-3xl lg:text-4xl font-bold text-white mt-3 leading-tight">
                            Join Our Aviation Community
                        </h2>

                        <p class="text-white/75 mt-4 text-sm leading-relaxed max-w-sm">
                            Create your account and access our aviation services
                            and digital platform.
                        </p>
                    </div>

                    <div class="relative z-10 px-10 pb-8">
                        <p class="text-xs text-white/50 tracking-wider">
                            AVIATION SAFETY. EXCELLENCE. TRUST.
                        </p>
                    </div>
                </div>

                <!-- RIGHT: REGISTRATION FORM -->
                <div class="register-form-panel w-full md:w-1/2 p-7 sm:p-10 lg:p-12">

                    <!-- Mobile logo -->
                    <div class="flex justify-center mb-6 md:hidden">
                        <img
                            src="/assets/aaib.png"
                            alt="Troy Aviation"
                            class="h-16 w-auto object-contain"
                        />
                    </div>

                    <!-- Heading -->
                    <div class="mb-7">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="heading-line"></span>
                            <span class="text-xs font-semibold tracking-[0.2em] text-gold uppercase">
                                Get Started
                            </span>
                        </div>

                        <h1 class="text-3xl font-bold text-navy">
                            Create Account
                        </h1>

                        <p class="text-sm text-gray-500 mt-2">
                            Register to access the Troy Aviation platform.
                        </p>
                    </div>

                    <!-- FORM -->
                    <form @submit.prevent="submit" class="space-y-4">

                        <!-- Full Name -->
                        <div>
                            <InputLabel
                                for="name"
                                value="Full Name"
                                class="form-label"
                            />

                            <TextInput
                                id="name"
                                type="text"
                                v-model="form.name"
                                class="aviation-input"
                                placeholder="Enter your full name"
                                required
                                autofocus
                                autocomplete="name"
                            />

                            <InputError
                                class="mt-1"
                                :message="form.errors.name"
                            />
                        </div>

                        <!-- Email -->
                        <div>
                            <InputLabel
                                for="email"
                                value="Email Address"
                                class="form-label"
                            />

                            <TextInput
                                id="email"
                                type="email"
                                v-model="form.email"
                                class="aviation-input"
                                placeholder="Enter your email address"
                                required
                                autocomplete="username"
                            />

                            <InputError
                                class="mt-1"
                                :message="form.errors.email"
                            />
                        </div>

                        <!-- Password -->
                        <div>
                            <InputLabel
                                for="password"
                                value="Password"
                                class="form-label"
                            />

                            <TextInput
                                id="password"
                                type="password"
                                v-model="form.password"
                                class="aviation-input"
                                placeholder="Create a password"
                                required
                                autocomplete="new-password"
                            />

                            <InputError
                                class="mt-1"
                                :message="form.errors.password"
                            />
                        </div>

                        <!-- Confirm Password -->
                        <div>
                            <InputLabel
                                for="password_confirmation"
                                value="Confirm Password"
                                class="form-label"
                            />

                            <TextInput
                                id="password_confirmation"
                                type="password"
                                v-model="form.password_confirmation"
                                class="aviation-input"
                                placeholder="Confirm your password"
                                required
                                autocomplete="new-password"
                            />

                            <InputError
                                class="mt-1"
                                :message="form.errors.password_confirmation"
                            />
                        </div>

                        <!-- Password guidance -->
                        <div class="password-guidance">
                            <p class="text-xs font-semibold text-navy mb-2">
                                Password guidance
                            </p>

                            <div class="flex flex-wrap gap-x-4 gap-y-2 text-xs text-gray-500">
                                <span>✓ At least 8 characters</span>
                                <span>✓ Use uppercase and lowercase letters</span>
                                <span>✓ Include numbers</span>
                            </div>
                        </div>

                        <!-- Register Button -->
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="register-button w-full flex items-center justify-center gap-3"
                        >
                            <svg
                                v-if="form.processing"
                                class="animate-spin h-5 w-5"
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                            >
                                <circle
                                    class="opacity-25"
                                    cx="12"
                                    cy="12"
                                    r="10"
                                    stroke="currentColor"
                                    stroke-width="4"
                                />
                                <path
                                    class="opacity-75"
                                    fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                                />
                            </svg>

                            <span>
                                {{ form.processing ? 'Creating Account...' : 'Create Account' }}
                            </span>

                            <svg
                                v-if="!form.processing"
                                class="w-5 h-5"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M13 7l5 5m0 0l-5 5m5-5H6"
                                />
                            </svg>
                        </button>
                    </form>

                    <!-- Login Link -->
                    <div class="mt-7 pt-6 border-t border-gray-200">
                        <p class="text-sm text-center text-gray-500">
                            Already have an account?

                            <Link
                                href="/login"
                                class="font-semibold text-gold hover:text-navy transition-colors ml-1"
                            >
                                Sign in
                            </Link>
                        </p>
                    </div>

                    <!-- Footer -->
                    <div class="text-center mt-6">
                        <p class="text-[10px] tracking-[0.2em] text-gray-400 uppercase">
                            Troy Aviation
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </GuestLayout>
</template>

<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => {
            form.reset('password', 'password_confirmation');
        },
    });
};
</script>

<style scoped>
.register-page {
    background: var(--royal-navy);
    font-family: var(--font-primary);
}

.register-card {
    min-height: 480px;
    background: var(--pure-white);
    border: 1px solid rgba(212, 175, 55, 0.3);
    border-radius: 18px;
    box-shadow: 0 25px 70px rgba(0, 0, 0, 0.25);
}

.register-visual {
    position: relative;
    background-image: url('/assets/bg-00.png');
    background-size: cover;
    background-position: center;
    min-height: 680px;
}

.visual-overlay {
    position: absolute;
    inset: 0;
    background:
        linear-gradient(
            180deg,
            rgba(8, 25, 55, 0.65),
            rgba(8, 25, 55, 0.88)
        );
}

.register-form-panel {
    background: var(--pure-white);
    overflow-y: auto;
}

.text-navy {
    color: var(--royal-navy);
}

.text-gold {
    color: var(--metallic-gold);
}

.gold-line {
    width: 55px;
    height: 3px;
    background: var(--metallic-gold);
}

.heading-line {
    width: 28px;
    height: 2px;
    background: var(--metallic-gold);
}

.form-label {
    display: block;
    color: var(--royal-navy);
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 6px;
}

/* Input styling */
.aviation-input {
    display: block;
    width: 100%;
    border: 1px solid #d7dce5 !important;
    border-radius: 8px !important;
    padding: 11px 13px !important;
    background: #fff !important;
    color: var(--royal-navy) !important;
    transition: all 0.2s ease;
}

.aviation-input:focus {
    border-color: var(--metallic-gold) !important;
    box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.14) !important;
    outline: none;
}

.password-guidance {
    background: rgba(212, 175, 55, 0.07);
    border: 1px solid rgba(212, 175, 55, 0.25);
    border-radius: 8px;
    padding: 12px;
}

/* Register button */
.register-button {
    min-height: 48px;
    padding: 12px 18px;
    border-radius: 8px;
    background: var(--royal-navy);
    color: var(--pure-white);
    font-size: 14px;
    font-weight: 600;
    transition: all 0.25s ease;
    box-shadow: 0 5px 15px rgba(8, 25, 55, 0.18);
}

.register-button:hover:not(:disabled) {
    background: var(--deep-navy);
    color: var(--metallic-gold);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(8, 25, 55, 0.25);
}

.register-button:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

@media (max-width: 767px) {
    .register-card {
        min-height: auto;
        border-radius: 14px;
    }

    .register-form-panel {
        padding: 28px 22px;
    }
}
</style>
