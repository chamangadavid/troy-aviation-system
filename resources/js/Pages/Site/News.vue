<!-- resources\js\Pages\Site\News.vue -->
<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from "vue";
import { Head, Link } from "@inertiajs/vue3";
import axios from "axios";

import Header from "@/Components/Header.vue";
import AppFooter from "@/Components/AppFooter.vue";

/*
|--------------------------------------------------------------------------
| NEWS DATA
|--------------------------------------------------------------------------
*/

const news = ref([]);

const loading = ref(true);
const fetchError = ref(false);

const currentIndex = ref(0);
const visibleCount = ref(3);
const isPaused = ref(false);

let timer = null;

/*
|--------------------------------------------------------------------------
| FETCH PUBLISHED NEWS
|--------------------------------------------------------------------------
*/

const fetchNews = async () => {
    loading.value = true;
    fetchError.value = false;

    try {
        const response = await axios.get("/api/public/news");

        if (response.data.success) {
            news.value = response.data.data || [];
        } else {
            news.value = [];
        }

        currentIndex.value = 0;

    } catch (error) {
        console.error("Unable to fetch public news:", error);

        fetchError.value = true;
        news.value = [];

    } finally {
        loading.value = false;
        startAutoplay();
    }
};

/*
|--------------------------------------------------------------------------
| FORMAT PUBLICATION DATE
|--------------------------------------------------------------------------
*/

const formatDate = (date) => {
    if (!date) return "Latest Update";

    return new Date(date).toLocaleDateString("en-GB", {
        day: "2-digit",
        month: "long",
        year: "numeric",
    });
};

/*
|--------------------------------------------------------------------------
| SLIDER COMPUTED VALUES
|--------------------------------------------------------------------------
*/

const maxIndex = computed(() =>
    Math.max(0, news.value.length - visibleCount.value)
);

const progressItems = computed(() =>
    Array.from(
        { length: maxIndex.value + 1 },
        (_, index) => index
    )
);

/*
|--------------------------------------------------------------------------
| RESPONSIVE SLIDER
|--------------------------------------------------------------------------
*/

const updateVisibleCount = () => {
    if (window.innerWidth <= 600) {
        visibleCount.value = 1;
    } else if (window.innerWidth <= 950) {
        visibleCount.value = 2;
    } else {
        visibleCount.value = 3;
    }

    currentIndex.value = Math.min(
        currentIndex.value,
        maxIndex.value
    );

    startAutoplay();
};

/*
|--------------------------------------------------------------------------
| SLIDER NAVIGATION
|--------------------------------------------------------------------------
*/

const next = () => {
    if (news.value.length <= visibleCount.value) return;

    currentIndex.value =
        currentIndex.value >= maxIndex.value
            ? 0
            : currentIndex.value + 1;
};

const previous = () => {
    if (news.value.length <= visibleCount.value) return;

    currentIndex.value =
        currentIndex.value <= 0
            ? maxIndex.value
            : currentIndex.value - 1;
};

const goTo = (index) => {
    currentIndex.value = index;
};

/*
|--------------------------------------------------------------------------
| AUTOPLAY
|--------------------------------------------------------------------------
*/

const stopAutoplay = () => {
    if (timer) {
        clearInterval(timer);
        timer = null;
    }
};

const startAutoplay = () => {
    stopAutoplay();

    if (
        isPaused.value ||
        loading.value ||
        news.value.length <= visibleCount.value
    ) {
        return;
    }

    timer = setInterval(() => {
        next();
    }, 6000);
};

const pauseSlider = () => {
    isPaused.value = true;
    stopAutoplay();
};

const resumeSlider = () => {
    isPaused.value = false;
    startAutoplay();
};

/*
|--------------------------------------------------------------------------
| COMPONENT LIFECYCLE
|--------------------------------------------------------------------------
*/

onMounted(() => {
    updateVisibleCount();

    window.addEventListener("resize", updateVisibleCount);

    fetchNews();
});

onBeforeUnmount(() => {
    stopAutoplay();

    window.removeEventListener("resize", updateVisibleCount);
});
</script>

<template> 
<Head title="News & Insights" />


    <Header />

    <main class="news-page">

        <!-- NEWS HERO -->
        <section class="news-hero">
            <div class="hero-background"></div>
            <div class="hero-overlay"></div>

            <div class="hero-content">
                <span class="hero-eyebrow">
                    TROY AVIATION
                </span>

                <div class="hero-line"></div>

                <h1>
                    News & <span>Insights</span>
                </h1>

                <p>
                    Stories, developments and perspectives shaping
                    the future of aviation.
                </p>

                <a href="#latest-news" class="hero-link">
                    EXPLORE OUR NEWS
                    <span>↓</span>
                </a>
            </div>

            <div class="hero-caption">
                <span>AVIATION • INNOVATION • EXCELLENCE</span>
            </div>
        </section>

        <!-- NEWS CONTENT -->
        <section class="news-section" id="latest-news">

            <div class="news-container">

                <div class="section-heading">

                    <div class="heading-topline">
                        <span></span>
                        LATEST UPDATES
                        <span></span>
                    </div>

                    <h2>
                        The Latest from
                        <span>Troy Aviation</span>
                    </h2>

                    <p>
                        Stay connected with our latest announcements,
                        industry developments and insights from across
                        the aviation sector.
                    </p>

                    <div class="heading-decoration">
                        <span></span>
                    </div>

                </div>

                <!-- NEWS SLIDER -->
                 <!-- NEWS SLIDER -->

<div
    class="news-slider"
    @mouseenter="pauseSlider"
    @mouseleave="resumeSlider"
    @focusin="pauseSlider"
    @focusout="resumeSlider"
>

    <!-- LOADING -->
    <div v-if="loading" class="news-message">
        <div class="news-loader"></div>
        <p>Loading the latest aviation news...</p>
    </div>

    <!-- ERROR -->
    <div v-else-if="fetchError" class="news-message">
        <h3>Unable to Load News</h3>
        <p>Please try again later.</p>

        <button type="button" @click="fetchNews">
            Try Again
        </button>
    </div>

    <!-- EMPTY NEWS -->
    <div v-else-if="!news.length" class="news-message">
        <h3>No Published News Yet</h3>
        <p>
            Our latest aviation news and announcements will appear here.
        </p>
    </div>

    <!-- NEWS SLIDER -->
    <template v-else>

        <div class="news-track-wrapper">

            <div
                class="news-track"
                :style="{
                    transform: `translateX(-${currentIndex * (100 / visibleCount)}%)`
                }"
            >

                <article
                    v-for="(item, index) in news"
                    :key="item.id"
                    class="news-card"
                >

                    <div class="news-card-inner">

                        <!-- IMAGE -->
                        <div class="news-image-wrapper">

                            <img
                                v-if="item.image_url"
                                :src="item.image_url"
                                :alt="item.title"
                                loading="lazy"
                            />

                            <img
                                v-else
                                src="/assets/news/news-01.png"
                                :alt="item.title"
                                loading="lazy"
                            />

                            <div class="image-shade"></div>

                            <span class="news-category">
                                {{ item.category }}
                            </span>

                            <span class="image-number">
                                {{ String(index + 1).padStart(2, '0') }}
                            </span>

                        </div>

                        <!-- CONTENT -->
                        <div class="news-content">

                            <div class="news-meta">
                                <span class="meta-line"></span>

                                {{ item.label || formatDate(item.published_at) }}
                            </div>

                            <h3>
                                {{ item.title }}
                            </h3>

                            <p>
                                {{ item.excerpt || 'Read the latest news and updates from Troy Aviation.' }}
                            </p>

                            <Link
                                :href="`/news/${item.slug}`"
                                class="read-more"
                            >
                                <span>Discover More</span>
                                <span class="read-arrow">→</span>
                            </Link>

                        </div>

                    </div>

                </article>

            </div>

        </div>

        <!-- SLIDER FOOTER -->
        <div
            v-if="news.length > visibleCount"
            class="slider-controls"
        >

            <div class="slider-status">

                <span class="current-number">
                    {{ String(currentIndex + 1).padStart(2, '0') }}
                </span>

                <span class="status-divider"></span>

                <span class="total-number">
                    {{ String(maxIndex + 1).padStart(2, '0') }}
                </span>

                <span class="status-label">
                    NEWS STORIES
                </span>

            </div>

            <div class="slider-progress">

                <button
                    v-for="index in progressItems"
                    :key="index"
                    type="button"
                    :aria-label="`Go to news position ${index + 1}`"
                    :aria-current="currentIndex === index ? 'true' : undefined"
                    :class="{ active: currentIndex === index }"
                    @click="goTo(index)"
                ></button>

            </div>

            <div class="navigation-buttons">

                <button
                    type="button"
                    @click="previous"
                    aria-label="Previous news"
                >
                    ←
                </button>

                <button
                    type="button"
                    @click="next"
                    aria-label="Next news"
                >
                    →
                </button>

            </div>

        </div>

    </template>

</div>




                <!-- <div
                    class="news-slider"
                    @mouseenter="pauseSlider"
                    @mouseleave="resumeSlider"
                    @focusin="pauseSlider"
                    @focusout="resumeSlider"
                >

                    <div class="news-track-wrapper">

                        <div
                            class="news-track"
                            :style="{
                                transform: `translateX(-${currentIndex * (100 / visibleCount)}%)`
                            }"
                        >

                            <article
                                v-for="(item, index) in news"
                                :key="index"
                                class="news-card"
                            >

                                <div class="news-card-inner">

                                    <div class="news-image-wrapper">

                                        <img
                                            :src="item.image"
                                            :alt="item.title"
                                            loading="lazy"
                                        />

                                        <div class="image-shade"></div>

                                        <span class="news-category">
                                            {{ item.category }}
                                        </span>

                                        <span class="image-number">
                                            {{ String(index + 1).padStart(2, '0') }}
                                        </span>

                                    </div>

                                    <div class="news-content">

                                        <div class="news-meta">
                                            <span class="meta-line"></span>
                                            {{ item.date }}
                                        </div>

                                        <h3>
                                            {{ item.title }}
                                        </h3>

                                        <p>
                                            {{ item.description }}
                                        </p>

                                        <a
                                            href="/contact-us"
                                            class="read-more"
                                        >
                                            <span>Discover More</span>
                                            <span class="read-arrow">→</span>
                                        </a>

                                    </div>

                                </div>

                            </article>

                        </div>

                    </div>
                    <div class="slider-controls">

                        <div class="slider-status">
                            <span class="current-number">
                                {{ String(currentIndex + 1).padStart(2, '0') }}
                            </span>

                            <span class="status-divider"></span>

                            <span class="total-number">
                                {{ String(maxIndex + 1).padStart(2, '0') }}
                            </span>

                            <span class="status-label">
                                NEWS STORIES
                            </span>
                        </div>

                        <div class="slider-progress">
                            <button
                                v-for="index in progressItems"
                                :key="index"
                                type="button"
                                :aria-label="`Go to news position ${index + 1}`"
                                :aria-current="currentIndex === index ? 'true' : undefined"
                                :class="{ active: currentIndex === index }"
                                @click="goTo(index)"
                            ></button>
                        </div>

                        <div class="navigation-buttons">

                            <button
                                type="button"
                                @click="previous"
                                aria-label="Previous news"
                            >
                                ←
                            </button>

                            <button
                                type="button"
                                @click="next"
                                aria-label="Next news"
                            >
                                →
                            </button>

                        </div>

                    </div>

                </div> -->

            </div>
        </section>

        <!-- EDITORIAL BANNER -->
        <section class="news-banner">

            <div class="banner-content">

                <span class="banner-eyebrow">
                    BEYOND THE ORDINARY
                </span>

                <h2>
                    Connecting People.
                    <span>Elevating Aviation.</span>
                </h2>

                <p>
                    Explore the ideas, expertise and developments
                    driving progress across the aviation industry.
                </p>

                <a href="/contact-us" class="banner-link">
                    GET IN TOUCH
                    <span>→</span>
                </a>

            </div>

            <div class="banner-decoration">
                <span></span>
                <span></span>
                <span></span>
            </div>

        </section>

    </main>

    <AppFooter />
</template>

<style scoped>
/* =========================================
   TROY AVIATION NEWS PAGE
========================================= */

.news-page {
    --navy: var(--royal-navy, #071B35);
    --deep-navy: var(--deep-navy, #041326);
    --gold: var(--metallic-gold, #C9A34A);
    --white: var(--pure-white, #FFFFFF);
    --text: #657184;
    --border: #E8ECF1;

    background: var(--white);
    overflow: hidden;
    font-family: var(--font-primary, Arial, sans-serif);
}

/* =========================================
   HERO
========================================= */

.news-hero {
    min-height: 100vh;
    position: relative;
    display: flex;
    align-items: center;
    overflow: hidden;
    background: var(--navy);
}

.hero-background {
    position: absolute;
    inset: 0;
    background-image: url("/assets/news/news-01.png");
    background-position: center 45%;
    background-size: cover;
    transform: scale(1.04);
    animation: heroZoom 18s ease-in-out infinite alternate;
}

.hero-overlay {
    position: absolute;
    inset: 0;
    background:
        linear-gradient(
            90deg,
            rgba(3, 17, 34, .96) 0%,
            rgba(7, 27, 53, .86) 48%,
            rgba(7, 27, 53, .35) 100%
        );
}

.hero-content {
    position: relative;
    z-index: 2;
    width: min(1180px, calc(100% - 50px));
    margin: auto;
    padding: 90px 0;
    animation: heroReveal 1s ease both;
}

.hero-eyebrow {
    color: var(--gold);
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 5px;
}

.hero-line {
    width: 58px;
    height: 2px;
    background: var(--gold);
    margin: 23px 0;
}

.hero-content h1 {
    color: var(--white);
    font-family: Georgia, serif;
    font-size: clamp(42px, 6vw, 68px);
    line-height: 1.12;
    font-weight: 500;
    margin: 0;
    letter-spacing: -.8px;
}

.hero-content h1 span {
    color: var(--gold);
}

.hero-content p {
    max-width: 490px;
    color: rgba(255, 255, 255, .78);
    font-size: 14px;
    line-height: 1.9;
    margin: 22px 0 29px;
}

.hero-link {
    display: inline-flex;
    align-items: center;
    gap: 22px;
    color: var(--white);
    text-decoration: none;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 2px;
    transition: color .3s ease;
}

.hero-link span {
    display: inline-flex;
    width: 32px;
    height: 32px;
    align-items: center;
    justify-content: center;
    border: 1px solid var(--gold);
    color: var(--gold);
    font-size: 17px;
    transition: all .3s ease;
}

.hero-link:hover {
    color: var(--gold);
}

.hero-link:hover span {
    background: var(--gold);
    color: var(--navy);
    transform: translateY(4px);
}

.hero-caption {
    position: absolute;
    z-index: 2;
    bottom: 25px;
    right: max(25px, calc((100% - 1180px) / 2));
    color: rgba(255, 255, 255, .55);
    font-size: 9px;
    letter-spacing: 2px;
}

/* =========================================
   NEWS SECTION
========================================= */

.news-section {
    padding: 90px 0 95px;
    background: #fff;
}

.news-container {
    width: min(1180px, calc(100% - 50px));
    margin: auto;
}

.section-heading {
    text-align: center;
    margin-bottom: 48px;
}

.heading-topline {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 13px;
    color: var(--gold);
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 3px;
}

.heading-topline span {
    width: 28px;
    height: 1px;
    background: var(--gold);
}

.section-heading h2 {
    color: var(--navy);
    font-family: Georgia, serif;
    font-size: clamp(29px, 4vw, 43px);
    font-weight: 500;
    line-height: 1.25;
    margin: 17px 0 13px;
}

.section-heading h2 span {
    color: var(--gold);
}

.section-heading p {
    max-width: 570px;
    margin: auto;
    color: var(--text);
    font-size: 13px;
    line-height: 1.9;
}

.heading-decoration {
    width: 54px;
    height: 3px;
    margin: 23px auto 0;
    background: #E9E1D0;
    position: relative;
}

.heading-decoration span {
    position: absolute;
    left: 50%;
    top: 0;
    width: 24px;
    height: 3px;
    background: var(--gold);
    transform: translateX(-50%);
}

/* =========================================
   SLIDER
========================================= */

.news-slider {
    position: relative;
}

.news-track-wrapper {
    overflow: hidden;
}

.news-track {
    display: flex;
    align-items: stretch;
    transition: transform 1s cubic-bezier(.22, .61, .36, 1);
}

.news-card {
    flex: 0 0 33.333333%;
    min-width: 0;
    padding: 0 12px;
    box-sizing: border-box;
}

.news-card-inner {
    height: 100%;
    background: #fff;
    border: 1px solid var(--border);
    transition:
        transform .4s ease,
        box-shadow .4s ease,
        border-color .4s ease;
}

.news-card:hover .news-card-inner {
    transform: translateY(-6px);
    border-color: rgba(201, 163, 74, .55);
    box-shadow: 0 18px 38px rgba(7, 27, 53, .09);
}

/* IMAGE */

.news-image-wrapper {
    height: 225px;
    position: relative;
    overflow: hidden;
    background: var(--navy);
}

.news-image-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 1.1s cubic-bezier(.2, .65, .3, 1);
}

.news-card:hover .news-image-wrapper img {
    transform: scale(1.08);
}

.image-shade {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        180deg,
        rgba(4, 19, 38, .05) 35%,
        rgba(4, 19, 38, .48) 100%
    );
}

.news-category {
    position: absolute;
    left: 17px;
    bottom: 17px;
    padding: 8px 13px;
    background: var(--gold);
    color: var(--navy);
    font-size: 9px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1.2px;
}

.image-number {
    position: absolute;
    top: 15px;
    right: 17px;
    color: rgba(255, 255, 255, .85);
    font-family: Georgia, serif;
    font-size: 17px;
}

/* CONTENT */

.news-content {
    padding: 25px 22px 24px;
    min-height: 230px;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
}

.news-meta {
    display: flex;
    align-items: center;
    gap: 9px;
    color: var(--gold);
    font-size: 9px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1.6px;
}

.meta-line {
    display: inline-block;
    width: 19px;
    height: 1px;
    background: var(--gold);
}

.news-content h3 {
    color: var(--navy);
    font-family: Georgia, serif;
    font-size: 20px;
    line-height: 1.4;
    font-weight: 500;
    margin: 15px 0 10px;
    transition: color .3s ease;
}

.news-card:hover .news-content h3 {
    color: #A98435;
}

.news-content p {
    color: var(--text);
    font-size: 12px;
    line-height: 1.85;
    margin: 0 0 20px;
}

.read-more {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    margin-top: auto;
    padding-top: 5px;
    color: var(--navy);
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.5px;
    text-decoration: none;
    text-transform: uppercase;
    transition: color .3s ease;
}

.read-arrow {
    color: var(--gold);
    font-size: 18px;
    transition: transform .3s ease;
}

.read-more:hover {
    color: var(--gold);
}

.read-more:hover .read-arrow {
    transform: translateX(5px);
}


/* =========================================
   NEWS LOADING AND EMPTY STATES
========================================= */

.news-message {
    min-height: 250px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    padding: 30px 20px;
}

.news-message h3 {
    color: var(--navy);
    font-family: Georgia, serif;
    font-size: 23px;
    font-weight: 500;
    margin-bottom: 10px;
}

.news-message p {
    color: var(--text);
    font-size: 13px;
    line-height: 1.8;
}

.news-message button {
    margin-top: 12px;
    padding: 11px 20px;
    background: var(--navy);
    border: 0;
    color: white;
    cursor: pointer;
    font-size: 11px;
    font-weight: 700;
}

.news-loader {
    width: 38px;
    height: 38px;
    border: 3px solid #e8ecf1;
    border-top-color: var(--gold);
    border-radius: 50%;
    animation: newsLoading .8s linear infinite;
    margin-bottom: 15px;
}

@keyframes newsLoading {
    to {
        transform: rotate(360deg);
    }
}

/* =========================================
   SLIDER CONTROLS
========================================= */

.slider-controls {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-top: 35px;
    padding: 0 12px;
}

.slider-status {
    display: flex;
    align-items: center;
    gap: 10px;
}

.current-number {
    color: var(--navy);
    font-family: Georgia, serif;
    font-size: 19px;
}

.total-number {
    color: #AAB2BD;
    font-family: Georgia, serif;
    font-size: 13px;
}

.status-divider {
    width: 22px;
    height: 1px;
    background: var(--gold);
}

.status-label {
    color: #8A94A3;
    font-size: 8px;
    letter-spacing: 1.5px;
    margin-left: 5px;
}

.slider-progress {
    display: flex;
    align-items: center;
    gap: 7px;
}

.slider-progress button {
    width: 19px;
    height: 3px;
    padding: 0;
    border: 0;
    background: #DDE2E9;
    cursor: pointer;
    transition: all .4s ease;
}

.slider-progress button.active {
    width: 42px;
    background: var(--gold);
}

.navigation-buttons {
    display: flex;
    gap: 9px;
}

.navigation-buttons button {
    width: 41px;
    height: 41px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #DCE1E8;
    background: white;
    color: var(--navy);
    font-size: 20px;
    cursor: pointer;
    transition: all .3s ease;
}

.navigation-buttons button:hover {
    background: var(--navy);
    border-color: var(--navy);
    color: var(--gold);
}

/* =========================================
   EDITORIAL BANNER
========================================= */

.news-banner {
    min-height: 330px;
    position: relative;
    display: flex;
    align-items: center;
    overflow: hidden;
    background:
        linear-gradient(
            100deg,
            rgba(4, 19, 38, .98),
            rgba(7, 27, 53, .93)
        );
}

.banner-content {
    position: relative;
    z-index: 2;
    width: min(1180px, calc(100% - 50px));
    margin: auto;
    padding: 75px 0;
}

.banner-eyebrow {
    color: var(--gold);
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 3px;
}

.banner-content h2 {
    max-width: 700px;
    color: white;
    font-family: Georgia, serif;
    font-size: clamp(30px, 4vw, 43px);
    font-weight: 500;
    line-height: 1.3;
    margin: 17px 0 13px;
}

.banner-content h2 span {
    color: var(--gold);
}

.banner-content p {
    max-width: 530px;
    color: rgba(255, 255, 255, .68);
    font-size: 13px;
    line-height: 1.9;
    margin-bottom: 25px;
}

.banner-link {
    display: inline-flex;
    align-items: center;
    gap: 22px;
    color: white;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 2px;
    text-decoration: none;
    transition: color .3s ease;
}

.banner-link span {
    color: var(--gold);
    font-size: 19px;
    transition: transform .3s ease;
}

.banner-link:hover {
    color: var(--gold);
}

.banner-link:hover span {
    transform: translateX(6px);
}

.banner-decoration {
    position: absolute;
    right: 8%;
    top: 50%;
    display: flex;
    align-items: center;
    gap: 13px;
    transform: translateY(-50%);
    opacity: .35;
}

.banner-decoration span {
    display: block;
    width: 1px;
    height: 180px;
    background: linear-gradient(
        180deg,
        transparent,
        var(--gold),
        transparent
    );
}

.banner-decoration span:nth-child(2) {
    height: 240px;
}

.banner-decoration span:nth-child(3) {
    height: 130px;
}

/* =========================================
   ANIMATIONS
========================================= */

@keyframes heroZoom {
    from {
        transform: scale(1.04);
    }
    to {
        transform: scale(1.13);
    }
}

@keyframes heroReveal {
    from {
        opacity: 0;
        transform: translateY(22px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* =========================================
   RESPONSIVE
========================================= */

@media (max-width: 950px) {
    .news-card {
        flex-basis: 50%;
    }

    .news-section {
        padding: 75px 0;
    }

    .banner-decoration {
        right: 4%;
        opacity: .18;
    }
}

@media (max-width: 600px) {
    .news-hero {
        min-height: 360px;
    }

    .hero-content {
        width: calc(100% - 36px);
        padding: 75px 0;
    }

    .hero-content h1 {
        font-size: 43px;
    }

    .hero-content p {
        font-size: 12px;
    }

    .hero-caption {
        right: 18px;
        bottom: 17px;
        font-size: 7px;
        letter-spacing: 1.3px;
    }

    .news-container {
        width: calc(100% - 28px);
    }

    .news-section {
        padding: 60px 0 65px;
    }

    .section-heading {
        margin-bottom: 32px;
    }

    .section-heading h2 {
        font-size: 31px;
    }

    .section-heading p {
        font-size: 12px;
    }

    .news-card {
        flex-basis: 100%;
        padding: 0 3px;
    }

    .news-image-wrapper {
        height: 220px;
    }

    .news-content {
        min-height: 215px;
        padding: 23px 19px;
    }

    .news-content h3 {
        font-size: 21px;
    }

    .slider-controls {
        flex-wrap: wrap;
        gap: 17px;
        margin-top: 25px;
        padding: 0 3px;
    }

    .slider-status {
        order: 1;
    }

    .navigation-buttons {
        order: 2;
        margin-left: auto;
    }

    .slider-progress {
        order: 3;
        width: 100%;
        justify-content: center;
    }

    .slider-progress button {
        width: 15px;
    }

    .slider-progress button.active {
        width: 35px;
    }

    .news-banner {
        min-height: 300px;
    }

    .banner-content {
        width: calc(100% - 36px);
        padding: 65px 0;
    }

    .banner-content h2 {
        font-size: 31px;
    }

    .banner-content p {
        font-size: 12px;
    }

    .banner-decoration {
        display: none;
    }
}

/* Respect reduced-motion preferences */
@media (prefers-reduced-motion: reduce) {
    .hero-background {
        animation: none;
    }

    .hero-content {
        animation: none;
    }

    .news-track,
    .news-card-inner,
    .news-image-wrapper img {
        transition: none;
    }
}
</style>
