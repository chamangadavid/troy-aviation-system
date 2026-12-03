<script setup>
import { Head } from '@inertiajs/vue3'
import Header from '@/Components/Header.vue'
import AppFooter from '@/Components/AppFooter.vue'

import {
    RocketOutlined,
    GlobalOutlined,
    SafetyCertificateOutlined,
    HeartOutlined,
    DeploymentUnitOutlined,
    SendOutlined,
    ArrowRightOutlined,
    CheckCircleFilled,
    CompassOutlined,
    InboxOutlined,
} from '@ant-design/icons-vue'

const cargoServices = [
    {
        number: '01',
        title: 'Heavy Logistics',
        description: 'We deliver heavy cargo, including containers, vehicles and aircraft parts, across Africa’s most challenging environments. Our aircraft reach remote airstrips where conventional transport cannot.',
        icon: RocketOutlined,
        features: ['Heavy equipment and machinery', 'Vehicles and containers', 'Aircraft parts and industrial cargo'],
    },
    {
        number: '02',
        title: 'Animal Transport',
        description: 'Specialized in high-risk wildlife relocation, our L-100 has successfully transported 16 endangered rhinos, carrying out precision flights with exceptional care and strict operational timing.',
        icon: HeartOutlined,
        features: ['Wildlife relocation', 'Specialized animal handling', 'Conservation-focused operations'],
    },
    {
        number: '03',
        title: 'Humanitarian Aid',
        description: 'From airlifting Congolese refugees to airdropping food in conflict zones such as South Sudan, our L-382 supports life-saving humanitarian missions in demanding environments.',
        icon: SafetyCertificateOutlined,
        features: ['Emergency relief operations', 'Food and essential supplies', 'Humanitarian airlift support'],
    },
    {
        number: '04',
        title: 'Custom Cargo Solutions',
        description: 'Every operation has different requirements. We tailor air cargo services to meet the needs of specific industries, locations and time-critical missions.',
        icon: DeploymentUnitOutlined,
        features: ['Medical supplies', 'Automobile transport', 'Specialized industry cargo'],
    },
]

const capabilities = [
    {
        icon: SendOutlined,
        title: 'Airdropping Systems',
        description: 'Precision airdrop capabilities for delivering essential supplies to remote, inaccessible and difficult-to-reach locations.',
    },
    {
        icon: CompassOutlined,
        title: 'Remote Operations',
        description: 'Reliable cargo operations designed to reach challenging destinations and remote airstrips across Africa.',
    },
    {
        icon: GlobalOutlined,
        title: 'Regional Reach',
        description: 'Cargo transportation solutions supporting operations across Africa, from regional deliveries to complex missions.',
    },
    {
        icon: InboxOutlined,
        title: 'Flexible Cargo Capacity',
        description: 'Solutions for small and large-scale operations, with aircraft and logistics arrangements suited to the mission.',
    },
]

const scrollToContact = () => {
    document.getElementById('cargo-contact')?.scrollIntoView({
        behavior: 'smooth',
        block: 'start',
    })
}
</script>

<template>

    <Head title="Cargo Services | Troy Aviation" />

    <div class="cargo-page">
        <Header />

        <!-- HERO -->
        <section class="cargo-hero">
            <div class="hero-overlay"></div>

            <div class="hero-content">
                <div class="hero-eyebrow">
                    <span></span>
                    TROY AVIATION / CARGO SERVICES
                </div>

                <h1>
                    Africa’s cargo solution
                    <span>for your critical operations.</span>
                </h1>

                <div class="gold-divider"></div>

                <p>
                    Efficient and secure cargo transport, trusted by businesses
                    and governments. From the runway to your desired destination,
                    we deliver solutions for demanding cargo operations across Africa.
                </p>

                <div class="hero-actions">
                    <button class="primary-button" @click="scrollToContact">
                        Discuss Your Cargo
                        <ArrowRightOutlined />
                    </button>

                    <a href="#cargo-services" class="secondary-button">
                        Explore Our Services
                    </a>
                </div>

                <div class="hero-trust">
                    <div>
                        <CheckCircleFilled />
                        <span>Specialized cargo operations</span>
                    </div>
                    <div>
                        <CheckCircleFilled />
                        <span>Humanitarian and logistics support</span>
                    </div>
                </div>
            </div>

            <div class="hero-bottom-label">
                <span>01</span>
                <span class="label-line"></span>
                CARGO WITHOUT LIMITS
            </div>
        </section>

        <!-- INTRODUCTION -->
        <section class="cargo-intro">
            <div class="intro-container">
                <div class="intro-left">
                    <span class="section-eyebrow">BUILT FOR COMPLEX MISSIONS</span>

                    <h2>
                        From the runway
                        <span>to your desired destination.</span>
                    </h2>
                </div>

                <div class="intro-right">
                    <p>
                        Moving cargo across Africa requires more than an aircraft.
                        It requires experience, careful planning and the ability
                        to operate in challenging environments.
                    </p>

                    <p>
                        Troy Aviation provides specialized air cargo solutions
                        designed around the unique demands of businesses,
                        governments and humanitarian organizations.
                    </p>

                    <div class="intro-highlight">
                        <RocketOutlined />
                        <span>Reliable air cargo solutions for demanding operations.</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- SERVICES -->
        <section id="cargo-services" class="cargo-services">
            <div class="section-heading">
                <span class="section-eyebrow">WHAT WE DO</span>
                <h2>Cargo services designed around your mission.</h2>
                <p>
                    Specialized aviation solutions for industries, organizations
                    and operations that need more than conventional cargo transport.
                </p>
            </div>

            <div class="service-grid">
                <article v-for="service in cargoServices" :key="service.number" class="service-card">
                    <div class="service-top">
                        <div class="service-icon">
                            <component :is="service.icon" />
                        </div>
                        <span class="service-number">{{ service.number }}</span>
                    </div>

                    <h3>{{ service.title }}</h3>
                    <p class="service-description">{{ service.description }}</p>

                    <ul class="service-features">
                        <li v-for="feature in service.features" :key="feature">
                            <CheckCircleFilled />
                            {{ feature }}
                        </li>
                    </ul>

                    <button class="service-link" @click="scrollToContact">
                        Discuss this service
                        <ArrowRightOutlined />
                    </button>
                </article>
            </div>
        </section>

        <!-- FEATURED CAPABILITY -->
        <section class="capability-section">
            <div class="capability-image">
                <div class="image-overlay"></div>

                <div class="image-caption">
                    <span>MISSION-READY AVIATION</span>
                    <h3>Delivering where it matters most.</h3>
                </div>
            </div>

            <div class="capability-content">
                <span class="section-eyebrow">BEYOND CONVENTIONAL CARGO</span>

                <h2>
                    Capability for
                    <span>the extraordinary.</span>
                </h2>

                <p>
                    Our cargo operations are designed to support complex missions,
                    including remote-area deliveries, precision airdrops and
                    specialized transportation requirements.
                </p>

                <div class="capability-list">
                    <div v-for="item in capabilities" :key="item.title" class="capability-item">
                        <div class="capability-icon">
                            <component :is="item.icon" />
                        </div>

                        <div>
                            <h4>{{ item.title }}</h4>
                            <p>{{ item.description }}</p>
                        </div>
                    </div>
                </div>

                <button class="capability-button" @click="scrollToContact">
                    Talk to our cargo team
                    <ArrowRightOutlined />
                </button>
            </div>
        </section>

        <!-- HUMANITARIAN FEATURE -->
        <section class="humanitarian-section">
            <div class="humanitarian-content">
                <span class="section-eyebrow">AVIATION WITH A PURPOSE</span>

                <h2>
                    When every delivery
                    <span>makes a difference.</span>
                </h2>

                <p>
                    In humanitarian emergencies, access and timing are critical.
                    Our cargo capabilities support operations that move essential
                    supplies and people when they need assistance most.
                </p>

                <div class="humanitarian-points">
                    <div>
                        <CheckCircleFilled />
                        Humanitarian airlift support
                    </div>
                    <div>
                        <CheckCircleFilled />
                        Emergency supply delivery
                    </div>
                    <div>
                        <CheckCircleFilled />
                        Operations in challenging environments
                    </div>
                </div>
            </div>

            <div class="humanitarian-stat">
                <div class="stat-icon">
                    <HeartOutlined />
                </div>
                <strong>16</strong>
                <span>Endangered rhinos transported</span>
                <p>
                    A demonstration of specialized wildlife transportation
                    experience through precision aviation operations.
                </p>
            </div>
        </section>

        <!-- CONTACT CTA -->
        <section id="cargo-contact" class="cargo-contact">
            <div class="contact-overlay"></div>

            <div class="contact-content">
                <span class="section-eyebrow">LET'S MOVE YOUR CARGO</span>

                <h2>
                    Have a mission?
                    <span>Let's make it happen.</span>
                </h2>

                <p>
                    Tell us about your cargo requirements and let our team
                    discuss an aviation solution suited to your operation.
                </p>

                <a href="mailto:info@troyaviation.com" class="contact-button">
                    Contact Our Cargo Team
                    <ArrowRightOutlined />
                </a>

                <span class="contact-note">
                    For specialized cargo enquiries, speak with our team.
                </span>
            </div>
        </section>

        <AppFooter />
    </div>
</template>

<style scoped>
.cargo-page {
    background: #f7f9fc;
    color: #263445;
    font-family: var(--font-primary, Arial, sans-serif);
    overflow: hidden;
}

button {
    font-family: inherit;
}

/* GENERAL */
.section-eyebrow {
    display: inline-block;
    color: #b28b1e;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2.5px;
}

/* HERO */
.cargo-hero {
    min-height: 690px;
    position: relative;
    display: flex;
    align-items: center;
    overflow: hidden;
    background:
        linear-gradient(90deg, rgba(7, 24, 43, .96) 0%, rgba(11, 37, 65, .86) 48%, rgba(11, 37, 65, .25) 100%),
        url('/assets/cargos.jpg') center/cover no-repeat;
}

.hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(0deg, rgba(5, 19, 34, .35), transparent 50%);
}

.hero-content {
    position: relative;
    z-index: 2;
    max-width: 1250px;
    width: 100%;
    margin: auto;
    padding: 115px 6% 125px;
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
    font-size: clamp(42px, 6vw, 76px);
    font-weight: 850;
    line-height: 1.09;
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

.hero-content>p {
    max-width: 650px;
    color: rgba(255, 255, 255, .84);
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
    gap: 15px;
    padding: 0 25px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 800;
    text-decoration: none;
    transition: .3s ease;
    cursor: pointer;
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
    border: 1px solid rgba(255, 255, 255, .55);
    color: white;
}

.secondary-button:hover {
    border-color: #d4af37;
    color: #e5c45e;
}

.hero-trust {
    display: flex;
    flex-wrap: wrap;
    gap: 25px;
    margin-top: 48px;
}

.hero-trust div {
    display: flex;
    align-items: center;
    gap: 9px;
    color: rgba(255, 255, 255, .78);
    font-size: 11px;
}

.hero-trust :deep(.anticon) {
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
    color: rgba(255, 255, 255, .65);
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 2px;
}

.hero-bottom-label>span:first-child {
    color: #d4af37;
    font-size: 14px;
}

.label-line {
    width: 45px;
    height: 1px;
    background: #d4af37;
}

/* INTRO */
.cargo-intro {
    padding: 90px 25px;
    background: white;
}

.intro-container {
    max-width: 1160px;
    margin: auto;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 90px;
    align-items: center;
}

.intro-left h2 {
    margin: 18px 0 0;
    color: #102a4c;
    font-size: clamp(30px, 4vw, 43px);
    font-weight: 850;
    line-height: 1.2;
}

.intro-left h2 span {
    display: block;
    color: #b28b1e;
}

.intro-right>p {
    color: #64748b;
    font-size: 14px;
    line-height: 1.9;
}

.intro-highlight {
    display: flex;
    align-items: center;
    gap: 13px;
    margin-top: 25px;
    padding: 17px 20px;
    border-left: 3px solid #d4af37;
    background: #f7f9fc;
    color: #102a4c;
    font-size: 12px;
    font-weight: 750;
}

.intro-highlight :deep(.anticon) {
    color: #b28b1e;
    font-size: 20px;
}

/* SERVICES */
.cargo-services {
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
    font-size: clamp(28px, 4vw, 38px);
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
    grid-template-columns: repeat(2, 1fr);
    gap: 24px;
}

.service-card {
    position: relative;
    padding: 35px;
    border: 1px solid #e5eaf1;
    border-radius: 8px;
    background: white;
    transition: .3s ease;
}

.service-card:hover {
    border-color: #d4af37;
    box-shadow: 0 18px 45px rgba(16, 42, 76, .09);
    transform: translateY(-5px);
}

.service-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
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
    font-size: 42px;
    font-weight: 850;
}

.service-card h3 {
    margin: 25px 0 12px;
    color: #102a4c;
    font-size: 23px;
    font-weight: 850;
}

.service-description {
    min-height: 105px;
    color: #718096;
    font-size: 13px;
    line-height: 1.9;
}

.service-features {
    display: grid;
    gap: 12px;
    margin: 23px 0;
    padding: 0;
    list-style: none;
}

.service-features li {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #40536b;
    font-size: 12px;
}

.service-features :deep(.anticon) {
    color: #b28b1e;
}

.service-link {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    padding: 12px 0 0;
    border: 0;
    border-top: 1px solid #edf0f5;
    background: transparent;
    color: #a47e19;
    font-size: 11px;
    font-weight: 850;
    letter-spacing: .7px;
    text-transform: uppercase;
    cursor: pointer;
}

/* CAPABILITIES */
.capability-section {
    display: grid;
    grid-template-columns: 1fr 1fr;
    min-height: 700px;
    background: #102a4c;
}

.capability-image {
    position: relative;
    min-height: 600px;
    background:
        linear-gradient(0deg, rgba(6, 22, 40, .78), transparent 65%),
        url('/assets/bg-001.png') center/cover no-repeat;
}

.image-overlay {
    position: absolute;
    inset: 0;
    background: rgba(9, 31, 55, .15);
}

.image-caption {
    position: absolute;
    right: 35px;
    bottom: 55px;
    left: 8%;
    color: white;
}

.image-caption span {
    color: #e0c16b;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 2px;
}

.image-caption h3 {
    max-width: 430px;
    margin: 15px 0 0;
    color: white;
    font-size: clamp(27px, 3vw, 39px);
    font-weight: 850;
    line-height: 1.2;
}

.capability-content {
    padding: 75px clamp(30px, 6vw, 85px);
    color: white;
}

.capability-content h2 {
    margin: 16px 0;
    color: white;
    font-size: clamp(30px, 4vw, 42px);
    font-weight: 850;
    line-height: 1.2;
}

.capability-content h2 span {
    display: block;
    color: #d4af37;
}

.capability-content>p {
    color: rgba(255, 255, 255, .7);
    font-size: 13px;
    line-height: 1.9;
}

.capability-list {
    display: grid;
    gap: 25px;
    margin-top: 35px;
}

.capability-item {
    display: flex;
    align-items: flex-start;
    gap: 17px;
}

.capability-icon {
    flex: 0 0 44px;
    width: 44px;
    height: 44px;
    display: grid;
    place-items: center;
    border: 1px solid rgba(212, 175, 55, .45);
    border-radius: 5px;
    color: #d4af37;
    font-size: 19px;
}

.capability-item h4 {
    margin: 0 0 7px;
    color: white;
    font-size: 14px;
    font-weight: 800;
}

.capability-item p {
    margin: 0;
    color: rgba(255, 255, 255, .62);
    font-size: 12px;
    line-height: 1.8;
}

.capability-button {
    display: inline-flex;
    align-items: center;
    gap: 15px;
    margin-top: 35px;
    padding: 15px 22px;
    border: 1px solid #d4af37;
    border-radius: 3px;
    background: #d4af37;
    color: #102a4c;
    font-size: 11px;
    font-weight: 850;
    cursor: pointer;
    transition: .3s ease;
}

.capability-button:hover {
    background: #e7c65d;
}

/* HUMANITARIAN */
.humanitarian-section {
    max-width: 1160px;
    margin: auto;
    padding: 100px 25px;
    display: grid;
    grid-template-columns: 1.5fr .8fr;
    gap: 90px;
    align-items: center;
}

.humanitarian-content h2 {
    margin: 17px 0;
    color: #102a4c;
    font-size: clamp(30px, 4vw, 43px);
    font-weight: 850;
    line-height: 1.2;
}

.humanitarian-content h2 span {
    display: block;
    color: #b28b1e;
}

.humanitarian-content>p {
    max-width: 650px;
    color: #718096;
    font-size: 14px;
    line-height: 1.9;
}

.humanitarian-points {
    display: grid;
    gap: 14px;
    margin-top: 28px;
}

.humanitarian-points div {
    display: flex;
    align-items: center;
    gap: 12px;
    color: #40536b;
    font-size: 13px;
    font-weight: 650;
}

.humanitarian-points :deep(.anticon) {
    color: #b28b1e;
}

.humanitarian-stat {
    padding: 38px;
    border: 1px solid #e4eaf1;
    border-radius: 8px;
    background: white;
    box-shadow: 0 15px 40px rgba(16, 42, 76, .05);
    text-align: center;
}

.stat-icon {
    width: 55px;
    height: 55px;
    display: grid;
    place-items: center;
    margin: 0 auto 18px;
    border-radius: 50%;
    background: #102a4c;
    color: #d4af37;
    font-size: 23px;
}

.humanitarian-stat strong {
    display: block;
    color: #102a4c;
    font-size: 65px;
    font-weight: 900;
    line-height: 1;
}

.humanitarian-stat>span {
    display: block;
    margin-top: 12px;
    color: #b28b1e;
    font-size: 13px;
    font-weight: 850;
}

.humanitarian-stat p {
    margin: 15px 0 0;
    color: #718096;
    font-size: 12px;
    line-height: 1.8;
}

/* CONTACT */
.cargo-contact {
    position: relative;
    padding: 100px 25px;
    overflow: hidden;
    background:
        linear-gradient(90deg, rgba(7, 24, 43, .96), rgba(16, 42, 76, .87)),
        url('/assets/bg-001.png') center/cover no-repeat;
    text-align: center;
}

.contact-overlay {
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at center, rgba(212, 175, 55, .09), transparent 60%);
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
    font-size: clamp(34px, 5vw, 51px);
    font-weight: 850;
    line-height: 1.15;
}

.contact-content h2 span {
    display: block;
    color: #d4af37;
}

.contact-content>p {
    max-width: 620px;
    margin: 0 auto;
    color: rgba(255, 255, 255, .76);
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
    font-size: 12px;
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
    color: rgba(255, 255, 255, .55);
    font-size: 11px;
}

/* RESPONSIVE */
@media (max-width: 900px) {

    .intro-container,
    .humanitarian-section {
        gap: 45px;
    }

    .capability-content {
        padding: 55px 35px;
    }

    .service-card {
        padding: 28px;
    }
}

@media (max-width: 768px) {
    .cargo-hero {
        min-height: 650px;
        background-position: 60% center;
    }

    .hero-content {
        padding: 90px 7% 110px;
    }

    .hero-content h1 {
        letter-spacing: -1px;
    }

    .hero-trust {
        display: grid;
        gap: 13px;
    }

    .hero-bottom-label {
        right: 7%;
    }

    .intro-container,
    .humanitarian-section {
        grid-template-columns: 1fr;
        gap: 30px;
    }

    .cargo-intro,
    .cargo-services,
    .humanitarian-section {
        padding-top: 70px;
        padding-bottom: 70px;
    }

    .service-grid {
        grid-template-columns: 1fr;
    }

    .service-description {
        min-height: auto;
    }

    .capability-section {
        grid-template-columns: 1fr;
    }

    .capability-image {
        min-height: 400px;
    }

    .capability-content {
        padding: 60px 7%;
    }

    .humanitarian-stat {
        max-width: 420px;
        width: 100%;
        margin: auto;
    }

    .cargo-contact {
        padding: 75px 22px;
    }
}

@media (max-width: 480px) {
    .cargo-hero {
        min-height: 620px;
    }

    .hero-eyebrow {
        font-size: 9px;
        letter-spacing: 2px;
    }

    .hero-content h1 {
        font-size: 42px;
    }

    .hero-content>p {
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

    .section-heading h2 {
        font-size: 28px;
    }

    .service-card {
        padding: 25px;
    }

    .service-card h3 {
        font-size: 21px;
    }

    .capability-image {
        min-height: 330px;
    }

    .humanitarian-stat {
        padding: 30px 20px;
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
