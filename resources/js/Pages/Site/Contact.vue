<!-- resources\js\Pages\Site\Contact.vue -->
<script setup>
import { Head, useForm, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'
import Swal from 'sweetalert2'
import {
    MailOutlined,
    PhoneOutlined,
    EnvironmentOutlined,
    SendOutlined,
    SafetyCertificateOutlined,
    ClockCircleOutlined
} from '@ant-design/icons-vue'

import Header from '@/Components/Header.vue'
import AppFooter from '@/Components/AppFooter.vue'

const page = usePage()

const user = computed(() => page.props.auth?.user ?? null)

const form = useForm({
    name: user.value?.name ?? '',
    email: user.value?.email ?? '',
    phone: '',
    subject: '',
    message: '',
})


const submit = () => {
    form.post('/contact-us', {
        preserveScroll: true,

        onSuccess: () => {
            Swal.fire({
                icon: 'success',
                title: 'Message Sent Successfully',
                text: 'Thank you for contacting Troy Aviation. Our team will get back to you shortly.',
                confirmButtonText: 'Continue',
                confirmButtonColor: '#C5A15A',
            });

            form.reset('phone', 'subject', 'message');
        },

        onError: (errors) => {
            const firstError = Object.values(errors)[0];

            Swal.fire({
                icon: 'error',
                title: 'Unable to Send Message',
                text: firstError || 'Please review the information provided and try again.',
                confirmButtonColor: '#C5A15A',
            });
        },
    });
};


// const submit = () => {
//     form.post('/contact-us', {
//         preserveScroll: true,

//         onSuccess: () => {
//             Swal.fire({
//                 icon: 'success',
//                 title: 'Message Sent Successfully',
//                 text: 'Thank you for contacting Troy Aviation. Our team will get back to you shortly.',
//                 confirmButtonText: 'Continue',
//                 confirmButtonColor: '#C5A15A',
//             })

//             form.reset('phone', 'subject', 'message')
//         },

//         onError: () => {
//             Swal.fire({
//                 icon: 'error',
//                 title: 'Unable to Send Message',
//                 text: 'Please review the information provided and try again.',
//                 confirmButtonColor: '#C5A15A',
//             })
//         },
//     })
// }
</script>

<template>
    <Head title="Contact Us | Troy Aviation" />

    <div class="contact-page">
        <Header />

        <!-- HERO -->
        <section class="contact-hero">
            <div class="hero-overlay"></div>

            <div class="hero-content">
                <span class="hero-eyebrow">
                    TROY AVIATION
                </span>

                <div class="hero-line"></div>

                <h1>
                    Let's Take Your
                    <span>Aviation Needs Further.</span>
                </h1>

                <p>
                    Connect with our dedicated team for professional aviation
                    services, tailored solutions and exceptional support.
                </p>

                <div class="hero-bottom">
                    <span>PROFESSIONALISM</span>
                    <span class="gold-dot"></span>
                    <span>SAFETY</span>
                    <span class="gold-dot"></span>
                    <span>EXCELLENCE</span>
                </div>
            </div>

            <div class="hero-scroll">
                <span></span>
                GET IN TOUCH
            </div>
        </section>

        <!-- CONTACT SECTION -->
        <section class="contact-section">
            <div class="contact-container">

                <!-- LEFT IMAGE AND INFORMATION -->
                <div class="contact-left">

                    <div class="contact-image">
                        <img
                            src="/assets/bg-00.png"
                            alt="Troy Aviation professional aviation services"
                        />

                        <div class="image-overlay"></div>

                        <div class="image-caption">
                            <span>YOUR JOURNEY STARTS HERE</span>
                            <h2>
                                Aviation Excellence.<br />
                                Personalised Service.
                            </h2>
                            <div class="caption-line"></div>
                        </div>
                    </div>

                    <div class="contact-intro">
                        <span class="section-eyebrow">
                            CONTACT INFORMATION
                        </span>

                        <h2>
                            We're ready to
                            <span>assist you.</span>
                        </h2>

                        <p>
                            Whether you require private aviation, cargo
                            solutions, drone services or aviation training,
                            our team is ready to help.
                        </p>
                    </div>

                    <div class="contact-details">

                        <div class="contact-detail">
                            <div class="detail-icon">
                                <MailOutlined />
                            </div>

                            <div>
                                <span>EMAIL ADDRESS</span>
                                <a href="mailto:info@instyleasara.com">
                                    info@instyleasara.com
                                </a>
                            </div>
                        </div>

                        <div class="contact-detail">
                            <div class="detail-icon">
                                <PhoneOutlined />
                            </div>

                            <div>
                                <span>PHONE NUMBER</span>
                                <a href="tel:+260000000000">
                                    +260 XXX XXX XXX
                                </a>
                            </div>
                        </div>

                        <div class="contact-detail">
                            <div class="detail-icon">
                                <EnvironmentOutlined />
                            </div>

                            <div>
                                <span>OUR LOCATION</span>
                                <p>Lusaka, Zambia</p>
                            </div>
                        </div>

                    </div>

                    <div class="trust-note">
                        <SafetyCertificateOutlined />
                        <span>
                            Committed to safety, professionalism and
                            exceptional aviation service.
                        </span>
                    </div>
                </div>

                <!-- RIGHT CONTACT FORM -->
                <div class="contact-form-wrapper">

                    <div class="form-heading">
                        <span class="section-eyebrow">
                            SEND US A MESSAGE
                        </span>

                        <h2>
                            How can we <span>help you?</span>
                        </h2>

                        <p>
                            Complete the form below and a member of our team
                            will contact you.
                        </p>
                    </div>

                    <form class="contact-form" @submit.prevent="submit">

                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Full Name *</label>
                                <input
                                    id="name"
                                    v-model="form.name"
                                    type="text"
                                    placeholder="Enter your full name"
                                    required
                                />
                                <span v-if="form.errors.name" class="form-error">
                                    {{ form.errors.name }}
                                </span>
                            </div>

                            <div class="form-group">
                                <label for="email">Email Address *</label>
                                <input
                                    id="email"
                                    v-model="form.email"
                                    type="email"
                                    placeholder="Enter your email"
                                    required
                                />
                                <span v-if="form.errors.email" class="form-error">
                                    {{ form.errors.email }}
                                </span>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="phone">
                                    Phone Number
                                </label>
                                <input
                                    id="phone"
                                    v-model="form.phone"
                                    type="tel"
                                    placeholder="+260 ..."
                                />
                                <span v-if="form.errors.phone" class="form-error">
                                    {{ form.errors.phone }}
                                </span>
                            </div>

                            <div class="form-group">
                                <label for="subject">Subject *</label>
                                <input
                                    id="subject"
                                    v-model="form.subject"
                                    type="text"
                                    placeholder="How can we assist?"
                                    required
                                />
                                <span v-if="form.errors.subject" class="form-error">
                                    {{ form.errors.subject }}
                                </span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="message">Your Message *</label>
                            <textarea
                                id="message"
                                v-model="form.message"
                                rows="7"
                                placeholder="Tell us more about your enquiry..."
                                required
                            ></textarea>

                            <span v-if="form.errors.message" class="form-error">
                                {{ form.errors.message }}
                            </span>
                        </div>

                        <button
                            type="submit"
                            class="submit-button"
                            :disabled="form.processing"
                        >
                            <span>
                                {{ form.processing ? 'SENDING MESSAGE...' : 'SEND MESSAGE' }}
                            </span>
                            <SendOutlined />
                        </button>

                        <div class="form-security">
                            <SafetyCertificateOutlined />
                            Your enquiry is handled with professionalism and confidentiality.
                        </div>
                    </form>

                    <div class="response-note">
                        <ClockCircleOutlined />
                        <span>Our team will respond to your enquiry as soon as possible.</span>
                    </div>

                </div>
            </div>
        </section>

        <AppFooter />
    </div>
</template>

<style scoped>
.contact-page {
    min-height: 100vh;
    background: var(--pure-white);
    color: var(--royal-navy);
    font-family: var(--font-primary);
}

/* HERO */
.contact-hero {
    position: relative;
    min-height: 570px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 155px 24px 85px;
    overflow: hidden;

    background:
        linear-gradient(90deg, rgba(5, 20, 38, .94), rgba(9, 27, 48, .66)),
        url('/assets/bg-001.png') center 48% / cover no-repeat;
}

.hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        0deg,
        rgba(5, 20, 38, .45),
        transparent 70%
    );
}

.hero-content {
    position: relative;
    z-index: 2;
    width: 100%;
    max-width: 950px;
    text-align: center;
    color: var(--pure-white);
}

.hero-eyebrow,
.section-eyebrow {
    color: var(--metallic-gold);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 3px;
}

.hero-line {
    width: 55px;
    height: 3px;
    margin: 22px auto;
    background: var(--metallic-gold);
}

.hero-content h1 {
    margin: 0;
    font-size: clamp(38px, 5.5vw, 65px);
    line-height: 1.15;
    font-weight: 700;
    color: var(--pure-white);
}

.hero-content h1 span {
    display: block;
    color: var(--metallic-gold);
}

.hero-content > p {
    max-width: 650px;
    margin: 25px auto 0;
    color: rgba(255,255,255,.82);
    font-size: 15px;
    line-height: 1.9;
}

.hero-bottom {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
    margin-top: 38px;
    color: var(--pure-white);
    font-size: 10px;
    letter-spacing: 1.5px;
}

.gold-dot {
    width: 5px;
    height: 5px;
    border-radius: 50%;
    background: var(--metallic-gold);
}

.hero-scroll {
    position: absolute;
    bottom: 25px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    align-items: center;
    gap: 10px;
    color: rgba(255,255,255,.75);
    font-size: 9px;
    letter-spacing: 2px;
}

.hero-scroll span {
    width: 25px;
    height: 1px;
    background: var(--metallic-gold);
}

/* MAIN SECTION */
.contact-section {
    padding: 100px 6%;
    background: var(--pure-white);
}

.contact-container {
    max-width: 1250px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: .9fr 1.1fr;
    gap: 65px;
    align-items: start;
}

/* LEFT SIDE */
.contact-left {
    min-width: 0;
}

.contact-image {
    position: relative;
    height: 350px;
    overflow: hidden;
    background: var(--royal-navy);
}

.contact-image img {
    width: 100%;
    height: 100%;
    display: block;
    object-fit: cover;
    transition: transform .8s ease;
}

.contact-image:hover img {
    transform: scale(1.05);
}

.image-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        0deg,
        rgba(5,20,38,.94),
        rgba(5,20,38,.05) 85%
    );
}

.image-caption {
    position: absolute;
    left: 30px;
    bottom: 30px;
    color: var(--pure-white);
}

.image-caption > span {
    color: var(--metallic-gold);
    font-size: 10px;
    letter-spacing: 2px;
    font-weight: 700;
}

.image-caption h2 {
    margin: 12px 0;
    color: var(--pure-white);
    font-size: 27px;
    line-height: 1.35;
}

.caption-line {
    width: 45px;
    height: 3px;
    background: var(--metallic-gold);
}

.contact-intro {
    margin-top: 35px;
}

.contact-intro h2,
.form-heading h2 {
    margin: 13px 0;
    color: var(--royal-navy);
    font-size: 32px;
    line-height: 1.3;
}

.contact-intro h2 span,
.form-heading h2 span {
    color: var(--metallic-gold);
}

.contact-intro > p,
.form-heading > p {
    color: #687586;
    font-size: 13px;
    line-height: 1.9;
}

.contact-details {
    margin-top: 28px;
}

.contact-detail {
    display: flex;
    align-items: center;
    gap: 17px;
    padding: 17px 0;
    border-bottom: 1px solid #e9edf1;
}

.detail-icon {
    width: 45px;
    height: 45px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--metallic-gold);
    background: var(--royal-navy);
    font-size: 17px;
}

.contact-detail span {
    display: block;
    margin-bottom: 6px;
    color: #87909d;
    font-size: 9px;
    letter-spacing: 1.5px;
    font-weight: 700;
}

.contact-detail a,
.contact-detail p {
    margin: 0;
    color: var(--royal-navy);
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
}

.contact-detail a:hover {
    color: var(--gold-hover);
}

.trust-note {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-top: 27px;
    padding: 16px;
    color: var(--royal-navy);
    background: #f5f7fa;
    border-left: 3px solid var(--metallic-gold);
    font-size: 11px;
    line-height: 1.7;
}

.trust-note :deep(.anticon) {
    flex-shrink: 0;
    color: var(--metallic-gold);
    font-size: 20px;
}

/* FORM */
.contact-form-wrapper {
    padding: 42px;
    background: #fff;
    border: 1px solid #e8edf2;
    border-top: 4px solid var(--metallic-gold);
    box-shadow: 0 18px 55px rgba(9,27,48,.07);
}

.form-heading {
    margin-bottom: 32px;
}

.form-heading h2 {
    font-size: 30px;
}

.contact-form {
    display: flex;
    flex-direction: column;
    gap: 23px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 9px;
    min-width: 0;
}

.form-group label {
    color: var(--royal-navy);
    font-size: 11px;
    font-weight: 700;
}

.form-group input,
.form-group textarea {
    width: 100%;
    box-sizing: border-box;
    padding: 15px 16px;
    border: 1px solid #dfe5ec;
    border-radius: 3px;
    outline: none;
    background: #f9fafc;
    color: var(--royal-navy);
    font-family: inherit;
    font-size: 12px;
    transition: all .25s ease;
}

.form-group input {
    min-height: 49px;
}

.form-group textarea {
    resize: vertical;
    min-height: 150px;
}

.form-group input:focus,
.form-group textarea:focus {
    border-color: var(--metallic-gold);
    background: white;
    box-shadow: 0 0 0 3px rgba(197,161,90,.10);
}

.form-group input::placeholder,
.form-group textarea::placeholder {
    color: #a1aab5;
}

.form-error {
    color: #dc2626;
    font-size: 11px;
}

.submit-button {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 13px;
    width: 100%;
    min-height: 54px;
    padding: 12px 20px;
    border: 1px solid var(--metallic-gold);
    background: var(--royal-navy);
    color: var(--pure-white);
    font-family: inherit;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.5px;
    cursor: pointer;
    transition: all .3s ease;
}

.submit-button:hover {
    background: var(--metallic-gold);
    color: var(--royal-navy);
}

.submit-button:disabled {
    opacity: .6;
    cursor: not-allowed;
}

.form-security {
    display: flex;
    align-items: center;
    gap: 9px;
    color: #87909d;
    font-size: 10px;
    line-height: 1.7;
}

.form-security :deep(.anticon) {
    color: var(--metallic-gold);
    font-size: 16px;
    flex-shrink: 0;
}

.response-note {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 28px;
    padding-top: 20px;
    border-top: 1px solid #edf0f3;
    color: #788493;
    font-size: 11px;
}

.response-note :deep(.anticon) {
    color: var(--metallic-gold);
}

/* RESPONSIVE */
@media (max-width: 1000px) {
    .contact-container {
        gap: 35px;
    }

    .contact-form-wrapper {
        padding: 30px;
    }
}

@media (max-width: 800px) {
    .contact-hero {
        min-height: 500px;
        padding: 140px 22px 80px;
    }

    .contact-section {
        padding: 65px 22px;
    }

    .contact-container {
        grid-template-columns: 1fr;
        gap: 45px;
    }

    .contact-image {
        height: 380px;
    }
}

@media (max-width: 520px) {
    .contact-hero {
        min-height: 470px;
    }

    .hero-content h1 {
        font-size: 38px;
    }

    .hero-content > p {
        font-size: 13px;
    }

    .hero-bottom {
        gap: 8px;
        font-size: 8px;
        letter-spacing: .8px;
    }

    .contact-section {
        padding: 45px 17px;
    }

    .contact-image {
        height: 290px;
    }

    .image-caption {
        left: 20px;
        bottom: 22px;
    }

    .contact-form-wrapper {
        padding: 24px 18px;
    }

    .form-row {
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .contact-intro h2,
    .form-heading h2 {
        font-size: 26px;
    }
}
</style>
