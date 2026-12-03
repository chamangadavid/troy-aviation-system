
<script setup>
import { Head } from '@inertiajs/vue3'
import Header from '@/Components/Header.vue'
import AppFooter from '@/Components/AppFooter.vue'

import {
    RocketOutlined,
    GlobalOutlined,
    SafetyCertificateOutlined,
    CrownOutlined,
    ClockCircleOutlined,
    MedicineBoxOutlined,
    BankOutlined,
    ArrowRightOutlined,
    CheckCircleFilled,
    SendOutlined,
    TeamOutlined,
    SwapOutlined,
} from '@ant-design/icons-vue'

const services = [
    {
        number: '01',
        icon: BankOutlined,
        title: 'Aircraft Leasing',
        subtitle: 'Flexible aircraft solutions for business.',
        description: 'Short- and long-term aircraft leasing solutions designed around corporate requirements, operational demands and business objectives.',
        features: [
            'Short-term aircraft leasing',
            'Long-term leasing arrangements',
            'Corporate aviation solutions',
        ],
    },
    {
        number: '02',
        icon: CrownOutlined,
        title: 'Executive Charter',
        subtitle: 'Private travel without compromise.',
        description: 'Tailored private air travel designed around your needs, from executive and business travel to exclusive leisure experiences.',
        features: [
            'VIP and executive travel',
            'Private business jet charters',
            'Flexible travel arrangements',
        ],
    },
    {
        number: '03',
        icon: MedicineBoxOutlined,
        title: 'Special Mission Flights',
        subtitle: 'Aviation solutions when it matters most.',
        description: 'Specialized flight arrangements for urgent operational requirements, including medical evacuation enquiries and institutional missions.',
        features: [
            'Medical evacuation enquiries',
            'Government and institutional travel',
            'Time-sensitive flight requirements',
        ],
    },
]

const commercialBenefits = [
    'Aircraft solutions for corporate operations',
    'Flexible short- and long-term leasing',
    'Support for institutional requirements',
    'Operational arrangements tailored to your needs',
]

const privateBenefits = [
    'Personalized private jet travel',
    'Executive and corporate journeys',
    'Exclusive leisure experiences',
    'Discreet and flexible travel arrangements',
]

const scrollToContact = () => {
    document.getElementById('commercial-contact')?.scrollIntoView({
        behavior: 'smooth',
        block: 'start',
    })
}
</script>

<template>
    <Head title="Commercial & Private Aviation | Troy Aviation" />

    <div class="commercial-page">
        <Header />

        <!-- HERO -->
        <section class="commercial-hero">
            <div class="hero-overlay"></div>

            <div class="hero-content">
                <div class="hero-eyebrow">
                    <span></span>
                    TROY AVIATION / COMMERCIAL & PRIVATE AVIATION
                </div>

                <h1>
                    Aviation solutions.
                    <span>Without compromise.</span>
                </h1>

                <div class="gold-divider"></div>

                <p>
                    From flexible aircraft leasing to exclusive private jet
                    travel, discover aviation solutions designed for businesses,
                    executives, private clients and institutions.
                </p>

                <div class="hero-actions">
                    <button class="primary-button" @click="scrollToContact">
                        Explore Our Services
                        <ArrowRightOutlined />
                    </button>

                    <a href="#aircraft-solutions" class="secondary-button">
                        Discover Our Aircraft Solutions
                    </a>
                </div>

                <div class="hero-highlights">
                    <div>
                        <CheckCircleFilled />
                        <span>Aircraft leasing</span>
                    </div>
                    <div>
                        <CheckCircleFilled />
                        <span>Executive private jets</span>
                    </div>
                    <div>
                        <CheckCircleFilled />
                        <span>Specialized flight solutions</span>
                    </div>
                </div>
            </div>

            <div class="hero-bottom-label">
                <span>01</span>
                <span class="label-line"></span>
                ELEVATING YOUR JOURNEY
            </div>
        </section>

        <!-- INTRODUCTION -->
        <section class="commercial-intro">
            <div class="intro-container">
                <div>
                    <span class="section-eyebrow">EXCELLENCE IN AVIATION</span>

                    <h2>
                        More than a flight.
                        <span>A complete aviation solution.</span>
                    </h2>
                </div>

                <div class="intro-description">
                    <p>
                        From VIP private jet flights to urgent medical evacuation
                        enquiries and flexible aircraft leasing, Troy Aviation
                        provides high-level aviation solutions for private
                        clients, corporations and government institutions.
                    </p>

                    <p>
                        Whether you are flying for business, leisure or a
                        specialized mission, our focus is on delivering
                        professional, carefully coordinated aviation services.
                    </p>

                    <button class="text-link" @click="scrollToContact">
                        Speak to our team
                        <ArrowRightOutlined />
                    </button>
                </div>
            </div>
        </section>

        <!-- SERVICE OVERVIEW -->
        <section class="services-section">
            <div class="section-heading">
                <span class="section-eyebrow">OUR AVIATION SERVICES</span>
                <h2>Solutions for every journey.</h2>
                <p>
                    Flexible aviation arrangements to support your business,
                    travel and specialized operational requirements.
                </p>
            </div>

            <div class="service-grid">
                <article
                    v-for="service in services"
                    :key="service.number"
                    class="service-card"
                >
                    <div class="service-top">
                        <div class="service-icon">
                            <component :is="service.icon" />
                        </div>
                        <span class="service-number">{{ service.number }}</span>
                    </div>

                    <span class="service-subtitle">{{ service.subtitle }}</span>

                    <h3>{{ service.title }}</h3>

                    <p class="service-description">
                        {{ service.description }}
                    </p>

                    <ul>
                        <li v-for="feature in service.features" :key="feature">
                            <CheckCircleFilled />
                            {{ feature }}
                        </li>
                    </ul>

                    <button class="service-link" @click="scrollToContact">
                        Enquire about this service
                        <ArrowRightOutlined />
                    </button>
                </article>
            </div>
        </section>

        <!-- COMMERCIAL AIRCRAFT -->
        <section id="aircraft-solutions" class="aircraft-section commercial-aircraft">
            <div class="aircraft-visual commercial-visual">
                <div class="visual-overlay"></div>

                <div class="visual-caption">
                    <span>COMMERCIAL AVIATION</span>
                    <h3>Aircraft solutions for business and beyond.</h3>
                    <div class="visual-line"></div>
                </div>

                <div class="visual-index">01 / 02</div>
            </div>

            <div class="aircraft-content">
                <span class="section-eyebrow">COMMERCIAL AIRCRAFT</span>

                <h2>
                    Powering your
                    <span>business operations.</span>
                </h2>

                <p>
                    Our commercial aviation solutions are designed to support
                    organizations that require flexible aircraft arrangements
                    for corporate, institutional and operational requirements.
                </p>

                <div class="aircraft-features">
                    <div v-for="benefit in commercialBenefits" :key="benefit">
                        <CheckCircleFilled />
                        <span>{{ benefit }}</span>
                    </div>
                </div>

                <div class="aircraft-note">
                    <GlobalOutlined />
                    <div>
                        <strong>Commercial aviation solutions</strong>
                        <span>
                            Discuss your operational needs and aircraft
                            requirements with our team.
                        </span>
                    </div>
                </div>

                <button class="dark-button" @click="scrollToContact">
                    Enquire About Commercial Aircraft
                    <ArrowRightOutlined />
                </button>
            </div>
        </section>

        <!-- PRIVATE JETS -->
        <section class="aircraft-section private-aircraft">
            <div class="aircraft-content">
                <span class="section-eyebrow">PRIVATE & BUSINESS JETS</span>

                <h2>
                    Your journey.
                    <span>Your own schedule.</span>
                </h2>

                <p>
                    Experience private aviation designed around your priorities.
                    From executive business travel to exclusive leisure
                    experiences, our charter arrangements are tailored to
                    your destination and travel requirements.
                </p>

                <div class="aircraft-features">
                    <div v-for="benefit in privateBenefits" :key="benefit">
                        <CheckCircleFilled />
                        <span>{{ benefit }}</span>
                    </div>
                </div>

                <div class="aircraft-note">
                    <CrownOutlined />
                    <div>
                        <strong>Executive charter experience</strong>
                        <span>
                            Tell us where you need to go and our team can
                            discuss suitable private aviation arrangements.
                        </span>
                    </div>
                </div>

                <button class="dark-button" @click="scrollToContact">
                    Enquire About Private Jets
                    <ArrowRightOutlined />
                </button>
            </div>

            <div class="aircraft-visual private-visual">
                <div class="visual-overlay"></div>

                <div class="visual-caption">
                    <span>EXECUTIVE CHARTERS</span>
                    <h3>A more personal way to fly.</h3>
                    <div class="visual-line"></div>
                </div>

                <div class="visual-index">02 / 02</div>
            </div>
        </section>

        <!-- WHY CHOOSE US -->
        <section class="advantages-section">
            <div class="section-heading">
                <span class="section-eyebrow">THE TROY AVIATION DIFFERENCE</span>
                <h2>Professional aviation. Personal attention.</h2>
                <p>
                    We understand that every client, journey and operational
                    requirement is different.
                </p>
            </div>

            <div class="advantages-grid">
                <div class="advantage-card">
                    <div class="advantage-icon">
                        <SafetyCertificateOutlined />
                    </div>
                    <h3>Safety Focus</h3>
                    <p>
                        Professional aviation coordination with safety
                        and operational requirements at the forefront.
                    </p>
                </div>

                <div class="advantage-card">
                    <div class="advantage-icon">
                        <ClockCircleOutlined />
                    </div>
                    <h3>Flexible Solutions</h3>
                    <p>
                        Aviation arrangements designed around your schedule,
                        journey and business requirements.
                    </p>
                </div>

                <div class="advantage-card">
                    <div class="advantage-icon">
                        <TeamOutlined />
                    </div>
                    <h3>Client-Focused Service</h3>
                    <p>
                        A tailored approach for private clients, corporate
                        customers and institutions.
                    </p>
                </div>

                <div class="advantage-card">
                    <div class="advantage-icon">
                        <SwapOutlined />
                    </div>
                    <h3>Versatile Operations</h3>
                    <p>
                        Solutions spanning executive travel, aircraft leasing
                        and specialized aviation requirements.
                    </p>
                </div>
            </div>
        </section>

        <!-- FINAL CTA -->
        <section id="commercial-contact" class="commercial-contact">
            <div class="contact-overlay"></div>

            <div class="contact-content">
                <span class="section-eyebrow">YOUR NEXT JOURNEY STARTS HERE</span>

                <h2>
                    Ready to take
                    <span>aviation further?</span>
                </h2>

                <p>
                    Whether you need an aircraft for your business, a private
                    jet for your next journey or a specialized aviation solution,
                    our team is ready to discuss your requirements.
                </p>

                <a href="mailto:info@troyaviation.com" class="contact-button">
                    Discuss Your Requirements
                    <ArrowRightOutlined />
                </a>

                <span class="contact-note">
                    Aircraft availability and arrangements are subject to confirmation.
                </span>
            </div>
        </section>

        <AppFooter />
    </div>
</template>

<style scoped>
.commercial-page {
    overflow: hidden;
    background: #f7f9fc;
    color: #263445;
    font-family: var(--font-primary, Arial, sans-serif);
}

button {
    font-family: inherit;
}

.section-eyebrow {
    display: inline-block;
    color: #b28b1e;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2.5px;
}

/* HERO */
.commercial-hero {
    position: relative;
    min-height: 690px;
    display: flex;
    align-items: center;
    overflow: hidden;
    background:
        linear-gradient(90deg, rgba(7, 24, 43, .96), rgba(16, 42, 76, .78) 55%, rgba(16, 42, 76, .2)),
        url('/assets/bg-001.png') center/cover no-repeat;
}

.hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(0deg, rgba(5, 19, 34, .4), transparent 55%);
}

.hero-content {
    position: relative;
    z-index: 2;
    width: 100%;
    max-width: 1250px;
    margin: auto;
    padding: 115px 6% 130px;
    color: white;
}

.hero-eyebrow {
    display: flex;
    align-items: center;
    gap: 12px;
    color: #e0c16b;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 3px;
}

.hero-eyebrow span {
    width: 28px;
    height: 2px;
    background: #d4af37;
}

.hero-content h1 {
    max-width: 850px;
    margin: 28px 0 24px;
    color: white;
    font-size: clamp(44px, 6vw, 76px);
    font-weight: 850;
    line-height: 1.08;
    letter-spacing: -2px;
}

.hero-content h1 span {
    display: block;
    color: #d4af37;
}

.gold-divider {
    width: 75px;
    height: 4px;
    margin: 28px 0;
    background: #d4af37;
}

.hero-content > p {
    max-width: 650px;
    color: rgba(255,255,255,.85);
    font-size: 15px;
    line-height: 1.95;
}

.hero-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 15px;
    margin-top: 32px;
}

.primary-button,
.secondary-button {
    min-height: 51px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 14px;
    padding: 0 25px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 800;
    cursor: pointer;
    text-decoration: none;
    transition: .3s ease;
}

.primary-button {
    border: 1px solid #d4af37;
    background: #d4af37;
    color: #102a4c;
}

.primary-button:hover {
    background: #e7c65d;
    transform: translateY(-3px);
}

.secondary-button {
    border: 1px solid rgba(255,255,255,.55);
    color: white;
}

.secondary-button:hover {
    border-color: #d4af37;
    color: #e7c65d;
}

.hero-highlights {
    display: flex;
    flex-wrap: wrap;
    gap: 25px;
    margin-top: 48px;
}

.hero-highlights div {
    display: flex;
    align-items: center;
    gap: 9px;
    color: rgba(255,255,255,.8);
    font-size: 11px;
}

.hero-highlights :deep(.anticon) {
    color: #d4af37;
}

.hero-bottom-label {
    position: absolute;
    right: 6%;
    bottom: 35px;
    z-index: 2;
    display: flex;
    align-items: center;
    gap: 12px;
    color: rgba(255,255,255,.65);
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 2px;
}

.hero-bottom-label > span:first-child {
    color: #d4af37;
    font-size: 14px;
}

.label-line {
    width: 45px;
    height: 1px;
    background: #d4af37;
}

/* INTRO */
.commercial-intro {
    padding: 90px 25px;
    background: white;
}

.intro-container {
    max-width: 1160px;
    margin: auto;
    display: grid;
    grid-template-columns: 1fr 1fr;
    align-items: center;
    gap: 85px;
}

.intro-container h2 {
    margin: 18px 0 0;
    color: #102a4c;
    font-size: clamp(31px, 4vw, 44px);
    font-weight: 850;
    line-height: 1.2;
}

.intro-container h2 span {
    display: block;
    color: #b28b1e;
}

.intro-description p {
    color: #718096;
    font-size: 14px;
    line-height: 1.9;
}

.text-link {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    margin-top: 12px;
    padding: 0;
    border: 0;
    background: transparent;
    color: #a47e19;
    font-size: 12px;
    font-weight: 850;
    cursor: pointer;
}

/* SERVICES */
.services-section {
    max-width: 1200px;
    margin: auto;
    padding: 100px 25px;
}

.section-heading {
    max-width: 700px;
    margin: 0 auto 55px;
    text-align: center;
}

.section-heading h2 {
    margin: 15px 0;
    color: #102a4c;
    font-size: clamp(28px, 4vw, 39px);
    font-weight: 850;
    line-height: 1.2;
}

.section-heading p {
    color: #718096;
    font-size: 14px;
    line-height: 1.8;
}

.service-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 23px;
}

.service-card {
    display: flex;
    flex-direction: column;
    padding: 32px 28px;
    border: 1px solid #e5eaf1;
    border-radius: 8px;
    background: white;
    transition: .3s ease;
}

.service-card:hover {
    border-color: #d4af37;
    box-shadow: 0 18px 45px rgba(16,42,76,.09);
    transform: translateY(-5px);
}

.service-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 27px;
}

.service-icon {
    width: 58px;
    height: 58px;
    display: grid;
    place-items: center;
    border-radius: 7px;
    background: #102a4c;
    color: #d4af37;
    font-size: 24px;
}

.service-number {
    color: #e9edf3;
    font-size: 40px;
    font-weight: 850;
}

.service-subtitle {
    color: #b28b1e;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.service-card h3 {
    margin: 12px 0;
    color: #102a4c;
    font-size: 21px;
    font-weight: 850;
}

.service-description {
    min-height: 120px;
    color: #718096;
    font-size: 13px;
    line-height: 1.85;
}

.service-card ul {
    display: grid;
    gap: 13px;
    margin: 20px 0 25px;
    padding: 0;
    list-style: none;
}

.service-card li {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    color: #40536b;
    font-size: 11px;
    line-height: 1.6;
}

.service-card li :deep(.anticon) {
    margin-top: 2px;
    color: #b28b1e;
}

.service-link {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    width: 100%;
    margin-top: auto;
    padding: 17px 0 0;
    border: 0;
    border-top: 1px solid #edf0f5;
    background: transparent;
    color: #a47e19;
    font-size: 10px;
    font-weight: 850;
    letter-spacing: .7px;
    text-align: left;
    text-transform: uppercase;
    cursor: pointer;
}

/* AIRCRAFT SOLUTIONS */
.aircraft-section {
    display: grid;
    grid-template-columns: 1fr 1fr;
    min-height: 640px;
}

.aircraft-visual {
    position: relative;
    min-height: 600px;
    overflow: hidden;
    background-position: center;
    background-size: cover;
}

.commercial-visual {
    background-image:
        linear-gradient(0deg, rgba(5,20,37,.85), rgba(16,42,76,.1)),
        url('/assets/bg-001.png');
}

.private-visual {
    background-image:
        linear-gradient(0deg, rgba(5,20,37,.85), rgba(16,42,76,.1)),
        url('/assets/bg-001.png');
    background-position: right center;
}

.visual-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(90deg, rgba(10,31,53,.15), transparent);
}

.visual-caption {
    position: absolute;
    bottom: 75px;
    left: 9%;
    z-index: 2;
    max-width: 420px;
    color: white;
}

.visual-caption span {
    color: #e0c16b;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 2.5px;
}

.visual-caption h3 {
    margin: 15px 0;
    color: white;
    font-size: clamp(29px, 3.4vw, 43px);
    font-weight: 850;
    line-height: 1.15;
}

.visual-line {
    width: 65px;
    height: 3px;
    margin-top: 22px;
    background: #d4af37;
}

.visual-index {
    position: absolute;
    right: 35px;
    bottom: 35px;
    color: rgba(255,255,255,.75);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 2px;
}

.aircraft-content {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    justify-content: center;
    padding: 75px clamp(30px, 6vw, 85px);
    background: white;
}

.aircraft-content h2 {
    margin: 17px 0;
    color: #102a4c;
    font-size: clamp(30px, 4vw, 43px);
    font-weight: 850;
    line-height: 1.18;
}

.aircraft-content h2 span {
    display: block;
    color: #b28b1e;
}

.aircraft-content > p {
    color: #718096;
    font-size: 13px;
    line-height: 1.9;
}

.aircraft-features {
    display: grid;
    gap: 15px;
    margin: 27px 0;
}

.aircraft-features div {
    display: flex;
    align-items: center;
    gap: 12px;
    color: #40536b;
    font-size: 12px;
    font-weight: 650;
}

.aircraft-features :deep(.anticon) {
    color: #b28b1e;
}

.aircraft-note {
    display: flex;
    align-items: flex-start;
    gap: 15px;
    width: 100%;
    margin-bottom: 28px;
    padding: 18px;
    border-left: 3px solid #d4af37;
    background: #f7f9fc;
}

.aircraft-note > :deep(.anticon) {
    color: #b28b1e;
    font-size: 22px;
}

.aircraft-note strong,
.aircraft-note span {
    display: block;
}

.aircraft-note strong {
    margin-bottom: 5px;
    color: #102a4c;
    font-size: 12px;
}

.aircraft-note span {
    color: #718096;
    font-size: 11px;
    line-height: 1.7;
}

.dark-button {
    display: inline-flex;
    align-items: center;
    gap: 15px;
    padding: 16px 21px;
    border: 1px solid #102a4c;
    border-radius: 3px;
    background: #102a4c;
    color: white;
    font-size: 10px;
    font-weight: 850;
    cursor: pointer;
    transition: .3s ease;
}

.dark-button:hover {
    border-color: #d4af37;
    background: #d4af37;
    color: #102a4c;
}

/* ADVANTAGES */
.advantages-section {
    padding: 100px 25px;
    background: #f0f4f8;
}

.advantages-section .section-heading {
    margin-bottom: 50px;
}

.advantages-grid {
    max-width: 1160px;
    margin: auto;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}

.advantage-card {
    padding: 30px 23px;
    border: 1px solid #e2e8f0;
    border-radius: 7px;
    background: white;
    transition: .3s ease;
}

.advantage-card:hover {
    border-color: #d4af37;
    transform: translateY(-4px);
}

.advantage-icon {
    width: 48px;
    height: 48px;
    display: grid;
    place-items: center;
    border-radius: 6px;
    background: #102a4c;
    color: #d4af37;
    font-size: 21px;
}

.advantage-card h3 {
    margin: 20px 0 10px;
    color: #102a4c;
    font-size: 15px;
    font-weight: 850;
}

.advantage-card p {
    margin: 0;
    color: #718096;
    font-size: 12px;
    line-height: 1.8;
}

/* CONTACT */
.commercial-contact {
    position: relative;
    padding: 105px 25px;
    overflow: hidden;
    background:
        linear-gradient(90deg, rgba(7,24,43,.96), rgba(16,42,76,.87)),
        url('/assets/bg-001.png') center/cover no-repeat;
    text-align: center;
}

.contact-overlay {
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at center, rgba(212,175,55,.09), transparent 60%);
}

.contact-content {
    position: relative;
    z-index: 1;
    max-width: 760px;
    margin: auto;
}

.contact-content h2 {
    margin: 17px 0;
    color: white;
    font-size: clamp(35px, 5vw, 52px);
    font-weight: 850;
    line-height: 1.15;
}

.contact-content h2 span {
    display: block;
    color: #d4af37;
}

.contact-content > p {
    max-width: 650px;
    margin: auto;
    color: rgba(255,255,255,.76);
    font-size: 14px;
    line-height: 1.9;
}

.contact-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
    margin-top: 30px;
    padding: 17px 27px;
    border-radius: 4px;
    background: #d4af37;
    color: #102a4c;
    font-size: 11px;
    font-weight: 850;
    text-decoration: none;
    transition: .3s ease;
}

.contact-button:hover {
    background: #e7c65d;
    color: #102a4c;
    transform: translateY(-3px);
}

.contact-note {
    display: block;
    margin-top: 20px;
    color: rgba(255,255,255,.55);
    font-size: 10px;
}

/* RESPONSIVE */
@media (max-width: 1000px) {
    .service-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .advantages-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .aircraft-content {
        padding: 55px 35px;
    }
}

@media (max-width: 768px) {
    .commercial-hero {
        min-height: 650px;
        background-position: 60% center;
    }

    .hero-content {
        padding: 90px 7% 110px;
    }

    .hero-content h1 {
        font-size: clamp(42px, 9vw, 58px);
        letter-spacing: -1px;
    }

    .hero-highlights {
        display: grid;
        gap: 13px;
    }

    .intro-container {
        grid-template-columns: 1fr;
        gap: 28px;
    }

    .commercial-intro,
    .services-section,
    .advantages-section {
        padding-top: 70px;
        padding-bottom: 70px;
    }

    .aircraft-section {
        grid-template-columns: 1fr;
    }

    .aircraft-visual {
        min-height: 390px;
    }

    .private-aircraft .aircraft-content {
        order: 2;
    }

    .private-aircraft .aircraft-visual {
        order: 1;
    }

    .aircraft-content {
        padding: 65px 7%;
    }
}

@media (max-width: 520px) {
    .hero-eyebrow {
        font-size: 9px;
        letter-spacing: 1.7px;
    }

    .hero-content h1 {
        font-size: 42px;
    }

    .hero-content > p {
        font-size: 13px;
    }

    .hero-actions {
        align-items: stretch;
        flex-direction: column;
    }

    .primary-button,
    .secondary-button {
        width: 100%;
    }

    .service-grid,
    .advantages-grid {
        grid-template-columns: 1fr;
    }

    .service-card {
        padding: 27px;
    }

    .service-description {
        min-height: auto;
    }

    .aircraft-visual {
        min-height: 320px;
    }

    .visual-caption {
        right: 25px;
        bottom: 55px;
        left: 7%;
    }

    .aircraft-content h2 {
        font-size: 32px;
    }

    .commercial-contact {
        padding: 75px 22px;
    }
}

@media (prefers-reduced-motion: reduce) {
    *,
    *::before,
    *::after {
        transition: none !important;
        scroll-behavior: auto !important;
    }
}
</style>
