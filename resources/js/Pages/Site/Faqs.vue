<script setup>
import { ref, computed } from "vue";
import { Head } from "@inertiajs/vue3";

import Header from "@/Components/Header.vue";
import AppFooter from "@/Components/AppFooter.vue";

import {
    QuestionCircleOutlined,
    SearchOutlined,
    PlusOutlined,
    MinusOutlined,
    ArrowRightOutlined,
    PhoneOutlined,
    MailOutlined,
    MessageOutlined,
    InfoCircleOutlined,
    SafetyCertificateOutlined,
    CustomerServiceOutlined,
    FileTextOutlined,
    ThunderboltOutlined,
    GlobalOutlined,
} from "@ant-design/icons-vue";

/* =========================================================
   FAQ DATA — grouped by category
========================================================= */
const faqGroups = ref([
    {
        id: "general",
        title: "General Questions",
        icon: QuestionCircleOutlined,
        faqs: [
            {
                id: 1,
                question: "What is Troy Aviation?",
                answer:
                    "Troy Aviation is a full-service aviation company offering private charter, aircraft management, maintenance and ground operations. We operate internationally from our headquarters in Dubai, with support across Europe, the Middle East, Africa and North America.",
            },
            {
                id: 2,
                question: "Where is Troy Aviation based?",
                answer:
                    "Our head office is in Dubai, United Arab Emirates. We maintain operational bases and partner facilities across Europe, the Middle East and North America to serve clients worldwide.",
            },
            {
                id: 3,
                question: "How long has Troy Aviation been operating?",
                answer:
                    "Troy Aviation was founded in 2010 and has been operating continuously for over a decade, growing from a single aircraft operation to a full-service aviation company.",
            },
            {
                id: 4,
                question: "What types of clients do you serve?",
                answer:
                    "We serve private individuals, corporate executives, government entities, sports teams, and organisations requiring reliable, discreet and professional aviation services.",
            },
        ],
    },
    {
        id: "charter",
        title: "Charter & Booking",
        icon: ThunderboltOutlined,
        faqs: [
            {
                id: 5,
                question: "How do I book a private charter with Troy Aviation?",
                answer:
                    "Simply contact our team via phone, email or the contact form on our website. A dedicated flight advisor will respond within one business hour to discuss your itinerary, aircraft options, and provide a tailored quote.",
            },
            {
                id: 6,
                question: "How far in advance should I book a charter flight?",
                answer:
                    "For most private charters, 24–48 hours' notice is sufficient. For complex itineraries, larger aircraft, or peak travel periods, we recommend booking at least 1–2 weeks in advance.",
            },
            {
                id: 7,
                question: "Can I request a specific aircraft type?",
                answer:
                    "Yes. We operate a diverse fleet including light, midsize and long-range jets. Tell us your route, passenger count and preferences, and we will recommend the most suitable aircraft.",
            },
            {
                id: 8,
                question: "What is included in a charter quotation?",
                answer:
                    "Our quotations include aircraft, crew, fuel, standard catering, landing fees and handling. Optional extras such as premium catering, ground transport and special requests are quoted separately for full transparency.",
            },
            {
                id: 9,
                question: "Can I change or cancel a booked flight?",
                answer:
                    "Yes, subject to the terms of your charter agreement. Our team will work with you to accommodate changes wherever possible. Cancellation policies vary by aircraft and itinerary — details are outlined in your booking confirmation.",
            },
        ],
    },
    {
        id: "safety",
        title: "Safety & Compliance",
        icon: SafetyCertificateOutlined,
        faqs: [
            {
                id: 10,
                question: "What safety certifications does Troy Aviation hold?",
                answer:
                    "Troy Aviation maintains IOSA (IATA Operational Safety Audit), IS-BAO Stage 3, EASA Part 145, FAA Part 135, ARGUS Platinum and Wyvern Wingman certifications. Every flight is operated to the highest international standards.",
            },
            {
                id: 11,
                question: "How are your pilots selected and trained?",
                answer:
                    "All our pilots are fully licensed, type-rated and undergo recurrent simulator training at approved training centres. We require a minimum of 3,000 flight hours for captain positions on long-range aircraft.",
            },
            {
                id: 12,
                question: "How often is your fleet maintained?",
                answer:
                    "Our aircraft undergo scheduled maintenance at intervals defined by manufacturer and regulatory requirements. We operate an in-house MRO facility for routine checks and partner with OEM-authorised centres for heavy maintenance.",
            },
            {
                id: 13,
                question: "What is your safety record?",
                answer:
                    "Troy Aviation maintains an exemplary safety record, independently audited and certified by multiple international aviation authorities. Safety is our highest operational priority at every level of the business.",
            },
        ],
    },
    {
        id: "operations",
        title: "Operations & Services",
        icon: GlobalOutlined,
        faqs: [
            {
                id: 14,
                question: "Do you provide services outside the UAE?",
                answer:
                    "Yes. We operate internationally with full dispatch, ground handling and crew support across Europe, the Middle East, Africa and North America. Our 24/7 operations centre coordinates every mission.",
            },
            {
                id: 15,
                question: "Can you arrange ground transportation and accommodation?",
                answer:
                    "Yes. As part of our concierge service, we can arrange executive ground transportation, hotel bookings and other support services to complement your flight.",
            },
            {
                id: 16,
                question: "Do you offer aircraft management services?",
                answer:
                    "Yes. We provide complete aircraft management for owners, including crew, maintenance, scheduling, compliance and financial reporting. Our team handles every detail so you can simply enjoy your aircraft.",
            },
            {
                id: 17,
                question: "Is catering available on all flights?",
                answer:
                    "Yes. Standard catering is included in every charter. We also offer premium catering sourced from leading caterers in each region, tailored to your preferences and dietary requirements.",
            },
        ],
    },
    {
        id: "billing",
        title: "Payments & Billing",
        icon: FileTextOutlined,
        faqs: [
            {
                id: 18,
                question: "What payment methods do you accept?",
                answer:
                    "We accept bank transfers, major credit cards, and corporate invoicing for approved clients. All payments are processed securely, and we provide clear, itemised invoices for every transaction.",
            },
            {
                id: 19,
                question: "Do I need to pay a deposit to confirm a booking?",
                answer:
                    "For most charters, a deposit is required to confirm the booking. The deposit amount depends on the aircraft and itinerary and is communicated clearly in your quotation.",
            },
            {
                id: 20,
                question: "Can I get a refund if a flight is cancelled?",
                answer:
                    "Refunds and credits follow the terms of your charter agreement. If a flight is cancelled by Troy Aviation for reasons within our control, you will receive a full refund or an equivalent credit.",
            },
        ],
    },
]);

/* =========================================================
   FILTERS
========================================================= */
const searchQuery = ref("");
const activeCategory = ref("All Questions");
const openItemId = ref(null);

const categories = computed(() => [
    "All Questions",
    ...faqGroups.value.map((group) => group.title),
]);

const filteredGroups = computed(() => {
    const query = searchQuery.value.toLowerCase().trim();

    return faqGroups.value
        .map((group) => {
            const matchesCategory =
                activeCategory.value === "All Questions" ||
                group.title === activeCategory.value;

            if (!matchesCategory) return null;

            const matchingFaqs = group.faqs.filter(
                (faq) =>
                    !query ||
                    faq.question.toLowerCase().includes(query) ||
                    faq.answer.toLowerCase().includes(query)
            );

            if (!matchingFaqs.length) return null;

            return { ...group, faqs: matchingFaqs };
        })
        .filter(Boolean);
});

const totalFaqs = computed(() =>
    faqGroups.value.reduce((sum, g) => sum + g.faqs.length, 0)
);

const visibleFaqCount = computed(() =>
    filteredGroups.value.reduce((sum, g) => sum + g.faqs.length, 0)
);

function toggleItem(id) {
    openItemId.value = openItemId.value === id ? null : id;
}

function resetFilters() {
    searchQuery.value = "";
    activeCategory.value = "All Questions";
    openItemId.value = null;
}
</script>

<template>
    <Head title="FAQs | Troy Aviation" />

    <div class="faqs-page">
        <Header />

        <!-- =========================================================
             HERO
        ========================================================= -->
        <section class="faqs-hero">
            <div class="faqs-hero-overlay"></div>

            <div class="faqs-hero-content">
                <span class="faqs-eyebrow">
                    <span></span>
                    TROY AVIATION — HELP CENTRE
                </span>

                <h1>
                    Frequently Asked
                    <span>Questions</span>
                </h1>

                <p>
                    Find clear answers to the most common questions
                    about our services, bookings, safety standards
                    and operations. If you cannot find what you're
                    looking for, our team is always ready to help.
                </p>

                <div class="faqs-hero-line"></div>

                <div class="faqs-hero-caption">
                    <QuestionCircleOutlined />
                    <span>Answers. Clarity. Confidence.</span>
                </div>
            </div>

            <div class="faqs-hero-bottom">
                <span>HELP CENTRE</span>
                <span>EVERYTHING YOU NEED TO KNOW</span>
            </div>
        </section>

        <!-- =========================================================
             MAIN
        ========================================================= -->
        <main class="faqs-main">
            <div class="faqs-container">

                <!-- INTRO -->
                <div class="faqs-heading">
                    <div>
                        <span class="section-eyebrow">
                            KNOWLEDGE BASE
                        </span>

                        <h2>
                            Answers to Your
                            <span>Questions</span>
                        </h2>
                    </div>

                    <p>
                        Browse our most frequently asked questions,
                        organised by topic. Use search and category
                        filters to find the answers you need quickly
                        and easily.
                    </p>
                </div>

                <!-- STATS -->
                <div class="faqs-stats">
                    <div class="faqs-stat">
                        <div class="stat-icon">
                            <QuestionCircleOutlined />
                        </div>
                        <div>
                            <strong>{{ totalFaqs }}</strong>
                            <span>Answers</span>
                        </div>
                    </div>

                    <div class="faqs-stat">
                        <div class="stat-icon">
                            <AppstoreIcon />
                        </div>
                        <div>
                            <strong>{{ faqGroups.length }}</strong>
                            <span>Categories</span>
                        </div>
                    </div>

                    <div class="faqs-stat">
                        <div class="stat-icon">
                            <CustomerServiceOutlined />
                        </div>
                        <div>
                            <strong>24/7</strong>
                            <span>Live Support</span>
                        </div>
                    </div>
                </div>

                <!-- SEARCH -->
                <div class="faqs-search">
                    <SearchOutlined />

                    <input
                        v-model="searchQuery"
                        type="search"
                        placeholder="Search questions by keyword..."
                        aria-label="Search FAQs"
                    />

                    <span class="search-shortcut">SEARCH</span>
                </div>

                <!-- CATEGORY FILTERS -->
                <div class="faqs-categories">
                    <span class="category-heading">CATEGORIES</span>
                    <div class="category-list">
                        <button
                            v-for="category in categories"
                            :key="category"
                            type="button"
                            :class="{ active: activeCategory === category }"
                            @click="activeCategory = category"
                        >
                            {{ category }}
                        </button>
                    </div>
                </div>

                <!-- TWO COLUMN LAYOUT -->
                <div class="faqs-layout">

                    <!-- LEFT: FAQ LIST -->
                    <section class="faqs-content">
                        <div class="results-heading">
                            <span>FREQUENTLY ASKED QUESTIONS</span>
                            <span>
                                {{ visibleFaqCount }}
                                {{ visibleFaqCount === 1 ? "ANSWER" : "ANSWERS" }}
                            </span>
                        </div>

                        <div v-if="filteredGroups.length" class="faqs-groups">
                            <div
                                v-for="group in filteredGroups"
                                :key="group.id"
                                class="faq-group"
                            >
                                <div class="faq-group-header">
                                    <div class="faq-group-icon">
                                        <component :is="group.icon" />
                                    </div>
                                    <div>
                                        <span class="faq-group-label">
                                            CATEGORY
                                        </span>
                                        <h3>{{ group.title }}</h3>
                                    </div>
                                    <span class="faq-group-count">
                                        {{ group.faqs.length }}
                                    </span>
                                </div>

                                <div class="faq-items">
                                    <div
                                        v-for="faq in group.faqs"
                                        :key="faq.id"
                                        class="faq-item"
                                        :class="{
                                            'is-open': openItemId === faq.id,
                                        }"
                                    >
                                        <button
                                            class="faq-question"
                                            type="button"
                                            :aria-expanded="
                                                openItemId === faq.id
                                            "
                                            @click="toggleItem(faq.id)"
                                        >
                                            <span class="faq-question-text">
                                                {{ faq.question }}
                                            </span>
                                            <span class="faq-toggle-icon">
                                                <PlusOutlined
                                                    v-if="openItemId !== faq.id"
                                                />
                                                <MinusOutlined v-else />
                                            </span>
                                        </button>

                                        <Transition name="faq-expand">
                                            <div
                                                v-if="openItemId === faq.id"
                                                class="faq-answer"
                                            >
                                                <p>{{ faq.answer }}</p>
                                            </div>
                                        </Transition>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- EMPTY STATE -->
                        <div v-else class="faqs-empty">
                            <div class="empty-icon">
                                <QuestionCircleOutlined />
                            </div>

                            <h4>No Answers Found</h4>

                            <p>
                                We couldn't find any questions matching
                                your search. Try a different term or
                                clear the filters.
                            </p>

                            <button type="button" @click="resetFilters">
                                Clear Filters
                                <ArrowRightOutlined />
                            </button>
                        </div>
                    </section>

                    <!-- RIGHT: SIDEBAR -->
                    <aside class="faqs-sidebar">
                        <!-- Still have questions -->
                        <div class="sidebar-card sidebar-card-primary">
                            <div class="sidebar-card-icon">
                                <MessageOutlined />
                            </div>
                            <h3>Still have questions?</h3>
                            <p>
                                Our team is available 24/7 to answer
                                any additional questions and help you
                                with your aviation needs.
                            </p>

                            <a
                                href="/contact-us"
                                class="sidebar-cta-primary"
                            >
                                CONTACT US
                                <ArrowRightOutlined />
                            </a>
                        </div>

                        <!-- Quick contact -->
                        <div class="sidebar-card">
                            <span class="sidebar-label">
                                QUICK CONTACT
                            </span>

                            <div class="sidebar-contact">
                                <div class="sidebar-contact-row">
                                    <PhoneOutlined />
                                    <div>
                                        <span>Call Us</span>
                                        <strong>+971 4 000 0000</strong>
                                    </div>
                                </div>

                                <div class="sidebar-contact-row">
                                    <MailOutlined />
                                    <div>
                                        <span>Email</span>
                                        <strong>info@troyaviation.com</strong>
                                    </div>
                                </div>

                                <div class="sidebar-contact-row">
                                    <InfoCircleOutlined />
                                    <div>
                                        <span>Response Time</span>
                                        <strong>Within 1 Business Hour</strong>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Helpful links -->
                        <div class="sidebar-card">
                            <span class="sidebar-label">
                                HELPFUL LINKS
                            </span>

                            <ul class="sidebar-links">
                                <li>
                                    <a href="/gallery">
                                        <span>View Our Gallery</span>
                                        <ArrowRightOutlined />
                                    </a>
                                </li>
                                <li>
                                    <a href="/news">
                                        <span>Latest News & Insights</span>
                                        <ArrowRightOutlined />
                                    </a>
                                </li>
                                <li>
                                    <a href="/about">
                                        <span>About Troy Aviation</span>
                                        <ArrowRightOutlined />
                                    </a>
                                </li>
                                <li>
                                    <a href="/contact-us">
                                        <span>Request a Quote</span>
                                        <ArrowRightOutlined />
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <!-- Note -->
                        <div class="sidebar-note">
                            <span class="note-line"></span>
                            <p>
                                Troy Aviation — Aviation Excellence
                                Without Compromise.
                            </p>
                        </div>
                    </aside>
                </div>
            </div>
        </main>

        <AppFooter />
    </div>
</template>

<script>
// Small helper so we can reuse the Appstore icon without importing twice
import { AppstoreOutlined } from "@ant-design/icons-vue";
export default {
    components: { AppstoreIcon: AppstoreOutlined },
};
</script>

<style scoped>
/* =====================================================
   PAGE
===================================================== */

.faqs-page {
    min-height: 100vh;
    background: var(--pure-white, #ffffff);
    color: var(--deep-navy, #10243a);
    font-family: var(--font-primary, Arial, sans-serif);
}

/* =====================================================
   HERO
===================================================== */

.faqs-hero {
    position: relative;
    min-height: 540px;
    padding: 190px 8% 100px;
    display: flex;
    align-items: center;
    overflow: hidden;
    background-image: url("https://images.unsplash.com/photo-1436491865332-7a61a109cc05?w=1920&q=80");
    background-position: center;
    background-size: cover;
    background-repeat: no-repeat;
}

.faqs-hero-overlay {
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

.faqs-hero-content {
    position: relative;
    z-index: 2;
    width: 100%;
    max-width: 850px;
    color: #ffffff;
}

.faqs-eyebrow,
.section-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    color: var(--metallic-gold, #c5a15b);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 3px;
}

.faqs-eyebrow span {
    width: 32px;
    height: 2px;
    background: var(--metallic-gold, #c5a15b);
}

.faqs-hero h1 {
    max-width: 750px;
    margin: 24px 0 18px;
    color: #ffffff;
    font-size: clamp(48px, 6vw, 78px);
    line-height: 1.04;
    font-weight: 800;
    letter-spacing: -2px;
}

.faqs-hero h1 span {
    display: block;
    color: var(--metallic-gold, #c5a15b);
}

.faqs-hero-content > p {
    max-width: 590px;
    margin: 0;
    color: rgba(255, 255, 255, 0.78);
    font-size: 16px;
    line-height: 1.9;
}

.faqs-hero-line {
    width: 75px;
    height: 3px;
    margin: 30px 0 22px;
    background: var(--metallic-gold, #c5a15b);
}

.faqs-hero-caption {
    display: flex;
    align-items: center;
    gap: 12px;
    color: rgba(255, 255, 255, 0.9);
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1.2px;
}

.faqs-hero-caption :deep(.anticon) {
    color: var(--metallic-gold, #c5a15b);
    font-size: 19px;
}

.faqs-hero-bottom {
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

.faqs-main {
    padding: 100px 6%;
    background: var(--pure-white, #ffffff);
}

.faqs-container {
    max-width: 1400px;
    margin: 0 auto;
}

.faqs-heading {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 40px;
    margin-bottom: 42px;
}

.faqs-heading h2 {
    margin: 15px 0 0;
    color: var(--royal-navy, #102b48);
    font-size: clamp(30px, 4vw, 43px);
    line-height: 1.2;
    font-weight: 800;
    letter-spacing: -1px;
}

.faqs-heading h2 span {
    color: var(--metallic-gold, #c5a15b);
}

.faqs-heading > p {
    max-width: 470px;
    margin: 0 0 4px;
    color: #727d89;
    font-size: 14px;
    line-height: 1.9;
}

/* =====================================================
   STATS
===================================================== */

.faqs-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 32px;
}

.faqs-stat {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 18px 20px;
    background: #f8f9fb;
    border: 1px solid #e9edf1;
}

.stat-icon {
    flex-shrink: 0;
    width: 44px;
    height: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(197, 161, 91, 0.13);
    color: var(--metallic-gold, #c5a15b);
    font-size: 20px;
}

.faqs-stat strong {
    display: block;
    color: var(--royal-navy, #102b48);
    font-size: 18px;
    line-height: 1.1;
}

.faqs-stat span {
    display: block;
    margin-top: 4px;
    color: #87919c;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 1.2px;
    text-transform: uppercase;
}

/* =====================================================
   SEARCH
===================================================== */

.faqs-search {
    min-height: 54px;
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 0 17px;
    border: 1px solid #e2e7ec;
    background: #fbfcfd;
    transition: border-color 0.2s ease;
    margin-bottom: 26px;
}

.faqs-search:focus-within {
    border-color: var(--metallic-gold, #c5a15b);
}

.faqs-search > :deep(.anticon) {
    color: var(--metallic-gold, #c5a15b);
    font-size: 17px;
}

.faqs-search input {
    width: 100%;
    min-width: 0;
    height: 52px;
    border: none;
    outline: none;
    background: transparent;
    color: var(--royal-navy, #102b48);
    font-family: inherit;
    font-size: 12px;
}

.faqs-search input::placeholder {
    color: #a3acb5;
}

.search-shortcut {
    flex-shrink: 0;
    color: #a1aab3;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1px;
}

/* =====================================================
   CATEGORY FILTERS
===================================================== */

.faqs-categories {
    margin-bottom: 40px;
}

.category-heading {
    display: block;
    margin-bottom: 13px;
    color: #87919c;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.8px;
}

.category-list {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.category-list button {
    padding: 9px 13px;
    border: 1px solid #e5e9ed;
    background: #ffffff;
    color: #788491;
    font-family: inherit;
    font-size: 10px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s ease;
}

.category-list button:hover {
    border-color: var(--metallic-gold, #c5a15b);
    color: var(--royal-navy, #102b48);
}

.category-list button.active {
    border-color: var(--royal-navy, #102b48);
    background: var(--royal-navy, #102b48);
    color: #ffffff;
}

/* =====================================================
   TWO COLUMN LAYOUT
===================================================== */

.faqs-layout {
    display: grid;
    grid-template-columns: minmax(0, 1.75fr) minmax(280px, 1fr);
    gap: 32px;
    align-items: start;
}

/* =====================================================
   FAQ CONTENT
===================================================== */

.faqs-content {
    min-width: 0;
}

.results-heading {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    padding-bottom: 15px;
    border-bottom: 1px solid #e7ebef;
    color: var(--royal-navy, #102b48);
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.4px;
    margin-bottom: 26px;
}

.results-heading span:last-child {
    color: #a0a9b2;
}

.faqs-groups {
    display: flex;
    flex-direction: column;
    gap: 30px;
}

.faq-group {
    background: #ffffff;
    border: 1px solid #e9edf1;
    border-radius: 5px;
    overflow: hidden;
}

.faq-group-header {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 22px 24px;
    background: #f8f9fb;
    border-bottom: 1px solid #e9edf1;
}

.faq-group-icon {
    flex-shrink: 0;
    width: 44px;
    height: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(197, 161, 91, 0.13);
    color: var(--metallic-gold, #c5a15b);
    font-size: 20px;
}

.faq-group-header > div:nth-child(2) {
    flex: 1;
    min-width: 0;
}

.faq-group-label {
    display: block;
    color: var(--metallic-gold, #c5a15b);
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 2px;
    margin-bottom: 4px;
}

.faq-group-header h3 {
    margin: 0;
    color: var(--royal-navy, #102b48);
    font-size: 16px;
    font-weight: 800;
    line-height: 1.3;
}

.faq-group-count {
    flex-shrink: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 34px;
    height: 26px;
    padding: 0 10px;
    background: var(--royal-navy, #102b48);
    color: #ffffff;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1px;
}

/* =====================================================
   FAQ ITEMS
===================================================== */

.faq-items {
    padding: 0 24px;
}

.faq-item {
    border-bottom: 1px solid #edf0f3;
}

.faq-item:last-child {
    border-bottom: none;
}

.faq-question {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    padding: 20px 0;
    background: none;
    border: none;
    text-align: left;
    cursor: pointer;
    font-family: inherit;
    transition: color 0.2s ease;
}

.faq-question-text {
    color: var(--royal-navy, #102b48);
    font-size: 14px;
    font-weight: 700;
    line-height: 1.55;
    transition: color 0.2s ease;
}

.faq-question:hover .faq-question-text,
.faq-item.is-open .faq-question-text {
    color: var(--metallic-gold, #c5a15b);
}

.faq-toggle-icon {
    flex-shrink: 0;
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f3f5f7;
    color: var(--royal-navy, #102b48);
    font-size: 13px;
    transition: all 0.25s ease;
}

.faq-item.is-open .faq-toggle-icon {
    background: var(--royal-navy, #102b48);
    color: var(--metallic-gold, #c5a15b);
}

.faq-answer {
    overflow: hidden;
    padding: 0 0 22px;
}

.faq-answer p {
    margin: 0;
    padding-right: 40px;
    color: #727d89;
    font-size: 13px;
    line-height: 1.9;
}

/* Expand transition */
.faq-expand-enter-active,
.faq-expand-leave-active {
    transition: all 0.3s ease;
}
.faq-expand-enter-from,
.faq-expand-leave-to {
    opacity: 0;
    transform: translateY(-6px);
}

/* =====================================================
   EMPTY STATE
===================================================== */

.faqs-empty {
    padding: 65px 20px;
    text-align: center;
    background: #f8f9fb;
    border: 1px solid #e9edf1;
    border-radius: 5px;
}

.empty-icon {
    width: 65px;
    height: 65px;
    margin: 0 auto 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #ffffff;
    color: var(--metallic-gold, #c5a15b);
    font-size: 27px;
}

.faqs-empty h4 {
    margin: 0 0 10px;
    color: var(--royal-navy, #102b48);
    font-size: 19px;
    font-weight: 800;
}

.faqs-empty p {
    max-width: 380px;
    margin: 0 auto;
    color: #84909b;
    font-size: 12px;
    line-height: 1.8;
}

.faqs-empty button {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    margin-top: 22px;
    padding: 11px 17px;
    border: none;
    background: var(--royal-navy, #102b48);
    color: #ffffff;
    font-family: inherit;
    font-size: 10px;
    font-weight: 800;
    cursor: pointer;
}

/* =====================================================
   SIDEBAR
===================================================== */

.faqs-sidebar {
    display: flex;
    flex-direction: column;
    gap: 20px;
    position: sticky;
    top: 100px;
}

.sidebar-card {
    padding: 26px 24px;
    background: #ffffff;
    border: 1px solid #e9edf1;
    border-radius: 5px;
}

.sidebar-card-primary {
    background: var(--royal-navy, #102b48);
    border-color: var(--royal-navy, #102b48);
    color: #ffffff;
}

.sidebar-card-icon {
    width: 46px;
    height: 46px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(197, 161, 91, 0.2);
    color: var(--metallic-gold, #c5a15b);
    font-size: 22px;
    margin-bottom: 18px;
}

.sidebar-card-primary h3 {
    margin: 0 0 10px;
    color: #ffffff;
    font-size: 18px;
    font-weight: 800;
    line-height: 1.35;
}

.sidebar-card-primary p {
    margin: 0 0 20px;
    color: rgba(255, 255, 255, 0.72);
    font-size: 12.5px;
    line-height: 1.75;
}

.sidebar-cta-primary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 12px 18px;
    background: var(--metallic-gold, #c5a15b);
    color: var(--royal-navy, #102b48);
    text-decoration: none;
    font-size: 10px;
    font-weight: 900;
    letter-spacing: 1.2px;
    transition: all 0.3s ease;
}

.sidebar-cta-primary:hover {
    background: #ffffff;
    color: var(--royal-navy, #102b48);
}

.sidebar-cta-primary :deep(.anticon) {
    transition: transform 0.3s ease;
}

.sidebar-cta-primary:hover :deep(.anticon) {
    transform: translateX(3px);
}

.sidebar-label {
    display: block;
    color: #87919c;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 2px;
    margin-bottom: 16px;
}

.sidebar-contact {
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.sidebar-contact-row {
    display: flex;
    align-items: flex-start;
    gap: 12px;
}

.sidebar-contact-row :deep(.anticon) {
    flex-shrink: 0;
    width: 34px;
    height: 34px;
    display: grid;
    place-items: center;
    background: rgba(197, 161, 91, 0.13);
    color: var(--metallic-gold, #c5a15b);
    font-size: 14px;
}

.sidebar-contact-row span {
    display: block;
    color: #87919c;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    margin-bottom: 4px;
}

.sidebar-contact-row strong {
    display: block;
    color: var(--royal-navy, #102b48);
    font-size: 12.5px;
    font-weight: 700;
    line-height: 1.4;
    overflow-wrap: anywhere;
}

.sidebar-links {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
}

.sidebar-links li + li {
    border-top: 1px solid #edf0f3;
}

.sidebar-links a {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 13px 0;
    color: var(--royal-navy, #102b48);
    text-decoration: none;
    font-size: 12px;
    font-weight: 700;
    transition: color 0.25s ease;
}

.sidebar-links a :deep(.anticon) {
    color: var(--metallic-gold, #c5a15b);
    font-size: 12px;
    transition: transform 0.25s ease;
}

.sidebar-links a:hover {
    color: var(--metallic-gold, #c5a15b);
}

.sidebar-links a:hover :deep(.anticon) {
    transform: translateX(3px);
}

.sidebar-note {
    display: flex;
    gap: 12px;
    align-items: flex-start;
    padding: 0 6px;
}

.note-line {
    flex-shrink: 0;
    width: 3px;
    height: 36px;
    background: var(--metallic-gold, #c5a15b);
}

.sidebar-note p {
    margin: 0;
    color: #87919c;
    font-size: 11px;
    line-height: 1.8;
    font-style: italic;
}

/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 1100px) {
    .faqs-layout {
        grid-template-columns: minmax(0, 1.5fr) minmax(260px, 1fr);
        gap: 24px;
    }
}

@media (max-width: 1050px) {
    .faqs-main {
        padding: 75px 5%;
    }
}

@media (max-width: 950px) {
    .faqs-layout {
        grid-template-columns: 1fr;
    }

    .faqs-sidebar {
        position: static;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .sidebar-note {
        grid-column: 1 / -1;
    }
}

@media (max-width: 800px) {
    .faqs-hero {
        min-height: 480px;
        padding: 160px 6% 85px;
    }

    .faqs-hero-bottom {
        left: 6%;
        right: 6%;
    }

    .faqs-heading {
        display: block;
    }

    .faqs-heading > p {
        margin-top: 18px;
    }

    .faqs-stats {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 600px) {
    .faqs-hero {
        min-height: 440px;
        padding: 145px 6% 85px;
        background-position: 60% center;
    }

    .faqs-hero h1 {
        font-size: 44px;
        letter-spacing: -1.5px;
    }

    .faqs-hero-content > p {
        font-size: 13px;
    }

    .faqs-hero-bottom {
        font-size: 8px;
        letter-spacing: 1px;
    }

    .faqs-main {
        padding: 60px 5%;
    }

    .faqs-heading {
        margin-bottom: 30px;
    }

    .faqs-heading h2 {
        font-size: 31px;
    }

    .faqs-sidebar {
        grid-template-columns: 1fr;
    }

    .faq-group-header {
        padding: 18px 18px;
    }

    .faq-items {
        padding: 0 18px;
    }

    .faq-question-text {
        font-size: 13px;
    }

    .faq-answer p {
        padding-right: 0;
        font-size: 12.5px;
    }
}

@media (max-width: 380px) {
    .faqs-hero h1 {
        font-size: 37px;
    }

    .search-shortcut {
        display: none;
    }
}

/* =====================================================
   ACCESSIBILITY
===================================================== */

@media (prefers-reduced-motion: reduce) {
    .faq-question-text,
    .faq-toggle-icon,
    .faq-expand-enter-active,
    .faq-expand-leave-active,
    .sidebar-cta-primary :deep(.anticon),
    .sidebar-links a :deep(.anticon) {
        transition: none !important;
    }
}
</style>