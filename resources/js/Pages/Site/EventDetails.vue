
<script setup>
import { computed } from "vue";
import { Head, Link } from "@inertiajs/vue3";

import Header from "@/Components/Header.vue";
import AppFooter from "@/Components/AppFooter.vue";

const props = defineProps({
    event: {
        type: Object,
        required: true,
    },
});

const eventImage = computed(() => {
    return props.event.image_url || "/assets/bg-001.png";
});

const eventDescription = computed(() => {
    return props.event.content || props.event.description || "";
});

const formattedDate = computed(() => {
    if (!props.event.start_date) return "Date to be announced";

    const start = new Date(props.event.start_date + "T00:00:00");

    if (!props.event.end_date ||
        props.event.end_date === props.event.start_date) {
        return start.toLocaleDateString("en-GB", {
            day: "numeric",
            month: "long",
            year: "numeric",
        });
    }

    const end = new Date(props.event.end_date + "T00:00:00");

    return `${start.toLocaleDateString("en-GB", {
        day: "numeric",
        month: "long",
        year: "numeric",
    })} – ${end.toLocaleDateString("en-GB", {
        day: "numeric",
        month: "long",
        year: "numeric",
    })}`;
});

const formattedTime = computed(() => {
    const start = props.event.start_time;
    const end = props.event.end_time;

    if (!start && !end) return "Time to be announced";

    const formatTime = (time) => {
        if (!time) return "";

        const [hours, minutes] = time.split(":");
        const date = new Date();

        date.setHours(Number(hours), Number(minutes), 0);

        return date.toLocaleTimeString("en-GB", {
            hour: "numeric",
            minute: "2-digit",
            hour12: true,
        });
    };

    if (start && end) {
        return `${formatTime(start)} – ${formatTime(end)}`;
    }

    return formatTime(start || end);
});

const eventStatus = computed(() => {
    const today = new Date();
    today.setHours(0, 0, 0, 0);

    if (!props.event.start_date) return "Date to be announced";

    const start = new Date(props.event.start_date + "T00:00:00");
    const end = new Date(
        (props.event.end_date || props.event.start_date) + "T00:00:00"
    );

    if (today < start) return "Upcoming";
    if (today > end) return "Past";

    return "Ongoing";
});
</script>

<template>
    <Head :title="`${event.title} | Events`" />

    <Header />

    <main class="event-details-page">

        <!-- HERO -->
        <section class="event-details-hero">
            <img
                :src="eventImage"
                :alt="event.title"
                class="event-details-hero-image"
            />

            <div class="event-details-hero-overlay"></div>

            <div class="event-details-hero-content">
                <div class="event-details-container">

                    <Link href="/events" class="event-back-link">
                        ← Back to Events
                    </Link>

                    <span class="event-details-category">
                        {{ event.category || "AVIATION EVENT" }}
                    </span>

                    <h1 class="event-title">{{ event.title }}</h1>

                    <div class="event-details-status">
                        {{ eventStatus }}
                    </div>

                </div>
            </div>
        </section>

        <!-- EVENT CONTENT -->
        <section class="event-details-section">
            <div class="event-details-container">

                <div class="event-details-layout">

                    <!-- MAIN CONTENT -->
                    <article class="event-details-main">

                        <div class="event-details-heading">
                            <span>ABOUT THIS EVENT</span>
                            <h2>Event <em>Overview</em></h2>
                        </div>

                        <div
                            v-if="eventDescription"
                            class="event-full-description"
                        >
                            {{ eventDescription }}
                        </div>

                        <div v-else class="event-no-description">
                            <p>
                                More information about this event will
                                be made available soon.
                            </p>
                        </div>

                        <div
                            v-if="event.registration_url"
                            class="event-registration-banner"
                        >
                            <div>
                                <span>READY TO PARTICIPATE?</span>
                                <h3>Join This Event</h3>
                                <p>
                                    Complete your registration using
                                    the registration link.
                                </p>
                            </div>

                            <a
                                :href="event.registration_url"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                {{ event.action_label || "Register Now" }}
                                <span>→</span>
                            </a>
                        </div>

                    </article>

                    <!-- EVENT INFORMATION -->
                    <aside class="event-details-sidebar">

                        <div class="event-information-card">

                            <span class="event-information-eyebrow">
                                EVENT INFORMATION
                            </span>

                            <h3>Event Details</h3>

                            <div class="event-information-item">
                                <span>DATE</span>
                                <strong>{{ formattedDate }}</strong>
                            </div>

                            <div class="event-information-item">
                                <span>TIME</span>
                                <strong>{{ formattedTime }}</strong>
                            </div>

                            <div class="event-information-item">
                                <span>VENUE</span>
                                <strong>
                                    {{ event.venue || "To be announced" }}
                                </strong>
                            </div>

                            <div class="event-information-item">
                                <span>CATEGORY</span>
                                <strong>
                                    {{ event.category || "General" }}
                                </strong>
                            </div>

                            <div class="event-information-item">
                                <span>STATUS</span>
                                <strong>{{ eventStatus }}</strong>
                            </div>

                            <a
                                v-if="event.registration_url"
                                :href="event.registration_url"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="event-sidebar-register"
                            >
                                {{ event.action_label || "Register Now" }}
                                →
                            </a>

                        </div>
                    </aside>

                </div>

                <!-- BACK TO EVENTS -->
                <div class="event-details-bottom">
                    <Link href="/all-events">
                        ← Explore More Events
                    </Link>
                </div>

            </div>
        </section>

    </main>

    <AppFooter />
</template>

<style scoped>
.event-details-page {
    background: #f7f9fb;
    color: #183044;
}

.event-details-container {
    width: min(1180px, 90%);
    margin: 0 auto;
}

/* HERO */

.event-details-hero {
    position: relative;
    min-height: 510px;
    display: flex;
    align-items: flex-end;
    overflow: hidden;
    background: #073653;
}

.event-details-hero-image {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.event-details-hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        90deg,
        rgba(0, 30, 52, .94),
        rgba(0, 49, 79, .65),
        rgba(0, 30, 52, .18)
    );
}

.event-details-hero-content {
    position: relative;
    z-index: 2;
    width: 100%;
    padding: 70px 0;
    color: white;
}

.event-back-link {
    display: inline-block;
    color: #fff;
    text-decoration: none;
    margin-bottom: 45px;
    font-size: 14px;
    opacity: .9;
}

.event-title {
    color: #fff;
    text-decoration: none;
}

.event-details-category {
    display: block;
    color: #60c1e5;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 3px;
    margin-bottom: 16px;
}

.event-details-hero h1 {
    max-width: 850px;
    font-size: clamp(36px, 5vw, 64px);
    line-height: 1.12;
    font-weight: 800;
    margin: 0 0 24px;
}

.event-details-status {
    display: inline-block;
    padding: 9px 18px;
    border: 1px solid rgba(255,255,255,.45);
    border-radius: 30px;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* MAIN SECTION */

.event-details-section {
    padding: 85px 0;
}

.event-details-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 340px;
    gap: 65px;
    align-items: start;
}

.event-details-heading {
    margin-bottom: 30px;
}

.event-details-heading > span,
.event-information-eyebrow {
    color: #0086b8;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2px;
}

.event-details-heading h2 {
    margin: 12px 0 0;
    font-size: 38px;
    color: #15364e;
    font-weight: 800;
}

.event-details-heading h2 em {
    color: #0088bd;
    font-style: normal;
}

.event-full-description {
    color: #566b7b;
    font-size: 16px;
    line-height: 1.95;
    white-space: pre-line;
}

.event-no-description {
    padding: 25px;
    background: white;
    border-left: 3px solid #60c1e5;
    color: #687b89;
}

.event-registration-banner {
    margin-top: 45px;
    padding: 30px;
    background: #eaf5fb;
    border-left: 4px solid #0088bd;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 25px;
}

.event-registration-banner span {
    color: #0088bd;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 2px;
}

.event-registration-banner h3 {
    margin: 8px 0;
    color: #15364e;
    font-size: 25px;
}

.event-registration-banner p {
    margin: 0;
    color: #627887;
    font-size: 14px;
}

.event-registration-banner a,
.event-sidebar-register {
    display: inline-block;
    background: #005a9c;
    color: white;
    text-decoration: none;
    padding: 15px 22px;
    font-size: 13px;
    font-weight: 700;
    white-space: nowrap;
    transition: .25s ease;
}

.event-registration-banner a:hover,
.event-sidebar-register:hover {
    background: #0088bd;
}

/* SIDEBAR */

.event-information-card {
    background: white;
    padding: 30px;
    box-shadow: 0 12px 40px rgba(20, 52, 75, .07);
}

.event-information-card h3 {
    font-size: 25px;
    margin: 12px 0 25px;
    color: #15364e;
}

.event-information-item {
    padding: 17px 0;
    border-top: 1px solid #e8edf1;
}

.event-information-item span {
    display: block;
    margin-bottom: 7px;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.5px;
    color: #8294a1;
}

.event-information-item strong {
    display: block;
    color: #25465c;
    font-size: 14px;
    line-height: 1.6;
}

.event-sidebar-register {
    display: block;
    margin-top: 20px;
    text-align: center;
}

.event-sidebar-note {
    margin-top: 25px;
    padding: 28px;
    background: #073653;
    color: white;
}

.event-sidebar-note > span {
    color: #60c1e5;
    font-size: 10px;
    letter-spacing: 2px;
    font-weight: 800;
}

.event-sidebar-note h3 {
    font-size: 23px;
    margin: 12px 0;
}

.event-sidebar-note p {
    color: #c3d5e1;
    font-size: 13px;
    line-height: 1.8;
}

/* BOTTOM */

.event-details-bottom {
    border-top: 1px solid #e2e9ee;
    margin-top: 75px;
    padding-top: 30px;
}

.event-details-bottom a {
    color: #005a9c;
    font-weight: 800;
    text-decoration: none;
    font-size: 14px;
}

@media (max-width: 850px) {
    .event-details-layout {
        grid-template-columns: 1fr;
        gap: 40px;
    }

    .event-details-hero {
        min-height: 430px;
    }
}

@media (max-width: 600px) {
    .event-details-hero-content {
        padding: 50px 0;
    }

    .event-details-hero h1 {
        font-size: 37px;
    }

    .event-details-section {
        padding: 55px 0;
    }

    .event-registration-banner {
        align-items: flex-start;
        flex-direction: column;
    }

    .event-registration-banner a {
        width: 100%;
        text-align: center;
    }

    .event-information-card {
        padding: 23px;
    }
}
</style>
