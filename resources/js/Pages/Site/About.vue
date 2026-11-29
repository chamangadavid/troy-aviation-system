<script setup>
import { Head } from "@inertiajs/vue3";

import Header from "@/Components/Header.vue";
import AppFooter from "@/Components/AppFooter.vue";

import {
    SafetyCertificateOutlined,
    GlobalOutlined,
    TeamOutlined,
    RocketOutlined,
    CheckCircleFilled,
    ArrowRightOutlined,
    TrophyOutlined,
    CompassOutlined,
    ThunderboltOutlined,
    EnvironmentOutlined,
    PhoneOutlined,
    MailOutlined,
    InfoCircleOutlined,
} from "@ant-design/icons-vue";

/* =========================================================
   STATS
========================================================= */
const stats = [
    { value: "15+", label: "Years of Experience" },
    { value: "60+", label: "Aircraft Operated" },
    { value: "120+", label: "Destinations Served" },
    { value: "98%", label: "Client Satisfaction" },
];

/* =========================================================
   VALUES
========================================================= */
const values = [
    {
        icon: SafetyCertificateOutlined,
        title: "Safety First",
        description:
            "Uncompromising adherence to international safety standards on every flight, every day.",
    },
    {
        icon: GlobalOutlined,
        title: "Global Reach",
        description:
            "A worldwide operational network capable of serving clients on every continent.",
    },
    {
        icon: TeamOutlined,
        title: "Expert Team",
        description:
            "Licensed pilots, engineers and aviation professionals with decades of combined experience.",
    },
    {
        icon: ThunderboltOutlined,
        title: "Precision & Reliability",
        description:
            "Every detail coordinated to the minute, from dispatch to arrival.",
    },
    {
        icon: CompassOutlined,
        title: "Client Focus",
        description:
            "Each mission is tailored to the exact needs, schedule and privacy of the client.",
    },
    {
        icon: RocketOutlined,
        title: "Continuous Innovation",
        description:
            "We invest in modern aircraft, technology and processes to stay ahead of the industry.",
    },
];

/* =========================================================
   MILESTONES
========================================================= */
const milestones = [
    {
        year: "2010",
        title: "Troy Aviation Founded",
        description:
            "Established with a single aircraft and a clear vision: to redefine private aviation in the region.",
    },
    {
        year: "2014",
        title: "Fleet Expansion",
        description:
            "Grew our fleet to include midsize and long-range business jets serving regional clients.",
    },
    {
        year: "2018",
        title: "International Operations",
        description:
            "Extended operations into Europe, the Middle East and Africa with dedicated dispatch support.",
    },
    {
        year: "2021",
        title: "New Maintenance Facility",
        description:
            "Opened a state-of-the-art MRO facility, delivering world-class maintenance in-house.",
    },
    {
        year: "2025",
        title: "Recognised as Best Charter Operator",
        description:
            "Awarded for outstanding service quality, safety standards and customer satisfaction.",
    },
];

/* =========================================================
   LEADERSHIP
========================================================= */
const leadership = [
    {
        name: "Alexander Troy",
        role: "Founder & Chief Executive Officer",
        image:
            "https://images.unsplash.com/photo-1560250097-0b93528c311a?w=600&q=80",
        bio: "Aviation executive with over 25 years of experience leading charter, MRO and ground operations.",
    },
    {
        name: "Sarah Al-Mansouri",
        role: "Chief Operating Officer",
        image:
            "https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=600&q=80",
        bio: "Oversees day-to-day flight operations, dispatch and crew management across all regions.",
    },
    {
        name: "Daniel Reynolds",
        role: "Head of Safety & Compliance",
        image:
            "https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?w=600&q=80",
        bio: "Responsible for regulatory compliance, safety audits and continuous operational improvement.",
    },
];

/* =========================================================
   ACCREDITATIONS
========================================================= */
const accreditations = [
    "IATA Operational Safety Audit (IOSA)",
    "IS-BAO Stage 3 Certified",
    "EASA Part 145 Approved Maintenance",
    "FAA Part 135 Air Carrier",
    "ARGUS Platinum Rated",
    "Wyvern Wingman Certified",
];
</script>

<template>
    <Head title="About Us | Troy Aviation" />

    <div class="about-page">
        <Header />

        <!-- =========================================================
             HERO
        ========================================================= -->
        <section class="about-hero">
            <div class="about-hero-overlay"></div>

            <div class="about-hero-content">
                <span class="about-eyebrow">
                    <span></span>
                    TROY AVIATION — ABOUT US
                </span>

                <h1>
                    Aviation
                    <span>Without Compromise</span>
                </h1>

                <p>
                    Troy Aviation is a full-service aviation company
                    built on safety, precision and a relentless
                    commitment to client service. For over a decade
                    we have delivered exceptional private aviation
                    and operational solutions across the world.
                </p>

                <div class="about-hero-line"></div>

                <div class="about-hero-caption">
                    <RocketOutlined />
                    <span>Excellence. Precision. Trust.</span>
                </div>
            </div>

            <div class="about-hero-bottom">
                <span>ABOUT TROY AVIATION</span>
                <span>OUR STORY, MISSION & PEOPLE</span>
            </div>
        </section>

        <!-- =========================================================
             MAIN
        ========================================================= -->
        <main class="about-main">
            <div class="about-container">

                <!-- =====================================================
                     WHO WE ARE
                ===================================================== -->
                <section class="about-intro">
                    <div class="about-intro-image">
                        <img
                            src="https://images.unsplash.com/photo-1540962351504-03099e0a754b?w=1400&q=80"
                            alt="Troy Aviation aircraft"
                            loading="lazy"
                        />
                        <div class="about-intro-image-caption">
                            <span>EST. 2010</span>
                            <p>Dubai · London · New York</p>
                        </div>
                    </div>

                    <div class="about-intro-text">
                        <span class="section-eyebrow">WHO WE ARE</span>

                        <h2>
                            A Global Aviation
                            <span>Partner You Can Trust</span>
                        </h2>

                        <p>
                            Troy Aviation is a privately-owned aviation
                            company specialising in executive charter,
                            aircraft management, maintenance and
                            ground operations. From our headquarters in
                            Dubai, we support clients across Europe,
                            the Middle East, Africa and North America.
                        </p>

                        <p>
                            Every flight we operate reflects our
                            founding principle: that aviation should be
                            delivered with absolute precision, complete
                            discretion and uncompromising safety.
                        </p>

                        <ul class="about-intro-list">
                            <li>
                                <CheckCircleFilled />
                                Fully licensed and internationally certified
                            </li>
                            <li>
                                <CheckCircleFilled />
                                24/7 operations and dispatch coverage
                            </li>
                            <li>
                                <CheckCircleFilled />
                                In-house maintenance & MRO capability
                            </li>
                            <li>
                                <CheckCircleFilled />
                                A dedicated crew on every mission
                            </li>
                        </ul>

                        <a href="/contact-us" class="about-btn-primary">
                            TALK TO OUR TEAM
                            <ArrowRightOutlined />
                        </a>
                    </div>
                </section>

                <!-- =====================================================
                     STATS STRIP
                ===================================================== -->
                <section class="about-stats">
                    <div
                        v-for="stat in stats"
                        :key="stat.label"
                        class="about-stat"
                    >
                        <strong>{{ stat.value }}</strong>
                        <span>{{ stat.label }}</span>
                    </div>
                </section>

                <!-- =====================================================
                     MISSION / VISION / VALUES
                ===================================================== -->
                <section class="about-mvv">
                    <div class="about-mvv-heading">
                        <div>
                            <span class="section-eyebrow">
                                OUR FOUNDATION
                            </span>
                            <h2>
                                Mission, Vision &
                                <span>Core Values</span>
                            </h2>
                        </div>
                        <p>
                            Three statements that define how we operate,
                            what we aim to achieve, and the principles
                            that guide every decision we make.
                        </p>
                    </div>

                    <div class="about-mvv-grid">
                        <article class="about-mvv-card">
                            <div class="mvv-icon">
                                <CompassOutlined />
                            </div>
                            <span class="mvv-label">OUR MISSION</span>
                            <h3>Deliver exceptional aviation services</h3>
                            <p>
                                To provide the highest standards of
                                safety, reliability and personalised
                                service on every flight we operate.
                            </p>
                        </article>

                        <article class="about-mvv-card">
                            <div class="mvv-icon">
                                <TrophyOutlined />
                            </div>
                            <span class="mvv-label">OUR VISION</span>
                            <h3>Become the world's most trusted charter partner</h3>
                            <p>
                                To be recognised globally as the standard
                                for private aviation excellence, known
                                equally for safety and for service.
                            </p>
                        </article>

                        <article class="about-mvv-card">
                            <div class="mvv-icon">
                                <SafetyCertificateOutlined />
                            </div>
                            <span class="mvv-label">OUR PROMISE</span>
                            <h3>Zero compromise on safety or service</h3>
                            <p>
                                Every mission is planned, executed and
                                reviewed against the highest regulatory
                                and operational standards.
                            </p>
                        </article>
                    </div>
                </section>

                <!-- =====================================================
                     CORE VALUES
                ===================================================== -->
                <section class="about-values">
                    <div class="about-section-heading">
                        <span class="section-eyebrow">WHAT WE STAND FOR</span>
                        <h2>
                            The Values That
                            <span>Drive Us</span>
                        </h2>
                        <p>
                            Six principles that shape how we treat
                            clients, crews, partners and every mission.
                        </p>
                    </div>

                    <div class="about-values-grid">
                        <article
                            v-for="value in values"
                            :key="value.title"
                            class="about-value-card"
                        >
                            <div class="value-icon">
                                <component :is="value.icon" />
                            </div>
                            <h3>{{ value.title }}</h3>
                            <p>{{ value.description }}</p>
                        </article>
                    </div>
                </section>

                <!-- =====================================================
                     TIMELINE
                ===================================================== -->
                <section class="about-timeline">
                    <div class="about-section-heading">
                        <span class="section-eyebrow">OUR JOURNEY</span>
                        <h2>
                            Milestones That
                            <span>Defined Us</span>
                        </h2>
                        <p>
                            From a single aircraft to an internationally
                            recognised aviation company — here are the
                            moments that shaped Troy Aviation.
                        </p>
                    </div>

                    <div class="timeline-track">
                        <div
                            v-for="(milestone, idx) in milestones"
                            :key="milestone.year"
                            class="timeline-item"
                        >
                            <div class="timeline-marker">
                                <span class="timeline-dot"></span>
                                <span class="timeline-line" v-if="idx < milestones.length - 1"></span>
                            </div>
                            <div class="timeline-content">
                                <span class="timeline-year">
                                    {{ milestone.year }}
                                </span>
                                <h4>{{ milestone.title }}</h4>
                                <p>{{ milestone.description }}</p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- =====================================================
                     LEADERSHIP
                ===================================================== -->
                <section class="about-leadership">
                    <div class="about-section-heading">
                        <span class="section-eyebrow">OUR PEOPLE</span>
                        <h2>
                            Leadership
                            <span>Team</span>
                        </h2>
                        <p>
                            Experienced aviation professionals guiding
                            Troy Aviation's operations, safety and
                            strategic direction.
                        </p>
                    </div>

                    <div class="leadership-grid">
                        <article
                            v-for="leader in leadership"
                            :key="leader.name"
                            class="leader-card"
                        >
                            <div class="leader-image">
                                <img
                                    :src="leader.image"
                                    :alt="leader.name"
                                    loading="lazy"
                                />
                            </div>
                            <div class="leader-body">
                                <h3>{{ leader.name }}</h3>
                                <span class="leader-role">{{ leader.role }}</span>
                                <p>{{ leader.bio }}</p>
                            </div>
                        </article>
                    </div>
                </section>

                <!-- =====================================================
                     ACCREDITATIONS
                ===================================================== -->
                <section class="about-accreditations">
                    <div class="about-accreditations-left">
                        <span class="section-eyebrow">
                            CERTIFIED & ACCREDITED
                        </span>
                        <h2>
                            Recognised By
                            <span>The Industry</span>
                        </h2>
                        <p>
                            We maintain the highest international
                            certifications so that every client can
                            operate with complete confidence.
                        </p>
                    </div>

                    <ul class="accreditation-list">
                        <li
                            v-for="accreditation in accreditations"
                            :key="accreditation"
                        >
                            <SafetyCertificateOutlined />
                            {{ accreditation }}
                        </li>
                    </ul>
                </section>

                <!-- =====================================================
                     CONTACT CTA
                ===================================================== -->
                <section class="about-cta">
                    <div class="about-cta-overlay"></div>
                    <div class="about-cta-content">
                        <span class="section-eyebrow about-cta-eyebrow">
                            LET'S FLY TOGETHER
                        </span>
                        <h2>
                            Ready To Talk To
                            <span>Our Team?</span>
                        </h2>
                        <p>
                            Whether you need a single charter or a
                            long-term operational partnership, our
                            team is ready to help.
                        </p>

                        <div class="about-cta-actions">
                            <a href="/contact-us" class="about-btn-primary about-btn-primary-inverse">
                                CONTACT US
                                <ArrowRightOutlined />
                            </a>
                            <a href="/gallery" class="about-btn-secondary">
                                VIEW GALLERY
                                <ArrowRightOutlined />
                            </a>
                        </div>
                    </div>

                    <div class="about-cta-info">
                        <div class="cta-info-row">
                            <PhoneOutlined />
                            <div>
                                <span>Call Us</span>
                                <strong>+971 4 000 0000</strong>
                            </div>
                        </div>
                        <div class="cta-info-row">
                            <MailOutlined />
                            <div>
                                <span>Email</span>
                                <strong>info@troyaviation.com</strong>
                            </div>
                        </div>
                        <div class="cta-info-row">
                            <EnvironmentOutlined />
                            <div>
                                <span>Head Office</span>
                                <strong>Dubai, United Arab Emirates</strong>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- =====================================================
                     FOOTER CTA STRIP
                ===================================================== -->
                <div class="about-footer-cta">
                    <div class="about-footer-cta-icon">
                        <InfoCircleOutlined />
                    </div>
                    <div>
                        <strong>Have a specific requirement?</strong>
                        <p>
                            Our team responds to all enquiries within
                            one business day.
                        </p>
                    </div>
                    <a href="/contact-us">
                        GET IN TOUCH
                        <ArrowRightOutlined />
                    </a>
                </div>
            </div>
        </main>

        <AppFooter />
    </div>
</template>

<style scoped>
/* =====================================================
   PAGE
===================================================== */

.about-page {
    min-height: 100vh;
    background: var(--pure-white, #ffffff);
    color: var(--deep-navy, #10243a);
    font-family: var(--font-primary, Arial, sans-serif);
}

/* =====================================================
   HERO
===================================================== */

.about-hero {
    position: relative;
    min-height: 540px;
    padding: 190px 8% 100px;
    display: flex;
    align-items: center;
    overflow: hidden;
    background-image: url("https://images.unsplash.com/photo-1540962351504-03099e0a754b?w=1920&q=80");
    background-position: center;
    background-size: cover;
    background-repeat: no-repeat;
}

.about-hero-overlay {
    position: absolute;
    inset: 0;
    background:
        linear-gradient(
            90deg,
            rgba(7, 24, 43, 0.96) 0%,
            rgba(7, 24, 43, 0.85) 48%,
            rgba(7, 24, 43, 0.42) 100%
        );
}

.about-hero-content {
    position: relative;
    z-index: 2;
    width: 100%;
    max-width: 850px;
    color: #ffffff;
}

.about-eyebrow,
.section-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    color: var(--metallic-gold, #c5a15b);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 3px;
}

.about-eyebrow span {
    width: 32px;
    height: 2px;
    background: var(--metallic-gold, #c5a15b);
}

.about-hero h1 {
    max-width: 750px;
    margin: 24px 0 18px;
    color: #ffffff;
    font-size: clamp(48px, 6vw, 78px);
    line-height: 1.04;
    font-weight: 800;
    letter-spacing: -2px;
}

.about-hero h1 span {
    display: block;
    color: var(--metallic-gold, #c5a15b);
}

.about-hero-content > p {
    max-width: 590px;
    margin: 0;
    color: rgba(255, 255, 255, 0.78);
    font-size: 16px;
    line-height: 1.9;
}

.about-hero-line {
    width: 75px;
    height: 3px;
    margin: 30px 0 22px;
    background: var(--metallic-gold, #c5a15b);
}

.about-hero-caption {
    display: flex;
    align-items: center;
    gap: 12px;
    color: rgba(255, 255, 255, 0.9);
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1.2px;
}

.about-hero-caption :deep(.anticon) {
    color: var(--metallic-gold, #c5a15b);
    font-size: 19px;
}

.about-hero-bottom {
    position: absolute;
    z-index: 2;
    bottom: 0;
    left: 8%;
    right: 8%;
    min-height: 54px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-top: 1px solid rgba(255, 255, 255, 0.2);
    color: rgba(255, 255, 255, 0.75);
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 2px;
}

/* =====================================================
   MAIN
===================================================== */

.about-main {
    padding: 100px 6%;
    background: var(--pure-white, #ffffff);
}

.about-container {
    max-width: 1400px;
    margin: 0 auto;
}

/* =====================================================
   WHO WE ARE
===================================================== */

.about-intro {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
    gap: 60px;
    align-items: center;
    margin-bottom: 90px;
}

.about-intro-image {
    position: relative;
    overflow: hidden;
    border-radius: 5px;
    background: var(--deep-navy, #10243a);
    aspect-ratio: 4 / 3;
}

.about-intro-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 1.2s ease;
}

.about-intro-image:hover img {
    transform: scale(1.04);
}

.about-intro-image-caption {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 20px 24px;
    background: linear-gradient(
        0deg,
        rgba(7, 24, 43, 0.95),
        rgba(7, 24, 43, 0) 100%
    );
    color: #ffffff;
}

.about-intro-image-caption span {
    display: inline-block;
    color: var(--metallic-gold, #c5a15b);
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 2px;
    margin-bottom: 6px;
}

.about-intro-image-caption p {
    margin: 0;
    color: rgba(255, 255, 255, 0.85);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1px;
}

.about-intro-text h2 {
    margin: 15px 0 18px;
    color: var(--royal-navy, #102b48);
    font-size: clamp(30px, 3.5vw, 40px);
    line-height: 1.2;
    font-weight: 800;
    letter-spacing: -1px;
}

.about-intro-text h2 span {
    color: var(--metallic-gold, #c5a15b);
}

.about-intro-text > p {
    margin: 0 0 16px;
    color: #727d89;
    font-size: 14px;
    line-height: 1.9;
}

.about-intro-list {
    list-style: none;
    padding: 0;
    margin: 20px 0 28px;
    display: grid;
    gap: 12px;
}

.about-intro-list li {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    color: #4b586a;
    font-size: 13px;
    line-height: 1.6;
}

.about-intro-list li :deep(.anticon) {
    color: var(--metallic-gold, #c5a15b);
    font-size: 16px;
    margin-top: 2px;
    flex-shrink: 0;
}

.about-btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 14px 24px;
    background: var(--royal-navy, #102b48);
    color: #ffffff;
    border: 1px solid var(--royal-navy, #102b48);
    font-family: inherit;
    font-size: 10px;
    font-weight: 900;
    letter-spacing: 1.4px;
    text-decoration: none;
    transition: all 0.3s ease;
    cursor: pointer;
}

.about-btn-primary:hover {
    background: var(--metallic-gold, #c5a15b);
    border-color: var(--metallic-gold, #c5a15b);
    color: var(--royal-navy, #102b48);
}

.about-btn-primary :deep(.anticon) {
    transition: transform 0.3s ease;
}

.about-btn-primary:hover :deep(.anticon) {
    transform: translateX(4px);
}

.about-btn-secondary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 14px 24px;
    background: transparent;
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.5);
    font-family: inherit;
    font-size: 10px;
    font-weight: 900;
    letter-spacing: 1.4px;
    text-decoration: none;
    transition: all 0.3s ease;
}

.about-btn-secondary:hover {
    background: #ffffff;
    color: var(--royal-navy, #102b48);
    border-color: #ffffff;
}

/* =====================================================
   STATS
===================================================== */

.about-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 0;
    margin-bottom: 90px;
    border: 1px solid #e9edf1;
    background: #f8f9fb;
}

.about-stat {
    padding: 32px 24px;
    text-align: center;
    border-right: 1px solid #e9edf1;
}

.about-stat:last-child {
    border-right: none;
}

.about-stat strong {
    display: block;
    color: var(--royal-navy, #102b48);
    font-size: 40px;
    font-weight: 800;
    line-height: 1.1;
    letter-spacing: -1px;
}

.about-stat span {
    display: block;
    margin-top: 8px;
    color: #87919c;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.6px;
    text-transform: uppercase;
}

/* =====================================================
   SHARED SECTION HEADING
===================================================== */

.about-section-heading {
    text-align: center;
    max-width: 720px;
    margin: 0 auto 48px;
}

.about-section-heading h2 {
    margin: 14px 0 14px;
    color: var(--royal-navy, #102b48);
    font-size: clamp(28px, 3.5vw, 40px);
    line-height: 1.2;
    font-weight: 800;
    letter-spacing: -1px;
}

.about-section-heading h2 span {
    color: var(--metallic-gold, #c5a15b);
}

.about-section-heading p {
    margin: 0;
    color: #727d89;
    font-size: 14px;
    line-height: 1.9;
}

/* =====================================================
   MISSION / VISION / PROMISE
===================================================== */

.about-mvv {
    margin-bottom: 100px;
}

.about-mvv-heading {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 40px;
    margin-bottom: 44px;
}

.about-mvv-heading h2 {
    margin: 15px 0 0;
    color: var(--royal-navy, #102b48);
    font-size: clamp(28px, 3.5vw, 40px);
    line-height: 1.2;
    font-weight: 800;
    letter-spacing: -1px;
}

.about-mvv-heading h2 span {
    color: var(--metallic-gold, #c5a15b);
}

.about-mvv-heading > p {
    max-width: 460px;
    margin: 0 0 4px;
    color: #727d89;
    font-size: 14px;
    line-height: 1.9;
}

.about-mvv-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 24px;
}

.about-mvv-card {
    position: relative;
    padding: 34px 30px 32px;
    background: #ffffff;
    border: 1px solid #e9edf1;
    border-radius: 5px;
    transition: all 0.3s ease;
    overflow: hidden;
}

.about-mvv-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 0;
    height: 3px;
    background: var(--metallic-gold, #c5a15b);
    transition: width 0.4s ease;
}

.about-mvv-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 18px 44px rgba(13, 35, 58, 0.08);
    border-color: rgba(197, 161, 91, 0.4);
}

.about-mvv-card:hover::before {
    width: 100%;
}

.mvv-icon {
    width: 46px;
    height: 46px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(197, 161, 91, 0.13);
    color: var(--metallic-gold, #c5a15b);
    font-size: 22px;
    margin-bottom: 22px;
}

.mvv-label {
    display: block;
    color: var(--metallic-gold, #c5a15b);
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 2px;
    margin-bottom: 10px;
}

.about-mvv-card h3 {
    margin: 0 0 12px;
    color: var(--royal-navy, #102b48);
    font-size: 19px;
    font-weight: 800;
    line-height: 1.35;
}

.about-mvv-card p {
    margin: 0;
    color: #7a8490;
    font-size: 13px;
    line-height: 1.8;
}

/* =====================================================
   CORE VALUES
===================================================== */

.about-values {
    margin-bottom: 100px;
}

.about-values-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 24px;
}

.about-value-card {
    padding: 30px 28px;
    background: #f8f9fb;
    border: 1px solid #e9edf1;
    border-radius: 5px;
    transition: all 0.3s ease;
}

.about-value-card:hover {
    background: #ffffff;
    border-color: rgba(197, 161, 91, 0.4);
    transform: translateY(-3px);
    box-shadow: 0 14px 36px rgba(13, 35, 58, 0.07);
}

.value-icon {
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(197, 161, 91, 0.13);
    color: var(--metallic-gold, #c5a15b);
    font-size: 20px;
    margin-bottom: 20px;
}

.about-value-card h3 {
    margin: 0 0 10px;
    color: var(--royal-navy, #102b48);
    font-size: 16px;
    font-weight: 800;
}

.about-value-card p {
    margin: 0;
    color: #7a8490;
    font-size: 12.5px;
    line-height: 1.8;
}

/* =====================================================
   TIMELINE
===================================================== */

.about-timeline {
    margin-bottom: 100px;
}

.timeline-track {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 0;
    position: relative;
    padding-top: 24px;
}

.timeline-item {
    position: relative;
    padding-right: 20px;
}

.timeline-marker {
    position: relative;
    height: 24px;
    margin-bottom: 24px;
}

.timeline-dot {
    position: absolute;
    left: 0;
    top: 50%;
    transform: translateY(-50%);
    width: 14px;
    height: 14px;
    border-radius: 50%;
    background: var(--metallic-gold, #c5a15b);
    box-shadow: 0 0 0 5px rgba(197, 161, 91, 0.2);
    z-index: 2;
}

.timeline-line {
    position: absolute;
    left: 14px;
    right: 0;
    top: 50%;
    height: 1px;
    background: #e2e7ed;
    transform: translateY(-50%);
    z-index: 1;
}

.timeline-content {
    padding-right: 10px;
}

.timeline-year {
    display: block;
    color: var(--metallic-gold, #c5a15b);
    font-size: 12px;
    font-weight: 900;
    letter-spacing: 1.5px;
    margin-bottom: 10px;
}

.timeline-content h4 {
    margin: 0 0 10px;
    color: var(--royal-navy, #102b48);
    font-size: 15px;
    font-weight: 800;
    line-height: 1.35;
}

.timeline-content p {
    margin: 0;
    color: #7a8490;
    font-size: 12px;
    line-height: 1.8;
}

/* =====================================================
   LEADERSHIP
===================================================== */

.about-leadership {
    margin-bottom: 100px;
}

.leadership-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 26px;
}

.leader-card {
    background: #ffffff;
    border: 1px solid #e9edf1;
    border-radius: 5px;
    overflow: hidden;
    transition: all 0.3s ease;
}

.leader-card:hover {
    transform: translateY(-4px);
    border-color: rgba(197, 161, 91, 0.4);
    box-shadow: 0 18px 44px rgba(13, 35, 58, 0.09);
}

.leader-image {
    aspect-ratio: 4 / 5;
    overflow: hidden;
    background: var(--deep-navy, #10243a);
}

.leader-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.8s ease;
}

.leader-card:hover .leader-image img {
    transform: scale(1.05);
}

.leader-body {
    padding: 24px 24px 26px;
}

.leader-body h3 {
    margin: 0 0 6px;
    color: var(--royal-navy, #102b48);
    font-size: 17px;
    font-weight: 800;
}

.leader-role {
    display: block;
    color: var(--metallic-gold, #c5a15b);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.4px;
    text-transform: uppercase;
    margin-bottom: 14px;
}

.leader-body p {
    margin: 0;
    color: #7a8490;
    font-size: 12.5px;
    line-height: 1.75;
}

/* =====================================================
   ACCREDITATIONS
===================================================== */

.about-accreditations {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
    gap: 60px;
    align-items: center;
    margin-bottom: 90px;
    padding: 44px;
    background: #f8f9fb;
    border: 1px solid #e9edf1;
    border-radius: 5px;
}

.about-accreditations-left h2 {
    margin: 15px 0 14px;
    color: var(--royal-navy, #102b48);
    font-size: clamp(26px, 3vw, 34px);
    line-height: 1.2;
    font-weight: 800;
    letter-spacing: -0.5px;
}

.about-accreditations-left h2 span {
    color: var(--metallic-gold, #c5a15b);
}

.about-accreditations-left p {
    margin: 0;
    color: #727d89;
    font-size: 14px;
    line-height: 1.9;
}

.accreditation-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: grid;
    gap: 12px;
}

.accreditation-list li {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 16px;
    background: #ffffff;
    border: 1px solid #e9edf1;
    color: var(--royal-navy, #102b48);
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.3px;
}

.accreditation-list li :deep(.anticon) {
    color: var(--metallic-gold, #c5a15b);
    font-size: 16px;
    flex-shrink: 0;
}

/* =====================================================
   FINAL CTA
===================================================== */

.about-cta {
    position: relative;
    display: grid;
    grid-template-columns: 1.3fr 1fr;
    gap: 50px;
    align-items: center;
    padding: 60px 50px;
    background: var(--royal-navy, #102b48);
    border-radius: 5px;
    overflow: hidden;
    color: #ffffff;
}

.about-cta-overlay {
    position: absolute;
    inset: 0;
    background:
        radial-gradient(
            circle at 85% 15%,
            rgba(197, 161, 91, 0.25),
            transparent 55%
        ),
        radial-gradient(
            circle at 10% 90%,
            rgba(25, 59, 99, 0.6),
            transparent 55%
        );
    pointer-events: none;
}

.about-cta-content,
.about-cta-info {
    position: relative;
    z-index: 1;
}

.about-cta-eyebrow {
    color: var(--metallic-gold, #c5a15b);
}

.about-cta-content h2 {
    margin: 15px 0 14px;
    color: #ffffff;
    font-size: clamp(28px, 3.5vw, 40px);
    line-height: 1.2;
    font-weight: 800;
    letter-spacing: -0.8px;
}

.about-cta-content h2 span {
    color: var(--metallic-gold, #c5a15b);
}

.about-cta-content p {
    margin: 0 0 26px;
    max-width: 480px;
    color: rgba(255, 255, 255, 0.78);
    font-size: 14px;
    line-height: 1.9;
}

.about-cta-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
}

.about-btn-primary-inverse {
    background: var(--metallic-gold, #c5a15b);
    color: var(--royal-navy, #102b48);
    border-color: var(--metallic-gold, #c5a15b);
}

.about-btn-primary-inverse:hover {
    background: #ffffff;
    border-color: #ffffff;
    color: var(--royal-navy, #102b48);
}

.about-cta-info {
    display: grid;
    gap: 16px;
    padding-left: 40px;
    border-left: 1px solid rgba(255, 255, 255, 0.15);
}

.cta-info-row {
    display: flex;
    align-items: center;
    gap: 14px;
}

.cta-info-row :deep(.anticon) {
    flex-shrink: 0;
    width: 40px;
    height: 40px;
    display: grid;
    place-items: center;
    background: rgba(197, 161, 91, 0.15);
    color: var(--metallic-gold, #c5a15b);
    font-size: 16px;
}

.cta-info-row span {
    display: block;
    color: rgba(255, 255, 255, 0.55);
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    margin-bottom: 4px;
}

.cta-info-row strong {
    display: block;
    color: #ffffff;
    font-size: 13px;
    font-weight: 700;
}

/* =====================================================
   FOOTER CTA STRIP
===================================================== */

.about-footer-cta {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-top: 40px;
    padding: 20px;
    background: #f7f8fa;
    border-left: 3px solid var(--metallic-gold, #c5a15b);
}

.about-footer-cta-icon {
    flex-shrink: 0;
    color: var(--metallic-gold, #c5a15b);
    font-size: 23px;
}

.about-footer-cta > div:nth-child(2) {
    flex: 1;
    min-width: 0;
}

.about-footer-cta strong {
    display: block;
    margin-bottom: 4px;
    color: var(--royal-navy, #102b48);
    font-size: 11px;
    font-weight: 800;
}

.about-footer-cta p {
    margin: 0;
    color: #84909b;
    font-size: 10px;
    line-height: 1.6;
}

.about-footer-cta > a {
    flex-shrink: 0;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--royal-navy, #102b48);
    text-decoration: none;
    font-size: 9px;
    font-weight: 900;
    letter-spacing: 0.8px;
}

.about-footer-cta > a:hover {
    color: var(--metallic-gold, #c5a15b);
}

/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 1100px) {
    .about-intro {
        grid-template-columns: 1fr;
        gap: 36px;
    }

    .timeline-track {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 30px;
    }

    .timeline-item {
        padding-right: 0;
    }

    .timeline-line {
        display: none;
    }
}

@media (max-width: 1050px) {
    .about-main {
        padding: 75px 5%;
    }

    .about-mvv-grid,
    .about-values-grid,
    .leadership-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .about-accreditations {
        grid-template-columns: 1fr;
        gap: 28px;
        padding: 32px;
    }

    .about-cta {
        grid-template-columns: 1fr;
        gap: 32px;
        padding: 44px 32px;
    }

    .about-cta-info {
        padding-left: 0;
        padding-top: 28px;
        border-left: none;
        border-top: 1px solid rgba(255, 255, 255, 0.15);
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

@media (max-width: 800px) {
    .about-hero {
        min-height: 480px;
        padding: 160px 6% 85px;
    }

    .about-hero-bottom {
        left: 6%;
        right: 6%;
    }

    .about-mvv-heading {
        display: block;
    }

    .about-mvv-heading > p {
        margin-top: 18px;
    }

    .about-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .about-stat:nth-child(2) {
        border-right: none;
    }

    .about-stat:nth-child(1),
    .about-stat:nth-child(2) {
        border-bottom: 1px solid #e9edf1;
    }
}

@media (max-width: 600px) {
    .about-hero {
        min-height: 440px;
        padding: 145px 6% 85px;
        background-position: 60% center;
    }

    .about-hero h1 {
        font-size: 47px;
        letter-spacing: -1.5px;
    }

    .about-hero-content > p {
        font-size: 13px;
    }

    .about-hero-bottom {
        font-size: 8px;
        letter-spacing: 1px;
    }

    .about-main {
        padding: 60px 5%;
    }

    .about-mvv-grid,
    .about-values-grid,
    .leadership-grid {
        grid-template-columns: 1fr;
    }

    .timeline-track {
        grid-template-columns: 1fr;
        gap: 26px;
    }

    .about-cta-info {
        grid-template-columns: 1fr;
    }

    .about-stat strong {
        font-size: 32px;
    }

    .about-footer-cta {
        flex-wrap: wrap;
    }

    .about-footer-cta > a {
        margin-left: 37px;
    }
}

@media (max-width: 380px) {
    .about-hero h1 {
        font-size: 39px;
    }

    .about-stats {
        grid-template-columns: 1fr;
    }

    .about-stat {
        border-right: none;
        border-bottom: 1px solid #e9edf1;
    }

    .about-stat:last-child {
        border-bottom: none;
    }
}

/* =====================================================
   ACCESSIBILITY
===================================================== */

@media (prefers-reduced-motion: reduce) {
    .about-intro-image img,
    .about-mvv-card,
    .about-mvv-card::before,
    .about-value-card,
    .leader-card,
    .leader-image img,
    .about-btn-primary :deep(.anticon) {
        transition: none !important;
    }
}
</style>