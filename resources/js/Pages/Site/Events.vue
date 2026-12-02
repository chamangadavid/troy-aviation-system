<!-- resources\js\Pages\Site\Events.vue -->

<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from "vue";
import { Head, Link } from "@inertiajs/vue3";
import axios from "axios";

import Header from "@/Components/Header.vue";
import AppFooter from "@/Components/AppFooter.vue";

const activeFilter = ref("all");
const currentPage = ref(0);
const itemsPerPage = ref(6);

const events = ref([]);
const loading = ref(true);
const loadError = ref("");

const filters = [
    { label: "All Events", value: "all" },
    { label: "Upcoming", value: "upcoming" },
    { label: "Ongoing", value: "ongoing" },
    { label: "Past Events", value: "past" },
];

// Convert Laravel's event response into the property names
// already used by the existing public page template.
const mapEvent = (event) => ({
    id: event.id,
    title: event.title,
    slug: event.slug, // IMPORTANT: preserve database slug
    category: event.category || "General",
    description: event.description || "",
    image: event.image_url || "/assets/bg-001.png",

    startDate: event.start_date,
    endDate: event.end_date || event.start_date,

    dateLabel: event.date_label || formatEventDate(
        event.start_date,
        event.end_date
    ),

    time: event.time_label || formatEventTime(
        event.start_time,
        event.end_time
    ),

    venue: event.venue || "Venue to be announced",
    registrationUrl: event.registration_url || "#",
    actionLabel: event.action_label || "View Event",
    featured: Boolean(event.featured),
});

const formatEventDate = (startDate, endDate) => {
    if (!startDate) return "Date to be announced";

    const start = new Date(`${startDate}T00:00:00`);
    const end = new Date(`${endDate || startDate}T00:00:00`);

    const options = {
        day: "numeric",
        month: "long",
        year: "numeric",
    };

    if (startDate === endDate || !endDate) {
        return start.toLocaleDateString("en-GB", options);
    }

    if (
        start.getMonth() === end.getMonth() &&
        start.getFullYear() === end.getFullYear()
    ) {
        return `${start.getDate()} – ${end.toLocaleDateString("en-GB", {
            day: "numeric",
            month: "long",
            year: "numeric",
        })}`;
    }

    return `${start.toLocaleDateString("en-GB", options)} – ${end.toLocaleDateString("en-GB", options)}`;
};

const formatEventTime = (startTime, endTime) => {
    if (!startTime) return "Time to be announced";

    const formatTime = (value) => {
        if (!value) return "";

        const [hours, minutes] = value.split(":");
        const date = new Date();
        date.setHours(Number(hours), Number(minutes), 0, 0);

        return date.toLocaleTimeString("en-US", {
            hour: "2-digit",
            minute: "2-digit",
            hour12: true,
        });
    };

    const start = formatTime(startTime);
    const end = formatTime(endTime);

    return end ? `${start} – ${end}` : start;
};

const fetchEvents = async () => {
    loading.value = true;
    loadError.value = "";

    try {
        const response = await axios.get("/api/public/events");

        if (response.data.success) {
            events.value = (response.data.events || []).map(mapEvent);
        } else {
            events.value = [];
            loadError.value = "Unable to retrieve events at this time.";
        }
    } catch (error) {
        console.error("Error loading public events:", error);

        events.value = [];
        loadError.value =
            error.response?.data?.message ||
            "We could not load events. Please try again later.";
    } finally {
        loading.value = false;
    }
};

const today = () => {
    const date = new Date();
    date.setHours(0, 0, 0, 0);
    return date;
};

const getEventStatus = (event) => {
    if (!event.startDate) return "upcoming";

    const now = today();
    const start = new Date(`${event.startDate}T00:00:00`);
    const end = new Date(`${event.endDate || event.startDate}T23:59:59`);

    if (now < start) return "upcoming";
    if (now > end) return "past";

    return "ongoing";
};

const sortedEvents = computed(() => {
    return events.value
        .map((event) => ({
            ...event,
            currentStatus: getEventStatus(event),
        }))
        .sort((a, b) => {
            if (a.currentStatus === "ongoing" && b.currentStatus !== "ongoing") {
                return -1;
            }

            if (b.currentStatus === "ongoing" && a.currentStatus !== "ongoing") {
                return 1;
            }

            if (
                a.currentStatus === "upcoming" &&
                b.currentStatus === "upcoming"
            ) {
                return new Date(a.startDate) - new Date(b.startDate);
            }

            if (
                a.currentStatus === "past" &&
                b.currentStatus === "past"
            ) {
                return new Date(b.startDate) - new Date(a.startDate);
            }

            return a.currentStatus === "upcoming" ? -1 : 1;
        });
});

const eventCounts = computed(() => ({
    all: sortedEvents.value.length,

    upcoming: sortedEvents.value.filter(
        (event) => event.currentStatus === "upcoming"
    ).length,

    ongoing: sortedEvents.value.filter(
        (event) => event.currentStatus === "ongoing"
    ).length,

    past: sortedEvents.value.filter(
        (event) => event.currentStatus === "past"
    ).length,
}));

const filteredEvents = computed(() => {
    if (activeFilter.value === "all") {
        return sortedEvents.value;
    }

    return sortedEvents.value.filter(
        (event) => event.currentStatus === activeFilter.value
    );
});

const totalPages = computed(() =>
    Math.ceil(filteredEvents.value.length / itemsPerPage.value)
);

const paginatedEvents = computed(() => {
    const start = currentPage.value * itemsPerPage.value;

    return filteredEvents.value.slice(
        start,
        start + itemsPerPage.value
    );
});

const changeFilter = (filter) => {
    activeFilter.value = filter;
    currentPage.value = 0;
};

const changePage = (page) => {
    if (page < 0 || page >= totalPages.value) return;

    currentPage.value = page;

    document.querySelector("#events-list")?.scrollIntoView({
        behavior: "smooth",
        block: "start",
    });
};

const formatDate = (date) => {
    if (!date) return "";

    return new Date(`${date}T00:00:00`).toLocaleDateString("en-GB", {
        day: "2-digit",
        month: "short",
        year: "numeric",
    });
};

const featuredEvent = computed(() => {
    return (
        sortedEvents.value.find(
            (event) => event.featured && event.currentStatus !== "past"
        ) ||
        sortedEvents.value.find(
            (event) => event.currentStatus === "upcoming"
        )
    );
});

let clockInterval;

onMounted(() => {
    fetchEvents();

    // Refresh date-based event statuses periodically.
    clockInterval = window.setInterval(() => {
        events.value = [...events.value];
    }, 60000);
});

onBeforeUnmount(() => {
    if (clockInterval) {
        window.clearInterval(clockInterval);
    }
});
</script>

<template>

    <Head title="Events | Troy Aviation" />

    <Header />

    <main class="ta-events-page">

        <!-- HERO SECTION -->
        <section class="ta-events-hero">
            <div class="ta-events-hero-bg"></div>
            <div class="ta-events-hero-overlay"></div>

            <div class="ta-events-hero-content">
                <div class="ta-events-eyebrow">
                    <span></span>
                    TROY AVIATION
                    <span></span>
                </div>

                <h1>
                    Events & <em>Engagements</em>
                </h1>

                <p>
                    Discover upcoming events, industry engagements, workshops
                    and activities shaping the future of aviation.
                </p>

                <div class="ta-events-hero-actions">
                    <a href="#events-list" class="ta-btn-gold">
                        Explore Events
                        <span>→</span>
                    </a>

                    <a href="#featured-event" class="ta-btn-outline">
                        Featured Event
                    </a>
                </div>
            </div>

            <div class="ta-events-hero-caption">
                <span></span>
                CONNECTING PEOPLE. ADVANCING AVIATION.
            </div>

            <div class="ta-events-hero-scroll">
                <span>SCROLL TO EXPLORE</span>
                <div></div>
            </div>
        </section>

        <!-- EVENT COUNTS -->
        <section class="ta-events-statistics">
            <div class="ta-events-container ta-events-stat-grid">
                <div class="ta-events-stat">
                    <span class="ta-stat-number">{{ eventCounts.all }}</span>
                    <span class="ta-stat-label">Total Events</span>
                </div>

                <div class="ta-events-stat">
                    <span class="ta-stat-number">{{ eventCounts.upcoming }}</span>
                    <span class="ta-stat-label">Upcoming Events</span>
                </div>

                <div class="ta-events-stat">
                    <span class="ta-stat-number">{{ eventCounts.ongoing }}</span>
                    <span class="ta-stat-label">Ongoing Events</span>
                </div>

                <div class="ta-events-stat">
                    <span class="ta-stat-number">{{ eventCounts.past }}</span>
                    <span class="ta-stat-label">Past Events</span>
                </div>
            </div>
        </section>

        <!-- ALL EVENTS -->
        <section id="events-list" class="ta-events-list-section">
            <div class="ta-events-container">

                <div class="ta-section-heading">
                    <div>
                        <span class="ta-section-eyebrow">STAY INFORMED</span>
                        <h2>Explore Our <em>Events</em></h2>
                        <p class="ta-section-subtitle">
                            Find an event, plan your participation and stay
                            connected with the aviation community.
                        </p>
                    </div>

                    <span class="ta-section-index">02 / EVENT CALENDAR</span>
                </div>

                <!-- FILTERS -->
                <div class="ta-events-toolbar">
                    <div class="ta-events-filters">
                        <button v-for="filter in filters" :key="filter.value" type="button"
                            :class="{ active: activeFilter === filter.value }" @click="changeFilter(filter.value)">
                            {{ filter.label }}
                            <span>{{ eventCounts[filter.value] }}</span>
                        </button>
                    </div>

                    <div class="ta-events-result-count">
                        SHOWING
                        <strong>{{ filteredEvents.length }}</strong>
                        EVENTS
                    </div>
                </div>

                <!-- EVENT CARDS -->
                <div v-if="paginatedEvents.length" class="ta-events-grid">
                    <article v-for="(event, index) in paginatedEvents" :key="event.id" class="ta-event-card">
                        <div class="ta-event-image">
                            <img :src="event.image" :alt="event.title" />

                            <span class="ta-event-status" :class="event.currentStatus">
                                <span></span>
                                {{ event.currentStatus }}
                            </span>

                            <span class="ta-event-card-number">
                                {{ String(currentPage * itemsPerPage + index + 1).padStart(2, "0") }}
                            </span>
                        </div>

                        <div class="ta-event-card-content">
                            <div class="ta-event-card-category">
                                {{ event.category }}
                            </div>

                            <h3>{{ event.title }}</h3>

                            <p class="ta-event-description">
                                {{ event.description }}
                            </p>

                            <div class="ta-event-card-meta">
                                <div>
                                    <span>DATE</span>
                                    <strong>{{ event.dateLabel }}</strong>
                                </div>

                                <div>
                                    <span>VENUE</span>
                                    <strong>{{ event.venue }}</strong>
                                </div>
                            </div>

                            <div class="ta-event-card-footer">
                                <span class="ta-event-time">
                                    ◷ {{ event.time }}
                                </span>


                                <Link :href="`/events/${event.slug}`" class="ta-event-details-link">
                                    View Event
                                    <span>→</span>
                                </Link>

                            </div>

                        </div>
                    </article>
                </div>

                <!-- EMPTY STATE -->
                <div v-else class="ta-events-empty">
                    <div class="ta-empty-icon">▦</div>
                    <h3>No Events Found</h3>
                    <p>
                        There are currently no events in this category.
                        Please check back later for updates.
                    </p>
                    <button type="button" @click="changeFilter('all')">
                        View All Events
                    </button>
                </div>

                <!-- PAGINATION -->
                <div v-if="totalPages > 1" class="ta-events-pagination">
                    <button type="button" :disabled="currentPage === 0" @click="changePage(currentPage - 1)">
                        ← Previous
                    </button>

                    <div class="ta-pagination-pages">
                        <button v-for="page in totalPages" :key="page" type="button"
                            :class="{ active: currentPage === page - 1 }" @click="changePage(page - 1)">
                            {{ page }}
                        </button>
                    </div>

                    <button type="button" :disabled="currentPage >= totalPages - 1"
                        @click="changePage(currentPage + 1)">
                        Next →
                    </button>
                </div>
            </div>
        </section>

    </main>

    <AppFooter />
</template>

<style scoped>
/* =====================================================
   GLOBAL PAGE
===================================================== */

.ta-events-page {
    --ta-navy: #071b35;
    --ta-navy-light: #102c4c;
    --ta-gold: #c7a45b;
    --ta-gold-light: #e1c783;
    --ta-white: #ffffff;
    --ta-grey: #707985;
    --ta-light: #f5f6f8;

    width: 100%;
    overflow: hidden;
    background: #fff;
    color: var(--ta-navy);
    font-family: var(--font-primary, Arial, sans-serif);
}

.ta-events-container {
    width: 100%;
    max-width: 1250px;
    padding: 0 35px;
    margin: 0 auto;
}

.ta-events-page a {
    text-decoration: none;
}

/* =====================================================
   HERO
===================================================== */

.ta-events-hero {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 620px;
    height: 75vh;
    max-height: 780px;
    padding: 160px 24px 100px;
    overflow: hidden;
    background: var(--ta-navy);
    color: white;
    text-align: center;
}

.ta-events-hero-bg {
    position: absolute;
    inset: 0;
    background:
        url("/assets/bg-00.png") center 45% / cover no-repeat;
    transform: scale(1.02);
    animation: taHeroZoom 18s ease-in-out infinite alternate;
}

@keyframes taHeroZoom {
    from {
        transform: scale(1.02);
    }

    to {
        transform: scale(1.12);
    }
}

.ta-events-hero-overlay {
    position: absolute;
    inset: 0;
    background:
        linear-gradient(90deg, rgba(4, 17, 34, .88), rgba(4, 17, 34, .52)),
        linear-gradient(0deg, rgba(4, 17, 34, .55), transparent 55%);
}

.ta-events-hero-content {
    position: relative;
    z-index: 2;
    width: 100%;
    max-width: 900px;
    margin: 0 auto;
}

.ta-events-eyebrow {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 13px;
    margin-bottom: 25px;
    color: var(--ta-gold-light);
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 4px;
}

.ta-events-eyebrow span {
    width: 35px;
    height: 1px;
    background: var(--ta-gold);
}

.ta-events-hero h1 {
    margin: 0;
    color: white;
    font-family: Georgia, "Times New Roman", serif;
    font-size: clamp(45px, 6.5vw, 82px);
    font-weight: 400;
    line-height: 1.1;
    letter-spacing: -2px;
}

.ta-events-hero h1 em {
    color: var(--ta-gold-light);
    font-weight: 400;
}

.ta-events-hero-content>p {
    max-width: 650px;
    margin: 25px auto 35px;
    color: rgba(255, 255, 255, .83);
    font-size: 15px;
    line-height: 1.9;
}

.ta-events-hero-actions {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 15px;
}

.ta-btn-gold,
.ta-btn-outline {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 25px;
    min-height: 49px;
    padding: 0 23px;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: .8px;
    text-transform: uppercase;
    transition: all .3s ease;
}

.ta-btn-gold {
    border: 1px solid var(--ta-gold);
    background: var(--ta-gold);
    color: var(--ta-navy);
}

.ta-btn-gold:hover {
    border-color: var(--ta-gold-light);
    background: var(--ta-gold-light);
    color: var(--ta-navy);
    transform: translateY(-3px);
}

.ta-btn-outline {
    border: 1px solid rgba(255, 255, 255, .55);
    color: white;
}

.ta-btn-outline:hover {
    border-color: var(--ta-gold);
    color: var(--ta-gold-light);
    transform: translateY(-3px);
}

.ta-events-hero-caption {
    position: absolute;
    z-index: 2;
    bottom: 37px;
    left: 6%;
    display: flex;
    align-items: center;
    gap: 12px;
    color: rgba(255, 255, 255, .65);
    font-size: 9px;
    letter-spacing: 2px;
}

.ta-events-hero-caption span {
    width: 28px;
    height: 1px;
    background: var(--ta-gold);
}

.ta-events-hero-scroll {
    position: absolute;
    right: 6%;
    bottom: 30px;
    display: flex;
    align-items: center;
    gap: 13px;
    color: rgba(255, 255, 255, .65);
    font-size: 9px;
    letter-spacing: 2px;
}

.ta-events-hero-scroll div {
    width: 35px;
    height: 1px;
    background: var(--ta-gold);
}

/* =====================================================
   INTRODUCTION
===================================================== */

.ta-events-intro {
    padding: 105px 0 90px;
    background: white;
}

.ta-events-intro-label {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 35px;
    color: var(--ta-gold);
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 2.5px;
}

.ta-events-intro-label div {
    width: 55px;
    height: 1px;
    background: var(--ta-gold);
}

.ta-events-intro-content {
    display: grid;
    grid-template-columns: 1.1fr .9fr;
    gap: 80px;
    align-items: center;
}

.ta-events-intro h2,
.ta-section-heading h2 {
    margin: 0;
    color: var(--ta-navy);
    font-family: Georgia, "Times New Roman", serif;
    font-size: clamp(36px, 4.5vw, 54px);
    font-weight: 400;
    line-height: 1.2;
}

.ta-events-intro h2 em,
.ta-section-heading h2 em {
    color: var(--ta-gold);
    font-weight: 400;
}

.ta-events-intro-description p {
    margin: 0 0 25px;
    color: var(--ta-grey);
    font-size: 14px;
    line-height: 2;
}

.ta-events-intro-description a {
    display: inline-flex;
    align-items: center;
    gap: 18px;
    padding-bottom: 8px;
    border-bottom: 1px solid var(--ta-gold);
    color: var(--ta-navy);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .5px;
    text-transform: uppercase;
    transition: color .3s ease;
}

.ta-events-intro-description a:hover {
    color: var(--ta-gold);
}

/* =====================================================
   STATISTICS
===================================================== */

.ta-events-statistics {
    padding: 35px 0;
    background: var(--ta-navy);
}

.ta-events-stat-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
}

.ta-events-stat {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    padding: 10px 15px;
    border-right: 1px solid rgba(255, 255, 255, .16);
    text-align: center;
}

.ta-events-stat:last-child {
    border-right: none;
}

.ta-stat-number {
    color: var(--ta-gold-light);
    font-family: Georgia, "Times New Roman", serif;
    font-size: 38px;
}

.ta-stat-label {
    color: rgba(255, 255, 255, .72);
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 1.3px;
    text-transform: uppercase;
}

/* =====================================================
   SECTION HEADINGS
===================================================== */

.ta-featured-event-section,
.ta-events-list-section {
    padding: 100px 0;
}

.ta-featured-event-section {
    background: #f7f8fa;
}

.ta-section-heading {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 25px;
    margin-bottom: 45px;
}

.ta-section-eyebrow {
    display: block;
    margin-bottom: 15px;
    color: var(--ta-gold);
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 2.5px;
}

.ta-section-heading h2 {
    font-size: clamp(34px, 4vw, 47px);
}

.ta-section-index {
    padding-bottom: 8px;
    color: #9ba1a9;
    font-size: 9px;
    font-weight: 600;
    letter-spacing: 2px;
    white-space: nowrap;
}

.ta-section-subtitle {
    max-width: 600px;
    margin: 15px 0 0;
    color: var(--ta-grey);
    font-size: 13px;
    line-height: 1.8;
}

/* =====================================================
   FEATURED EVENT
===================================================== */

.ta-featured-event {
    display: grid;
    grid-template-columns: 1.1fr .9fr;
    min-height: 440px;
    background: white;
    box-shadow: 0 12px 40px rgba(7, 27, 53, .07);
}

.ta-featured-image {
    position: relative;
    min-height: 440px;
    overflow: hidden;
    background: var(--ta-navy);
}

.ta-featured-image img {
    width: 100%;
    height: 100%;
    min-height: 440px;
    object-fit: cover;
    transition: transform .8s ease;
}

.ta-featured-event:hover .ta-featured-image img {
    transform: scale(1.06);
}

.ta-featured-image-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(0deg, rgba(4, 17, 34, .55), transparent 60%);
}

.ta-featured-tag {
    position: absolute;
    top: 25px;
    left: 25px;
    padding: 10px 14px;
    background: var(--ta-gold);
    color: var(--ta-navy);
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 1.5px;
}

.ta-featured-details {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    justify-content: center;
    padding: 45px;
}

.ta-event-category {
    margin-bottom: 15px;
    color: var(--ta-gold);
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
}

.ta-featured-details h3 {
    margin: 0 0 17px;
    color: var(--ta-navy);
    font-family: Georgia, "Times New Roman", serif;
    font-size: 34px;
    font-weight: 400;
    line-height: 1.25;
}

.ta-featured-details>p {
    margin: 0 0 25px;
    color: var(--ta-grey);
    font-size: 13px;
    line-height: 1.9;
}

.ta-event-meta {
    display: flex;
    flex-direction: column;
    gap: 13px;
    width: 100%;
    margin-bottom: 30px;
}

.ta-event-meta>div {
    display: flex;
    align-items: center;
    gap: 13px;
    color: #586372;
    font-size: 11px;
}

.ta-meta-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 28px;
    height: 28px;
    border: 1px solid rgba(199, 164, 91, .5);
    color: var(--ta-gold);
    font-size: 15px;
}

/* =====================================================
   EVENT FILTER TOOLBAR
===================================================== */

.ta-events-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 35px;
    padding-bottom: 18px;
    border-bottom: 1px solid #e9ebef;
}

.ta-events-filters {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
}

.ta-events-filters button {
    display: flex;
    align-items: center;
    gap: 10px;
    min-height: 40px;
    padding: 0 15px;
    border: 1px solid transparent;
    background: transparent;
    color: #737d89;
    font-family: inherit;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    transition: all .25s ease;
}

.ta-events-filters button span {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 21px;
    height: 21px;
    padding: 0 5px;
    border-radius: 50px;
    background: #eef0f3;
    color: #737d89;
    font-size: 9px;
}

.ta-events-filters button:hover,
.ta-events-filters button.active {
    border-color: var(--ta-gold);
    background: var(--ta-navy);
    color: white;
}

.ta-events-filters button.active span {
    background: var(--ta-gold);
    color: var(--ta-navy);
}

.ta-events-result-count {
    color: #9299a3;
    font-size: 9px;
    letter-spacing: 1.5px;
    white-space: nowrap;
}

.ta-events-result-count strong {
    color: var(--ta-navy);
}

/* =====================================================
   EVENT CARDS
===================================================== */

.ta-events-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 30px 24px;
}

.ta-event-card {
    min-width: 0;
    overflow: hidden;
    border: 1px solid #eceef1;
    background: white;
    transition: transform .35s ease, box-shadow .35s ease;
}

.ta-event-card:hover {
    transform: translateY(-7px);
    box-shadow: 0 18px 40px rgba(7, 27, 53, .10);
}

.ta-event-image {
    position: relative;
    height: 230px;
    overflow: hidden;
    background: #e9edf1;
}

.ta-event-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .7s ease;
}

.ta-event-card:hover .ta-event-image img {
    transform: scale(1.08);
}

.ta-event-status {
    position: absolute;
    top: 16px;
    left: 16px;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 11px;
    background: rgba(7, 27, 53, .9);
    color: white;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.ta-event-status span {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #aab3bf;
}

.ta-event-status.upcoming span {
    background: var(--ta-gold-light);
}

.ta-event-status.ongoing span {
    background: #48c58a;
    box-shadow: 0 0 0 4px rgba(72, 197, 138, .15);
}

.ta-event-status.past span {
    background: #aab3bf;
}

.ta-event-card-number {
    position: absolute;
    right: 15px;
    bottom: 12px;
    color: rgba(255, 255, 255, .85);
    font-family: Georgia, "Times New Roman", serif;
    font-size: 30px;
}

.ta-event-card-content {
    padding: 24px 23px 20px;
}

.ta-event-card-category {
    margin-bottom: 12px;
    color: var(--ta-gold);
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 1.7px;
    text-transform: uppercase;
}

.ta-event-card-content h3 {
    min-height: 57px;
    margin: 0 0 12px;
    color: var(--ta-navy);
    font-family: Georgia, "Times New Roman", serif;
    font-size: 21px;
    font-weight: 400;
    line-height: 1.35;
}

.ta-event-description {
    display: -webkit-box;
    min-height: 65px;
    margin: 0 0 20px;
    overflow: hidden;
    color: var(--ta-grey);
    font-size: 11px;
    line-height: 1.8;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
}

.ta-event-card-meta {
    display: flex;
    flex-direction: column;
    gap: 12px;
    padding: 17px 0;
    border-top: 1px solid #edf0f2;
    border-bottom: 1px solid #edf0f2;
}

.ta-event-card-meta div {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.ta-event-card-meta span {
    color: #9ba2ac;
    font-size: 8px;
    font-weight: 700;
    letter-spacing: 1.5px;
}

.ta-event-card-meta strong {
    color: #4e5968;
    font-size: 10px;
    font-weight: 500;
}

.ta-event-card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    padding-top: 17px;
}

.ta-event-time {
    color: #89919c;
    font-size: 9px;
}

.ta-event-card-footer a {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--ta-navy);
    font-size: 9px;
    font-weight: 700;
    letter-spacing: .5px;
    text-transform: uppercase;
    white-space: nowrap;
    transition: color .25s ease;
}

.ta-event-card-footer a:hover {
    color: var(--ta-gold);
}

.ta-event-card-footer a.ta-past-link {
    color: #818b98;
}

/* =====================================================
   EMPTY STATE
===================================================== */

.ta-events-empty {
    padding: 80px 20px;
    background: #f7f8fa;
    text-align: center;
}

.ta-empty-icon {
    margin-bottom: 15px;
    color: var(--ta-gold);
    font-size: 40px;
}

.ta-events-empty h3 {
    margin: 0 0 10px;
    color: var(--ta-navy);
    font-family: Georgia, "Times New Roman", serif;
    font-size: 27px;
    font-weight: 400;
}

.ta-events-empty p {
    max-width: 430px;
    margin: 0 auto 20px;
    color: var(--ta-grey);
    font-size: 12px;
    line-height: 1.8;
}

.ta-events-empty button {
    padding: 12px 20px;
    border: 1px solid var(--ta-gold);
    background: var(--ta-navy);
    color: white;
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 1px;
    text-transform: uppercase;
    cursor: pointer;
}

/* =====================================================
   PAGINATION
===================================================== */

.ta-events-pagination {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-top: 45px;
    padding-top: 22px;
    border-top: 1px solid #e9ebef;
}

.ta-events-pagination>button {
    padding: 10px 15px;
    border: 1px solid #e1e4e8;
    background: white;
    color: var(--ta-navy);
    font-family: inherit;
    font-size: 10px;
    cursor: pointer;
    transition: all .25s ease;
}

.ta-events-pagination>button:hover:not(:disabled) {
    border-color: var(--ta-gold);
    background: var(--ta-navy);
    color: white;
}

.ta-events-pagination>button:disabled {
    opacity: .4;
    cursor: not-allowed;
}

.ta-pagination-pages {
    display: flex;
    gap: 7px;
}

.ta-pagination-pages button {
    width: 34px;
    height: 34px;
    border: 1px solid #e1e4e8;
    background: white;
    color: var(--ta-navy);
    font-family: inherit;
    font-size: 11px;
    cursor: pointer;
}

.ta-pagination-pages button.active,
.ta-pagination-pages button:hover {
    border-color: var(--ta-gold);
    background: var(--ta-gold);
    color: var(--ta-navy);
}

/* =====================================================
   EDITORIAL BANNER
===================================================== */

.ta-events-banner {
    position: relative;
    display: flex;
    align-items: center;
    min-height: 440px;
    padding: 85px 0;
    overflow: hidden;
    background: var(--ta-navy);
}

.ta-events-banner-image {
    position: absolute;
    inset: 0;
    background: url("/assets/bg-002.png") center / cover no-repeat;
}

.ta-events-banner-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(90deg, rgba(4, 17, 34, .96), rgba(4, 17, 34, .68));
}

.ta-events-banner-content {
    position: relative;
    z-index: 2;
}

.ta-events-banner h2 {
    max-width: 650px;
    margin: 0 0 20px;
    color: white;
    font-family: Georgia, "Times New Roman", serif;
    font-size: clamp(36px, 5vw, 58px);
    font-weight: 400;
    line-height: 1.2;
}

.ta-events-banner h2 em {
    color: var(--ta-gold-light);
    font-weight: 400;
}

.ta-events-banner p {
    max-width: 570px;
    margin: 0 0 30px;
    color: rgba(255, 255, 255, .75);
    font-size: 13px;
    line-height: 1.9;
}

/* =====================================================
   RESPONSIVE DESIGN
===================================================== */

@media (max-width: 1100px) {
    .ta-events-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .ta-events-intro-content {
        gap: 45px;
    }

    .ta-featured-details {
        padding: 32px;
    }
}

@media (max-width: 950px) {
    .ta-events-hero {
        min-height: 550px;
    }

    .ta-events-intro,
    .ta-featured-event-section,
    .ta-events-list-section {
        padding-top: 75px;
        padding-bottom: 75px;
    }

    .ta-featured-event {
        grid-template-columns: 1fr 1fr;
    }

    .ta-featured-details h3 {
        font-size: 28px;
    }

    .ta-events-toolbar {
        align-items: flex-start;
        flex-direction: column;
    }
}

@media (max-width: 700px) {
    .ta-events-container {
        padding: 0 22px;
    }

    .ta-events-hero {
        min-height: 520px;
        height: 65vh;
        padding: 145px 20px 90px;
    }

    .ta-events-hero h1 {
        font-size: clamp(40px, 10vw, 58px);
        letter-spacing: -1px;
    }

    .ta-events-hero-content>p {
        font-size: 13px;
    }

    .ta-events-hero-caption {
        left: 22px;
        bottom: 25px;
        font-size: 8px;
    }

    .ta-events-hero-scroll {
        display: none;
    }

    .ta-events-intro-content {
        grid-template-columns: 1fr;
        gap: 25px;
    }

    .ta-events-intro {
        padding: 70px 0;
    }

    .ta-events-stat-grid {
        grid-template-columns: repeat(2, 1fr);
        row-gap: 25px;
    }

    .ta-events-stat:nth-child(2) {
        border-right: none;
    }

    .ta-stat-number {
        font-size: 32px;
    }

    .ta-section-heading {
        align-items: flex-start;
        flex-direction: column;
        gap: 15px;
    }

    .ta-featured-event {
        grid-template-columns: 1fr;
    }

    .ta-featured-image,
    .ta-featured-image img {
        min-height: 260px;
        height: 260px;
    }

    .ta-featured-details {
        padding: 28px 23px;
    }

    .ta-featured-details h3 {
        font-size: 27px;
    }

    .ta-events-filters {
        width: 100%;
        gap: 5px;
    }

    .ta-events-filters button {
        min-height: 36px;
        padding: 0 9px;
        font-size: 9px;
    }

    .ta-events-grid {
        grid-template-columns: 1fr;
        gap: 22px;
    }

    .ta-event-image {
        height: 235px;
    }

    .ta-event-card-content h3 {
        min-height: unset;
    }

    .ta-event-description {
        min-height: unset;
    }

    .ta-events-pagination {
        flex-wrap: wrap;
    }

    .ta-events-pagination>button {
        font-size: 9px;
    }

    .ta-events-banner {
        min-height: 400px;
        padding: 65px 0;
    }
}

@media (max-width: 420px) {
    .ta-events-container {
        padding: 0 17px;
    }

    .ta-events-hero-actions {
        flex-direction: column;
        align-items: center;
    }

    .ta-events-hero-actions a {
        width: 100%;
        max-width: 240px;
    }

    .ta-events-stat {
        padding: 8px;
    }

    .ta-stat-label {
        font-size: 8px;
    }

    .ta-events-filters button {
        gap: 5px;
        padding: 0 7px;
        font-size: 8px;
    }

    .ta-event-card-footer {
        align-items: flex-start;
        flex-direction: column;
    }

    .ta-pagination-pages {
        gap: 4px;
    }
}

@media (prefers-reduced-motion: reduce) {

    .ta-events-page *,
    .ta-events-page *::before,
    .ta-events-page *::after {
        scroll-behavior: auto !important;
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .01ms !important;
    }
}
</style>
