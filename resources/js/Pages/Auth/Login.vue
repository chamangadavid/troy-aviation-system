
<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: Boolean,
    status: String,
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Sign In | Troy Aviation" />

        <div class="login-page">

            <div class="login-card">

                <!-- LEFT: CINEMATIC IMAGE -->
                <div class="login-visual">

                    <img
                        src="/assets/bg-00.png"
                        alt="Troy Aviation"
                        class="visual-image"
                    />

                    <div class="visual-overlay"></div>

                    <div class="visual-content">

                        <img
                            src="/assets/aaib.png"
                            alt="Troy Aviation Logo"
                            class="visual-logo"
                        />

                        <div class="visual-divider"></div>

                        <h1>
                            TROY
                            <span>AVIATION</span>
                        </h1>

                        <p class="visual-tagline">
                            Making Aviation Safe & Secure
                        </p>

                    </div>

                    <div class="visual-footer">
                        <span>SAFETY</span>
                        <span>•</span>
                        <span>INNOVATION</span>
                        <span>•</span>
                        <span>EXCELLENCE</span>
                    </div>

                </div>


                <!-- RIGHT: LOGIN FORM -->
                <div class="login-panel">

                    <div class="login-form-container">

                        <div class="form-brand">
                            <img
                                src="/assets/aaib.png"
                                alt="Troy Aviation"
                            />
                        </div>

                        <div class="form-heading">
                            <span class="welcome-label">
                                ACCOUNT ACCESS
                            </span>

                            <h2>Welcome Back</h2>

                            <p>
                                Sign in to continue to your account.
                            </p>
                        </div>

                        <div
                            v-if="status"
                            class="status-message"
                        >
                            {{ status }}
                        </div>

                        <form @submit.prevent="submit" class="login-form">

                            <!-- EMAIL -->
                            <div class="form-group">

                                <InputLabel
                                    for="email"
                                    value="Email Address"
                                    class="form-label"
                                />

                                <div class="input-wrapper">

                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                    >
                                        <rect
                                            x="3"
                                            y="5"
                                            width="18"
                                            height="14"
                                            rx="2"
                                        />
                                        <path d="m3 7 9 6 9-6" />
                                    </svg>

                                    <TextInput
                                        id="email"
                                        type="email"
                                        v-model="form.email"
                                        placeholder="Enter your email address"
                                        autocomplete="username"
                                        required
                                        autofocus
                                        class="login-input"
                                    />

                                </div>

                                <InputError
                                    :message="form.errors.email"
                                    class="input-error"
                                />

                            </div>


                            <!-- PASSWORD -->
                            <div class="form-group">

                                <InputLabel
                                    for="password"
                                    value="Password"
                                    class="form-label"
                                />

                                <div class="input-wrapper">

                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                    >
                                        <rect
                                            x="3"
                                            y="10"
                                            width="18"
                                            height="11"
                                            rx="2"
                                        />
                                        <path d="M7 10V7a5 5 0 0 1 10 0v3" />
                                    </svg>

                                    <TextInput
                                        id="password"
                                        type="password"
                                        v-model="form.password"
                                        placeholder="Enter your password"
                                        autocomplete="current-password"
                                        required
                                        class="login-input"
                                    />

                                </div>

                                <InputError
                                    :message="form.errors.password"
                                    class="input-error"
                                />

                            </div>


                            <!-- REMEMBER / FORGOT -->
                            <div class="form-options">

                                <label class="remember-option">

                                    <Checkbox
                                        name="remember"
                                        v-model:checked="form.remember"
                                    />

                                    <span>Remember me</span>

                                </label>

                                <Link
                                    v-if="canResetPassword"
                                    :href="route('password.request')"
                                    class="forgot-link"
                                >
                                    Forgot password?
                                </Link>

                            </div>


                            <!-- SUBMIT -->
                            <button
                                type="submit"
                                class="login-button"
                                :disabled="form.processing"
                            >

                                <svg
                                    v-if="form.processing"
                                    class="spinner"
                                    viewBox="0 0 24 24"
                                >
                                    <circle
                                        cx="12"
                                        cy="12"
                                        r="9"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="3"
                                        stroke-dasharray="40 20"
                                    />
                                </svg>

                                <span>
                                    {{ form.processing ? 'Signing in...' : 'SIGN IN' }}
                                </span>

                                <svg
                                    v-if="!form.processing"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >
                                    <path d="M5 12h14m-6-6 6 6-6 6" />
                                </svg>

                            </button>

                        </form>


                        <!-- REGISTER -->
                        <div class="register-section">

                            <p>
                                Don't have an account?

                                <Link
                                    href="/register"
                                    class="register-link"
                                >
                                    Create Account
                                </Link>
                            </p>

                        </div>


                        <div class="form-bottom">
                            <span></span>
                            <p>TROY AVIATION</p>
                            <span></span>
                        </div>

                    </div>

                </div>

            </div>

            <p class="copyright">
                © {{ new Date().getFullYear() }} Troy Aviation. All rights reserved.
            </p>

        </div>

    </GuestLayout>
</template>

<style scoped>
/* =========================================
   LOGIN PAGE
========================================= */

.login-page {
    --navy: var(--royal-navy, #102A4C);
    --gold: var(--metallic-gold, #D4AF37);
    --white: var(--pure-white, #FFFFFF);

    min-height: 100vh;
    padding: 35px 20px;

    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;

    background: var(--navy);

    font-family: var(--font-primary, 'Inter', sans-serif);
}

.login-card {
    display: grid;
    grid-template-columns: 1fr 1fr;

    width: 100%;
    max-width: 1120px;
    min-height: 650px;

    overflow: hidden;

    background: var(--white);
    border: 1px solid rgba(212,175,55,.35);
    border-radius: 12px;

    box-shadow: 0 25px 80px rgba(0,0,0,.25);
}


/* =========================================
   LEFT VISUAL
========================================= */

.login-visual {
    position: relative;
    min-height: 650px;
    overflow: hidden;

    background: var(--navy);
}

.visual-image {
    position: absolute;
    inset: 0;

    width: 100%;
    height: 100%;

    object-fit: cover;

    transition: transform 8s ease;
}

.login-visual:hover .visual-image {
    transform: scale(1.06);
}

.visual-overlay {
    position: absolute;
    inset: 0;

    background:
        linear-gradient(
            135deg,
            rgba(9,25,46,.90),
            rgba(16,42,76,.68),
            rgba(9,25,46,.88)
        );
}

.visual-content {
    position: absolute;
    inset: 0;

    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;

    padding: 35px;
    text-align: center;
    color: white;
}

.visual-logo {
    width: 115px;
    height: 115px;
    object-fit: contain;
    margin-bottom: 30px;

    padding: 12px;
    background: rgba(255,255,255,.96);
    border: 2px solid var(--gold);
    border-radius: 8px;
}

.visual-divider {
    width: 65px;
    height: 3px;
    margin-bottom: 25px;
    background: var(--gold);
}

.visual-content h1 {
    margin: 0;

    color: white;

    font-size: clamp(38px, 5vw, 58px);
    font-weight: 700;
    letter-spacing: 5px;
    line-height: 1.2;
}

.visual-content h1 span {
    display: block;
    color: var(--gold);
}

.visual-tagline {
    margin-top: 22px;

    color: rgba(255,255,255,.9);

    font-size: 14px;
    letter-spacing: 1.5px;
}

.visual-footer {
    position: absolute;
    bottom: 30px;
    left: 0;
    right: 0;

    display: flex;
    justify-content: center;
    gap: 12px;

    color: var(--gold);
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 2px;
}


/* =========================================
   RIGHT LOGIN PANEL
========================================= */

.login-panel {
    display: flex;
    align-items: center;
    justify-content: center;

    padding: 55px 65px;
    background: var(--white);
}

.login-form-container {
    width: 100%;
    max-width: 390px;
}

.form-brand {
    display: flex;
    justify-content: center;
    margin-bottom: 25px;
}

.form-brand img {
    width: 75px;
    height: 75px;
    object-fit: contain;
}

.form-heading {
    margin-bottom: 35px;
    text-align: center;
}

.welcome-label {
    color: #A17B20;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 3px;
}

.form-heading h2 {
    margin: 12px 0 8px;

    color: var(--navy);
    font-size: 32px;
    font-weight: 700;
    letter-spacing: -.8px;
}

.form-heading p {
    margin: 0;
    color: #7B8491;
    font-size: 13px;
}

.status-message {
    margin-bottom: 20px;
    padding: 12px;

    color: var(--navy);
    background: #F5F1E6;
    border-left: 3px solid var(--gold);

    font-size: 13px;
}


/* =========================================
   FORM INPUTS
========================================= */

.login-form {
    display: flex;
    flex-direction: column;
    gap: 23px;
}

.form-label {
    display: block;
    margin-bottom: 9px;

    color: var(--navy);
    font-size: 13px;
    font-weight: 600;
}

.input-wrapper {
    position: relative;
}

.input-wrapper svg {
    position: absolute;
    top: 50%;
    left: 15px;

    width: 19px;
    height: 19px;

    color: #A17B20;
    transform: translateY(-50%);
    pointer-events: none;
    z-index: 2;
}

.login-input {
    width: 100%;
    min-height: 49px;

    padding: 12px 15px 12px 46px !important;

    color: var(--navy) !important;
    background: #FFFFFF !important;

    border: 1px solid #DCE1E8 !important;
    border-radius: 6px !important;

    font-family: inherit;
    font-size: 13px;

    transition: border-color .2s, box-shadow .2s;
}

.login-input:focus {
    border-color: var(--gold) !important;
    box-shadow: 0 0 0 3px rgba(212,175,55,.13) !important;
    outline: none;
}

.login-input::placeholder {
    color: #A0A8B3;
}

.input-error {
    display: block;
    margin-top: 6px;
    font-size: 12px;
}


/* =========================================
   FORM OPTIONS
========================================= */

.form-options {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-top: -4px;
}

.remember-option {
    display: flex;
    align-items: center;
    gap: 8px;

    color: #687385;
    font-size: 12px;
    cursor: pointer;
}

:deep(input[type="checkbox"]) {
    accent-color: var(--gold);
}

.forgot-link {
    color: #A17B20;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
}

.forgot-link:hover,
.register-link:hover {
    color: var(--navy);
    text-decoration: underline;
}


/* =========================================
   SIGN IN BUTTON
========================================= */

.login-button {
    position: relative;

    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;

    width: 100%;
    min-height: 51px;
    margin-top: 7px;

    color: var(--navy);
    background: var(--gold);

    border: 1px solid var(--gold);
    border-radius: 6px;

    font-family: inherit;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 2px;

    cursor: pointer;
    transition: all .3s ease;
}

.login-button svg {
    width: 19px;
    height: 19px;
}

.login-button:hover:not(:disabled) {
    color: white;
    background: var(--navy);
    border-color: var(--navy);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(16,42,76,.18);
}

.login-button:disabled {
    opacity: .6;
    cursor: not-allowed;
}

.spinner {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}


/* =========================================
   REGISTER
========================================= */

.register-section {
    margin-top: 28px;
    padding-top: 23px;

    border-top: 1px solid #E8EBEF;
    text-align: center;
}

.register-section p {
    color: #77808D;
    font-size: 12px;
}

.register-link {
    margin-left: 4px;

    color: #A17B20;
    font-weight: 700;
    text-decoration: none;
}


/* =========================================
   BOTTOM BRAND
========================================= */

.form-bottom {
    display: flex;
    align-items: center;
    gap: 12px;

    margin-top: 35px;
}

.form-bottom span {
    flex: 1;
    height: 1px;
    background: #E5E8ED;
}

.form-bottom p {
    margin: 0;

    color: #9AA2AD;
    font-size: 9px;
    font-weight: 600;
    letter-spacing: 3px;
}


/* =========================================
   COPYRIGHT
========================================= */

.copyright {
    margin-top: 22px;
    color: rgba(255,255,255,.65);
    font-size: 11px;
    text-align: center;
}


/* =========================================
   TABLET
========================================= */

@media (max-width: 900px) {
    .login-panel {
        padding: 40px 30px;
    }

    .login-visual {
        min-height: 600px;
    }
}


/* =========================================
   MOBILE
========================================= */

@media (max-width: 700px) {
    .login-page {
        padding: 15px;
    }

    .login-card {
        grid-template-columns: 1fr;
        max-width: 480px;
    }

    .login-visual {
        min-height: 240px;
    }

    .visual-content {
        padding: 20px;
    }

    .visual-logo {
        width: 65px;
        height: 65px;
        margin-bottom: 12px;
    }

    .visual-divider {
        margin-bottom: 12px;
    }

    .visual-content h1 {
        font-size: 30px;
        letter-spacing: 3px;
    }

    .visual-tagline {
        margin-top: 10px;
        font-size: 11px;
    }

    .visual-footer {
        display: none;
    }

    .login-panel {
        padding: 35px 25px;
    }

    .form-brand {
        display: none;
    }

    .form-heading {
        margin-bottom: 27px;
    }

    .form-heading h2 {
        font-size: 27px;
    }

    .form-bottom {
        margin-top: 25px;
    }
}

@media (prefers-reduced-motion: reduce) {
    *,
    *::before,
    *::after {
        animation-duration: .01ms !important;
        transition-duration: .01ms !important;
    }
}
</style>
