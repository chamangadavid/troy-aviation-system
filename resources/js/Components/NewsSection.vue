<!-- resources\js\Components\NewsSection.vue -->
<script setup>
import { ref, onMounted, onBeforeUnmount } from "vue";
import { Head, Link } from "@inertiajs/vue3";
import axios from "axios";

const news = ref([]);
const loading = ref(true);
const error = ref(null);

const currentIndex = ref(0);
const visibleCount = ref(3);
let timer = null;

const fetchNews = async () => {
    try {
        loading.value = true;

        const response = await axios.get("/api/public/news");

        if (response.data.success) {
            news.value = response.data.data;
        }

    } catch (err) {
        console.error("Failed to fetch news:", err);
        error.value = "Unable to load news at the moment.";
    } finally {
        loading.value = false;
    }
};

const updateVisibleCount = () => {
    if (window.innerWidth <= 600) {
        visibleCount.value = 1;
    } else if (window.innerWidth <= 950) {
        visibleCount.value = 2;
    } else {
        visibleCount.value = 3;
    }
};

const maxIndex = () => Math.max(0, news.value.length - visibleCount.value);

const next = () => {
    currentIndex.value =
        currentIndex.value >= maxIndex() ? 0 : currentIndex.value + 1;
};

const previous = () => {
    currentIndex.value =
        currentIndex.value <= 0 ? maxIndex() : currentIndex.value - 1;
};

const startAutoplay = () => {
    stopAutoplay();

    if (news.value.length > visibleCount.value) {
        timer = setInterval(next, 5500);
    }
};

const stopAutoplay = () => {
    clearInterval(timer);
};

onMounted(async () => {
    updateVisibleCount();
    window.addEventListener("resize", updateVisibleCount);

    await fetchNews();
    startAutoplay();
});

onBeforeUnmount(() => {
    stopAutoplay();
    window.removeEventListener("resize", updateVisibleCount);
});
</script>

<template>
    <section class="news-section" id="news">

        <div class="news-container">

            <div class="section-heading">
                <span class="section-eyebrow">TROY AVIATION</span>

                <h2>Latest <span>News & Insights</span></h2>

                <p>
                    Stay informed with our latest news, developments
                    and insights from across the aviation industry.
                </p>

                <div class="gold-divider"></div>
            </div>

            <div v-if="loading" class="text-center">
                Loading latest news...
            </div>

            <div v-else-if="error" class="text-center">
                {{ error }}
            </div>

            <div v-else-if="news.length === 0" class="text-center">
                No published news available at the moment.
            </div>

            <div v-else-if="news.length > 0" class="news-slider" @mouseenter="stopAutoplay" @mouseleave="startAutoplay">
                <div class="news-track-wrapper">

                    <div class="news-track" :style="{
                        transform: `translateX(-${currentIndex * (100 / visibleCount)}%)`
                    }">
                        <article v-for="(item, index) in news" :key="item.id" class="news-card">
                            <div class="news-image-wrapper">
                                <img :src="item.featured_image
                                    ? `/storage/${item.featured_image}`
                                    : '/assets/news/news-01.png'" :alt="item.title" />

                                <span class="news-category">
                                    {{ item.category }}
                                </span>
                            </div>

                            <div class="news-content">

                                <span class="news-date">
                                    {{ item.published_at
                                        ? new Date(item.published_at).toLocaleDateString()
                                    : '' }}
                                </span>

                                <h3>{{ item.title }}</h3>

                                <p>{{ item.excerpt }}</p>

                                <!-- <a :href="`/news/${item.slug}`" class="read-more">
                                    Discover More
                                    <span>→</span>
                                </a> -->

                                 <Link
                                :href="`/news/${item.slug}`"
                                class="read-more"
                            >
                                <span>Discover More</span>
                                <span class="read-arrow">→</span>
                            </Link>

                            </div>
                        </article>

                        <!-- <article
                            v-for="(item, index) in news"
                            :key="index"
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

                                <a href="#contact" class="read-more">
                                    Discover More
                                    <span>→</span>
                                </a>

                            </div>
                        </article> -->
                    </div>

                </div>

                <div class="slider-controls">

                    <div class="slider-progress">
                        <span v-for="(_, index) in maxIndex() + 1" :key="index"
                            :class="{ active: currentIndex === index }" @click="currentIndex = index"></span>
                    </div>

                    <div class="navigation-buttons">
                        <button @click="previous" aria-label="Previous news">
                            ←
                        </button>

                        <button @click="next" aria-label="Next news">
                            →
                        </button>
                    </div>

                </div>

            </div>

        </div>
    </section>
</template>

<style scoped>
.news-section {
    --navy: #071B35;
    --gold: #C9A34A;
    --white: #FFFFFF;

    padding: 75px 0 85px;
    background: var(--white);
    overflow: hidden;
}

.news-container {
    width: min(1180px, calc(100% - 50px));
    margin: auto;
}

.section-heading {
    text-align: center;
    margin-bottom: 42px;
}

.section-eyebrow {
    color: var(--gold);
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 5px;
}

.section-heading h2 {
    color: var(--navy);
    font-family: Georgia, serif;
    font-size: clamp(30px, 4vw, 43px);
    font-weight: 500;
    margin: 12px 0;
}

.section-heading h2 span {
    color: var(--gold);
}

.section-heading p {
    max-width: 550px;
    margin: auto;
    color: #687386;
    font-size: 13px;
    line-height: 1.8;
}

.gold-divider {
    width: 65px;
    height: 2px;
    background: var(--gold);
    margin: 20px auto 0;
}

.news-slider {
    position: relative;
}

.news-track-wrapper {
    overflow: hidden;
}

.news-track {
    display: flex;
    transition: transform 1.1s cubic-bezier(.22, .61, .36, 1);
}

.news-card {
    flex: 0 0 33.333333%;
    min-width: 0;
    padding: 0 12px;
    box-sizing: border-box;
}

.news-image-wrapper {
    height: 215px;
    position: relative;
    overflow: hidden;
    background: var(--navy);
}

.news-image-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 1.2s ease;
}

.news-card:hover .news-image-wrapper img {
    transform: scale(1.07);
}

.news-category {
    position: absolute;
    bottom: 14px;
    left: 14px;
    background: var(--gold);
    color: var(--navy);
    padding: 7px 13px;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.news-content {
    padding: 22px 20px 23px;
    border: 1px solid #E7EAF0;
    border-top: 0;
    background: white;
    min-height: 190px;
}

.news-date {
    color: var(--gold);
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1.5px;
}

.news-content h3 {
    color: var(--navy);
    font-family: Georgia, serif;
    font-size: 19px;
    line-height: 1.4;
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
    color: var(--navy);
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1px;
    text-decoration: none;
    text-transform: uppercase;
    transition: color .3s ease;
}

.read-more span {
    color: var(--gold);
    font-size: 17px;
    transition: transform .3s ease;
}

.read-more:hover {
    color: var(--gold);
}

.read-more:hover span {
    transform: translateX(5px);
}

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
    background: #DCE1E8;
    cursor: pointer;
    transition: all .4s ease;
}

.slider-progress span.active {
    width: 42px;
    background: var(--gold);
}

.navigation-buttons {
    display: flex;
    gap: 10px;
}

.navigation-buttons button {
    width: 40px;
    height: 40px;
    border: 1px solid var(--gold);
    background: white;
    color: var(--navy);
    font-size: 20px;
    cursor: pointer;
    transition: all .3s ease;
}

.navigation-buttons button:hover {
    background: var(--navy);
    color: var(--gold);
    border-color: var(--navy);
}

@media (max-width: 950px) {
    .news-card {
        flex-basis: 50%;
    }
}

@media (max-width: 600px) {
    .news-section {
        padding: 55px 0;
    }

    .news-container {
        width: calc(100% - 30px);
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

    .section-heading {
        margin-bottom: 30px;
    }
}
</style>
