<script setup>
import { ref, computed, onMounted, onBeforeUnmount, watch } from "vue";
import { Head } from "@inertiajs/vue3";

import Header from "@/Components/Header.vue";
import AppFooter from "@/Components/AppFooter.vue";

import {
    ReadOutlined,
    SearchOutlined,
    LeftOutlined,
    RightOutlined,
    ArrowRightOutlined,
    FolderOpenOutlined,
    AppstoreOutlined,
    CalendarOutlined,
    InfoCircleOutlined,
    SafetyCertificateOutlined,
} from "@ant-design/icons-vue";

/*
|--------------------------------------------------------------------------
| NEWS DATA
|--------------------------------------------------------------------------
| Replace the Unsplash placeholders with your real /assets/news/... images.
*/

const newsItems = ref([
    {
        id: 1,
        image: "https://images.unsplash.com/photo-1436491865332-7a61a109cc05?w=1200&q=80",
        category: "Aviation",
        date: "Industry News",
        title: "Advancing Aviation Excellence",
        description:
            "Discover the latest developments shaping the aviation industry and our commitment to operational excellence.",
    },
    {
        id: 2,
        image: "https://images.unsplash.com/photo-1540962351504-03099e0a754b?w=1200&q=80",
        category: "Operations",
        date: "Company Updates",
        title: "Delivering Exceptional Air Services",
        description:
            "Learn how our aviation operations continue to deliver reliable, efficient and professional services.",
    },
    {
        id: 3,
        image: "https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?w=1200&q=80",
        category: "Technology",
        date: "Innovation",
        title: "The Future of Aviation Technology",
        description:
            "Exploring modern aviation solutions, innovation and emerging technologies transforming the industry.",
    },
    {
        id: 4,
        image: "https://images.unsplash.com/photo-1474302770737-173ee21bab63?w=1200&q=80",
        category: "Safety",
        date: "Safety Updates",
        title: "Safety at the Heart of Everything",
        description:
            "Our commitment to aviation safety, professionalism and continuous operational improvement.",
    },
    {
        id: 5,
        image: "https://images.unsplash.com/photo-1540339832862-474599807836?w=1200&q=80",
        category: "Private Aviation",
        date: "Services",
        title: "Redefining Private Aviation",
        description:
            "Experience professional private aviation services designed around comfort, flexibility and excellence.",
    },
    {
        id: 6,
        image: "https://images.unsplash.com/photo-1569154941061-e231b4725ef1?w=1200&q=80",
        category: "Cargo",
        date: "Logistics",
        title: "Connecting Businesses Through Air",
        description:
            "Discover the role of efficient air cargo services in connecting businesses and communities.",
    },
    {
        id: 7,
        image: "https://images.unsplash.com/photo-1521727857535-28d2047619b1?w=1200&q=80",
        category: "Training",
        date: "Academy",
        title: "Developing Tomorrow's Aviation Leaders",
        description:
            "Building aviation expertise through professional training, knowledge and practical experience.",
    },
    {
        id: 8,
        image: "https://images.unsplash.com/photo-1559077390-9a7f6c6f4f7e?w=1200&q=80",
        category: "Drones",
        date: "Innovation",
        title: "Expanding Possibilities with Drones",
        description:
            "Discover new possibilities in aerial technology and professional drone operations.",
    },
]);

/* =========================================================
   FILTERS
========================================================= */
const searchQuery = ref("");
const activeCategory = ref("All News");

const categories = computed(() => {
    const unique = [
        ...new Set(newsItems.value.map((item) => item.category).filter(Boolean)),
    ];
    return ["All News", ...unique];
});

const filteredNews = computed(() => {
    const query = searchQuery.value.toLowerCase().trim();

    return newsItems.value.filter((item) => {
        const matchesCategory =
            activeCategory.value === "All News" ||
            item.category === activeCategory.value;

        const matchesSearch =
            !query ||
            item.title.toLowerCase().includes(query) ||
            item.description.toLowerCase().includes(query) ||
            item.category.toLowerCase().includes(query);

        return matchesCategory && matchesSearch;
    });
});

const totalArticles = computed(() => newsItems.value.length);

/* =========================================================
   SLIDER STATE
========================================================= */
const currentIndex = ref(0);
const visibleCount = ref(3);
let timer = null;

function updateVisibleCount() {
    if (typeof window === "undefined") return;
    if (window.innerWidth <= 600) visibleCount.value = 1;
    else if (window.innerWidth <= 950) visibleCount.value = 2;
    else visibleCount.value = 3;
}

const maxIndex = computed(() =>
    Math.max(0, filteredNews.value.length - visibleCount.value)
);

function next() {
    currentIndex.value =
        currentIndex.value >= maxIndex.value ? 0 : currentIndex.value + 1;
}

function previous() {
    currentIndex.value =
        currentIndex.value <= 0 ? maxIndex.value : currentIndex.value - 1;
}

function goTo(index) {
    currentIndex.value = index;
}

function startAutoplay() {
    stopAutoplay();
    if (maxIndex.value === 0) return;
    timer = setInterval(next, 5500);
}

function stopAutoplay() {
    if (timer) clearInterval(timer);
    timer = null;
}

// Reset position when filters change
watch([searchQuery, activeCategory], () => {
    currentIndex.value = 0;
    startAutoplay();
});

onMounted(() => {
    updateVisibleCount();
    window.addEventListener("resize", updateVisibleCount);
    startAutoplay();
});

onBeforeUnmount(() => {
    stopAutoplay();
    window.removeEventListener("resize", updateVisibleCount);
});
</script>

<template>
    <Head title="News & Insights | Troy Aviation" />

    <div class="news-page">
        <Header />

        <!-- =========================================================
             HERO
        ========================================================= -->
        <section class="news-hero">
            <div class="news-hero-overlay"></div>

            <div class="news-hero-content">
                <span class="news-eyebrow">
                    <span></span>
                    TROY AVIATION NEWSROOM
                </span>

                <h1>
                    Latest
                    <span>News & Insights</span>
                </h1>

                <p>
                    Stay informed with our latest news, developments and
                    insights from across the aviation industry — from
                    operations and technology to safety and service.
                </p>

                <div class="news-hero-line"></div>

                <div class="news-hero-caption">
                    <ReadOutlined />
                    <span>Stay Informed. Stay Ahead.</span>
                </div>
            </div>

            <div class="news-hero-bottom">
                <span>NEWSROOM</span>
                <span>INSIGHTS FROM TROY AVIATION</span>
            </div>
        </section>

        <!-- =========================================================
             MAIN
        ========================================================= -->
        <main class="news-main">
            <div class="news-container">

                <!-- INTRO -->
                <div class="news-heading">
                    <div>
                        <span class="section-eyebrow">
                            OUR NEWSROOM
                        </span>

                        <h2>
                            Stories That
                            <span>Keep You Moving</span>
                        </h2>
                    </div>

                    <p>
                        Browse the latest announcements, operational
                        updates and industry insights from the Troy
                        Aviation team. Use search and category filters
                        to find what matters to you.
                    </p>
                </div>

                <!-- STATS -->
                <div class="news-stats">
                    <div class="news-stat">
                        <div class="stat-icon">
                            <ReadOutlined />
                        </div>
                        <div>
                            <strong>{{ totalArticles }}</strong>
                            <span>Articles</span>
                        </div>
                    </div>

                    <div class="news-stat">
                        <div class="stat-icon">
                            <AppstoreOutlined />
                        </div>
                        <div>
                            <strong>{{ categories.length - 1 }}</strong>
                            <span>Categories</span>
                        </div>
                    </div>

                    <div class="news-stat">
                        <div class="stat-icon">
                            <CalendarOutlined />
                        </div>
                        <div>
                            <strong>Fresh</strong>
                            <span>Weekly Updates</span>
                        </div>
                    </div>
                </div>

                <!-- SEARCH -->
                <div class="news-search">
                    <SearchOutlined />

                    <input
                        v-model="searchQuery"
                        type="search"
                        placeholder="Search news by title, category..."
                        aria-label="Search news"
                    />

                    <span class="search-shortcut">SEARCH</span>
                </div>

                <!-- CATEGORY FILTERS -->
                <div class="news-categories">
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

                <!-- SLIDER -->
                <div class="results-heading">
                    <span>LATEST STORIES</span>
                    <span>
                        {{ filteredNews.length }}
                        {{ filteredNews.length === 1 ? "ARTICLE" : "ARTICLES" }}
                    </span>
                </div>

                <div
                    v-if="filteredNews.length"
                    class="news-slider"
                    @mouseenter="stopAutoplay"
                    @mouseleave="startAutoplay"
                >
                    <div class="news-track-wrapper">
                        <div
                            class="news-track"
                            :style="{
                                transform: `translateX(-${
                                    currentIndex * (100 / visibleCount)
                                }%)`
                            }"
                        >
                            <article
                                v-for="item in filteredNews"
                                :key="item.id"
                                class="news-card"
                            >
                                <div class="news-image-wrapper">
                                    <img :src="item.image" :alt="item.title" />

                                    <span class="news-category">
                                        {{ item.category }}
                                    </span>
                                </div>

                                <div class="news-content">
                                    <span class="news-date">
                                        {{ item.date }}
                                    </span>

                                    <h3>{{ item.title }}</h3>

                                    <p>{{ item.description }}</p>

                                    <a href="/contact-us" class="read-more">
                                        Discover More
                                        <ArrowRightOutlined />
                                    </a>
                                </div>
                            </article>
                        </div>
                    </div>

                    <!-- CONTROLS -->
                    <div class="slider-controls">
                        <div class="slider-progress">
                            <span
                                v-for="(_, index) in maxIndex + 1"
                                :key="index"
                                :class="{ active: currentIndex === index }"
                                @click="goTo(index)"
                            ></span>
                        </div>

                        <div class="navigation-buttons">
                            <button
                                @click="previous"
                                aria-label="Previous news"
                            >
                                <LeftOutlined />
                            </button>

                            <button @click="next" aria-label="Next news">
                                <RightOutlined />
                            </button>
                        </div>
                    </div>
                </div>

                <!-- EMPTY STATE -->
                <div v-else class="news-empty">
                    <div class="empty-icon">
                        <FolderOpenOutlined />
                    </div>

                    <h4>No Articles Found</h4>

                    <p v-if="newsItems.length">
                        We couldn't find any articles matching your search.
                        Try another term or choose a different category.
                    </p>

                    <p v-else>
                        Articles will appear here once they have been
                        published in the newsroom.
                    </p>

                    <button
                        v-if="searchQuery || activeCategory !== 'All News'"
                        type="button"
                        @click="
                            searchQuery = '';
                            activeCategory = 'All News';
                        "
                    >
                        Clear Filters
                        <ArrowRightOutlined />
                    </button>
                </div>

                <!-- FOOTER CTA -->
                <div class="news-footer-cta">
                    <div class="news-footer-cta-icon">
                        <InfoCircleOutlined />
                    </div>

                    <div>
                        <strong>Have a press or media enquiry?</strong>
                        <p>
                            Our communications team is available to help
                            with interviews, imagery and statements.
                        </p>
                    </div>

                    <a href="/contact-us">
                        CONTACT PRESS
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

.news-page {
    min-height: 100vh;
    background: var(--pure-white, #ffffff);
    color: var(--deep-navy, #10243a);
    font-family: var(--font-primary, Arial, sans-serif);
}

/* =====================================================
   HERO
===================================================== */

.news-hero {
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

.news-hero-overlay {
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

.news-hero-content {
    position: relative;
    z-index: 2;
    width: 100%;
    max-width: 850px;
    color: white;
}

.news-eyebrow,
.section-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    color: var(--metallic-gold, #c5a15b);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 3px;
}

.news-eyebrow span {
    width: 32px;
    height: 2px;
    background: var(--metallic-gold, #c5a15b);
}

.news-hero h1 {
    max-width: 750px;
    margin: 24px 0 18px;
    color: #ffffff;
    font-size: clamp(48px, 6vw, 78px);
    line-height: 1.04;
    font-weight: 800;
    letter-spacing: -2px;
}

.news-hero h1 span {
    display: block;
    color: var(--metallic-gold, #c5a15b);
}

.news-hero-content > p {
    max-width: 590px;
    margin: 0;
    color: rgba(255, 255, 255, 0.78);
    font-size: 16px;
    line-height: 1.9;
}

.news-hero-line {
    width: 75px;
    height: 3px;
    margin: 30px 0 22px;
    background: var(--metallic-gold, #c5a15b);
}

.news-hero-caption {
    display: flex;
    align-items: center;
    gap: 12px;
    color: rgba(255, 255, 255, 0.9);
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1.2px;
}

.news-hero-caption :deep(.anticon) {
    color: var(--metallic-gold, #c5a15b);
    font-size: 19px;
}

.news-hero-bottom {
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

.news-main {
    padding: 100px 6%;
    background: var(--pure-white, #ffffff);
}

.news-container {
    max-width: 1400px;
    margin: 0 auto;
}

.news-heading {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 40px;
    margin-bottom: 42px;
}

.news-heading h2 {
    margin: 15px 0 0;
    color: var(--royal-navy, #102b48);
    font-size: clamp(30px, 4vw, 43px);
    line-height: 1.2;
    font-weight: 800;
    letter-spacing: -1px;
}

.news-heading h2 span {
    color: var(--metallic-gold, #c5a15b);
}

.news-heading > p {
    max-width: 470px;
    margin: 0 0 4px;
    color: #727d89;
    font-size: 14px;
    line-height: 1.9;
}

/* =====================================================
   STATS
===================================================== */

.news-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 32px;
}

.news-stat {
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

.news-stat strong {
    display: block;
    color: var(--royal-navy, #102b48);
    font-size: 18px;
    line-height: 1.1;
}

.news-stat span {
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

.news-search {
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

.news-search:focus-within {
    border-color: var(--metallic-gold, #c5a15b);
}

.news-search > :deep(.anticon) {
    color: var(--metallic-gold, #c5a15b);
    font-size: 17px;
}

.news-search input {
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

.news-search input::placeholder {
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

.news-categories {
    margin-bottom: 34px;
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
   RESULTS HEADING
===================================================== */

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

/* =====================================================
   SLIDER
===================================================== */

.news-slider {
    position: relative;
}

.news-track-wrapper {
    overflow: hidden;
}

.news-track {
    display: flex;
    transition: transform 1.1s cubic-bezier(0.22, 0.61, 0.36, 1);
}

.news-card {
    flex: 0 0 33.333333%;
    min-width: 0;
    padding: 0 12px;
    box-sizing: border-box;
}

.news-image-wrapper {
    position: relative;
    height: 215px;
    overflow: hidden;
    background: var(--royal-navy, #102b48);
}

.news-image-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 1.2s ease;
}

.news-card:hover .news-image-wrapper img {
    transform: scale(1.07);
}

.news-category {
    position: absolute;
    bottom: 14px;
    left: 14px;
    background: var(--metallic-gold, #c5a15b);
    color: var(--royal-navy, #102b48);
    padding: 7px 13px;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.news-content {
    padding: 22px 20px 23px;
    border: 1px solid #e7eaf0;
    border-top: 0;
    background: #ffffff;
    min-height: 190px;
}

.news-date {
    color: var(--metallic-gold, #c5a15b);
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1.5px;
}

.news-content h3 {
    color: var(--royal-navy, #102b48);
    font-size: 19px;
    line-height: 1.4;
    font-weight: 800;
    margin: 12px 0 9px;
}

.news-content p {
    color: #718096;
    font-size: 12px;
    line-height: 1.8;
    margin: 0 0 17px;
}

.read-more {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    color: var(--royal-navy, #102b48);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1px;
    text-decoration: none;
    text-transform: uppercase;
    transition: color 0.3s ease;
}

.read-more :deep(.anticon) {
    color: var(--metallic-gold, #c5a15b);
    font-size: 13px;
    transition: transform 0.3s ease;
}

.read-more:hover {
    color: var(--metallic-gold, #c5a15b);
}

.read-more:hover :deep(.anticon) {
    transform: translateX(5px);
}

/* =====================================================
   SLIDER CONTROLS
===================================================== */

.slider-controls {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-top: 28px;
    padding: 0 12px;
}

.slider-progress {
    display: flex;
    gap: 7px;
}

.slider-progress span {
    width: 20px;
    height: 3px;
    background: #dce1e8;
    cursor: pointer;
    transition: all 0.4s ease;
}

.slider-progress span.active {
    width: 42px;
    background: var(--metallic-gold, #c5a15b);
}

.navigation-buttons {
    display: flex;
    gap: 10px;
}

.navigation-buttons button {
    width: 40px;
    height: 40px;
    display: grid;
    place-items: center;
    border: 1px solid var(--metallic-gold, #c5a15b);
    background: #ffffff;
    color: var(--royal-navy, #102b48);
    font-size: 14px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.navigation-buttons button:hover {
    background: var(--royal-navy, #102b48);
    color: var(--metallic-gold, #c5a15b);
    border-color: var(--royal-navy, #102b48);
}

/* =====================================================
   EMPTY STATE
===================================================== */

.news-empty {
    padding: 65px 20px;
    text-align: center;
}

.empty-icon {
    width: 65px;
    height: 65px;
    margin: 0 auto 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f3f5f7;
    color: var(--metallic-gold, #c5a15b);
    font-size: 27px;
}

.news-empty h4 {
    margin: 0 0 10px;
    color: var(--royal-navy, #102b48);
    font-size: 19px;
    font-weight: 800;
}

.news-empty p {
    max-width: 380px;
    margin: 0 auto;
    color: #84909b;
    font-size: 12px;
    line-height: 1.8;
}

.news-empty button {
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
   FOOTER CTA
===================================================== */

.news-footer-cta {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-top: 40px;
    padding: 20px;
    background: #f7f8fa;
    border-left: 3px solid var(--metallic-gold, #c5a15b);
}

.news-footer-cta-icon {
    flex-shrink: 0;
    color: var(--metallic-gold, #c5a15b);
    font-size: 23px;
}

.news-footer-cta > div:nth-child(2) {
    flex: 1;
    min-width: 0;
}

.news-footer-cta strong {
    display: block;
    margin-bottom: 4px;
    color: var(--royal-navy, #102b48);
    font-size: 11px;
    font-weight: 800;
}

.news-footer-cta p {
    margin: 0;
    color: #84909b;
    font-size: 10px;
    line-height: 1.6;
}

.news-footer-cta > a {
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

.news-footer-cta > a:hover {
    color: var(--metallic-gold, #c5a15b);
}

/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 1050px) {
    .news-main {
        padding: 75px 5%;
    }
}

@media (max-width: 950px) {
    .news-card {
        flex-basis: 50%;
    }
}

@media (max-width: 800px) {
    .news-hero {
        min-height: 480px;
        padding: 160px 6% 85px;
    }

    .news-hero-bottom {
        left: 6%;
        right: 6%;
    }

    .news-heading {
        display: block;
    }

    .news-heading > p {
        margin-top: 18px;
    }

    .news-stats {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 600px) {
    .news-hero {
        min-height: 440px;
        padding: 145px 6% 85px;
        background-position: 60% center;
    }

    .news-hero h1 {
        font-size: 47px;
        letter-spacing: -1.5px;
    }

    .news-hero-content > p {
        font-size: 13px;
    }

    .news-hero-bottom {
        font-size: 8px;
        letter-spacing: 1px;
    }

    .news-main {
        padding: 60px 5%;
    }

    .news-heading {
        margin-bottom: 30px;
    }

    .news-heading h2 {
        font-size: 31px;
    }

    .news-card {
        flex-basis: 100%;
        padding: 0 4px;
    }

    .news-image-wrapper {
        height: 210px;
    }

    .news-content {
        min-height: auto;
    }

    .news-footer-cta {
        flex-wrap: wrap;
    }

    .news-footer-cta > a {
        margin-left: 37px;
    }
}

@media (max-width: 380px) {
    .news-hero h1 {
        font-size: 39px;
    }

    .search-shortcut {
        display: none;
    }
}

/* =====================================================
   ACCESSIBILITY
===================================================== */

@media (prefers-reduced-motion: reduce) {
    .news-track,
    .news-image-wrapper img,
    .read-more :deep(.anticon),
    .slider-progress span {
        transition: none !important;
    }
}
</style>